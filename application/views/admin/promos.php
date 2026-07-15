<?php /* application/views/admin/promos.php */ ?>
<?php $this->data['page_title'] = lang('promos_title'); ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <span class="text-muted small"><?= count($promos) ?> <?= lang('promos_terdaftar') ?></span>
  <a href="<?= base_url('admin/promos/create') ?>" class="btn btn-sm text-white" style="background:#8B1A1A;">
    <i class="bi bi-plus-lg me-1"></i><?= lang('promos_tambah') ?>
  </a>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th><?= lang('promos_th_judul') ?></th>
          <th><?= lang('promos_th_diskon') ?></th>
          <th><?= lang('promos_th_periode') ?></th>
          <th><?= lang('promos_th_status') ?></th>
          <th><?= lang('promos_th_aksi') ?></th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($promos)): ?>
          <tr><td colspan="6" class="text-center text-muted py-4"><?= lang('promos_belum_ada') ?></td></tr>
        <?php else: ?>
          <?php foreach ($promos as $p): ?>
          <tr>
            <td class="text-muted small">#<?= $p->promo_id ?></td>
            <td>
              <div class="fw-semibold"><?= $p->title ?></div>
              <div class="text-muted small"><?= $p->description ?></div>
            </td>
            <td><span class="badge bg-warning text-dark fs-6"><?= $p->discount_pct ?>%</span></td>
            <td class="small text-muted">
              <?= date('d/m/Y', strtotime($p->start_date)) ?> —
              <?= date('d/m/Y', strtotime($p->end_date)) ?>
            </td>
            <td>
              <div class="form-check form-switch">
                <input class="form-check-input toggle-promo" type="checkbox"
                       data-id="<?= $p->promo_id ?>" <?= $p->is_active ? 'checked' : '' ?>>
              </div>
            </td>
            <td>
              <a href="<?= base_url('admin/promos/edit/'.$p->promo_id) ?>" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-pencil"></i>
              </a>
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
document.querySelectorAll('.toggle-promo').forEach(el => {
  el.addEventListener('change', function() {
    fetch('<?= base_url('admin/promos/toggle/') ?>' + this.dataset.id, {
      method: 'POST',
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: `<?= $this->security->get_csrf_token_name() ?>=${csrf}`
    });
  });
});
</script>