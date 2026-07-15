<?php /* application/views/admin/reservations.php */ ?>
<?php $this->data['page_title'] = lang('reservations_title'); ?>

<div class="d-flex gap-2 mb-3">
  <?php foreach ([
    ''           => lang('reservations_filter_semua'),
    'pending'    => lang('reservations_filter_pending'),
    'confirmed'  => lang('reservations_filter_confirmed'),
    'cancelled'  => lang('reservations_filter_cancelled'),
  ] as $s => $label): ?>
    <a href="<?= base_url('admin/reservations'.($s ? '?status='.$s : '')) ?>"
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
          <th>#</th>
          <th><?= lang('reservations_th_nama') ?></th>
          <th><?= lang('reservations_th_hp') ?></th>
          <th><?= lang('reservations_th_meja') ?></th>
          <th><?= lang('reservations_th_tanggal') ?></th>
          <th><?= lang('reservations_th_tamu') ?></th>
          <th><?= lang('reservations_th_status') ?></th>
          <th><?= lang('reservations_th_aksi') ?></th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($reservations)): ?>
          <tr><td colspan="8" class="text-center text-muted py-4"><?= lang('reservations_belum_ada') ?></td></tr>
        <?php else: ?>
          <?php foreach ($reservations as $r): ?>
          <tr>
            <td class="text-muted small">KMD-<?= str_pad($r->reservation_id, 5, '0', STR_PAD_LEFT) ?></td>
            <td class="fw-semibold"><?= $r->customer_name ?></td>
            <td class="small"><?= $r->customer_phone ?: '-' ?></td>
            <td><?= $r->table_no ?? '<span class="text-muted">'.lang('reservations_belum_dipilih').'</span>' ?></td>
            <td class="small">
              <?= date('d/m/Y', strtotime($r->res_date)) ?><br>
              <span class="text-muted"><?= substr($r->res_time, 0, 5) ?> WIB</span>
            </td>
            <td><?= $r->guests ?> <?= lang('reservations_orang') ?></td>
            <td>
              <?php $badge = ['pending'=>'warning text-dark','confirmed'=>'success','cancelled'=>'danger'][$r->status] ?? 'secondary'; ?>
              <span class="badge bg-<?= $badge ?>"><?= lang('status_'.$r->status) ?></span>
            </td>
            <td>
              <?php if ($r->status === 'pending'): ?>
                <button class="btn btn-sm btn-success btn-confirm-res" data-id="<?= $r->reservation_id ?>">
                  <i class="bi bi-check-lg"></i>
                </button>
                <button class="btn btn-sm btn-outline-danger btn-cancel-res" data-id="<?= $r->reservation_id ?>">
                  <i class="bi bi-x-lg"></i>
                </button>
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
const cancelMsg = '<?= addslashes(lang('reservations_konfirmasi_batal')) ?>';

document.querySelectorAll('.btn-confirm-res').forEach(btn => {
  btn.addEventListener('click', function() {
    fetch('<?= base_url('admin/reservations/confirm/') ?>' + this.dataset.id, {
      method: 'POST', headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: `${csrfName}=${csrf}`
    }).then(r => r.json()).then(() => location.reload());
  });
});

document.querySelectorAll('.btn-cancel-res').forEach(btn => {
  btn.addEventListener('click', function() {
    if (!confirm(cancelMsg)) return;
    fetch('<?= base_url('admin/reservations/cancel/') ?>' + this.dataset.id, {
      method: 'POST', headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: `${csrfName}=${csrf}`
    }).then(r => r.json()).then(() => location.reload());
  });
});
</script>