<?php /* application/views/auth/login.php */ ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Admin — Kamadhatu</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>
body { background:linear-gradient(135deg,#f5ede6,#ede0d4); min-height:100vh; display:flex; align-items:center; justify-content:center; }
.login-card { max-width:400px; width:100%; border:none; border-radius:16px; box-shadow:0 4px 24px rgba(111,78,55,.15); }
.brand-circle { width:80px; height:80px; border-radius:50%; overflow:hidden; margin:0 auto 1rem; border:3px solid #6F4E37; }
.brand-circle img { width:100%; height:100%; object-fit:cover; }
.form-control:focus { border-color:#A9744F; box-shadow:0 0 0 .2rem rgba(111,78,55,.2); }
.btn-masuk { background:linear-gradient(135deg,#6F4E37,#A9744F); border:none; }
.btn-masuk:hover { background:linear-gradient(135deg,#5a3d2b,#8B5E3C); }
</style>
</head>
<body>
<div class="login-card card p-4 mx-3">
  <div class="text-center mb-4">
    <div class="brand-circle">
      <img src="<?= base_url('assets/img/menus/logo_kamadhatu.jpg') ?>" alt="Kamadhatu">
    </div>
    <h5 class="fw-bold mt-1" style="color:#4E342E;">Kamadhatu</h5>

  </div>
  <?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger small"><i class="bi bi-exclamation-circle me-2"></i><?= $this->session->flashdata('error') ?></div>
  <?php endif; ?>
  <form action="<?= base_url('admin/login/post') ?>" method="post">
    <?= form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()) ?>
    <div class="mb-3">
      <label class="form-label fw-semibold" style="color:#4E342E;">Email</label>
      <input type="email" name="email" class="form-control" required autofocus>
    </div>
    <div class="mb-4">
      <label class="form-label fw-semibold" style="color:#4E342E;">Password</label>
      <input type="password" name="password" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-masuk w-100 text-white">
      <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
    </button>
  </form>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>