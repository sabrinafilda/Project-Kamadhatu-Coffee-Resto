<?php /* application/views/customer/landing.php */ ?>

<!-- Load Google Fonts: Plus Jakarta Sans -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<div class="landing-wrapper">
  <!-- Section Logo & Sambutan -->
  <div class="text-center mb-4 hero-section">
    <div class="logo-container mb-3">
      <img src="<?= base_url('assets/img/menus/logo_kamadhatu.jpg') ?>" alt="Kamadhatu Logo" class="brand-logo" onerror="this.style.display='none'">
      <!-- Fallback icon if logo image doesn't exist -->
      <div class="logo-fallback-icon" id="logo-fallback">
        <i class="bi bi-fire text-white fs-1"></i>
      </div>
    </div>
    <h1 class="welcome-title fw-extrabold tracking-tight"><?= $this->lang->line('welcome_title') ?></h1>
    <p class="welcome-subtitle text-muted mt-2"><?= $this->lang->line('welcome_subtitle') ?></p>
  </div>

  <!-- Deteksi Status Meja -->
<?php if (!empty($table_no)): ?>
<div class="status-alerts mb-4">
  <div class="custom-alert alert-success d-flex align-items-center gap-3">
    <div class="alert-icon-circle bg-success text-white">
      <i class="bi bi-grid-fill"></i>
    </div>
    <div>
      <span class="alert-label d-block text-muted small">Status Meja</span>
      <strong class="alert-value text-success">
        <?= sprintf($this->lang->line('table_detected'), $table_no) ?>
      </strong>
    </div>
  </div>
</div>
<?php endif; ?>
  </div>

  <!-- Pesanan Aktif Banner (Jika Ada) -->
  <?php if (!empty($active_order) && !empty($active_payment)): ?>
    <div class="card active-order-card border-0 mb-4 overflow-hidden position-relative shadow-sm">
      <div class="active-order-pulse-line"></div>
      <div class="card-body p-3">
        <div class="d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center gap-3">
            <div class="order-icon-badge bg-danger bg-opacity-10 text-danger">
              <i class="bi bi-receipt-cutoff fs-4"></i>
            </div>
            <div>
              <h6 class="fw-bold mb-0 text-dark" style="font-size: 14px;">
                <?= ($lang === 'en') ? 'Active Order #' . $active_order->order_id : 'Pesanan Aktif #' . $active_order->order_id ?>
              </h6>
              <p class="mb-0 text-muted small" style="font-size: 12px; margin-top: 2px;">
                <?php if ($active_payment->status === 'pending'): ?>
                  <span class="badge bg-warning bg-opacity-10 text-warning-emphasis fw-semibold me-1">Menunggu Pembayaran</span>
                  <strong>Rp <?= number_format($active_order->total, 0, ',', '.') ?></strong>
                <?php else: ?>
                  <span class="badge bg-success bg-opacity-10 text-success fw-semibold me-1">Sedang Diproses</span>
                <?php endif; ?>
              </p>
            </div>
          </div>
          <div>
            <?php if ($active_payment->status === 'pending'): ?>
              <a href="<?= base_url('payment/' . $active_order->order_id) ?>" class="btn btn-brand btn-sm px-3 fw-bold rounded-pill">
                <?= ($lang === 'en') ? 'Pay Now' : 'Bayar' ?> <i class="bi bi-chevron-right ms-1 small"></i>
              </a>
            <?php else: ?>
              <a href="<?= base_url('payment/status/' . $active_order->order_id) ?>" class="btn btn-outline-secondary btn-sm px-3 fw-bold rounded-pill">
                <?= ($lang === 'en') ? 'Status' : 'Status' ?> <i class="bi bi-chevron-right ms-1 small"></i>
              </a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <!-- Card Utama Form Nama & Reservasi -->
  <div class="card main-form-card border-0 shadow-sm overflow-hidden mb-5">
    <div class="card-body p-4">
      <form action="<?= base_url('customer/Home/start') ?>" method="post" class="needs-validation" novalidate>
        <?= form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()) ?>
        
        <div class="mb-3">
          <label class="form-label custom-form-label fw-bold text-dark mb-2"><?= $this->lang->line('your_name') ?></label>
          <div class="input-group-custom">
            <span class="input-icon-left"><i class="bi bi-person text-muted"></i></span>
            <input type="text" name="customer_name" class="form-control custom-input" 
                   placeholder="<?= $this->lang->line('name_placeholder') ?>" required autofocus 
                   value="<?= $this->session->userdata('customer_name') ?? '' ?>">
          </div>
        </div>

        <button type="submit" class="btn btn-brand-gradient w-100 py-3 fw-bold mb-3 d-flex align-items-center justify-content-center gap-2">
          <?= $this->lang->line('start_order') ?> <i class="bi bi-arrow-right-short fs-5"></i>
        </button>
      </form>

      <div class="divider-text text-muted my-3 small">
        <span>atau</span>
      </div>

      <a href="<?= base_url('reservation') ?>" class="btn btn-outline-custom w-100 py-2.5 fw-semibold d-flex align-items-center justify-content-center gap-2">
        <i class="bi bi-calendar-plus text-muted"></i> <?= $this->lang->line('make_reservation') ?>
      </a>
    </div>
  </div>
</div>

<script>
  // Hide fallback icon if image is loaded successfully
  document.addEventListener("DOMContentLoaded", function() {
    var img = document.querySelector(".brand-logo");
    var fallback = document.getElementById("logo-fallback");
    if (img && img.style.display !== 'none') {
      img.onload = function() {
        if(fallback) fallback.style.display = 'none';
      };
      img.onerror = function() {
        this.style.display = 'none';
        if(fallback) fallback.style.display = 'flex';
      }
    } else {
      if(fallback) fallback.style.display = 'flex';
    }
  });
