<?php /* application/views/admin/payments.php */ ?>
<?php $this->data['page_title'] = lang('payments_title'); ?>

<div class="d-flex gap-2 mb-3 flex-wrap">
  <?php foreach ([
    ''        => lang('payments_filter_semua'),
    'pending' => lang('payments_filter_pending'),
    'success' => lang('payments_filter_success'),
    'failed'  => lang('payments_filter_failed'),
    'expired' => lang('payments_filter_expired'),
  ] as $s => $label): ?>
    <a href="<?= base_url('admin/payments'.($s ? '?status='.$s : '')) ?>"
       class="btn btn-sm <?= ($this->input->get('status') === $s) ? 'btn-dark' : 'btn-outline-secondary' ?>">
       <?= $label ?>
    </a>
  <?php endforeach; ?>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th><?= lang('payments_th_order') ?></th>
          <th><?= lang('payments_th_customer') ?></th>
          <th><?= lang('payments_th_meja') ?></th>
          <th><?= lang('payments_th_metode') ?></th>
          <th><?= lang('payments_th_va') ?></th>
          <th><?= lang('payments_th_total') ?></th>
          <th><?= lang('payments_th_status') ?></th>
          <th><?= lang('payments_th_aksi') ?></th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($payments)): ?>
          <tr><td colspan="8" class="text-center text-muted py-4"><?= lang('payments_belum_ada') ?></td></tr>
        <?php else: ?>
          <?php foreach ($payments as $p): ?>
          <tr>
            <td class="fw-bold">#<?= str_pad($p->order_id, 4, '0', STR_PAD_LEFT) ?></td>
            <td><?= $p->customer_name ?></td>
            <td><?= $p->table_no ?? '-' ?></td>
            <td><span class="badge bg-light text-dark"><?= strtoupper($p->method) ?></span></td>
            <td class="font-monospace small"><?= $p->va_number ?></td>
            <td class="fw-semibold">Rp <?= number_format($p->amount, 0, ',', '.') ?></td>
            <td>
              <?php $badge = ['pending'=>'warning','success'=>'success','failed'=>'danger','expired'=>'secondary'][$p->status] ?? 'secondary'; ?>
              <span class="badge bg-<?= $badge ?>"><?= lang('status_'.$p->status) ?></span>
            </td>
            <td>
              <?php if ($p->status === 'pending'): ?>
                <button class="btn btn-sm btn-success btn-confirm" data-id="<?= $p->payment_id ?>">
                  <i class="bi bi-check-lg"></i> <?= lang('payments_konfirmasi') ?>
                </button>
                <button class="btn btn-sm btn-outline-danger btn-reject" data-id="<?= $p->payment_id ?>">
                  <i class="bi bi-x-lg"></i>
                </button>
              <?php elseif ($p->status === 'success'): ?>
                <span class="text-success small"><i class="bi bi-check-circle-fill"></i> <?= lang('payments_terverifikasi') ?></span>
              <?php else: ?>
                <span class="text-muted small">—</span>
              <?php endif; ?>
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
const csrfName = '<?= $this->security->get_csrf_token_name() ?>';
const confirmMsg = '<?= addslashes(lang('payments_konfirmasi_tanya')) ?>';
const rejectMsg  = '<?= addslashes(lang('payments_tolak_tanya')) ?>';

document.querySelectorAll('.btn-confirm').forEach(btn => {
  btn.addEventListener('click', function() {
    if (!confirm(confirmMsg)) return;
    fetch('<?= base_url('admin/payments/confirm/') ?>' + this.dataset.id, {
      method: 'POST',
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: `${csrfName}=${csrf}`
    }).then(r => r.json()).then(d => { if (d.success) location.reload(); });
  });
});

document.querySelectorAll('.btn-reject').forEach(btn => {
  btn.addEventListener('click', function() {
    if (!confirm(rejectMsg)) return;
    fetch('<?= base_url('admin/payments/reject/') ?>' + this.dataset.id, {
      method: 'POST',
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: `${csrfName}=${csrf}`
    }).then(r => r.json()).then(d => { if (d.success) location.reload(); });
  });
});
</script>