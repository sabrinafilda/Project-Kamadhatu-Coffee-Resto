<?php /* application/views/customer/menu.php */ ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h5 class="fw-bold mb-0" style="color:#4E342E;"><?= $this->lang->line('menu_title') ?></h5>
    <?php if (!empty($customer_name)): ?>
      <small class="text-muted"><?= sprintf($this->lang->line('hello'), $customer_name) ?></small>
    <?php endif; ?>
  </div>
  <a href="<?= base_url('cart') ?>" class="btn btn-brand position-relative" id="cart-btn" style="border-radius:12px;">
    <i class="bi bi-bag"></i>
    <span id="cart-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark <?= $cart_count > 0 ? '' : 'd-none' ?>">
      <?= $cart_count ?>
    </span>
  </a>
</div>

<!-- Pesanan Aktif Banner -->
<?php if (!empty($active_order) && !empty($active_payment)): ?>
  <div class="card mb-3 overflow-hidden position-relative" style="border-radius:14px;border-left:4px solid #6F4E37 !important;">
    <div class="card-body p-3">
      <div class="d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-3">
          <div style="width:36px;height:36px;border-radius:10px;background:#fdf6f0;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <i class="bi bi-receipt-cutoff" style="color:#6F4E37;font-size:1.1rem;"></i>
          </div>
          <div>
            <h6 class="fw-bold mb-0" style="font-size:13px;color:#4E342E;">
              <?= ($lang === 'en') ? 'Active Order #' . $active_order->order_id : 'Pesanan Aktif #' . $active_order->order_id ?>
            </h6>
            <p class="mb-0 text-muted small" style="font-size:11px;margin-top:1px;">
              <?php if ($active_payment->status === 'pending'): ?>
                <span class="badge" style="background:#fff3cd;color:#856404;font-size:10px;">Menunggu Pembayaran</span>
                <strong class="ms-1">Rp <?= number_format($active_order->total, 0, ',', '.') ?></strong>
              <?php else: ?>
                <span class="badge" style="background:#d4edda;color:#155724;font-size:10px;">Sedang Diproses</span>
              <?php endif; ?>
            </p>
          </div>
        </div>
        <?php if ($active_payment->status === 'pending'): ?>
          <a href="<?= base_url('payment/' . $active_order->order_id) ?>" class="btn btn-brand btn-sm px-3 fw-bold" style="border-radius:20px;font-size:11px;">
            <?= ($lang === 'en') ? 'Pay' : 'Bayar' ?> <i class="bi bi-chevron-right"></i>
          </a>
        <?php else: ?>
          <a href="<?= base_url('payment/status/' . $active_order->order_id) ?>" class="btn btn-sm px-3 fw-bold" style="border-radius:20px;font-size:11px;border:1px solid #6F4E37;color:#6F4E37;">
            Status <i class="bi bi-chevron-right"></i>
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
<?php endif; ?>

<!-- Search -->
<form action="<?= base_url('menu') ?>" method="get" class="mb-3">
  <div class="input-group" style="border-radius:12px;overflow:hidden;border:1px solid #e0cfc4;background:#fff;">
    <span class="input-group-text bg-white border-0"><i class="bi bi-search" style="color:#A9744F;"></i></span>
    <input type="text" name="q" class="form-control border-0" placeholder="<?= $this->lang->line('search_placeholder') ?>" value="<?= htmlspecialchars($search ?? '') ?>">
    <button class="btn btn-brand border-0" style="border-radius:0;"><?= $this->lang->line('search_btn') ?></button>
  </div>
</form>

<!-- Kategori -->
<div class="d-flex gap-2 mb-3 overflow-auto pb-1" style="scrollbar-width:none;">
  <a href="<?= base_url('menu') ?>" class="btn btn-sm text-nowrap <?= empty($active_category) ? 'btn-brand' : '' ?>"
     style="border-radius:20px;<?= empty($active_category) ? '' : 'border:1px solid #A9744F;color:#6F4E37;' ?>"><?= $this->lang->line('all_category') ?></a>
  <?php foreach ($categories as $cat): ?>
    <a href="<?= base_url('menu?category='.$cat->category_id) ?>"
       class="btn btn-sm text-nowrap <?= $active_category == $cat->category_id ? 'btn-brand' : '' ?>"
       style="border-radius:20px;<?= $active_category == $cat->category_id ? '' : 'border:1px solid #A9744F;color:#6F4E37;' ?>">
       <?= $cat->name ?>
    </a>
  <?php endforeach; ?>
