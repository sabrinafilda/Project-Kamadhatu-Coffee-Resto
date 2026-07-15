<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $page_title ?? 'Kamadhatu' ?></title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<!-- Bootstrap JS dipindah ke sini (head) supaya sudah tersedia SEBELUM script inline di content view dieksekusi -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<style>
:root { --brand:#6F4E37; --brand-dark:#4E342E; --brand-light:#fdf6f0; --brand-mid:#A9744F; }
body { background:#f5f0eb; font-family:'Segoe UI',sans-serif; padding-bottom:80px; }
.navbar-brand { font-weight:700; color:var(--brand) !important; display:flex; align-items:center; gap:.4rem; }
.navbar-brand img { width:32px; height:32px; border-radius:50%; object-fit:cover; border:2px solid var(--brand); }
.btn-brand { background:linear-gradient(135deg,var(--brand),var(--brand-mid)); color:#fff; border:none; }
.btn-brand:hover { background:linear-gradient(135deg,var(--brand-dark),var(--brand)); color:#fff; }
.card { border:none; border-radius:14px; box-shadow:0 1px 8px rgba(111,78,55,.09); }
.menu-card img { height:160px; object-fit:cover; border-radius:14px 14px 0 0; }
.badge-promo { background:linear-gradient(135deg,var(--brand),var(--brand-mid)); color:#fff; font-size:.7rem; }
.price-old { text-decoration:line-through; color:#999; font-size:.85em; }
.bottom-bar { position:fixed; bottom:0; left:0; right:0; background:#fff; border-top:1px solid #e8d5c4; padding:.75rem 1rem; z-index:100; }
.cart-fab { background:linear-gradient(135deg,var(--brand),var(--brand-mid)); color:#fff; border-radius:50px; padding:.5rem 1.2rem; font-size:.95rem; box-shadow:0 4px 12px rgba(111,78,55,.3); }
.form-control:focus, .form-select:focus { border-color:var(--brand-mid); box-shadow:0 0 0 .2rem rgba(111,78,55,.15); }
.input-group-text { background:#fff; }
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-light bg-white border-bottom sticky-top px-3" style="border-bottom-color:#e8d5c4 !important;">
  <div></div>
  <div class="d-flex align-items-center gap-2">
    <?php if (!empty($table_no)): ?>
      <span class="badge" style="background:var(--brand-light);color:var(--brand);border:1px solid var(--brand-mid);"><i class="bi bi-grid me-1"></i>Meja <?= $table_no ?></span>
    <?php endif; ?>
    <a href="<?= base_url('lang/id') ?>" class="btn btn-sm <?= ($lang??'id')==='id' ? 'btn-brand' : 'btn-outline-secondary' ?>" style="<?= ($lang??'id')==='id' ? '' : 'border-color:#ccc;' ?>">ID</a>
    <a href="<?= base_url('lang/en') ?>" class="btn btn-sm <?= ($lang??'id')==='en' ? 'btn-brand' : 'btn-outline-secondary' ?>" style="<?= ($lang??'id')==='en' ? '' : 'border-color:#ccc;' ?>">EN</a>
  </div>
</nav>

<!-- CONTENT -->
<main class="container-fluid px-3 pt-3" style="max-width:600px; margin:auto;">
  <?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
  <?php endif; ?>
  <?php $this->load->view($content_view, $this->data ?? []); ?>
</main>

<?php if (isset($extra_js)) echo $extra_js; ?>
</body>
</html>