<?php /* application/views/customer/cart.php */ ?>

<h5 class="fw-bold mb-3">
  <i class="bi bi-bag me-2"></i><?= $this->lang->line('cart_title') ?>
</h5>

<?php if (empty($cart)): ?>

  <div class="text-center text-muted py-5">
    <i class="bi bi-bag-x display-4 d-block mb-3"></i>
    <p><?= $this->lang->line('cart_empty') ?></p>

    <a href="<?= base_url('menu') ?>" class="btn btn-brand">
      <?= $this->lang->line('see_menu') ?>
    </a>
  </div>

<?php else: ?>

  <div class="d-flex flex-column gap-3 mb-4">

    <?php foreach ($cart as $item): ?>
      <div class="card p-3 d-flex flex-row align-items-center gap-3">

        <?php if ($item['photo']): ?>
          <img src="<?= base_url('assets/img/menus/'.$item['photo']) ?>"
               style="width:60px;height:60px;object-fit:cover;border-radius:8px;"
               alt="">
        <?php else: ?>
          <div class="bg-light d-flex align-items-center justify-content-center rounded"
               style="width:60px;height:60px;">
            <i class="bi bi-image text-muted"></i>
          </div>
        <?php endif; ?>

        <div class="flex-grow-1">
          <div class="fw-semibold small"><?= $item['name'] ?></div>
          <div class="text-danger small fw-bold">
            Rp <?= number_format($item['price'],0,',','.') ?>
          </div>
        </div>

        <div class="d-flex align-items-center gap-2">
          <button class="btn btn-sm btn-outline-secondary btn-qty"
                  data-id="<?= $item['menu_id'] ?>"
                  data-action="minus">−</button>

          <span class="fw-bold qty-val"><?= $item['qty'] ?></span>

          <button class="btn btn-sm btn-outline-secondary btn-qty"
                  data-id="<?= $item['menu_id'] ?>"
                  data-action="plus">+</button>
        </div>

      </div>
    <?php endforeach; ?>

  </div>

  <!-- Ringkasan Tanpa Pajak -->
  <div class="card p-3 mb-3">

    <div class="d-flex justify-content-between mb-1">
      <span class="text-muted"><?= $this->lang->line('subtotal') ?></span>
      <span>Rp <?= number_format($subtotal,0,',','.') ?></span>
    </div>

    <hr class="my-2">

    <div class="d-flex justify-content-between fw-bold">
      <span><?= $this->lang->line('total') ?></span>
      <span style="color:var(--brand)">
        Rp <?= number_format($total,0,',','.') ?>
      </span>
    </div>

  </div>

  <a href="<?= base_url('checkout') ?>"
     class="btn btn-brand w-100 btn-lg mb-2">
    <i class="bi bi-arrow-right-circle me-2"></i>
    <?= $this->lang->line('proceed_payment') ?>
  </a>

  <a href="<?= base_url('cart/clear') ?>"
     class="btn btn-outline-danger w-100">
    <?= $this->lang->line('clear_cart') ?>
  </a>

<?php endif; ?>

<script>
const csrf = '<?= $this->security->get_csrf_hash() ?>';
const csrfName = '<?= $this->security->get_csrf_token_name() ?>';

document.querySelectorAll('.btn-qty').forEach(btn => {
  btn.addEventListener('click', function() {

    const id = this.dataset.id;
    const action = this.dataset.action;

    const qtyEl = this.closest('.d-flex').querySelector('.qty-val');

    let qty = parseInt(qtyEl.textContent) + (action === 'plus' ? 1 : -1);

    fetch('<?= base_url('cart/update') ?>', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded'
      },
      body: `menu_id=${id}&qty=${qty}&${csrfName}=${csrf}`
    })
    .then(r => r.json())
    .then(d => {
      if (qty <= 0) {
        location.reload();
      } else {
        qtyEl.textContent = qty;
      }
    });

  });
});
</script>