<?php /* application/views/admin/orders.php */ ?>
<?php $this->data['page_title'] = lang('orders_title'); ?>

<!-- Filter -->
<div class="d-flex gap-2 mb-3 flex-wrap">
  <?php foreach ([
    ''          => lang('orders_filter_semua'),
    'diterima'  => lang('orders_filter_diterima'),
    'diproses'  => lang('orders_filter_diproses'),
    'diantar'   => lang('orders_filter_diantar'),
    'selesai'   => lang('orders_filter_selesai'),
  ] as $s => $label): ?>
    <a href="<?= base_url('admin/orders'.($s ? '?status='.$s : '')) ?>"
       class="btn btn-sm <?= ($this->input->get('status')===$s) ? 'btn-dark' : 'btn-outline-secondary' ?>"><?= $label ?></a>
  <?php endforeach; ?>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th><?= lang('orders_th_nama') ?></th>
          <th><?= lang('orders_th_meja') ?></th>
          <th><?= lang('orders_th_total') ?></th>
          <th><?= lang('orders_th_metode') ?></th>
          <th><?= lang('orders_th_status') ?></th>
          <th><?= lang('orders_th_waktu') ?></th>
          <th><?= lang('orders_th_aksi') ?></th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($orders)): ?>
          <tr><td colspan="8" class="text-center text-muted py-4"><?= lang('orders_belum_ada') ?></td></tr>
        <?php else: ?>
          <?php foreach ($orders as $o): ?>
          <tr>
            <td class="fw-bold">#<?= str_pad($o->order_id,4,'0',STR_PAD_LEFT) ?></td>
            <td><?= $o->customer_name ?></td>
            <td><?= $o->table_no ?? '-' ?></td>
            <td>Rp <?= number_format($o->total,0,',','.') ?></td>
            <td><span class="badge bg-light text-dark"><?= $o->pay_method ?? '-' ?></span></td>
            <td><span class="badge badge-status-<?= $o->status ?>"><?= lang('status_'.$o->status) ?></span></td>
            <td class="small text-muted"><?= date('d/m H:i', strtotime($o->created_at)) ?></td>
            <td>
              <a href="<?= base_url('admin/orders/detail/'.$o->order_id) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
              <div class="btn-group">
                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown"><?= lang('orders_ubah_status') ?></button>
                <ul class="dropdown-menu">
                  <?php foreach (['diproses','diantar','selesai','dibatalkan'] as $st): ?>
                    <li><a class="dropdown-item btn-status" href="#" data-id="<?= $o->order_id ?>" data-status="<?= $st ?>"><?= lang('status_'.$st) ?></a></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
const csrf = '<?= $this->security->get_csrf_hash() ?>';
const confirmMsg = '<?= addslashes(lang('orders_konfirmasi_ubah')) ?>';
document.querySelectorAll('.btn-status').forEach(btn => {
  btn.addEventListener('click', e => {
    e.preventDefault();
    if (!confirm(confirmMsg)) return;
    fetch('<?= base_url('admin/orders/status/') ?>' + btn.dataset.id, {
      method:'POST',
      headers:{'Content-Type':'application/x-www-form-urlencoded'},
      body:`status=${btn.dataset.status}&<?= $this->security->get_csrf_token_name() ?>=${csrf}`
    }).then(r=>r.json()).then(()=>location.reload());
  });
});
</script>