</div>

<?php if (empty($menus)): ?>
  <div class="text-center text-muted py-5">
    <i class="bi bi-inbox display-4 d-block mb-3" style="color:#A9744F;opacity:.4;"></i>
    <?= $this->lang->line('menu_not_found') ?>
  </div>
<?php else: ?>
  <div class="row g-3">
    <?php foreach ($menus as $m): ?>
    <div class="col-6">
      <div class="card h-100 menu-card"
           role="button"
           data-id="<?= $m->menu_id ?>"
           data-name="<?= htmlspecialchars($m->name, ENT_QUOTES) ?>"
           data-desc="<?= htmlspecialchars($m->description ?? '', ENT_QUOTES) ?>"
           data-price="<?= $m->price ?>"
           data-final-price="<?= $m->final_price ?>"
           data-discount="<?= $m->discount_pct ?>"
           data-photo="<?= $m->photo ? base_url('assets/img/menus/'.$m->photo) : '' ?>">
        <?php if ($m->photo): ?>
          <img src="<?= base_url('assets/img/menus/'.$m->photo) ?>" alt="<?= $m->name ?>" class="menu-card-img" style="height:220px;width:100%;object-fit:cover;border-radius:14px 14px 0 0;">
        <?php else: ?>
          <div class="d-flex align-items-center justify-content-center" style="height:220px;border-radius:14px 14px 0 0;background:#fdf6f0;">
            <i class="bi bi-image" style="font-size:2.5rem;color:#A9744F;opacity:.4;"></i>
          </div>
        <?php endif; ?>
        <div class="card-body p-2">
          <?php if ($m->discount_pct > 0): ?>
            <span class="badge badge-promo mb-1">-<?= $m->discount_pct ?>%</span>
          <?php endif; ?>
          <div class="fw-semibold small mb-1" style="line-height:1.2;color:#2d1f17;"><?= $m->name ?></div>
          <?php if ($m->discount_pct > 0): ?>
            <div class="price-old small">Rp <?= number_format($m->price,0,',','.') ?></div>
            <div class="fw-bold" style="color:#6F4E37;">Rp <?= number_format($m->final_price,0,',','.') ?></div>
          <?php else: ?>
            <div class="fw-bold" style="color:#6F4E37;">Rp <?= number_format($m->price,0,',','.') ?></div>
          <?php endif; ?>
          <button class="btn btn-brand btn-sm w-100 mt-2 btn-add-cart" data-id="<?= $m->menu_id ?>" data-name="<?= $m->name ?>" style="border-radius:8px;">
            <i class="bi bi-plus-lg"></i> <?= $this->lang->line('add_to_cart') ?>
          </button>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<!-- Modal Detail Menu -->
<div class="modal fade" id="menuDetailModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius:18px;overflow:hidden;">
      <div id="detailPhotoWrap" style="height:500px;background:#fdf6f0;overflow:hidden;">
        <img id="detailPhoto" src="" alt="" style="width:100%;height:100%;object-fit:cover;object-position:center;display:none;">
        <div id="detailPhotoFallback" class="d-flex align-items-center justify-content-center" style="display:none;height:220px;">
          <i class="bi bi-image" style="font-size:3rem;color:#A9744F;opacity:.4;"></i>
        </div>
      </div>
      <div class="modal-body p-3">
        <div id="detailDiscountBadge" class="badge badge-promo mb-2 d-none"></div>
        <h5 class="fw-bold mb-1" id="detailName" style="color:#4E342E;"></h5>
        <p class="text-muted small mb-3" id="detailDesc"></p>
        <div class="d-flex align-items-baseline gap-2 mb-3">
          <span class="fs-5 fw-bold" style="color:#6F4E37;" id="detailFinalPrice"></span>
          <span class="text-muted small text-decoration-line-through d-none" id="detailOldPrice"></span>
        </div>
        <div class="d-flex gap-2">
          <button type="button" class="btn btn-outline-brand flex-fill btn-add-cart" id="detailAddBtn" style="border-radius:12px;border:1px solid #6F4E37;color:#6F4E37;">
            <i class="bi bi-plus-lg"></i> <?= $this->lang->line('add_to_cart') ?>
          </button>
          <button type="button" class="btn btn-brand flex-fill" id="detailCheckoutBtn" style="border-radius:12px;">
            <i class="bi bi-bag-check"></i> <?= ($lang === 'en') ? 'Checkout' : 'Checkout' ?>
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Toast -->
<div class="position-fixed bottom-0 start-50 translate-middle-x mb-5 pb-3" style="z-index:200;">
  <div id="cartToast" class="toast border-0 text-white" role="alert" style="background:linear-gradient(135deg,#6F4E37,#A9744F);">
    <div class="toast-body"><i class="bi bi-check-circle me-2"></i><span id="toastMsg"></span></div>
  </div>
