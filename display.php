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
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
      background: #14110f;
      color: #fff;
      min-height: 100vh;
      padding: 24px;
    }
    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 24px;
    }
    .header h1 { margin: 0; font-size: 28px; color: #ffb703; }
    .grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 24px;
    }
    .panel {
      background: #211c18;
      border-radius: 24px;
      padding: 24px;
      min-height: 70vh;
    }
    .panel h2 {
      margin: 0 0 18px;
      font-size: 22px;
      padding-bottom: 12px;
      border-bottom: 2px solid rgba(255,255,255,0.1);
    }
    .q-list {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(170px, 1fr));
      gap: 14px;
    }
    .q-card {
      background: #2d2620;
      border-radius: 16px;
      padding: 18px;
      text-align: center;
    }
    .q-ready {
      background: #14532d;
      border: 2px solid #22c55e;
    }
    .q-code { font-size: 30px; font-weight: 800; }
    .q-name { font-size: 14px; opacity: 0.85; margin-top: 4px; }
  </style>
</head>
<body>
  <div class="header">
    <div>
      <h1>PANGMUT — Monitor Antrean Digital</h1>
      <div style="font-size:14px; opacity:0.75;">Scan QR di booth untuk pesan tanpa antre!</div>
    </div>
    <div style="display:flex; gap:10px;">
      <a href="index.php" style="color:#fff; text-decoration:none; background:#2d2620; padding:10px 16px; border-radius:12px; font-size:13px;">Kembali ke Halaman Order</a>
    </div>
  </div>

  <div class="grid">
    <div class="panel">
      <h2 style="color:#fbbf24;">🔥 Sedang Diproses / Dimasak</h2>
      <div class="q-list" id="cookingList"></div>
    </div>
    <div class="panel">
      <h2 style="color:#4ade80;">✅ Siap Diambil di Booth</h2>
      <div class="q-list" id="readyList"></div>
    </div>
  </div>

  <script>
    async function refreshBoard() {
      const res = await fetch('api.php?action=queue_board');
      const data = await res.json();
      if (!data.ok) return;

      document.getElementById('cookingList').innerHTML = data.cooking.length === 0
        ? '<div style="opacity:0.5;">Belum ada antrean.</div>'
        : data.cooking.map(q => `<div class="q-card"><div class="q-code">${q.queue_code}</div><div class="q-name">${q.customer_name}</div></div>`).join('');

      document.getElementById('readyList').innerHTML = data.ready.length === 0
        ? '<div style="opacity:0.5;">Belum ada pesanan siap.</div>'
        : data.ready.map(q => `<div class="q-card q-ready"><div class="q-code">${q.queue_code}</div><div class="q-name">${q.customer_name}</div></div>`).join('');
    }

    refreshBoard();
    setInterval(refreshBoard, 3000);
  </script>
</body>
</html>
