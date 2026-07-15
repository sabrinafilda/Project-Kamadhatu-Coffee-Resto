<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $page_title ?? 'Panel Admin' ?> — Kamadhatu</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>
:root { --sidebar-w: 240px; --brand: #6F4E37; --brand-light: #A9744F; }
body { background: #f5f5f5; font-family: 'Segoe UI',sans-serif; }
.sidebar { position: fixed; top:0; left:0; width:var(--sidebar-w); height:100vh; background:var(--brand); overflow-y:auto; z-index:100; display:flex; flex-direction:column; }
.sidebar .brand { padding:1.2rem 1rem; color:#fff; font-size:1.2rem; font-weight:700; border-bottom:1px solid rgba(255,255,255,.2); text-decoration:none; display:block; }
.sidebar .nav-link { color:rgba(255,255,255,.8); padding:.6rem 1rem; border-radius:6px; margin:.1rem .5rem; transition:.2s; display:flex; align-items:center; gap:.6rem; }
.sidebar .nav-link:hover, .sidebar .nav-link.active { background:var(--brand-light); color:#fff; }
.sidebar .nav-label { color:rgba(255,255,255,.4); font-size:.7rem; text-transform:uppercase; padding:.8rem 1rem .2rem; letter-spacing:.1em; }
.main { margin-left:var(--sidebar-w); min-height:100vh; }
.topbar { background:#fff; border-bottom:1px solid #e0e0e0; padding:.75rem 1.5rem; display:flex; justify-content:space-between; align-items:center; position:sticky; top:0; z-index:50; }
.content {
  padding:1.5rem;
  position: relative;
}
.content::before {
  content: '';
  position: fixed;
  top: 50%;
  left: calc(var(--sidebar-w) + (100% - var(--sidebar-w)) / 2);
  transform: translate(-50%, -50%);
  width: 420px;
  height: 420px;
  background: url('<?= base_url('assets/img/menus/logo_kamadhatu.jpg') ?>') center/contain no-repeat;
  opacity: 0.045;
  pointer-events: none;
  z-index: 0;
}
.card { border:none; border-radius:12px; box-shadow:0 1px 6px rgba(0,0,0,.08); }
.stat-card { border-radius:12px; color:#fff; padding:1.2rem 1.5rem; }
.badge-status-diterima  { background:#fff3cd; color:#856404; }
.badge-status-diproses  { background:#cfe2ff; color:#084298; }
.badge-status-diantar   { background:#d1ecf1; color:#0c5460; }
.badge-status-selesai   { background:#d4edda; color:#155724; }
.badge-status-dibatalkan{ background:#f8d7da; color:#721c24; }
</style>
</head>
<body>

<?php
  // Peran yang punya akses penuh (sesuai use case diagram: Admin)
  $isAdmin = in_array($current_user->role, ['superadmin', 'admin']);
  $isKasir = $current_user->role === 'kasir';
  $isDapur = $current_user->role === 'dapur';
?>

<!-- SIDEBAR -->
<aside class="sidebar">
  <a href="<?= base_url('admin/dashboard') ?>" class="brand d-flex align-items-center gap-2">
    <img src="<?= base_url('assets/img/menus/logo_kamadhatu.jpg') ?>" alt="Kamadhatu" style="height:40px;width:40px;border-radius:50%;object-fit:cover;">
    <span style="line-height:1.2;">Kamadhatu<br><small style="font-weight:400;opacity:.85;">Coffee & Resto</small></span>
  </a>

  <?php $uri = uri_string(); ?>

  <div class="nav-label"><?= lang('sidebar_utama') ?></div>
  <?php if ($isAdmin): ?>
  <a href="<?= base_url('admin/dashboard') ?>"  class="nav-link <?= strpos($uri,'dashboard') !== false ? 'active':'' ?>"><i class="bi bi-speedometer2"></i> <?= lang('sidebar_dashboard') ?></a>
  <?php endif; ?>
  <?php if ($isDapur): ?>
  <a href="<?= base_url('admin/orders') ?>"     class="nav-link <?= strpos($uri,'orders') !== false ? 'active':'' ?>"><i class="bi bi-receipt"></i> <?= lang('sidebar_pesanan_masuk') ?></a>
  <?php endif; ?>

  <?php if ($isAdmin): ?>
  <div class="nav-label"><?= lang('sidebar_kelola') ?></div>
  <a href="<?= base_url('admin/menus') ?>"      class="nav-link <?= strpos($uri,'menus') !== false ? 'active':'' ?>"><i class="bi bi-menu-button-wide"></i> <?= lang('sidebar_kelola_menu') ?></a>
  <a href="<?= base_url('admin/promos') ?>"     class="nav-link <?= strpos($uri,'promos') !== false ? 'active':'' ?>"><i class="bi bi-tags"></i> <?= lang('sidebar_kelola_promo') ?></a>
  <?php elseif ($isKasir): ?>
  <div class="nav-label"><?= lang('sidebar_kelola') ?></div>
  <a href="<?= base_url('admin/payments') ?>"   class="nav-link <?= strpos($uri,'payments') !== false ? 'active':'' ?>"><i class="bi bi-credit-card"></i> <?= lang('sidebar_pembayaran') ?></a>
  <?php endif; ?>

  <?php if ($isAdmin): ?>
  <div class="nav-label"><?= lang('sidebar_sistem') ?></div>
  <a href="<?= base_url('admin/qr') ?>"         class="nav-link <?= strpos($uri,'qr') !== false ? 'active':'' ?>"><i class="bi bi-qr-code"></i> <?= lang('sidebar_qr_meja') ?></a>
  <a href="<?= base_url('admin/users') ?>"      class="nav-link <?= strpos($uri,'users') !== false ? 'active':'' ?>"><i class="bi bi-people"></i> <?= lang('sidebar_pengguna') ?></a>
  <?php elseif ($isKasir): ?>
  <div class="nav-label"><?= lang('sidebar_sistem') ?></div>
  <a href="<?= base_url('admin/reports') ?>"    class="nav-link <?= strpos($uri,'reports') !== false ? 'active':'' ?>"><i class="bi bi-bar-chart"></i> <?= lang('sidebar_laporan') ?></a>
  <?php endif; ?>

  <div class="mt-auto p-3">
    <div class="d-flex gap-2 mb-2">
      <a href="<?= base_url('admin/lang/id') ?>" class="btn btn-sm <?= $lang==='id' ? 'btn-light' : 'btn-outline-light' ?>">ID</a>
      <a href="<?= base_url('admin/lang/en') ?>" class="btn btn-sm <?= $lang==='en' ? 'btn-light' : 'btn-outline-light' ?>">EN</a>
    </div>
    <a href="<?= base_url('admin/logout') ?>" class="btn btn-outline-light btn-sm w-100"><i class="bi bi-box-arrow-right me-1"></i><?= lang('sidebar_logout') ?></a>
  </div>
</aside>

<!-- MAIN -->
<div class="main">
  <div class="topbar">
    <div class="fw-semibold text-dark"><?= $page_title ?? '' ?></div>
    <div class="d-flex align-items:center gap-3">
      <span class="text-muted small"><i class="bi bi-person-circle me-1"></i><?= $current_user->name ?> <span class="badge bg-secondary ms-1"><?= $current_user->role ?></span></span>
    </div>
  </div>
  <div class="content">
    <?php if ($this->session->flashdata('success')): ?>
      <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i><?= $this->session->flashdata('success') ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>
    <?php $this->load->view($content_view, $this->data ?? []); ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<?php if (isset($extra_js)) echo $extra_js; ?>
</body>
</html>