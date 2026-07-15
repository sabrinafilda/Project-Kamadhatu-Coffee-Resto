<?php /* application/views/customer/dev_qr.php */ ?>
<!-- HANYA UNTUK DEVELOPMENT/TESTING — HAPUS SEBELUM PRODUKSI -->
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dev Tools - QR Meja (Kamadhatu)</title>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<style>
  body {
    font-family: 'Segoe UI', sans-serif;
    background: #f1f1f3;
    margin: 0;
    padding: 24px;
  }
  .warning-banner {
    background: #fff3cd;
    border: 1px solid #ffe69c;
    color: #664d03;
    padding: 12px 16px;
    border-radius: 8px;
    margin-bottom: 24px;
    font-size: 14px;
    font-weight: 600;
  }
  h1 {
    font-size: 22px;
    margin-bottom: 4px;
  }
  .subtitle {
    color: #6b7280;
    margin-bottom: 24px;
    font-size: 14px;
  }
  .grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 16px;
  }
  .card {
    background: #fff;
    border-radius: 12px;
    padding: 16px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    text-align: center;
  }
  .card h3 {
    margin: 0 0 4px;
    font-size: 16px;
  }
  .card .token {
    font-size: 10px;
    color: #9ca3af;
    word-break: break-all;
    margin-bottom: 10px;
  }
  .qr-box {
    display: flex;
    justify-content: center;
    margin-bottom: 12px;
  }
  .btn {
    display: inline-block;
    width: 100%;
    padding: 8px 12px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    box-sizing: border-box;
  }
  .btn-primary {
    background: #8b1a1a;
    color: #fff;
    margin-bottom: 6px;
  }
  .btn-outline {
    border: 1px solid #d1d5db;
    color: #374151;
    background: #fff;
  }
  .inactive-badge {
    display: inline-block;
    background: #fee2e2;
    color: #b91c1c;
    font-size: 11px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 6px;
    margin-bottom: 8px;
  }
</style>
</head>
<body>

  <div class="warning-banner">
    ⚠️ Halaman ini hanya untuk development/testing. Hapus controller <code>Dev.php</code> sebelum aplikasi dipakai customer asli.
  </div>

  <h1>🔥 Dev Tools — QR Code Meja</h1>
  <p class="subtitle">
    Scan QR di bawah dengan kamera HP (HP harus 1 jaringan WiFi dengan komputer ini),
    atau klik tombol "Simulasi Scan" untuk langsung set session meja di browser ini tanpa scan.
  </p>

  <div class="grid">
    <?php foreach ($tables as $t): ?>
      <div class="card">
        <h3><?= html_escape($t->table_no) ?></h3>
        <?php if (!$t->is_active): ?>
          <span class="inactive-badge">TIDAK AKTIF</span>
        <?php endif; ?>
        <div class="token">token: <?= html_escape($t->qr_token) ?></div>

        <div class="qr-box" id="qr-<?= html_escape($t->table_id) ?>"></div>

        <a class="btn btn-primary" href="<?= base_url('customer/Home/scan/' . $t->qr_token) ?>">
          Simulasi Scan (klik)
        </a>
        <a class="btn btn-outline" href="<?= base_url('customer/Home/scan/' . $t->qr_token) ?>" target="_blank">
          Buka di tab baru
        </a>
      </div>
    <?php endforeach; ?>
  </div>

  <script>
    <?php foreach ($tables as $t): ?>
      new QRCode(document.getElementById("qr-<?= html_escape($t->table_id) ?>"), {
        text: "<?= base_url('customer/Home/scan/' . $t->qr_token) ?>",
        width: 150,
        height: 150
      });
    <?php endforeach; ?>
  </script>

</body>
</html>