</script>

<!-- Kustom CSS Terisolasi untuk landing.php -->
<style>
  /* Override layout font */
  .landing-wrapper {
    font-family: 'Plus Jakarta Sans', sans-serif !important;
    animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) both;
    padding-top: 40px;
  }

  /* Logo styling */
  .logo-container {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    position: relative;
  }
  .brand-logo {
    height: 80px;
    width: 80px;
    object-fit: cover;
    border-radius: 50%;
    transform: scale(1.15);
    filter: drop-shadow(0 8px 16px rgba(111, 78, 55, 0.2));
  }
  .logo-fallback-icon {
    width: 72px;
    height: 72px;
    background: linear-gradient(135deg, var(--brand) 0%, var(--brand-mid) 100%);
    border-radius: 50%;
    display: none;
    align-items: center;
    justify-content: center;
    box-shadow: 0 8px 24px rgba(111, 78, 55, 0.3);
  }

  /* Typography */
  .welcome-title {
    font-size: 28px;
    font-weight: 800;
    letter-spacing: -0.5px;
    background: linear-gradient(135deg, var(--brand) 0%, var(--brand-mid) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }
  .welcome-subtitle {
    font-size: 14px;
    font-weight: 500;
  }

  /* Alerts */
  .custom-alert {
    border-radius: 16px;
    padding: 12px 16px;
    background: #ffffff;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
    border: 1px solid rgba(0, 0, 0, 0.05);
  }
  .alert-icon-circle {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .alert-icon-circle.bg-success {
    background-color: #d4f4e7 !important;
    color: #10b981 !important;
  }
  .alert-icon-circle.bg-warning {
    background-color: #fef3c7 !important;
    color: #f59e0b !important;
  }
  .alert-label {
    font-weight: 600;
    font-size: 11px;
    margin-bottom: -2px;
  }
  .alert-value {
    font-size: 13px;
    font-weight: 700;
  }

  /* Active Order Banner */
  .active-order-card {
    background: #ffffff;
    border-radius: 16px;
    border: 1px solid rgba(111, 78, 55, 0.08) !important;
    box-shadow: 0 8px 24px rgba(111, 78, 55, 0.03) !important;
  }
  .active-order-pulse-line {
    position: absolute;
    top: 0;
    left: 0;
    height: 100%;
    width: 4px;
    background: var(--brand);
    animation: pulseBorder 1.5s infinite ease-in-out;
  }
  .order-icon-badge {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }

  /* Main Form Card */
  .main-form-card {
    background: #ffffff;
    border-radius: 24px;
    border: 1px solid rgba(0, 0, 0, 0.03) !important;
    box-shadow: 0 12px 36px rgba(0, 0, 0, 0.03) !important;
  }
  .custom-form-label {
    font-size: 13px;
    letter-spacing: 0.2px;
    text-transform: uppercase;
  }

  /* Input fields styling */
  .input-group-custom {
    position: relative;
    display: flex;
    align-items: center;
  }
  .input-icon-left {
    position: absolute;
    left: 16px;
    z-index: 10;
    font-size: 18px;
    display: flex;
    align-items: center;
  }
  .custom-input {
    padding: 12px 16px 12px 48px !important;
    border-radius: 12px !important;
    border: 1.5px solid #e2e8f0;
    background-color: #f8fafc;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.25s ease;
  }
  .custom-input:focus {
    background-color: #ffffff;
    border-color: var(--brand);
    box-shadow: 0 0 0 4px rgba(111, 78, 55, 0.1) !important;
    color: #1e293b;
  }

  /* Button design */
  .btn-brand-gradient {
    background: linear-gradient(135deg, var(--brand) 0%, var(--brand-mid) 100%);
    color: #ffffff;
    border: none;
    border-radius: 12px;
    font-size: 15px;
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    box-shadow: 0 4px 14px rgba(111, 78, 55, 0.2);
  }
  .btn-brand-gradient:hover {
    background: linear-gradient(135deg, var(--brand-dark) 0%, var(--brand) 100%);
    color: #ffffff;
    transform: translateY(-1.5px);
    box-shadow: 0 6px 20px rgba(111, 78, 55, 0.3);
  }
  .btn-brand-gradient:active {
    transform: translateY(0);
  }

  /* Divider text */
  .divider-text {
    display: flex;
    align-items: center;
    text-align: center;
  }
  .divider-text::before,
  .divider-text::after {
    content: '';
    flex: 1;
    border-bottom: 1.5px dashed #e2e8f0;
  }
  .divider-text:not(:empty)::before {
    margin-right: 12px;
  }
  .divider-text:not(:empty)::after {
    margin-left: 12px;
  }

  /* Custom outline button */
  .btn-outline-custom {
    border: 1.5px solid #cbd5e1;
    background-color: transparent;
    color: #475569;
    border-radius: 12px;
    font-size: 14px;
    transition: all 0.25s ease;
  }
  .btn-outline-custom:hover {
    background-color: #f8fafc;
    border-color: #94a3b8;
    color: #1e293b;
  }

  /* Animations */
  @keyframes fadeInUp {
    from {
      opacity: 0;
      transform: translateY(15px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  @keyframes pulseBorder {
    0% { opacity: 0.6; }
    50% { opacity: 1; }
    100% { opacity: 0.6; }
  }
</style>