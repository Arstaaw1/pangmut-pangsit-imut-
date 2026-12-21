<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Monitor Antrean Booth — PANGMUT</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg: #f8f1ea;
      --card: #ffffff;
      --text: #2a1814;
      --muted: #76615b;
      --primary: #a6261d;
      --primary-dark: #821b14;
      --border: #eeddd4;
      --amber: #d97706;
      --amber-bg: #fef3c7;
      --green: #15803d;
      --green-bg: #dcfce7;
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
      background: var(--bg);
      color: var(--text);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* Top Header */
    .topbar {
      background: linear-gradient(135deg, #b83227 0%, #a6261d 60%, #861c15 100%);
      color: #fff;
      padding: 16px 28px;
      box-shadow: 0 6px 20px rgba(166, 38, 29, 0.22);
    }
    .topbar-inner {
      max-width: 1240px;
      margin: 0 auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
      flex-wrap: wrap;
    }
    .brand-left {
      display: flex;
      align-items: center;
      gap: 14px;
    }
    .logo-wrap {
      width: 54px;
      height: 54px;
      border-radius: 50%;
      overflow: hidden;
      border: 3px solid rgba(255,255,255,0.9);
      background: #f48c06;
      flex-shrink: 0;
    }
    .logo-wrap img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transform: scale(1.34);
    }
    .brand-left h1 {
      margin: 0 0 2px;
      font-size: 24px;
      font-weight: 800;
      letter-spacing: -0.4px;
    }
    .brand-left p {
      margin: 0;
      font-size: 13px;
      opacity: 0.92;
    }
    .topbar-right {
      display: flex;
      align-items: center;
      gap: 12px;
    }
    .live-badge {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      background: rgba(0,0,0,0.22);
      padding: 8px 14px;
      border-radius: 999px;
      font-size: 13px;
      font-weight: 700;
    }
    .live-dot {
      width: 9px;
      height: 9px;
      border-radius: 50%;
      background: #4ade80;
      box-shadow: 0 0 0 4px rgba(74, 222, 128, 0.25);
    }
    .back-btn {
      color: var(--primary);
      background: #fff;
      text-decoration: none;
      padding: 9px 16px;
      border-radius: 999px;
      font-size: 13px;
      font-weight: 800;
      box-shadow: 0 4px 10px rgba(0,0,0,0.12);
    }
    .back-btn:hover { background: #fffaf5; }

    /* Main Board */
    .board-wrap {
      max-width: 1240px;
      width: 100%;
      margin: 24px auto;
      padding: 0 24px;
      flex: 1;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 24px;
    }
    @media (max-width: 820px) {
      .board-wrap { grid-template-columns: 1fr; padding: 0 16px; }
    }
    .panel {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 24px;
      padding: 22px 24px;
      box-shadow: 0 10px 28px rgba(42, 24, 20, 0.06);
      display: flex;
      flex-direction: column;
      min-height: 430px;
    }
    .panel-head {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding-bottom: 14px;
      margin-bottom: 18px;
      border-bottom: 2px solid #f5ebe4;
    }
    .panel-title {
      margin: 0;
      font-size: 20px;
      font-weight: 800;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .count-pill {
      padding: 5px 12px;
      border-radius: 999px;
      font-size: 12px;
      font-weight: 800;
    }
    .pill-amber { background: var(--amber-bg); color: var(--amber); }
    .pill-green { background: var(--green-bg); color: var(--green); }

    .q-list {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(175px, 1fr));
      gap: 14px;
      flex: 1;
      align-content: start;
    }
    .empty-state {
      grid-column: 1 / -1;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 70px 20px;
      color: var(--muted);
    }
    .empty-icon {
      width: 64px;
      height: 64px;
      border-radius: 50%;
      background: #faf4ee;
      border: 1px solid var(--border);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 28px;
      margin-bottom: 12px;
    }
    .empty-title {
      font-size: 16px;
      font-weight: 800;
      color: var(--text);
      margin-bottom: 4px;
    }
    .empty-sub {
      font-size: 13px;
      color: var(--muted);
    }
    .q-card {
      background: #fffaf5;
      border: 2px solid #fde68a;
      border-radius: 18px;
      padding: 18px 14px;
      text-align: center;
      box-shadow: 0 4px 12px rgba(217, 119, 6, 0.08);
    }
    .q-card.q-ready {
      background: #f0fdf4;
      border: 2px solid #22c55e;
      box-shadow: 0 6px 18px rgba(34, 197, 94, 0.16);
    }
    .q-code {
      font-size: 32px;
      font-weight: 800;
      letter-spacing: 1px;
      color: var(--amber);
    }
    .q-ready .q-code { color: var(--green); }
    .q-name {
      font-size: 14px;
      font-weight: 700;
      color: var(--text);
      margin-top: 4px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    .q-tag {
      display: inline-block;
      margin-top: 8px;
      font-size: 11px;
      font-weight: 800;
      padding: 3px 10px;
      border-radius: 999px;
      background: var(--amber-bg);
      color: var(--amber);
    }
    .q-ready .q-tag {
      background: var(--green-bg);
      color: var(--green);
    }

    /* Bottom Promo Bar */
    .promo-footer {
      max-width: 1240px;
      width: calc(100% - 48px);
      margin: 0 auto 24px;
      background: #fff;
      border: 1px solid var(--border);
      border-radius: 18px;
      padding: 12px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
      flex-wrap: wrap;
      box-shadow: 0 4px 12px rgba(42, 24, 20, 0.04);
    }
    .promo-items {
      display: flex;
      align-items: center;
      gap: 16px;
      flex-wrap: wrap;
    }
    .promo-chip {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 13px;
      font-weight: 700;
    }
    .promo-chip img {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid var(--border);
    }
  </style>
</head>
<body>

  <header class="topbar">
    <div class="topbar-inner">
      <div class="brand-left">
        <div class="logo-wrap">
          <img src="assets/logo-pangmut.jpg" alt="Logo PANGMUT" />
        </div>
        <div>
          <h1>PANGMUT — Monitor Antrean Digital</h1>
          <p>Imut Bentuknya, Nagih Rasanya! • Scan QR di booth untuk pesan tanpa antre</p>
        </div>
      </div>
      <div class="topbar-right">
        <div class="live-badge">
          <span class="live-dot"></span>
          <span id="liveClock">LIVE</span>
        </div>
        <a href="index.php" class="back-btn">← Kembali ke Halaman Order</a>
      </div>
    </div>
  </header>

  <main class="board-wrap">
    <section class="panel">
      <div class="panel-head">
        <h2 class="panel-title" style="color:var(--amber);">🔥 Sedang Diproses / Dimasak</h2>
        <span class="count-pill pill-amber" id="cookingCount">0 antrean</span>
      </div>
      <div class="q-list" id="cookingList"></div>
    </section>

    <section class="panel">
      <div class="panel-head">
        <h2 class="panel-title" style="color:var(--green);">✅ Siap Diambil di Booth</h2>
        <span class="count-pill pill-green" id="readyCount">0 siap</span>
      </div>
      <div class="q-list" id="readyList"></div>
    </section>
  </main>

  <footer class="promo-footer">
    <div class="promo-items">
      <div class="promo-chip">
        <img src="assets/pangmut-rebus.jpg" alt="Pangmut Rebus" />
        <span>Pangmut Rebus (Tanpa Kuah) — Rp 10.000</span>
      </div>
      <div class="promo-chip">
        <img src="assets/pangmut-goreng.jpg" alt="Pangmut Goreng" />
        <span>Pangmut Goreng (Crispy) — Rp 10.000</span>
      </div>
    </div>
    <div style="font-size:12.5px; font-weight:700; color:var(--primary);">
      🌶️ Chili Oil Kemasan Terpisah • 💳 Bayar QRIS Nominal Pas
    </div>
  </footer>

  <script>
    function updateClock() {
      const now = new Date();
      document.getElementById('liveClock').textContent = 'LIVE • ' + now.toLocaleTimeString('id-ID', { hour12: false });
    }

    async function refreshBoard() {
      try {
        const res = await fetch('api.php?action=queue_board');
        const data = await res.json();
        if (!data.ok) return;

        document.getElementById('cookingCount').textContent = `${data.cooking.length} antrean`;
        document.getElementById('readyCount').textContent = `${data.ready.length} siap`;

        document.getElementById('cookingList').innerHTML = data.cooking.length === 0
          ? `<div class="empty-state">
               <div class="empty-icon">🥟</div>
               <div class="empty-title">Belum Ada Antrean Dimasak</div>
               <div class="empty-sub">Pesanan yang masuk akan otomatis muncul di sini.</div>
             </div>`
          : data.cooking.map(q => `
              <div class="q-card">
                <div class="q-code">${q.queue_code}</div>
                <div class="q-name">${q.customer_name}</div>
                <span class="q-tag">Sedang Dimasak</span>
              </div>
            `).join('');

        document.getElementById('readyList').innerHTML = data.ready.length === 0
          ? `<div class="empty-state">
               <div class="empty-icon">🛎️</div>
               <div class="empty-title">Belum Ada Pesanan Siap</div>
               <div class="empty-sub">Nomor antrean yang matang akan dipanggil di kolom ini.</div>
             </div>`
          : data.ready.map(q => `
              <div class="q-card q-ready">
                <div class="q-code">${q.queue_code}</div>
                <div class="q-name">${q.customer_name}</div>
                <span class="q-tag">Silakan Diambil!</span>
              </div>
            `).join('');
      } catch (e) {}
    }

    updateClock();
    setInterval(updateClock, 1000);
    refreshBoard();
    setInterval(refreshBoard, 2500);
  </script>
</body>
</html>
