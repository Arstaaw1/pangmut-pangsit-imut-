<?php
declare(strict_types=1);

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/auth.php';

header('Content-Type: application/json; charset=utf-8');

function json_response(array $data, int $status = 200): void
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function read_json_body(): array
{
    $raw = file_get_contents('php://input');
    if (!$raw) {
        return $_POST;
    }
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

try {
    $pdo = get_pdo();
    $action = $_GET['action'] ?? '';

    switch ($action) {
        case 'menu':
            $items = $pdo->query("SELECT id, code, name, description, price, stock, badge FROM menu_items WHERE is_active = 1 ORDER BY id ASC")->fetchAll();
            json_response(['ok' => true, 'items' => $items]);
            break;

        case 'create_order':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
            }

            $body = read_json_body();
            $customerName = trim((string)($body['customer_name'] ?? ''));
            $customerPhone = trim((string)($body['customer_phone'] ?? ''));
            $paymentMethod = ($body['payment_method'] ?? 'qris') === 'cash' ? 'cash' : 'qris';
            $notes = trim((string)($body['notes'] ?? ''));
            $items = $body['items'] ?? [];

            if ($customerName === '') {
                json_response(['ok' => false, 'error' => 'Nama pemesan wajib diisi.'], 422);
            }
            if (!is_array($items) || count($items) === 0) {
                json_response(['ok' => false, 'error' => 'Pilih minimal 1 menu Pangmut.'], 422);
            }

            $pdo->beginTransaction();

            $menuStmt = $pdo->prepare("SELECT id, name, price, stock FROM menu_items WHERE id = ? AND is_active = 1 FOR UPDATE");
            $validatedItems = [];
            $totalAmount = 0;

            foreach ($items as $reqItem) {
                $menuId = (int)($reqItem['menu_item_id'] ?? 0);
                $qty = (int)($reqItem['qty'] ?? 0);
                $spiceLevel = trim((string)($reqItem['spice_level'] ?? 'Original'));
                if ($spiceLevel === '') {
                    $spiceLevel = 'Original';
                }

                if ($menuId <= 0 || $qty <= 0) {
                    continue;
                }

                $menuStmt->execute([$menuId]);
                $menu = $menuStmt->fetch();
                if (!$menu) {
                    $pdo->rollBack();
                    json_response(['ok' => false, 'error' => 'Menu tidak ditemukan.'], 404);
                }
                if ((int)$menu['stock'] < $qty) {
                    $pdo->rollBack();
                    json_response(['ok' => false, 'error' => "Stok {$menu['name']} tidak mencukupi (tersisa {$menu['stock']})."], 400);
                }

                $subtotal = (int)$menu['price'] * $qty;
                $totalAmount += $subtotal;
                $validatedItems[] = [
                    'menu_item_id' => (int)$menu['id'],
                    'item_name' => $menu['name'],
                    'spice_level' => mb_substr($spiceLevel, 0, 50),
                    'qty' => $qty,
                    'unit_price' => (int)$menu['price'],
                    'subtotal' => $subtotal,
                ];
            }

            if (count($validatedItems) === 0) {
                $pdo->rollBack();
                json_response(['ok' => false, 'error' => 'Jumlah pesanan tidak valid.'], 422);
            }

            $nextSeq = (int)$pdo->query("SELECT COALESCE(MAX(id), 0) + 1 FROM orders")->fetchColumn();
            $queueCode = 'PM-' . str_pad((string)$nextSeq, 3, '0', STR_PAD_LEFT);

            $orderStmt = $pdo->prepare("
                INSERT INTO orders (queue_code, customer_name, customer_phone, payment_method, payment_status, order_status, total_amount, notes)
                VALUES (?, ?, ?, ?, 'unpaid', 'pending', ?, ?)
            ");
            $orderStmt->execute([
                $queueCode,
                mb_substr($customerName, 0, 100),
                $customerPhone !== '' ? mb_substr($customerPhone, 0, 30) : null,
                $paymentMethod,
                $totalAmount,
                $notes !== '' ? mb_substr($notes, 0, 255) : null,
            ]);
            $orderId = (int)$pdo->lastInsertId();

            $itemInsert = $pdo->prepare("
                INSERT INTO order_items (order_id, menu_item_id, item_name, spice_level, qty, unit_price, subtotal)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stockUpdate = $pdo->prepare("UPDATE menu_items SET stock = stock - ? WHERE id = ?");

            foreach ($validatedItems as $vi) {
                $itemInsert->execute([
                    $orderId,
                    $vi['menu_item_id'],
                    $vi['item_name'],
                    $vi['spice_level'],
                    $vi['qty'],
                    $vi['unit_price'],
                    $vi['subtotal'],
                ]);
                $stockUpdate->execute([$vi['qty'], $vi['menu_item_id']]);
            }

            $pdo->commit();

            json_response([
                'ok' => true,
                'order' => [
                    'id' => $orderId,
                    'queue_code' => $queueCode,
                    'customer_name' => $customerName,
                    'payment_method' => $paymentMethod,
                    'payment_status' => 'unpaid',
                    'order_status' => 'pending',
                    'total_amount' => $totalAmount,
                    'items' => $validatedItems,
                ],
            ], 201);
            break;

        case 'confirm_qris_demo':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
            }
            $body = read_json_body();
            $queueCode = trim((string)($body['queue_code'] ?? ''));
            if ($queueCode === '') {
                json_response(['ok' => false, 'error' => 'Kode antrean wajib diisi.'], 422);
            }
            $stmt = $pdo->prepare("UPDATE orders SET payment_status = 'paid' WHERE queue_code = ? AND payment_method = 'qris'");
            $stmt->execute([$queueCode]);
            json_response(['ok' => true]);
            break;

        case 'order_status':
            $code = trim((string)($_GET['code'] ?? ''));
            if ($code === '') {
                json_response(['ok' => false, 'error' => 'Kode antrean diperlukan.'], 422);
            }
            $stmt = $pdo->prepare("SELECT id, queue_code, customer_name, payment_method, payment_status, order_status, total_amount, notes, created_at FROM orders WHERE queue_code = ?");
            $stmt->execute([$code]);
            $order = $stmt->fetch();
            if (!$order) {
                json_response(['ok' => false, 'error' => 'Pesanan tidak ditemukan.'], 404);
            }

            $itemStmt = $pdo->prepare("SELECT item_name, spice_level, qty, unit_price, subtotal FROM order_items WHERE order_id = ?");
            $itemStmt->execute([$order['id']]);
            $order['items'] = $itemStmt->fetchAll();

            $aheadStmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE order_status IN ('pending', 'cooking') AND id < ?");
            $aheadStmt->execute([$order['id']]);
            $order['queues_ahead'] = (int)$aheadStmt->fetchColumn();

            json_response(['ok' => true, 'order' => $order]);
            break;

        case 'dashboard':
            require_admin_session();
            $orders = $pdo->query("
                SELECT id, queue_code, customer_name, customer_phone, payment_method, payment_status, order_status, total_amount, notes, created_at
                FROM orders
                ORDER BY
                  CASE order_status
                    WHEN 'ready' THEN 1
                    WHEN 'cooking' THEN 2
                    WHEN 'pending' THEN 3
                    WHEN 'completed' THEN 4
                    ELSE 5
                  END,
                  id DESC
                LIMIT 100
            ")->fetchAll();

            $itemStmt = $pdo->prepare("SELECT item_name, spice_level, qty, subtotal FROM order_items WHERE order_id = ?");
            foreach ($orders as &$order) {
                $itemStmt->execute([$order['id']]);
                $order['items'] = $itemStmt->fetchAll();
            }
            unset($order);

            $stats = $pdo->query("
                SELECT
                  COUNT(*) AS total_orders,
                  SUM(CASE WHEN order_status IN ('pending','cooking','ready') THEN 1 ELSE 0 END) AS active_queues,
                  SUM(CASE WHEN order_status != 'cancelled' THEN total_amount ELSE 0 END) AS gross_revenue,
                  SUM(CASE WHEN payment_status = 'paid' AND order_status != 'cancelled' THEN total_amount ELSE 0 END) AS paid_revenue,
                  SUM(CASE WHEN payment_method = 'qris' AND order_status != 'cancelled' THEN 1 ELSE 0 END) AS qris_count,
                  SUM(CASE WHEN payment_method = 'cash' AND order_status != 'cancelled' THEN 1 ELSE 0 END) AS cash_count
                FROM orders
            ")->fetch();

            $variantStats = $pdo->query("
                SELECT oi.item_name, COALESCE(SUM(oi.qty), 0) AS total_qty, COALESCE(SUM(oi.subtotal), 0) AS total_sales
                FROM order_items oi
                JOIN orders o ON o.id = oi.order_id
                WHERE o.order_status != 'cancelled'
                GROUP BY oi.item_name
                ORDER BY total_qty DESC
            ")->fetchAll();

            $menu = $pdo->query("SELECT id, code, name, price, stock FROM menu_items ORDER BY id ASC")->fetchAll();
            $feedbacks = $pdo->query("SELECT queue_code, customer_name, rating, comment, created_at FROM feedbacks ORDER BY id DESC LIMIT 10")->fetchAll();

            json_response([
                'ok' => true,
                'orders' => $orders,
                'stats' => $stats,
                'variant_stats' => $variantStats,
                'menu' => $menu,
                'feedbacks' => $feedbacks,
            ]);
            break;

        case 'update_status':
            require_admin_session();
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
            }
            $body = read_json_body();
            $orderId = (int)($body['order_id'] ?? 0);
            if ($orderId <= 0) {
                json_response(['ok' => false, 'error' => 'ID pesanan tidak valid.'], 422);
            }

            if (isset($body['order_status'])) {
                $allowed = ['pending', 'cooking', 'ready', 'completed', 'cancelled'];
                if (!in_array($body['order_status'], $allowed, true)) {
                    json_response(['ok' => false, 'error' => 'Status pesanan tidak valid.'], 422);
                }
                $stmt = $pdo->prepare("UPDATE orders SET order_status = ? WHERE id = ?");
                $stmt->execute([$body['order_status'], $orderId]);
            }

            if (isset($body['payment_status'])) {
                $allowedPay = ['unpaid', 'paid'];
                if (!in_array($body['payment_status'], $allowedPay, true)) {
                    json_response(['ok' => false, 'error' => 'Status pembayaran tidak valid.'], 422);
                }
                $stmt = $pdo->prepare("UPDATE orders SET payment_status = ? WHERE id = ?");
                $stmt->execute([$body['payment_status'], $orderId]);
            }

            json_response(['ok' => true]);
            break;

        case 'update_stock':
            require_admin_session();
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
            }
            $body = read_json_body();
            $menuId = (int)($body['menu_id'] ?? 0);
            $stock = (int)($body['stock'] ?? -1);
            if ($menuId <= 0 || $stock < 0) {
                json_response(['ok' => false, 'error' => 'Data stok tidak valid.'], 422);
            }
            $stmt = $pdo->prepare("UPDATE menu_items SET stock = ? WHERE id = ?");
            $stmt->execute([$stock, $menuId]);
            json_response(['ok' => true]);
            break;

        case 'submit_feedback':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
            }
            $body = read_json_body();
            $customerName = trim((string)($body['customer_name'] ?? 'Anonim'));
            $queueCode = trim((string)($body['queue_code'] ?? ''));
            $rating = max(1, min(5, (int)($body['rating'] ?? 5)));
            $comment = trim((string)($body['comment'] ?? ''));

            $stmt = $pdo->prepare("INSERT INTO feedbacks (queue_code, customer_name, rating, comment) VALUES (?, ?, ?, ?)");
            $stmt->execute([
                $queueCode !== '' ? mb_substr($queueCode, 0, 16) : null,
                mb_substr($customerName, 0, 100),
                $rating,
                $comment !== '' ? mb_substr($comment, 0, 255) : null,
            ]);
            json_response(['ok' => true]);
            break;

        case 'queue_board':
            $cooking = $pdo->query("SELECT queue_code, customer_name FROM orders WHERE order_status IN ('pending', 'cooking') ORDER BY id ASC LIMIT 12")->fetchAll();
            $ready = $pdo->query("SELECT queue_code, customer_name FROM orders WHERE order_status = 'ready' ORDER BY updated_at DESC LIMIT 8")->fetchAll();
            json_response(['ok' => true, 'cooking' => $cooking, 'ready' => $ready]);
            break;

        default:
            json_response(['ok' => false, 'error' => 'Endpoint tidak ditemukan.'], 404);
    }
} catch (Throwable $e) {
    json_response(['ok' => false, 'error' => 'Server error: ' . $e->getMessage()], 500);
}
