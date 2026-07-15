<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<script src="https://app.sandbox.midtrans.com/snap/snap.js" 
        data-client-key="<?= $this->config->item('midtrans_client_key') ?>"></script>

<div class="container py-3">
  <!-- Judul Halaman -->
  <div class="text-center mb-4">
    <h4 class="fw-bold mb-1" style="color:var(--brand);"><?= $this->lang->line('payment_title') ?></h4>
    <p class="text-muted small mb-0"><?= $this->lang->line('payment_subtitle') ?></p>
  </div>

  <!-- Timer Card -->
  <div class="card mb-4 text-center border-0 bg-white shadow-sm">
    <div class="card-body py-4">
      <div class="text-muted small mb-1">
        <i class="bi bi-clock-history me-1 text-danger"></i><?= $this->lang->line('time_remaining') ?>
      </div>
      <h2 id="countdown" class="fw-bold text-danger tracking-wider mb-0">--:--</h2>
    </div>
  </div>

  <!-- Info Detail Pembayaran -->
  <div class="card mb-4 border-0 bg-white shadow-sm">
    <div class="card-body">
      <!-- Total Bayar -->
      <div class="d-flex justify-content-between align-items-center mb-3">
        <span class="text-muted"><?= $this->lang->line('total_pay') ?></span>
        <span class="fs-4 fw-bold text-success">
          Rp <?= number_format($order->total, 0, ',', '.') ?>
        </span>
      </div>
      <hr class="my-3 text-muted opacity-25">

      <!-- Metode Pembayaran -->
      <div class="d-flex justify-content-between align-items-center mb-3">
        <span class="text-muted"><?= $this->lang->line('method') ?></span>
        <span class="fw-semibold text-dark">
          <?php if ($payment->method === 'ewallet'): ?>
            <i class="bi bi-phone me-1 text-success"></i>E-Wallet (<?= $payment->provider ?>)
          <?php else: ?>
            <i class="bi bi-bank me-1 text-primary"></i><?= $this->lang->line('bank_transfer') ?> (<?= $payment->provider ?>)
          <?php endif; ?>
        </span>
      </div>
      <hr class="my-3 text-muted opacity-25">

      <!-- Nomor VA / Tujuan -->
      <div class="mb-2">
        <label class="text-muted small mb-1 d-block"><?= $this->lang->line('va_number') ?></label>
        <div class="input-group">
          <input type="text" id="va-number" class="form-control fw-bold bg-light border-0 text-dark font-monospace py-2" 
                 value="<?= $payment->va_number ?>" readonly style="font-size:18px; letter-spacing:1px;">
          <button class="btn btn-brand fw-semibold px-3" type="button" onclick="copyVA()">
            <i class="bi bi-copy me-1"></i><span id="btn-copy-text"><?= $this->lang->line('copy_number') ?></span>
          </button>
        </div>
      </div>

      <!-- Tombol Bayar Midtrans -->
      <div class="mt-3">
        <button type="button"
                class="btn btn-primary w-100 fw-semibold py-2"
                onclick="bayarMidtrans()">
          <i class="bi bi-credit-card me-1"></i> Bayar dengan Midtrans
        </button>
      </div>
    </div>
  </div>

  <!-- Cara Transfer -->
  <div class="card mb-4 border-0 bg-white shadow-sm">
    <div class="card-body">
      <h6 class="fw-bold mb-3" style="color:var(--brand);">
        <i class="bi bi-info-circle me-2"></i><?= $this->lang->line('how_to_transfer') ?>
      </h6>
      <ol class="list-group list-group-numbered list-group-flush small gap-2 text-muted">
        <li class="list-group-item border-0 p-0 ps-1"><?= $this->lang->line('transfer_step1') ?></li>
        <li class="list-group-item border-0 p-0 ps-1"><?= $this->lang->line('transfer_step2') ?></li>
        <li class="list-group-item border-0 p-0 ps-1"><?= sprintf($this->lang->line('transfer_step3'), '<strong>' . $payment->va_number . '</strong>') ?></li>
        <li class="list-group-item border-0 p-0 ps-1"><?= sprintf($this->lang->line('transfer_step4'), '<strong>' . number_format($order->total, 0, ',', '.') . '</strong>') ?></li>
        <li class="list-group-item border-0 p-0 ps-1"><?= $this->lang->line('transfer_step5') ?></li>
        <li class="list-group-item border-0 p-0 ps-1 text-success fw-semibold"><i class="bi bi-arrow-repeat spin-icon me-1"></i><?= $this->lang->line('transfer_step6') ?></li>
      </ol>
    </div>
  </div>
</div>

<style>
  .spin-icon {
    display: inline-block;
    animation: spin 2s linear infinite;
  }
  @keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
  }
</style>

<script>
  var remainingSeconds = <?= $expired ?>;
  var countdownElement = document.getElementById('countdown');

  function updateTimer() {
    if (remainingSeconds <= 0) {
      countdownElement.textContent = "<?= $this->lang->line('time_expired') ?>";
      countdownElement.classList.add('text-muted');
      countdownElement.classList.remove('text-danger');
      clearInterval(timerInterval);
      return;
    }
    var minutes = Math.floor(remainingSeconds / 60);
    var seconds = remainingSeconds % 60;
    countdownElement.textContent = 
      (minutes < 10 ? '0' : '') + minutes + ':' + 
      (seconds < 10 ? '0' : '') + seconds;
    remainingSeconds--;
  }

  updateTimer();
  var timerInterval = setInterval(updateTimer, 1000);

  function copyVA() {
    var copyText = document.getElementById("va-number");
    copyText.select();
    copyText.setSelectionRange(0, 99999);
    navigator.clipboard.writeText(copyText.value).then(function() {
      var btnText = document.getElementById("btn-copy-text");
      var originalText = btnText.textContent;
      btnText.textContent = "<?= $this->lang->line('copied') ?>";
      setTimeout(function() {
        btnText.textContent = originalText;
      }, 2000);
    });
  }

  var orderId = <?= $order->order_id ?>;

  function checkPaymentStatus() {
    fetch('<?= base_url("payment/verify/") ?>' + orderId)
      .then(response => response.json())
      .then(data => {
        if (data.status === 'success') {
          window.location.href = '<?= base_url("payment/status/") ?>' + orderId;
        } else if (data.status === 'failed' || data.status === 'expired') {
          alert('<?= $this->lang->line("payment_failed") ?>');
          window.location.href = '<?= base_url("menu") ?>';
        }
      })
      .catch(err => console.log('Error verifying status:', err));
  }

  setInterval(checkPaymentStatus, 3000);

  function bayarMidtrans() {
    fetch('<?= base_url("payment/snap/") ?>' + orderId)
      .then(r => r.json())
      .then(data => {
        if (data.error) {
          alert('Error: ' + data.error);
          return;
        }
        snap.pay(data.token, {
          onSuccess: function(result) {
            window.location.href = '<?= base_url("payment/status/") ?>' + orderId;
          },
          onPending: function(result) {
            alert('Pembayaran pending, cek status berkala.');
          },
          onError: function(result) {
            alert('Pembayaran gagal.');
          },
          onClose: function() {
            console.log('Popup ditutup.');
          }
        });
      })
      .catch(err => alert('Gagal menghubungi server.'));
  }
</script>