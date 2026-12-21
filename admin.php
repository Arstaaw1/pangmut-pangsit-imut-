<?php
declare(strict_types=1);
require_once __DIR__ . '/config/auth.php';

if (isset($_GET['logout'])) {
    $_SESSION = [];
    session_destroy();
    header('Location: admin.php');
    exit;
}

$loginError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_submit'])) {
    $user = trim((string)($_POST['username'] ?? ''));
    $pass = (string)($_POST['password'] ?? '');
    if ($user === ADMIN_USERNAME && $pass === ADMIN_PASSWORD) {
        $_SESSION['pangmut_admin'] = true;
        header('Location: admin.php');
        exit;
    }
    $loginError = 'Username atau password salah.';
}

$isLoggedIn = is_admin_logged_in();

$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
if (str_starts_with($host, 'localhost') || str_starts_with($host, '127.0.0.1')) {
    $lanIp = gethostbyname(gethostname());
    if ($lanIp && $lanIp !== gethostname() && filter_var($lanIp, FILTER_VALIDATE_IP)) {
        $port = $_SERVER['SERVER_PORT'] ?? '80';
        $host = ($port !== '80' && $port !== '443') ? "{$lanIp}:{$port}" : $lanIp;
    }
}
$defaultOrderUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http')
    . '://' . $host
    . rtrim(dirname($_SERVER['PHP_SELF']), '/\\') . '/index.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard Kasir & Analitik — PANGMUT</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg: #f8f6f3;
      --card: #ffffff;
      --text: #1c1917;
      --muted: #6b7280;
      --primary: #e85d04;
      --border: #e7e5e4;
      --green: #15803d;
      --green-bg: #dcfce7;
      --amber: #b45309;
      --amber-bg: #fef3c7;
      --blue: #1d4ed8;
      --blue-bg: #dbeafe;
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
      background: var(--bg);
      color: var(--text);
    }
    .topbar {
      background: #1c1917;
      color: #fff;
      padding: 16px 24px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 12px;
    }
    .topbar h1 { margin: 0; font-size: 20px; font-weight: 800; }
    .topbar-links { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
    .sound-btn {
      border: none;
      border-radius: 10px;
      padding: 8px 12px;
      font-family: inherit;
      font-size: 12px;
      font-weight: 700;
      cursor: pointer;
      background: #ffb703;
      color: #1c1917;
    }
    .toast-notif {
      position: fixed;
      top: 20px;
      right: 20px;
      background: #15803d;
      color: #fff;
      padding: 14px 18px;
      border-radius: 14px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.25);
      font-size: 14px;
      font-weight: 700;
      z-index: 999;
      display: none;
    }
    .topbar-links a {
      color: #fff;
      text-decoration: none;
      font-size: 13px;
      font-weight: 600;
      background: rgba(255,255,255,0.12);
      padding: 8px 12px;
      border-radius: 10px;
    }
    .wrap {
      max-width: 1200px;
      margin: 0 auto;
      padding: 20px;
    }
    .kpi-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
      gap: 14px;
      margin-bottom: 20px;
    }
    .card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 16px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.03);
    }
    .kpi-label { font-size: 12px; font-weight: 700; color: var(--muted); }
    .kpi-value { font-size: 26px; font-weight: 800; margin-top: 6px; color: var(--text); }
    .main-grid {
      display: grid;
      grid-template-columns: 2fr 1fr;
      gap: 16px;
      align-items: start;
    }
    @media (max-width: 900px) {
      .main-grid { grid-template-columns: 1fr; }
    }
    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 13px;
    }
    th, td {
      text-align: left;
      padding: 10px 8px;
      border-bottom: 1px solid var(--border);
      vertical-align: top;
    }
    th { font-size: 12px; color: var(--muted); font-weight: 700; }
    .badge {
      display: inline-block;
      padding: 3px 9px;
      border-radius: 999px;
      font-size: 11px;
      font-weight: 700;
    }
    .b-paid { background: var(--green-bg); color: var(--green); }
    .b-unpaid { background: #fee2e2; color: #b91c1c; }
    .b-pending { background: #f3f4f6; color: #374151; }
    .b-cooking { background: var(--amber-bg); color: var(--amber); }
    .b-ready { background: var(--green-bg); color: var(--green); }
    .b-completed { background: var(--blue-bg); color: var(--blue); }
    .btn {
      border: none;
      border-radius: 8px;
      padding: 6px 10px;
      font-family: inherit;
      font-size: 11px;
      font-weight: 700;
      cursor: pointer;
      margin: 2px 2px 2px 0;
    }
    .btn-primary { background: var(--primary); color: #fff; }
    .btn-green { background: var(--green); color: #fff; }
    .btn-amber { background: #d97706; color: #fff; }
    .btn-blue { background: var(--blue); color: #fff; }
    .btn-gray { background: #e5e7eb; color: #1f2937; }
    .bar-track {
      height: 10px;
      background: #f3f4f6;
      border-radius: 999px;
      overflow: hidden;
      margin-top: 6px;
    }
    .bar-fill {
      height: 100%;
      background: var(--primary);
      border-radius: 999px;
    }
    input[type="text"], input[type="number"] {
      padding: 7px 10px;
      border: 1px solid var(--border);
      border-radius: 8px;
      font-family: inherit;
      font-size: 13px;
    }
  </style>
</head>
<body>

  <header class="topbar">
    <div style="display:flex; align-items:center; gap:12px;">
      <div style="width:46px; height:46px; border-radius:50%; overflow:hidden; border:2px solid #ffb703; background:#f48c06; flex-shrink:0;">
        <img src="assets/logo-pangmut.jpg" alt="Logo PANGMUT" style="width:100%; height:100%; object-fit:cover; transform:scale(1.34);" />
      </div>
      <div>
        <h1>PANGMUT — Dashboard Kasir, Dapur & Analitik</h1>
        <div style="font-size:12px; opacity:0.75;">Live monitoring pesanan QR Ordering & performa penjualan</div>
      </div>
    </div>
    <div class="topbar-links">
      <?php if ($isLoggedIn): ?>
        <button class="sound-btn" id="soundToggleBtn" onclick="enableSound()">🔔 Aktifkan Suara Notifikasi</button>
        <a href="index.php">Halaman Order Pembeli</a>
        <a href="display.php">Layar Monitor Antrean</a>
        <a href="admin.php?logout=1" style="background:#b91c1c;">🚪 Keluar</a>
      <?php else: ?>
        <a href="index.php">← Kembali ke Halaman Order</a>
      <?php endif; ?>
    </div>
  </header>
  <div id="toastNotif" class="toast-notif"></div>

  <?php if (!$isLoggedIn): ?>
    <div class="wrap" style="max-width:420px; margin-top:40px;">
      <div class="card" style="padding:24px;">
        <h2 style="margin:0 0 6px; font-size:20px;">🔒 Login Owner / Kasir</h2>
        <p style="margin:0 0 16px; font-size:13px; color:var(--muted);">
          Halaman ini dibatasi hak aksesnya khusus untuk pemilik usaha & kasir PANGMUT.
        </p>
        <?php if ($loginError): ?>
          <div style="background:#fee2e2; color:#b91c1c; padding:10px 12px; border-radius:10px; font-size:13px; font-weight:700; margin-bottom:12px;">
            <?= htmlspecialchars($loginError) ?>
          </div>
        <?php endif; ?>
        <form method="post" action="admin.php">
          <div style="margin-bottom:12px;">
            <label style="display:block; font-size:12px; font-weight:700; color:var(--muted); margin-bottom:4px;">Username</label>
            <input type="text" name="username" required placeholder="owner" style="width:100%;" />
          </div>
          <div style="margin-bottom:16px;">
            <label style="display:block; font-size:12px; font-weight:700; color:var(--muted); margin-bottom:4px;">Password</label>
            <input type="password" name="password" required placeholder="••••••••" style="width:100%; padding:8px 10px; border:1px solid var(--border); border-radius:8px; font-family:inherit;" />
          </div>
          <button type="submit" name="login_submit" value="1" class="btn btn-primary" style="width:100%; padding:11px; font-size:14px;">
            Masuk ke Dashboard Kasir
          </button>
        </form>
      </div>
    </div>
  <?php else: ?>

  <div class="wrap">
    <!-- KPI -->
    <div class="kpi-grid">
      <div class="card">
        <div class="kpi-label">Total Omzet (Gross)</div>
        <div class="kpi-value" id="kpiGross" style="color:var(--primary);">Rp 0</div>
      </div>
      <div class="card">
        <div class="kpi-label">Sudah Terbayar (Lunas)</div>
        <div class="kpi-value" id="kpiPaid" style="color:var(--green);">Rp 0</div>
      </div>
      <div class="card">
        <div class="kpi-label">Antrean Aktif Saat Ini</div>
        <div class="kpi-value" id="kpiActive">0</div>
      </div>
      <div class="card">
        <div class="kpi-label">Total Transaksi (QRIS / Tunai)</div>
        <div class="kpi-value" id="kpiMethod">0 / 0</div>
      </div>
    </div>

    <div class="main-grid">
      <!-- Daftar Antrean -->
      <div class="card" style="overflow-x:auto;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
          <strong style="font-size:16px;">📋 Antrean Pesanan Real-Time</strong>
          <span style="font-size:12px; color:var(--muted);">Auto-refresh tiap 4 detik</span>
        </div>
        <table>
          <thead>
            <tr>
              <th>Antrean</th>
              <th>Pemesan & Item</th>
              <th>Pembayaran</th>
              <th>Status</th>
              <th>Aksi Cepat</th>
            </tr>
          </thead>
          <tbody id="ordersBody">
            <tr><td colspan="5">Memuat data...</td></tr>
          </tbody>
        </table>
      </div>

      <!-- Panel Kanan: Analitik, Stok, QR Expo, Feedback -->
      <div style="display:flex; flex-direction:column; gap:16px;">
        <!-- Analitik Varian -->
        <div class="card">
          <strong style="font-size:15px;">📊 Performa Varian Menu</strong>
          <div id="variantStatsBox" style="margin-top:12px;"></div>
        </div>

        <!-- Manajemen Stok -->
        <div class="card">
          <strong style="font-size:15px;">📦 Update Stok Harian</strong>
          <div id="stockBox" style="margin-top:10px; display:flex; flex-direction:column; gap:8px;"></div>
        </div>

        <!-- QR Code Expo -->
        <div class="card" style="text-align:center;">
          <strong style="font-size:15px;">📱 QR Code Order Booth Expo</strong>
          <p style="font-size:12px; color:var(--muted); margin:6px 0 10px;">
            Otomatis terisi alamat IP laptop ini. Tinggal scan pakai HP yang satu Wi-Fi/Hotspot!
          </p>
          <input type="text" id="expoUrlInput" value="<?= htmlspecialchars($defaultOrderUrl) ?>" style="width:100%; margin-bottom:10px;" oninput="updateExpoQr()" />
          <img id="expoQrImg" alt="QR Order PANGMUT" style="width:160px; height:160px; border:1px solid var(--border); border-radius:12px; padding:6px;" />
        </div>

        <!-- Feedback Pengunjung -->
        <div class="card">
          <strong style="font-size:15px;">⭐ Ulasan Pengunjung Terbaru</strong>
          <div id="feedbackBox" style="margin-top:10px; font-size:12px;"></div>
        </div>
      </div>
    </div>
  </div>

  <script>
    const formatRp = (num) => 'Rp ' + Number(num || 0).toLocaleString('id-ID');
    let lastKnownMaxId = null;
    let soundEnabled = false;
    let audioCtx = null;

    function enableSound() {
      if (!audioCtx) {
        audioCtx = new (window.AudioContext || window.webkitAudioContext)();
      }
      if (audioCtx.state === 'suspended') {
        audioCtx.resume();
      }
      soundEnabled = true;
      const btn = document.getElementById('soundToggleBtn');
      btn.textContent = '🔊 Suara Notifikasi Aktif';
      btn.style.background = '#22c55e';
      btn.style.color = '#fff';
      playChime();
    }

    function playChime() {
      if (!soundEnabled || !audioCtx) return;
      try {
        const now = audioCtx.currentTime;
        [587.33, 880].forEach((freq, i) => {
          const osc = audioCtx.createOscillator();
          const gain = audioCtx.createGain();
          osc.type = 'sine';
          osc.frequency.setValueAtTime(freq, now + i * 0.14);
          gain.gain.setValueAtTime(0.25, now + i * 0.14);
          gain.gain.exponentialRampToValueAtTime(0.001, now + i * 0.14 + 0.35);
          osc.connect(gain);
          gain.connect(audioCtx.destination);
          osc.start(now + i * 0.14);
          osc.stop(now + i * 0.14 + 0.36);
        });
      } catch (e) {}
    }

    function showToast(msg) {
      const el = document.getElementById('toastNotif');
      el.textContent = msg;
      el.style.display = 'block';
      setTimeout(() => { el.style.display = 'none'; }, 5000);
    }

    function updateExpoQr() {
      const url = document.getElementById('expoUrlInput').value.trim();
      document.getElementById('expoQrImg').src = `https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=${encodeURIComponent(url)}`;
    }

    async function loadDashboard() {
      const res = await fetch('api.php?action=dashboard');
      const data = await res.json();
      if (!data.ok) return;

      const maxId = data.orders.reduce((m, o) => Math.max(m, Number(o.id)), 0);
      if (lastKnownMaxId !== null && maxId > lastKnownMaxId) {
        const newest = data.orders.find(o => Number(o.id) === maxId);
        showToast(`🔔 Pesanan Baru Masuk: ${newest ? newest.queue_code + ' (' + newest.customer_name + ')' : 'Cek Antrean!'}`);
        playChime();
      }
      lastKnownMaxId = maxId;

      const s = data.stats;
      document.getElementById('kpiGross').textContent = formatRp(s.gross_revenue);
      document.getElementById('kpiPaid').textContent = formatRp(s.paid_revenue);
      document.getElementById('kpiActive').textContent = s.active_queues || 0;
      document.getElementById('kpiMethod').textContent = `${s.qris_count || 0} / ${s.cash_count || 0}`;

      const statusBadge = {
        pending: '<span class="badge b-pending">Menunggu</span>',
        cooking: '<span class="badge b-cooking">Dimasak</span>',
        ready: '<span class="badge b-ready">Siap Diambil</span>',
        completed: '<span class="badge b-completed">Selesai</span>',
        cancelled: '<span class="badge b-unpaid">Batal</span>',
      };

      const tbody = document.getElementById('ordersBody');
      if (data.orders.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" style="color:var(--muted);">Belum ada pesanan masuk.</td></tr>';
      } else {
        tbody.innerHTML = data.orders.map(o => {
          const itemsHtml = o.items.map(it => `<div>${it.qty}x <strong>${it.item_name}</strong> (${it.spice_level})</div>`).join('');
          const payBadge = o.payment_status === 'paid'
            ? '<span class="badge b-paid">LUNAS</span>'
            : '<span class="badge b-unpaid">BELUM BAYAR</span>';

          return `
            <tr>
              <td>
                <strong style="font-size:15px; color:var(--primary);">${o.queue_code}</strong><br/>
                <span style="font-size:11px; color:var(--muted);">${o.created_at.slice(11,16)}</span>
              </td>
              <td>
                <strong>${o.customer_name}</strong>
                ${o.customer_phone ? `<span style="font-size:11px; color:var(--muted);">(${o.customer_phone})</span>` : ''}
                <div style="margin-top:4px;">${itemsHtml}</div>
                ${o.notes ? `<div style="font-size:11px; color:#b45309; margin-top:2px;">Catatan: ${o.notes}</div>` : ''}
              </td>
              <td>
                <strong>${formatRp(o.total_amount)}</strong><br/>
                <span style="font-size:11px; font-weight:700;">${o.payment_method.toUpperCase()}</span><br/>
                ${payBadge}
              </td>
              <td>${statusBadge[o.order_status] || ''}</td>
              <td>
                ${o.payment_status === 'unpaid' ? `<button class="btn btn-green" onclick="updateOrder(${o.id}, null, 'paid')">✓ Lunas</button>` : ''}
                ${o.order_status === 'pending' ? `<button class="btn btn-amber" onclick="updateOrder(${o.id}, 'cooking', null)">🔥 Masak</button>` : ''}
                ${o.order_status === 'cooking' ? `<button class="btn btn-green" onclick="updateOrder(${o.id}, 'ready', null)">✅ Siap</button>` : ''}
                ${o.order_status === 'ready' ? `<button class="btn btn-blue" onclick="updateOrder(${o.id}, 'completed', null)">Selesai</button>` : ''}
                ${['pending','cooking'].includes(o.order_status) ? `<button class="btn btn-gray" onclick="updateOrder(${o.id}, 'cancelled', null)">Batal</button>` : ''}
              </td>
            </tr>
          `;
        }).join('');
      }

      // Variant stats
      const maxQty = Math.max(1, ...data.variant_stats.map(v => Number(v.total_qty)));
      document.getElementById('variantStatsBox').innerHTML = data.variant_stats.length === 0
        ? '<span style="font-size:12px; color:var(--muted);">Belum ada data penjualan.</span>'
        : data.variant_stats.map(v => `
            <div style="margin-bottom:10px;">
              <div style="display:flex; justify-content:space-between; font-size:13px;">
                <strong>${v.item_name}</strong>
                <span>${v.total_qty} porsi (${formatRp(v.total_sales)})</span>
              </div>
              <div class="bar-track">
                <div class="bar-fill" style="width:${Math.round((v.total_qty / maxQty) * 100)}%"></div>
              </div>
            </div>
          `).join('');

      // Stock controls
      document.getElementById('stockBox').innerHTML = data.menu.map(m => `
        <div style="display:flex; justify-content:space-between; align-items:center; gap:8px;">
          <span style="font-size:13px; font-weight:600;">${m.name}</span>
          <div style="display:flex; gap:6px; align-items:center;">
            <input type="number" id="stk-${m.id}" value="${m.stock}" min="0" style="width:72px;" />
            <button class="btn btn-primary" onclick="saveStock(${m.id})">Simpan</button>
          </div>
        </div>
      `).join('');

      // Feedbacks
      document.getElementById('feedbackBox').innerHTML = data.feedbacks.length === 0
        ? '<span style="color:var(--muted);">Belum ada ulasan pengunjung.</span>'
        : data.feedbacks.map(f => `
            <div style="padding:6px 0; border-bottom:1px solid var(--border);">
              <strong>${f.customer_name}</strong> (${'⭐'.repeat(f.rating)})
              <div style="color:var(--muted);">${f.comment || '-'}</div>
            </div>
          `).join('');
    }

    async function updateOrder(orderId, orderStatus, paymentStatus) {
      const payload = { order_id: orderId };
      if (orderStatus) payload.order_status = orderStatus;
      if (paymentStatus) payload.payment_status = paymentStatus;
      await fetch('api.php?action=update_status', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });
      loadDashboard();
    }

    async function saveStock(menuId) {
      const stock = Number(document.getElementById(`stk-${menuId}`).value);
      await fetch('api.php?action=update_stock', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ menu_id: menuId, stock })
      });
      loadDashboard();
    }

    updateExpoQr();
    loadDashboard();
    setInterval(loadDashboard, 2000);

    if ('BroadcastChannel' in window) {
      const ch = new BroadcastChannel('pangmut_orders');
      ch.onmessage = () => loadDashboard();
    }
  </script>
  <?php endif; ?>
</body>
</html>
