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
  <title>PANGMUT — Pangsit Imut | Order Online & Antrean Digital</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg: #f8f1ea;
      --surface: #fffaf5;
      --card: #ffffff;
      --text: #2a1814;
      --muted: #76615b;
      --primary: #a6261d;
      --primary-dark: #821b14;
      --accent: #e85d04;
      --soft: #fceee9;
      --border: #eeddd4;
      --success: #15803d;
      --success-bg: #dcfce7;
      --warn: #b45309;
      --warn-bg: #fef3c7;
    }
    * { box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    body {
      margin: 0;
      font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
      background: var(--bg);
      color: var(--text);
    }

    /* Top White Header */
    .site-header {
      background: #ffffff;
      border-bottom: 1px solid var(--border);
      position: sticky;
      top: 0;
      z-index: 60;
      box-shadow: 0 2px 12px rgba(42, 24, 20, 0.04);
    }
    .header-top {
      max-width: 1140px;
      margin: 0 auto;
      padding: 12px 24px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
      flex-wrap: wrap;
    }
    .brand-link {
      display: flex;
      align-items: center;
      gap: 10px;
      text-decoration: none;
      color: var(--primary);
    }
    .logo-wrap {
      width: 46px;
      height: 46px;
      border-radius: 50%;
      overflow: hidden;
      border: 2px solid var(--primary);
      background: #f48c06;
      flex-shrink: 0;
    }
    .logo-wrap img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transform: scale(1.34);
    }
    .brand-wordmark {
      font-size: 22px;
      font-weight: 800;
      letter-spacing: -0.5px;
    }
    .header-actions {
      display: flex;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
    }
    .search-pill {
      display: flex;
      align-items: center;
      background: #fff;
      border: 1px solid var(--border);
      border-radius: 999px;
      padding: 3px 4px 3px 14px;
      gap: 6px;
    }
    .search-pill input {
      border: none;
      outline: none;
      font-family: inherit;
      font-size: 12px;
      width: 195px;
      background: transparent;
      color: var(--text);
    }
    .search-pill button {
      background: var(--primary);
      color: #fff;
      border: none;
      border-radius: 999px;
      padding: 7px 12px;
      font-size: 12px;
      font-weight: 700;
      cursor: pointer;
    }
    .nav-bar {
      max-width: 1140px;
      margin: 0 auto;
      padding: 8px 24px 10px;
      border-top: 1px solid #f5ebe4;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 14px;
      flex-wrap: wrap;
    }
    .nav-links {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
    }
    .nav-links a {
      text-decoration: none;
      color: var(--text);
      font-size: 13px;
      font-weight: 600;
    }
    .nav-links a:hover { color: var(--primary); }
    .btn-order-cta {
      background: var(--primary);
      color: #fff;
      border: none;
      border-radius: 999px;
      padding: 8px 18px;
      font-size: 12px;
      font-weight: 800;
      letter-spacing: 0.3px;
      text-decoration: none;
      cursor: pointer;
    }
    .btn-order-cta:hover { background: var(--primary-dark); }

    /* Hero Banner */
    .hero {
      background: radial-gradient(circle at 20% 20%, #d44234 0%, #a6261d 60%, #861c15 100%);
      color: #fff;
      padding: 36px 24px 58px;
      position: relative;
      overflow: hidden;
    }
    .hero-inner {
      max-width: 1140px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 240px 1fr 140px;
      align-items: center;
      gap: 28px;
    }
    .hero-main-img {
      width: 230px;
      height: 230px;
      border-radius: 50%;
      object-fit: cover;
      border: 6px solid rgba(255,255,255,0.92);
      box-shadow: 0 18px 40px rgba(0,0,0,0.28);
    }
    .hero-title {
      margin: 0 0 8px;
      font-size: 38px;
      line-height: 1.08;
      font-weight: 800;
      letter-spacing: -0.8px;
      text-transform: uppercase;
    }
    .hero-sub {
      margin: 0 0 16px;
      font-size: 15px;
      opacity: 0.94;
      max-width: 520px;
      line-height: 1.5;
    }
    .hero-offer {
      display: inline-block;
      background: #7c1811;
      border: 1px solid rgba(255,255,255,0.25);
      padding: 8px 18px;
      border-radius: 999px;
      font-size: 13px;
      font-weight: 800;
      letter-spacing: 0.4px;
    }
    .hero-thumbs {
      display: flex;
      flex-direction: column;
      gap: 14px;
      align-items: center;
    }
    .hero-thumb {
      width: 96px;
      height: 96px;
      border-radius: 50%;
      object-fit: cover;
      border: 4px solid rgba(255,255,255,0.9);
      box-shadow: 0 10px 20px rgba(0,0,0,0.24);
      background: #fff;
    }
    @media (max-width: 860px) {
      .hero-inner {
        grid-template-columns: 1fr;
        text-align: center;
        justify-items: center;
      }
      .hero-title { font-size: 28px; }
      .hero-thumbs { flex-direction: row; }
    }

    /* Main Creamy Sheet */
    .main-sheet {
      max-width: 1140px;
      margin: -28px auto 0;
      background: var(--surface);
      border-radius: 28px;
      padding: 28px 28px 36px;
      box-shadow: 0 12px 34px rgba(42, 24, 20, 0.08);
      position: relative;
      z-index: 10;
    }
    @media (max-width: 720px) {
      .main-sheet { padding: 20px 16px 28px; border-radius: 22px; }
    }

    /* Taste Assistant Strip */
    .assistant-strip {
      display: grid;
      grid-template-columns: 1fr 1.6fr;
      gap: 20px;
      align-items: center;
      background: #fff;
      border: 1px solid var(--border);
      border-radius: 20px;
      padding: 18px 20px;
      margin-bottom: 24px;
    }
    @media (max-width: 860px) {
      .assistant-strip { grid-template-columns: 1fr; }
    }
    .pill-group {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin-bottom: 8px;
    }
    .pill {
      border: 1px solid var(--border);
      background: var(--surface);
      color: var(--text);
      padding: 8px 14px;
      border-radius: 999px;
      font-size: 12px;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.15s;
    }
    .pill.active {
      background: var(--primary);
      color: #fff;
      border-color: var(--primary);
    }
    .ai-result-bar {
      background: var(--soft);
      border-radius: 14px;
      padding: 10px 14px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
      font-size: 13px;
    }

    /* 2-Column Ordering Workspace */
    .order-grid {
      display: grid;
      grid-template-columns: 1.45fr 1fr;
      gap: 22px;
      align-items: start;
    }
    @media (max-width: 900px) {
      .order-grid { grid-template-columns: 1fr; }
    }
    .section-heading {
      font-size: 20px;
      font-weight: 800;
      margin: 0 0 14px;
      color: var(--text);
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .menu-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 16px;
    }
    .product-card {
      background: #fff;
      border: 1px solid var(--border);
      border-radius: 20px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      box-shadow: 0 4px 14px rgba(42, 24, 20, 0.04);
      transition: transform 0.15s;
    }
    .product-card:hover { transform: translateY(-2px); }
    .product-img-box {
      position: relative;
      height: 190px;
      background: #f5ebe4;
      overflow: hidden;
    }
    .product-img-box img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    .product-badge {
      position: absolute;
      top: 12px;
      left: 12px;
      background: rgba(166, 38, 29, 0.92);
      color: #fff;
      font-size: 11px;
      font-weight: 800;
      padding: 4px 10px;
      border-radius: 999px;
    }
    .product-body {
      padding: 16px;
      display: flex;
      flex-direction: column;
      gap: 8px;
      flex: 1;
    }
    .product-title-row {
      display: flex;
      justify-content: space-between;
      align-items: baseline;
      gap: 8px;
    }
    .product-title {
      margin: 0;
      font-size: 18px;
      font-weight: 800;
    }
    .product-price {
      font-size: 17px;
      font-weight: 800;
      color: var(--primary);
      white-space: nowrap;
    }
    .product-desc {
      margin: 0;
      font-size: 12.5px;
      color: var(--muted);
      line-height: 1.5;
    }
    .product-meta {
      display: flex;
      justify-content: space-between;
      font-size: 11.5px;
      font-weight: 700;
      color: var(--muted);
    }

    .card {
      background: #fff;
      border: 1px solid var(--border);
      border-radius: 20px;
      padding: 18px;
      box-shadow: 0 4px 14px rgba(42, 24, 20, 0.04);
    }
    select, input.form-input {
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
      transition: background 0.15s, transform 0.1s;
    }
    .btn:active { transform: scale(0.98); }
    .btn-primary { background: var(--primary); color: #fff; }
    .btn-primary:hover { background: var(--primary-dark); }
    .btn-outline { background: #fff; color: var(--primary); border: 1px solid var(--primary); }
    .btn-success { background: var(--success); color: #fff; }
    .btn:disabled { opacity: 0.5; cursor: not-allowed; }

    .cart-list-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 9px 0;
      border-bottom: 1px solid var(--border);
      font-size: 13px;
    }
    .qty-ctrl { display: flex; align-items: center; gap: 8px; }
    .qty-btn {
      width: 28px;
      height: 28px;
      border-radius: 8px;
      border: 1px solid var(--border);
      background: var(--soft);
      font-weight: 800;
      cursor: pointer;
    }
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
      margin-bottom: 10px;
    }

    /* Ticket & QRIS */
    .ticket-box {
      text-align: center;
      border: 2px solid var(--primary);
      max-width: 560px;
      margin: 12px auto;
    }
    .queue-number {
      font-size: 44px;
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

    /* Our Promise Section (Inspired by Reference) */
    .promise-section {
      margin-top: 34px;
      padding-top: 26px;
      border-top: 1px solid var(--border);
      display: grid;
      grid-template-columns: 1.15fr 1fr;
      gap: 24px;
      align-items: center;
    }
    @media (max-width: 860px) {
      .promise-section { grid-template-columns: 1fr; }
    }
    .promise-badges {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 10px;
      background: var(--soft);
      padding: 16px;
      border-radius: 18px;
      margin-bottom: 14px;
      text-align: center;
    }
    @media (max-width: 560px) {
      .promise-badges { grid-template-columns: repeat(2, 1fr); }
    }
    .p-badge-icon {
      width: 42px;
      height: 42px;
      border-radius: 50%;
      background: #fff;
      border: 1px solid var(--border);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
      margin-bottom: 6px;
    }
    .p-badge-label {
      font-size: 11px;
      font-weight: 800;
      color: var(--primary);
      line-height: 1.3;
    }
    .gallery-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
    }
    .gallery-grid img {
      width: 100%;
      height: 135px;
      object-fit: cover;
      border-radius: 16px;
      border: 1px solid var(--border);
    }
    .brand-banner {
      margin-top: 28px;
      background: var(--primary);
      color: #fff;
      text-align: center;
      padding: 15px 20px;
      border-radius: 14px;
      font-weight: 800;
      font-size: 15px;
    }

    /* Footer */
    .site-footer {
      max-width: 1140px;
      margin: 26px auto 32px;
      padding: 0 24px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 14px;
      font-size: 12.5px;
      color: var(--muted);
    }
    .footer-links {
      display: flex;
      gap: 16px;
      flex-wrap: wrap;
    }
    .footer-links a {
      color: var(--muted);
      text-decoration: none;
      font-weight: 600;
    }
    .footer-links a:hover { color: var(--primary); }
    .hidden { display: none !important; }
  </style>
</head>
<body>

  <!-- Top Header -->
  <header class="site-header">
    <div class="header-top">
      <a href="index.php" class="brand-link">
        <div class="logo-wrap">
          <img src="assets/logo-pangmut.jpg" alt="Logo PANGMUT" />
        </div>
        <span class="brand-wordmark">PANGMUT</span>
      </a>

      <div class="header-actions">
        <div class="search-pill">
          <input type="text" id="trackCodeInput" placeholder="Lacak antrean (misal: PM-001)" />
          <button onclick="trackOrder()">Cek Status</button>
        </div>
        <a href="#checkoutSection" class="btn-order-cta" id="headerCartBtn">🛒 Keranjang (0)</a>
      </div>
    </div>
    <nav class="nav-bar">
      <div class="nav-links">
        <a href="#assistantSection">Taste Assistant</a>
        <a href="#menuSection">Menu Favorit</a>
        <a href="#promiseSection">Keunggulan Kami</a>
        <a href="display.php">📺 Layar Antrean</a>
      </div>
      <span style="font-size:12px; font-weight:700; color:var(--primary);">Semua Menu Rp 10.000 • Chili Oil Terpisah</span>
    </nav>
  </header>

  <!-- Hero Banner -->
  <section class="hero">
    <div class="hero-inner">
      <img src="assets/pangmut-goreng.jpg" alt="Pangmut Goreng" class="hero-main-img" />
      <div>
        <h1 class="hero-title">Imut Bentuknya,<br/>Nagih Rasanya!</h1>
        <p class="hero-sub">
          Pangsit ayam pilihan—tersedia varian <strong>Rebus Lembut (Tanpa Kuah)</strong> dan <strong>Goreng Renyah Crispy</strong> dengan chili oil di kemasan terpisah. Pesan dari HP, bayar QRIS pas, tanpa antre!
        </p>
        <span class="hero-offer">🔥 HARGA MERAKYAT • CUMA RP 10.000 / PORSI</span>
      </div>
      <div class="hero-thumbs">
        <img src="assets/pangmut-rebus.jpg" alt="Pangmut Rebus" class="hero-thumb" />
        <div class="hero-thumb" style="overflow:hidden; padding:0;">
          <img src="assets/logo-pangmut.jpg" alt="Logo PANGMUT" style="width:100%; height:100%; object-fit:cover; transform:scale(1.34);" />
        </div>
      </div>
    </div>
  </section>

  <!-- Main Content Sheet -->
  <main class="main-sheet">

    <!-- Taste Assistant Strip -->
    <section class="assistant-strip" id="assistantSection">
      <div>
        <h2 style="margin:0 0 4px; font-size:20px; font-weight:800; color:var(--primary);">✨ Taste Assistant</h2>
        <p style="margin:0; font-size:13px; color:var(--muted);">Bingung pilih Rebus atau Goreng? Pilih selera kamu di samping!</p>
      </div>
      <div>
        <div class="pill-group" id="prefTexture">
          <button class="pill active" onclick="setPref('texture','rebus',this)">🥟 Rebus Lembut (Tanpa Kuah)</button>
          <button class="pill" onclick="setPref('texture','goreng',this)">🔥 Goreng Renyah Crispy</button>
        </div>
        <div class="pill-group" id="prefSpice">
          <button class="pill active" onclick="setPref('spice','Chili Oil Terpisah (Pakai)',this)">🌶️ Pakai Chili Oil (Terpisah)</button>
          <button class="pill" onclick="setPref('spice','Tanpa Chili Oil',this)">😊 Tanpa Chili Oil</button>
        </div>
        <div class="ai-result-bar">
          <div>
            <strong id="aiRecTitle">Rekomendasi: Pangmut Rebus — Chili Oil Terpisah (Pakai)</strong><br/>
            <span id="aiRecDesc" style="font-size:12px; color:var(--muted);">Pangsit rebus lembut tanpa kuah dengan chili oil di kemasan terpisah.</span>
          </div>
          <button class="btn btn-primary" onclick="addRecommended()" style="white-space:nowrap;">+ Pilih</button>
        </div>
      </div>
    </section>

    <!-- Ordering Workspace -->
    <div class="order-grid" id="orderWorkspace">
      <section id="menuSection">
        <div class="section-heading">
          <span>🥟 Menu PANGMUT</span>
          <span style="font-size:12px; color:var(--muted); font-weight:600;">Pesan langsung, bebas antre</span>
        </div>
        <div id="menuList" class="menu-grid">Memuat menu...</div>
      </section>

      <aside>
        <section class="card" id="checkoutSection" style="position:sticky; top:112px;">
          <div class="section-heading" style="font-size:17px; margin-bottom:10px;">
            <span>🛒 Keranjang & Bayar</span>
            <span id="cartCountText" style="font-size:12px; color:var(--primary);">0 porsi</span>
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
            <input type="text" id="custName" class="form-input" placeholder="Contoh: Rina / Meja 3" />
          </div>
          <div class="form-group">
            <label class="form-label">No. WhatsApp (Opsional)</label>
            <input type="text" id="custPhone" class="form-input" placeholder="08xxxxxxxxxx" />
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
            <input type="text" id="orderNotes" class="form-input" placeholder="Misal: ekstra sendok / bungkus terpisah" />
          </div>

          <div id="checkoutError" class="alert-error hidden"></div>

          <button class="btn btn-primary" id="submitOrderBtn" style="width:100%; padding:13px; font-size:14px;" onclick="submitOrder()">
            Pesan Sekarang & Dapat Nomor Antrean
          </button>
        </section>
      </aside>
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
          <select id="fbRating" style="width:130px;">
            <option value="5">⭐⭐⭐⭐⭐ (5)</option>
            <option value="4">⭐⭐⭐⭐ (4)</option>
            <option value="3">⭐⭐⭐ (3)</option>
          </select>
          <input type="text" id="fbComment" class="form-input" placeholder="Komentar singkat..." />
          <button class="btn btn-outline" onclick="sendFeedback()">Kirim</button>
        </div>
        <div id="fbDone" class="hidden" style="font-size:12px; color:var(--success); font-weight:700; margin-top:6px;">Terima kasih atas masukannya!</div>
      </div>

      <button class="btn btn-outline" style="width:100%; margin-top:14px;" onclick="resetForNewOrder()">+ Buat Pesanan Baru</button>
    </section>

    <!-- Our Promise Section -->
    <section class="promise-section" id="promiseSection">
      <div>
        <h2 style="margin:0 0 6px; font-size:22px; font-weight:800; color:var(--primary);">Komitmen PANGMUT</h2>
        <p style="margin:0 0 16px; font-size:13.5px; color:var(--muted);">Dibuat fresh, harga mahasiswa, dan pemesanan digital yang anti ribet!</p>

        <div class="promise-badges">
          <div>
            <div class="p-badge-icon">🥟</div>
            <div class="p-badge-label">FRESH<br/>DIBUAT</div>
          </div>
          <div>
            <div class="p-badge-icon">🌶️</div>
            <div class="p-badge-label">CHILI OIL<br/>TERPISAH</div>
          </div>
          <div>
            <div class="p-badge-icon">📱</div>
            <div class="p-badge-label">QR ORDER<br/>ANTI ANTRE</div>
          </div>
          <div>
            <div class="p-badge-icon">💳</div>
            <div class="p-badge-label">QRIS PAS<br/>NO KEMBALIAN</div>
          </div>
        </div>

        <div class="card" style="background:var(--soft); border-color:#f5d5c8; display:flex; justify-content:space-between; align-items:center; gap:12px;">
          <div>
            <strong style="color:var(--primary); font-size:15px;">🎟️ TIKET ANTREAN DIGITAL</strong>
            <p style="margin:4px 0 0; font-size:12.5px; color:var(--muted);">Pantau pesananmu langsung dari HP atau layar monitor booth tanpa berdesakan.</p>
          </div>
          <a href="display.php" class="btn-order-cta" style="white-space:nowrap;">Cek Monitor</a>
        </div>
      </div>

      <div class="gallery-grid">
        <img src="assets/pangmut-goreng.jpg" alt="Pangmut Goreng Crispy" />
        <img src="assets/pangmut-rebus.jpg" alt="Pangmut Rebus Tanpa Kuah" />
      </div>
    </section>

    <div class="brand-banner">
      PANGMUT (Pangsit Imut) — Imut Bentuknya, Nagih Rasanya! • Rp 10.000 / Porsi
    </div>
  </main>

  <!-- Footer -->
  <footer class="site-footer">
    <div>
      <strong style="color:var(--primary);">PANGMUT (Pangsit Imut)</strong> — Sistem Pemesanan & Antrean Digital
    </div>
    <div class="footer-links">
      <a href="#menuSection">Menu</a>
      <a href="display.php">Layar Antrean</a>
      <a href="admin.php">🔒 Login Owner / Kasir</a>
    </div>
  </footer>

  <script>
    const REAL_QRIS_PATH = <?= json_encode($realQrisPath) ?>;
    const ITEM_IMAGES = {
      'pangmut-rebus': 'assets/pangmut-rebus.jpg',
      'pangmut-goreng': 'assets/pangmut-goreng.jpg',
    };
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
      container.innerHTML = menuItems.map(item => {
        const imgUrl = ITEM_IMAGES[item.code] || 'assets/pangmut-goreng.jpg';
        return `
        <div class="product-card">
          <div class="product-img-box">
            <img src="${imgUrl}" alt="${item.name}" />
            <span class="product-badge">${item.badge || 'Menu Favorit'}</span>
          </div>
          <div class="product-body">
            <div class="product-title-row">
              <h3 class="product-title">${item.name}</h3>
              <span class="product-price">${formatRp(item.price)}</span>
            </div>
            <p class="product-desc">${item.description}</p>
            <div class="product-meta">
              <span>⭐ 4.9 • Favorit</span>
              <span>Stok: ${item.stock} porsi</span>
            </div>
            <select id="spice-${item.id}">
              <option value="Chili Oil Terpisah (Pakai)" selected>Pakai Chili Oil (Kemasan Terpisah)</option>
              <option value="Tanpa Chili Oil">Tanpa Chili Oil</option>
            </select>
            <button class="btn btn-primary" ${item.stock <= 0 ? 'disabled' : ''} onclick="addToCart(${item.id})">
              ${item.stock <= 0 ? 'Stok Habis' : '+ Tambah ke Keranjang'}
            </button>
          </div>
        </div>`;
      }).join('');
    }

    function setPref(key, val, el) {
      pref[key] = val;
      el.parentElement.querySelectorAll('.pill').forEach(p => p.classList.remove('active'));
      el.classList.add('active');
      const isRebus = pref.texture === 'rebus';
      const menuName = isRebus ? 'Pangmut Rebus' : 'Pangmut Goreng';
      const desc = isRebus
        ? 'Pangsit rebus lembut tanpa kuah dengan chili oil di kemasan terpisah.'
        : 'Pangsit goreng renyah crispy dengan chili oil di kemasan terpisah.';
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
      document.getElementById('headerCartBtn').textContent = `🛒 Keranjang (${totalQty})`;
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
      document.getElementById('assistantSection').classList.add('hidden');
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
            'Mode Prototype: QR di atas adalah simulasi demo. (Simpan QRIS asli merchant di assets/qris-pangmut.jpg untuk pembayaran nyata saat Expo).';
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
      document.getElementById('assistantSection').classList.remove('hidden');
      loadMenu();
    }

    loadMenu();
  </script>
</body>
</html>