</div>

<style>
  .menu-card { cursor:pointer; transition:transform .15s ease,box-shadow .15s ease; }
  .menu-card:hover { transform:translateY(-2px); box-shadow:0 6px 16px rgba(111,78,55,.12) !important; }
  .menu-card-img { transition: transform .25s ease; }
  .menu-card:hover .menu-card-img { transform: scale(1.04); }
</style>

<script>
const addedMsg = <?= json_encode($this->lang->line('added_to_cart')) ?>;
const csrfName = "<?= $this->security->get_csrf_token_name() ?>";
let csrfHash   = "<?= $this->security->get_csrf_hash() ?>";

function addToCart(id, name, thenGoToCheckout) {
  return fetch('<?= base_url('cart/add') ?>', {
    method: 'POST',
    headers: {'Content-Type':'application/x-www-form-urlencoded','X-Requested-With':'XMLHttpRequest'},
    body: `menu_id=${id}&qty=1&${csrfName}=${csrfHash}`
  }).then(r => r.json()).then(data => {
    if (data.csrf_hash) csrfHash = data.csrf_hash;
    const badge = document.getElementById('cart-badge');
    if (badge && data.cart_count > 0) {
      badge.textContent = data.cart_count;
      badge.classList.remove('d-none');
    }
    if (thenGoToCheckout) {
      window.location.href = "<?= base_url('checkout') ?>";
    } else {
      document.getElementById('toastMsg').textContent = addedMsg.replace('%s', name);
      new bootstrap.Toast(document.getElementById('cartToast'), {delay:2000}).show();
    }
  });
}

document.querySelectorAll('.btn-add-cart').forEach(btn => {
  btn.addEventListener('click', function(e) {
    e.stopPropagation();
    addToCart(this.dataset.id, this.dataset.name, false);
  });
});

const detailModalEl = document.getElementById('menuDetailModal');
const detailModal   = new bootstrap.Modal(detailModalEl);

document.querySelectorAll('.menu-card').forEach(card => {
  card.addEventListener('click', function() {
    const name       = this.dataset.name;
    const desc       = this.dataset.desc || 'Tidak ada deskripsi.';
    const price      = parseFloat(this.dataset.price);
    const finalPrice = parseFloat(this.dataset.finalPrice);
    const discount   = parseFloat(this.dataset.discount);
    const photo      = this.dataset.photo;
    const id         = this.dataset.id;

    document.getElementById('detailName').textContent = name;
    document.getElementById('detailDesc').textContent = desc;

    const photoImg = document.getElementById('detailPhoto');
    const fallback = document.getElementById('detailPhotoFallback');
    if (photo) {
      photoImg.src = photo; photoImg.style.display = 'block'; fallback.style.display = 'none';
    } else {
      photoImg.style.display = 'none'; fallback.style.display = 'flex';
    }

    const badge    = document.getElementById('detailDiscountBadge');
    const oldPrice = document.getElementById('detailOldPrice');
    const finalEl  = document.getElementById('detailFinalPrice');

    if (discount > 0) {
      badge.textContent = '-' + discount + '%'; badge.classList.remove('d-none');
      oldPrice.textContent = 'Rp ' + price.toLocaleString('id-ID'); oldPrice.classList.remove('d-none');
      finalEl.textContent  = 'Rp ' + finalPrice.toLocaleString('id-ID');
    } else {
      badge.classList.add('d-none'); oldPrice.classList.add('d-none');
      finalEl.textContent = 'Rp ' + price.toLocaleString('id-ID');
    }

    document.getElementById('detailAddBtn').dataset.id   = id;
    document.getElementById('detailAddBtn').dataset.name = name;
    document.getElementById('detailCheckoutBtn').dataset.id   = id;
    document.getElementById('detailCheckoutBtn').dataset.name = name;
    detailModal.show();
  });
});

document.getElementById('detailAddBtn').addEventListener('click', function() {
  addToCart(this.dataset.id, this.dataset.name, false);
  detailModal.hide();
});

document.getElementById('detailCheckoutBtn').addEventListener('click', function() {
  addToCart(this.dataset.id, this.dataset.name, true);
});
</script>