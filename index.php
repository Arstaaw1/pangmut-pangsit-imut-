<?php
declare(strict_types=1);

$realQrisPath = null;
foreach (['assets/qris-pangmut.jpg', 'assets/qris-pangmut.jpeg', 'assets/qris-pangmut.png'] as $candidate) {
    if (file_exists(__DIR__ . '/' . $candidate)) {
        $realQrisPath = $candidate;
        break;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>PANGMUT — Web Pemesanan & Antrean Digital</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg: #fffaf5;
      --card: #ffffff;
      --text: #1f1712;
      --muted: #6f6259;
      --primary: #e85d04;
      --primary-dark: #c84b00;
      --accent: #ffb703;
      --soft: #fff0e5;
      --border: #f0dfd1;
      --success: #15803d;
      --success-bg: #dcfce7;
      --warn: #b45309;
      --warn-bg: #fef3c7;
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
      background: var(--bg);
      color: var(--text);
      padding-bottom: 48px;
    }
    .navbar {
      background: linear-gradient(135deg, #e85d04 0%, #f48c06 100%);
      color: #fff;
      padding: 18px 24px;
      box-shadow: 0 8px 24px rgba(232, 93, 4, 0.2);
    }
    .navbar-inner {
      max-width: 1080px;
      margin: 0 auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 16px;
    }
    .brand-box {
      display: flex;
      align-items: center;
      gap: 14px;
    }
    .logo-wrap {
      width: 62px;
      height: 62px;
      border-radius: 50%;
      overflow: hidden;
      border: 3px solid rgba(255,255,255,0.9);
      background: #f48c06;
      flex-shrink: 0;
      box-shadow: 0 4px 12px rgba(0,0,0,0.18);
    }
    .logo-wrap img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transform: scale(1.34);
    }
    .brand-box h1 {
      margin: 0 0 2px;
      font-size: 24px;
      font-weight: 800;
      letter-spacing: -0.4px;
    }
    .subtitle {
      margin: 0;
      font-size: 13px;
      opacity: 0.95;
    }
    .nav-links {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
    }
    .nav-links a {
      color: #fff;
      text-decoration: none;
      font-size: 13px;
      font-weight: 700;
      background: rgba(0,0,0,0.18);
      padding: 9px 14px;
      border-radius: 10px;
      transition: background 0.15s;
    }
    .nav-links a:hover, .nav-links a.active {
      background: rgba(0,0,0,0.34);
    }
    .container {
      max-width: 1080px;
      margin: 0 auto;
      padding: 20px 24px;
    }
    .web-grid {
      display: grid;
      grid-template-columns: 1.35fr 1fr;
      gap: 20px;
      align-items: start;
    }
    @media (max-width: 860px) {
      .web-grid { grid-template-columns: 1fr; }
      .container { padding: 14px 16px; }
    }
    .card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 18px;
      padding: 18px;
      margin-bottom: 16px;
      box-shadow: 0 4px 14px rgba(31, 23, 18, 0.04);
    }
    .section-title {
      font-size: 16px;
      font-weight: 800;
      margin: 0 0 12px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .ai-box {
      background: linear-gradient(135deg, #fff5eb 0%, #fffbeb 100%);
      border: 1px solid #fbd38d;
    }
    .pill-group {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin-bottom: 10px;
    }
    .pill {
      border: 1px solid var(--border);
      background: #fff;
      color: var(--text);
      padding: 8px 13px;
      border-radius: 999px;
      font-size: 12px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.15s;
    }
    .pill.active {
      background: var(--primary);
      color: #fff;
      border-color: var(--primary);
    }
    .ai-result {
      background: #fff;
      border-radius: 12px;
      padding: 12px;
      border: 1px dashed #f48c06;
      font-size: 13px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 10px;
    }
    .menu-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 14px;
    }
    .menu-card {
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 10px;
      margin-bottom: 0;
    }
    .menu-head {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      gap: 10px;
    }
    .menu-name {
      font-size: 18px;
      font-weight: 800;
      margin: 0;
    }
    .menu-badge {
      display: inline-block;
      background: var(--soft);
      color: var(--primary-dark);
      font-size: 11px;
      font-weight: 700;
      padding: 3px 9px;
      border-radius: 999px;
      margin-top: 4px;
    }
    .menu-price {
      font-size: 18px;
      font-weight: 800;
      color: var(--primary);
      white-space: nowrap;
    }
    .menu-desc {
      margin: 0;
      font-size: 13px;
      color: var(--muted);
      line-height: 1.5;
    }
    .menu-controls {
      display: flex;
      flex-direction: column;
      gap: 8px;
      margin-top: 4px;
    }
    select, input {
      font-family: inherit;
      font-size: 13px;
      padding: 10px 12px;
      border: 1px solid var(--border);
      border-radius: 12px;
      background: #fff;
      color: var(--text);
      width: 100%;
    }
    .btn {
      border: none;
      border-radius: 12px;
      padding: 10px 16px;
      font-family: inherit;
      font-size: 13px;
      font-weight: 700;
      cursor: pointer;
      transition: transform 0.1s, opacity 0.15s;
    }
    .btn:active { transform: scale(0.98); }
    .btn-primary {
      background: var(--primary);
      color: #fff;
    }
    .btn-primary:hover { background: var(--primary-dark); }
    .btn-outline {
      background: #fff;
      color: var(--primary);
      border: 1px solid var(--primary);
    }
    .btn-success {
      background: var(--success);
      color: #fff;
    }
    .btn:disabled {
      opacity: 0.5;
      cursor: not-allowed;
    }
    .stock-tag {
      font-size: 11px;
      font-weight: 700;
      color: var(--muted);
    }
    .cart-list-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 10px 0;
      border-bottom: 1px solid var(--border);
      font-size: 13px;
    }
    .qty-ctrl {
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .qty-btn {
      width: 28px;
      height: 28px;
      border-radius: 8px;
      border: 1px solid var(--border);
      background: var(--soft);
      font-weight: 800;
      cursor: pointer;
    }
    .ticket-box {
      text-align: center;
      border: 2px solid var(--primary);
      background: #fff;
      max-width: 560px;
      margin: 0 auto;
    }
    .queue-number {
      font-size: 42px;
      font-weight: 800;
      color: var(--primary);
      letter-spacing: 2px;
      margin: 6px 0;
    }
    .status-pill {
      display: inline-block;
      padding: 6px 14px;
      border-radius: 999px;
      font-size: 12px;
      font-weight: 800;
    }
    .status-pending { background: #f3f4f6; color: #374151; }
    .status-cooking { background: var(--warn-bg); color: var(--warn); }
    .status-ready { background: var(--success-bg); color: var(--success); }
    .status-completed { background: #dbeafe; color: #1d4ed8; }
    .qris-card {
      background: #fafafa;
      border: 1px solid var(--border);
      border-radius: 14px;
      padding: 14px;
      margin: 12px 0;
    }
    .qris-img-box {
      width: 170px;
      height: 170px;
      margin: 10px auto;
      background: #fff;
      border: 1px solid #ddd;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
    }
    .hidden { display: none !important; }
    .form-group { margin-bottom: 10px; }
    .form-label {
      display: block;
      font-size: 12px;
      font-weight: 700;
      margin-bottom: 4px;
      color: var(--muted);
    }
    .alert-error {
      background: #fee2e2;
      color: #b91c1c;
      padding: 10px 12px;
      border-radius: 12px;
      font-size: 13px;
      font-weight: 600;
      margin-top: 10px;
    }
  </style>
</head>
<body>

  <header class="navbar">
    <div class="navbar-inner">
      <div class="brand-box">
        <div class="logo-wrap">
          <img src="assets/logo-pangmut.jpg" alt="Logo PANGMUT" />
        </div>
        <div>
          <h1>PANGMUT (Pangsit Imut)</h1>
          <p class="subtitle">Imut Bentuknya, Nagih Rasanya! • Pesan via Web, Bayar QRIS Pas, Tanpa Antre</p>
        </div>
      </div>
      <nav class="nav-links">
        <a href="index.php" class="active">🛒 Order Menu</a>
        <a href="display.php">📺 Layar Antrean</a>
      </nav>
    </div>
  </header>

  <main class="container">

    <!-- Lacak Antrean Cepat -->
    <section class="card" style="padding:12px 16px;">
      <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
        <span style="font-size:13px; font-weight:700; color:var(--muted);">🔍 Lacak Pesanan:</span>
        <input type="text" id="trackCodeInput" placeholder="Masukkan kode antrean (misal: PM-001)" style="flex:1; min-width:200px;" />
        <button class="btn btn-outline" onclick="trackOrder()">Cek Status</button>
      </div>
    </section>

    <!-- Main Web 2-Column Layout -->
    <div class="web-grid" id="orderWorkspace">
      <!-- Kolom Kiri: Taste Assistant & Menu -->
      <div>
        <section class="card ai-box" id="assistantSection">
          <div class="section-title">
            <span>✨ Pangmut Taste Assistant</span>
            <span style="font-size:11px; color:var(--primary-dark); font-weight:700;">Rekomendasi Pintar</span>
          </div>
          <div class="pill-group" id="prefTexture">
            <button class="pill active" onclick="setPref('texture','rebus',this)">🥟 Suka Rebus Lembut (Tanpa Kuah)</button>
            <button class="pill" onclick="setPref('texture','goreng',this)">🔥 Suka Goreng Renyah Crispy</button>
          </div>
          <div class="pill-group" id="prefSpice">
            <button class="pill active" onclick="setPref('spice','Chili Oil Terpisah (Pakai)',this)">🌶️ Pakai Chili Oil (Kemasan Terpisah)</button>
            <button class="pill" onclick="setPref('spice','Tanpa Chili Oil',this)">😊 Tanpa Chili Oil</button>
          </div>
          <div class="ai-result">
            <div>
              <strong id="aiRecTitle">Rekomendasi: Pangmut Rebus — Chili Oil Terpisah (Pakai)</strong><br/>
              <span id="aiRecDesc" style="color:var(--muted); font-size:12px;">Pangsit rebus lembut tanpa kuah dengan chili oil di wadah terpisah agar bebas atur pedasnya.</span>
            </div>
            <button class="btn btn-primary" onclick="addRecommended()" style="white-space:nowrap;">+ Pilih</button>
          </div>
        </section>

        <section id="menuSection">
          <div class="section-title">
            <span>🥟 Pilihan Menu PANGMUT</span>
            <span style="font-size:12px; color:var(--muted); font-weight:600;">Semua Rp 10.000 • Chili Oil Terpisah</span>
          </div>
          <div id="menuList" class="menu-grid">Memuat menu...</div>
        </section>
      </div>

      <!-- Kolom Kanan: Keranjang & Checkout (Sticky di Desktop) -->
      <div>
        <section class="card" id="checkoutSection" style="position:sticky; top:16px;">
          <div class="section-title">
            <span>🛒 Keranjang & Pembayaran</span>
            <span id="cartCountText" style="font-size:12px; color:var(--primary); font-weight:700;">0 porsi</span>
          </div>
          <div id="cartItemsContainer">
            <p style="font-size:13px; color:var(--muted);">Belum ada menu dipilih. Klik <strong>+ Tambah</strong> di sebelah kiri.</p>
          </div>
          <div style="display:flex; justify-content:space-between; font-weight:800; font-size:17px; margin:14px 0; padding-top:10px; border-top:1px solid var(--border);">
            <span>Total Bayar</span>
            <span id="checkoutTotal" style="color:var(--primary);">Rp 0</span>
          </div>

          <div class="form-group">
            <label class="form-label">Nama Pemesan *</label>
            <input type="text" id="custName" placeholder="Contoh: Rina / Meja 3" />
          </div>
          <div class="form-group">
            <label class="form-label">No. WhatsApp (Opsional)</label>
            <input type="text" id="custPhone" placeholder="08xxxxxxxxxx" />
          </div>
          <div class="form-group">
            <label class="form-label">Metode Pembayaran (Anti Ribet Kembalian)</label>
            <select id="payMethod">
              <option value="qris">QRIS Digital (Bayar Nominal Pas)</option>
              <option value="cash">Tunai di Kasir Booth</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Catatan Tambahan</label>
            <input type="text" id="orderNotes" placeholder="Misal: ekstra sendok / bungkus terpisah" />
          </div>

          <div id="checkoutError" class="alert-error hidden"></div>

          <button class="btn btn-primary" id="submitOrderBtn" style="width:100%; padding:13px; font-size:14px;" onclick="submitOrder()">
            Pesan Sekarang & Dapat Nomor Antrean
          </button>
        </section>
      </div>
    </div>

    <!-- Tiket Antrean Digital -->
    <section class="card ticket-box hidden" id="ticketSection">
      <span style="font-size:12px; font-weight:700; color:var(--muted);">NOMOR ANTREAN DIGITAL ANDA</span>
      <div class="queue-number" id="ticketCode">PM-001</div>
      <div id="ticketStatusBadge" class="status-pill status-pending">Menunggu Diproses</div>
      <p id="ticketQueueInfo" style="font-size:13px; color:var(--muted); margin:10px 0 0;"></p>

      <div id="qrisPaymentBox" class="qris-card hidden">
        <strong style="font-size:14px;">Pembayaran QRIS — Nominal Pas</strong>
        <div style="font-size:22px; font-weight:800; color:var(--primary); margin:4px 0;" id="qrisAmount">Rp 10.000</div>
        <div class="qris-img-box">
          <img id="qrisImg" alt="QRIS PANGMUT" style="width:100%; height:100%; object-fit:contain;" />
        </div>
        <p id="qrisHintText" style="font-size:12px; color:var(--muted); margin:6px 0 10px;"></p>
        <button class="btn btn-success" id="demoPayBtn" onclick="confirmQrisDemo()">
          ✓ Konfirmasi Sudah Bayar QRIS
        </button>
        <div id="paidBadge" class="hidden" style="color:var(--success); font-weight:800; font-size:13px; margin-top:6px;">
          ✓ Pembayaran QRIS Terkonfirmasi Lunas
        </div>
      </div>

      <div id="ticketItemsList" style="text-align:left; font-size:13px; margin-top:12px; padding-top:10px; border-top:1px dashed var(--border);"></div>

      <div style="margin-top:16px; padding-top:12px; border-top:1px solid var(--border); text-align:left;">
        <strong style="font-size:13px;">Beri Rating Pengalaman Order Digital:</strong>
        <div style="display:flex; gap:8px; margin-top:8px;">
          <select id="fbRating" style="width:120px;">
            <option value="5">⭐⭐⭐⭐⭐ (5)</option>
            <option value="4">⭐⭐⭐⭐ (4)</option>
            <option value="3">⭐⭐⭐ (3)</option>
          </select>
          <input type="text" id="fbComment" placeholder="Komentar singkat..." />
          <button class="btn btn-outline" onclick="sendFeedback()">Kirim</button>
        </div>
        <div id="fbDone" class="hidden" style="font-size:12px; color:var(--success); font-weight:700; margin-top:6px;">Terima kasih atas masukannya!</div>
      </div>

      <button class="btn btn-outline" style="width:100%; margin-top:14px;" onclick="resetForNewOrder()">+ Buat Pesanan Baru</button>
    </section>

  </main>

  <footer style="text-align:center; padding:16px; font-size:12px; color:var(--muted);">
    PANGMUT (Pangsit Imut) • <a href="admin.php" style="color:var(--muted); text-decoration:underline;">🔒 Login Owner / Kasir</a>
  </footer>

  <script>
    const REAL_QRIS_PATH = <?= json_encode($realQrisPath) ?>;
    let menuItems = [];
    let cart = [];
    let pref = { texture: 'rebus', spice: 'Chili Oil Terpisah (Pakai)' };
    let activeQueueCode = null;
    let statusTimer = null;

    const formatRp = (num) => 'Rp ' + Number(num || 0).toLocaleString('id-ID');

    async function loadMenu() {
      const res = await fetch('api.php?action=menu');
      const data = await res.json();
      if (!data.ok) return;
      menuItems = data.items;
      renderMenu();
    }

    function renderMenu() {
      const container = document.getElementById('menuList');
      container.innerHTML = menuItems.map(item => `
        <div class="card menu-card">
          <div>
            <div class="menu-head">
              <div>
                <h3 class="menu-name">${item.name}</h3>
                <span class="menu-badge">${item.badge || 'Menu Favorit'}</span>
              </div>
              <div style="text-align:right;">
                <div class="menu-price">${formatRp(item.price)}</div>
                <div class="stock-tag">Stok: ${item.stock} porsi</div>
              </div>
            </div>
            <p class="menu-desc" style="margin-top:8px;">${item.description}</p>
          </div>
          <div class="menu-controls">
            <select id="spice-${item.id}">
              <option value="Chili Oil Terpisah (Pakai)" selected>Pakai Chili Oil (Kemasan Terpisah)</option>
              <option value="Tanpa Chili Oil">Tanpa Chili Oil</option>
            </select>
            <button class="btn btn-primary" ${item.stock <= 0 ? 'disabled' : ''} onclick="addToCart(${item.id})">
              ${item.stock <= 0 ? 'Stok Habis' : '+ Tambah ke Keranjang'}
            </button>
          </div>
        </div>
      `).join('');
    }

    function setPref(key, val, el) {
      pref[key] = val;
      el.parentElement.querySelectorAll('.pill').forEach(p => p.classList.remove('active'));
      el.classList.add('active');
      const isRebus = pref.texture === 'rebus';
      const menuName = isRebus ? 'Pangmut Rebus' : 'Pangmut Goreng';
      const desc = isRebus
        ? 'Pangsit rebus lembut tanpa kuah dengan chili oil di kemasan terpisah agar bebas atur pedasnya.'
        : 'Pangsit goreng renyah crispy dengan chili oil di kemasan terpisah agar bebas atur pedasnya.';
      document.getElementById('aiRecTitle').textContent = `Rekomendasi: ${menuName} — ${pref.spice}`;
      document.getElementById('aiRecDesc').textContent = desc;
    }

    function addRecommended() {
      const targetCode = pref.texture === 'rebus' ? 'pangmut-rebus' : 'pangmut-goreng';
      const item = menuItems.find(m => m.code === targetCode) || menuItems[0];
      if (!item) return;
      pushCart(item, pref.spice);
    }

    function addToCart(menuId) {
      const item = menuItems.find(m => Number(m.id) === Number(menuId));
      if (!item) return;
      const spice = document.getElementById(`spice-${menuId}`).value;
      pushCart(item, spice);
    }

    function pushCart(item, spice) {
      const existing = cart.find(c => c.menu_item_id === item.id && c.spice_level === spice);
      if (existing) {
        existing.qty += 1;
      } else {
        cart.push({
          menu_item_id: item.id,
          name: item.name,
          price: Number(item.price),
          spice_level: spice,
          qty: 1
        });
      }
      renderCart();
    }

    function updateCartQty(idx, delta) {
      cart[idx].qty += delta;
      if (cart[idx].qty <= 0) {
        cart.splice(idx, 1);
      }
      renderCart();
    }

    function renderCart() {
      const totalQty = cart.reduce((s, c) => s + c.qty, 0);
      const totalRp = cart.reduce((s, c) => s + (c.qty * c.price), 0);

      document.getElementById('cartCountText').textContent = `${totalQty} porsi`;
      document.getElementById('checkoutTotal').textContent = formatRp(totalRp);

      const container = document.getElementById('cartItemsContainer');
      if (cart.length === 0) {
        container.innerHTML = '<p style="font-size:13px; color:var(--muted);">Belum ada menu dipilih. Klik <strong>+ Tambah ke Keranjang</strong> di sebelah kiri.</p>';
        return;
      }
      container.innerHTML = cart.map((c, idx) => `
        <div class="cart-list-item">
          <div>
            <strong>${c.name}</strong><br/>
            <span style="font-size:12px; color:var(--muted);">${c.spice_level} • ${formatRp(c.price)}</span>
          </div>
          <div class="qty-ctrl">
            <button class="qty-btn" onclick="updateCartQty(${idx}, -1)">-</button>
            <strong>${c.qty}</strong>
            <button class="qty-btn" onclick="updateCartQty(${idx}, 1)">+</button>
          </div>
        </div>
      `).join('');
    }

    async function submitOrder() {
      const errBox = document.getElementById('checkoutError');
      errBox.classList.add('hidden');

      const customer_name = document.getElementById('custName').value.trim();
      const customer_phone = document.getElementById('custPhone').value.trim();
      const payment_method = document.getElementById('payMethod').value;
      const notes = document.getElementById('orderNotes').value.trim();

      if (!customer_name) {
        errBox.textContent = 'Nama pemesan wajib diisi.';
        errBox.classList.remove('hidden');
        return;
      }
      if (cart.length === 0) {
        errBox.textContent = 'Pilih minimal 1 menu Pangmut terlebih dahulu.';
        errBox.classList.remove('hidden');
        return;
      }

      const btn = document.getElementById('submitOrderBtn');
      btn.disabled = true;
      btn.textContent = 'Memproses Pesanan...';

      try {
        const res = await fetch('api.php?action=create_order', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            customer_name,
            customer_phone,
            payment_method,
            notes,
            items: cart.map(c => ({
              menu_item_id: c.menu_item_id,
              spice_level: c.spice_level,
              qty: c.qty
            }))
          })
        });
        const data = await res.json();
        if (!data.ok) {
          errBox.textContent = data.error || 'Gagal membuat pesanan.';
          errBox.classList.remove('hidden');
          return;
        }

        cart = [];
        renderCart();
        showTicket(data.order.queue_code);
        loadMenu();
        if ('BroadcastChannel' in window) {
          new BroadcastChannel('pangmut_orders').postMessage({ type: 'new_order', queue_code: data.order.queue_code });
        }
      } catch (e) {
        errBox.textContent = 'Terjadi kesalahan koneksi ke server.';
        errBox.classList.remove('hidden');
      } finally {
        btn.disabled = false;
        btn.textContent = 'Pesan Sekarang & Dapat Nomor Antrean';
      }
    }

    function showTicket(queueCode) {
      activeQueueCode = queueCode;
      document.getElementById('orderWorkspace').classList.add('hidden');
      document.getElementById('ticketSection').classList.remove('hidden');
      document.getElementById('fbDone').classList.add('hidden');

      refreshTicketStatus();
      if (statusTimer) clearInterval(statusTimer);
      statusTimer = setInterval(refreshTicketStatus, 4000);
    }

    async function refreshTicketStatus() {
      if (!activeQueueCode) return;
      const res = await fetch(`api.php?action=order_status&code=${encodeURIComponent(activeQueueCode)}`);
      const data = await res.json();
      if (!data.ok) return;

      const o = data.order;
      document.getElementById('ticketCode').textContent = o.queue_code;

      const statusMap = {
        pending: { text: 'Menunggu Diproses', cls: 'status-pending' },
        cooking: { text: 'Sedang Dimasak 🔥', cls: 'status-cooking' },
        ready: { text: 'Siap Diambil di Booth! ✅', cls: 'status-ready' },
        completed: { text: 'Selesai Diambil', cls: 'status-completed' },
        cancelled: { text: 'Dibatalkan', cls: 'status-pending' },
      };
      const st = statusMap[o.order_status] || statusMap.pending;
      const badge = document.getElementById('ticketStatusBadge');
      badge.textContent = st.text;
      badge.className = 'status-pill ' + st.cls;

      const aheadText = o.order_status === 'ready'
        ? 'Silakan ambil pesanan Anda di kasir booth PANGMUT!'
        : (o.order_status === 'completed'
          ? 'Terima kasih sudah jajan PANGMUT!'
          : `Ada ${o.queues_ahead} antrean di depan Anda.`);
      document.getElementById('ticketQueueInfo').textContent = `${o.customer_name} • ${aheadText}`;

      const qrisBox = document.getElementById('qrisPaymentBox');
      if (o.payment_method === 'qris') {
        qrisBox.classList.remove('hidden');
        document.getElementById('qrisAmount').textContent = formatRp(o.total_amount);

        if (REAL_QRIS_PATH) {
          document.getElementById('qrisImg').src = REAL_QRIS_PATH;
          document.getElementById('qrisHintText').textContent =
            'Scan QRIS resmi PANGMUT di atas dan masukkan nominal pas sesuai total tagihan, lalu klik konfirmasi atau tunjukkan ke kasir.';
        } else {
          const qrPayload = encodeURIComponent(`PANGMUT-QRIS-DEMO|${o.queue_code}|IDR${o.total_amount}`);
          document.getElementById('qrisImg').src = `https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=${qrPayload}`;
          document.getElementById('qrisHintText').textContent =
            'Mode Prototype: QR di atas adalah simulasi demo. (Letakkan gambar QRIS asli merchant di assets/qris-pangmut.jpg untuk pembayaran nyata saat Expo).';
        }

        if (o.payment_status === 'paid') {
          document.getElementById('demoPayBtn').classList.add('hidden');
          document.getElementById('paidBadge').classList.remove('hidden');
        } else {
          document.getElementById('demoPayBtn').classList.remove('hidden');
          document.getElementById('paidBadge').classList.add('hidden');
        }
      } else {
        qrisBox.classList.add('hidden');
      }

      document.getElementById('ticketItemsList').innerHTML =
        `<strong>Detail Pesanan (${o.payment_method.toUpperCase()} - ${o.payment_status === 'paid' ? 'LUNAS' : 'BELUM BAYAR'}):</strong>` +
        o.items.map(it => `<div style="display:flex; justify-content:space-between; margin-top:4px;"><span>${it.qty}x ${it.item_name} (${it.spice_level})</span><span>${formatRp(it.subtotal)}</span></div>`).join('') +
        `<div style="display:flex; justify-content:space-between; margin-top:8px; font-weight:800;"><span>Total</span><span>${formatRp(o.total_amount)}</span></div>`;
    }

    async function confirmQrisDemo() {
      if (!activeQueueCode) return;
      await fetch('api.php?action=confirm_qris_demo', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ queue_code: activeQueueCode })
      });
      refreshTicketStatus();
    }

    async function trackOrder() {
      const code = document.getElementById('trackCodeInput').value.trim().toUpperCase();
      if (!code) return;
      const res = await fetch(`api.php?action=order_status&code=${encodeURIComponent(code)}`);
      const data = await res.json();
      if (!data.ok) {
        alert(data.error || 'Kode antrean tidak ditemukan.');
        return;
      }
      showTicket(code);
    }

    async function sendFeedback() {
      const rating = document.getElementById('fbRating').value;
      const comment = document.getElementById('fbComment').value.trim();
      await fetch('api.php?action=submit_feedback', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          queue_code: activeQueueCode,
          customer_name: document.getElementById('custName').value.trim() || 'Pengunjung',
          rating: Number(rating),
          comment
        })
      });
      document.getElementById('fbComment').value = '';
      document.getElementById('fbDone').classList.remove('hidden');
    }

    function resetForNewOrder() {
      if (statusTimer) clearInterval(statusTimer);
      activeQueueCode = null;
      document.getElementById('ticketSection').classList.add('hidden');
      document.getElementById('orderWorkspace').classList.remove('hidden');
      loadMenu();
    }

    loadMenu();
  </script>
</body>
</html>
