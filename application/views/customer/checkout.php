<?php /* application/views/customer/checkout.php */ ?>

<h5 class="fw-bold mb-3"><i class="bi bi-bag-check me-2"></i><?= $this->lang->line('checkout_title') ?></h5>

<!-- Ringkasan Pesanan -->
<div class="card p-3 mb-3">
  <h6 class="fw-bold mb-3"><?= $this->lang->line('order_summary') ?></h6>

  <?php foreach ($cart as $item): ?>
    <div class="d-flex justify-content-between small mb-1">
      <span><?= $item['name'] ?> × <?= $item['qty'] ?></span>
      <span>Rp <?= number_format($item['price'] * $item['qty'],0,',','.') ?></span>
    </div>
  <?php endforeach; ?>

  <hr class="my-2">

  <div class="d-flex justify-content-between small">
    <span class="text-muted"><?= $this->lang->line('subtotal') ?></span>
    <span>Rp <?= number_format($subtotal,0,',','.') ?></span>
  </div>

  <hr class="my-2">

  <div class="d-flex justify-content-between fw-bold">
    <span><?= $this->lang->line('total_pay') ?></span>
    <span style="color:var(--brand)">Rp <?= number_format($total,0,',','.') ?></span>
  </div>
</div>

<!-- Pilih Metode Pembayaran -->
<div class="card p-3 mb-3">
  <h6 class="fw-bold mb-3"><?= $this->lang->line('payment_method') ?></h6>

  <form action="<?= base_url('checkout/process') ?>" method="post">
    <?= form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()) ?>

    <div class="d-flex flex-column gap-2 mb-3">

      <!-- E-Wallet -->
      <div class="pay-card" id="card-ewallet" onclick="selectMethod('ewallet')">
        <div class="d-flex align-items-center gap-3">
          <input type="radio"
                 name="payment_method"
                 value="ewallet"
                 class="pay-radio"
                 id="r-ewallet"
                 onchange="selectMethod('ewallet')"
                 required>

          <i class="bi bi-phone pay-icon green"></i>

          <div>
            <div class="fw-semibold" style="font-size:14px;">E-Wallet</div>
            <div class="text-muted small">DANA / GoPay / OVO / ShopeePay</div>
          </div>
        </div>

        <div class="sub-options" id="sub-ewallet">
          <?php foreach (['DANA','GoPay','OVO','ShopeePay'] as $ew): ?>
            <button type="button"
                    class="sub-btn"
                    onclick="selectProvider(event,'ewallet','<?= $ew ?>')">
              <?= $ew ?>
            </button>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Transfer Bank -->
      <div class="pay-card" id="card-bank" onclick="selectMethod('bank')">
        <div class="d-flex align-items-center gap-3">
          <input type="radio"
                 name="payment_method"
                 value="transfer_bank"
                 class="pay-radio"
                 id="r-bank"
                 onchange="selectMethod('bank')">

          <i class="bi bi-bank pay-icon blue"></i>

          <div>
            <div class="fw-semibold" style="font-size:14px;">
              <?= $this->lang->line('bank_transfer') ?>
            </div>
            <div class="text-muted small">
              BCA / Mandiri / BNI / BRI / SeaBank
            </div>
          </div>
        </div>

        <div class="sub-options" id="sub-bank">
          <?php foreach (['BCA','Mandiri','BNI','BRI','SeaBank'] as $bank): ?>
            <button type="button"
                    class="sub-btn"
                    onclick="selectProvider(event,'bank','<?= $bank ?>')">
              <?= $bank ?>
            </button>
          <?php endforeach; ?>
        </div>
      </div>

    </div>

    <input type="hidden"
           name="provider_pembayaran"
           id="provider_pembayaran"
           value="">

    <div id="result-box"
         class="mb-3 p-2 rounded bg-light text-muted"
         style="font-size:13px; display:none;">
    </div>

    <button type="submit"
            class="btn btn-brand w-100 btn-lg"
            onclick="return validasiPembayaran()">
      <i class="bi bi-lock-fill me-2"></i>
      <?= $this->lang->line('pay_now') ?>
    </button>
  </form>
</div>

<a href="<?= base_url('cart') ?>" class="btn btn-outline-secondary w-100">
  <?= $this->lang->line('back_to_cart') ?>
</a>

<style>
.pay-card{
  border:1.5px solid #dee2e6;
  border-radius:10px;
  padding:1rem 1.25rem;
  cursor:pointer;
  transition:border-color .2s;
  background:#fff;
}
.pay-card.selected{
  border:2px solid #1D9E75;
  background:#f6fdf9;
}
.pay-card:hover{
  border-color:#adb5bd;
}
.pay-radio{
  width:18px;
  height:18px;
  accent-color:#1D9E75;
  cursor:pointer;
  flex-shrink:0;
}
.sub-options{
  display:none;
  flex-wrap:wrap;
  gap:8px;
  margin-top:12px;
  padding-top:12px;
  border-top:1px solid #e9ecef;
}
.sub-options.show{
  display:flex;
}
.sub-btn{
  padding:6px 16px;
  border-radius:8px;
  border:1px solid #ced4da;
  background:#f8f9fa;
  font-size:13px;
  color:#212529;
  cursor:pointer;
  transition:all .15s;
}
.sub-btn:hover{
  border-color:#1D9E75;
  background:#e8f7f2;
}
.sub-btn.active{
  background:#d4f0e6;
  border-color:#1D9E75;
  color:#085041;
  font-weight:600;
}
.pay-icon{
  font-size:22px;
  flex-shrink:0;
}
.pay-icon.green{
  color:#1D9E75;
}
.pay-icon.blue{
  color:#378ADD;
}
</style>

<script>
var activeMethod = null;
var activeProvider = {
  ewallet:null,
  bank:null
};

function selectMethod(m){
  activeMethod = m;

  ['ewallet','bank'].forEach(function(x){
    document.getElementById('card-'+x).classList.toggle('selected',x===m);
    document.getElementById('sub-'+x).classList.toggle('show',x===m);
    document.getElementById('r-'+x).checked = (x===m);
  });

  activeProvider[m] = null;
  document.getElementById('provider_pembayaran').value = '';

  document.querySelectorAll('#sub-'+m+' .sub-btn').forEach(function(b){
    b.classList.remove('active');
  });

  updateResult();
}

function selectProvider(e,m,p){
  e.stopPropagation();

  activeProvider[m] = p;
  document.getElementById('provider_pembayaran').value = p;

  document.querySelectorAll('#sub-'+m+' .sub-btn').forEach(function(b){
    b.classList.toggle('active', b.textContent.trim() === p);
  });

  updateResult();
}

function updateResult(){
  var box = document.getElementById('result-box');

  var label = {
    ewallet:'E-Wallet',
    bank:'<?= $this->lang->line("bank_transfer") ?>'
  };

  if(!activeMethod){
    box.style.display='none';
    return;
  }

  var p = activeProvider[activeMethod];

  box.style.display='block';

  box.innerHTML = p
    ? '✓ Metode: <strong>'+label[activeMethod]+'</strong> via <strong>'+p+'</strong>'
    : 'Silakan pilih penyedia '+label[activeMethod];
}

function validasiPembayaran(){
  if(!activeMethod){
    alert('Pilih metode pembayaran terlebih dahulu!');
    return false;
  }

  if(!activeProvider[activeMethod]){
    alert('Pilih penyedia pembayaran terlebih dahulu!');
    return false;
  }

  return true;
}
</script>