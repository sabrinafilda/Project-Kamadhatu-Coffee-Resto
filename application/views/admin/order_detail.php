<?php /* application/views/admin/order_detail.php */ ?>
<?php $this->data['page_title'] = lang('order_detail_title').' #'.str_pad($order->order_id,4,'0',STR_PAD_LEFT); ?>

<div class="row g-3">
  <!-- Info Pesanan -->
  <div class="col-md-5">
    <div class="card p-3 mb-3">
      <h6 class="fw-bold mb-3"><i class="bi bi-receipt me-2"></i><?= lang('order_detail_info_pesanan') ?></h6>
      <table class="table table-sm table-borderless mb-0 small">
        <tr><th class="text-muted fw-normal"><?= lang('order_detail_no_pesanan') ?></th><td class="fw-bold">#<?= str_pad($order->order_id,4,'0',STR_PAD_LEFT) ?></td></tr>
        <tr><th class="text-muted fw-normal"><?= lang('order_detail_customer') ?></th><td><?= $order->customer_name ?></td></tr>
        <tr><th class="text-muted fw-normal"><?= lang('order_detail_meja') ?></th><td><?= $order->table_id ? lang('order_detail_meja_prefix').' '.$order->table_id : '-' ?></td></tr>
        <tr><th class="text-muted fw-normal"><?= lang('order_detail_waktu') ?></th><td><?= date('d/m/Y H:i', strtotime($order->created_at)) ?></td></tr>
        <tr><th class="text-muted fw-normal"><?= lang('order_detail_status') ?></th>
          <td>
            <?php $sc = ['selesai'=>'success','diproses'=>'primary','diterima'=>'warning text-dark','diantar'=>'info','dibatalkan'=>'danger'][$order->status]??'secondary'; ?>
            <span class="badge bg-<?= $sc ?>"><?= lang('status_'.$order->status) ?></span>
          </td>
        </tr>
      </table>
    </div>

    <!-- Update Status -->
    <div class="card p-3">
      <h6 class="fw-bold mb-3"><i class="bi bi-arrow-repeat me-2"></i><?= lang('order_detail_update_status') ?></h6>
      <div class="d-flex flex-column gap-2">
        <?php foreach (['diproses'=>['primary','fire'],'diantar'=>['info','truck'],'selesai'=>['success','check-circle'],'dibatalkan'=>['danger','x-circle']] as $st => [$color,$icon]): ?>
          <button class="btn btn-outline-<?= $color ?> btn-status text-start"
                  data-id="<?= $order->order_id ?>" data-status="<?= $st ?>"
                  <?= $order->status === $st ? 'disabled' : '' ?>>
            <i class="bi bi-<?= $icon ?> me-2"></i><?= lang('status_'.$st) ?>
          </button>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- Item Pesanan -->
  <div class="col-md-7">
    <div class="card p-3">
      <h6 class="fw-bold mb-3"><i class="bi bi-bag me-2"></i><?= lang('order_detail_item_pesanan') ?></h6>
      <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th><?= lang('order_detail_th_menu') ?></th>
              <th class="text-center"><?= lang('order_detail_th_qty') ?></th>
              <th class="text-end"><?= lang('order_detail_th_harga') ?></th>
              <th class="text-end"><?= lang('order_detail_th_subtotal') ?></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($order->items as $item): ?>
            <tr>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <?php if ($item->photo): ?>
                    <img src="<?= base_url('assets/img/menus/'.$item->photo) ?>" style="width:36px;height:36px;object-fit:cover;border-radius:6px;">
                  <?php endif; ?>
                  <span class="small fw-semibold"><?= $item->name ?></span>
                </div>
              </td>
              <td class="text-center"><?= $item->qty ?></td>
              <td class="text-end small">Rp <?= number_format($item->price,0,',','.') ?></td>
              <td class="text-end small fw-semibold">Rp <?= number_format($item->subtotal,0,',','.') ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot class="table-light">
            <tr><td colspan="3" class="text-end text-muted small"><?= lang('order_detail_subtotal') ?></td><td class="text-end small">Rp <?= number_format($order->subtotal,0,',','.') ?></td></tr>
            <tr><td colspan="3" class="text-end text-muted small"><?= lang('order_detail_pajak') ?> (<?= $order->tax_pct ?>%)</td><td class="text-end small">Rp <?= number_format($order->tax_amount,0,',','.') ?></td></tr>
            <tr><td colspan="3" class="text-end fw-bold"><?= lang('order_detail_total') ?></td><td class="text-end fw-bold" style="color:#8B1A1A;">Rp <?= number_format($order->total,0,',','.') ?></td></tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>
</div>

<div class="mt-3">
  <a href="<?= base_url('admin/orders') ?>" class="btn btn-outline-secondary"><?= lang('order_detail_kembali') ?></a>
</div>

<script>
const csrf = '<?= $this->security->get_csrf_hash() ?>';
const confirmPrefix = '<?= addslashes(lang('order_detail_konfirmasi_status')) ?>';
document.querySelectorAll('.btn-status').forEach(btn => {
  btn.addEventListener('click', function() {
    if (!confirm(confirmPrefix + ' "' + this.dataset.status + '"?')) return;
    fetch('<?= base_url('admin/orders/status/') ?>' + this.dataset.id, {
      method: 'POST',
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: `status=${this.dataset.status}&<?= $this->security->get_csrf_token_name() ?>=${csrf}`
    }).then(r => r.json()).then(d => { if (d.success) location.reload(); });
  });
});
</script>