<?php /* application/views/admin/menus.php */ ?>
<?php $this->data['page_title'] = lang('menus_title'); ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <span class="text-muted small"><?= count($menus) ?> <?= lang('menus_terdaftar') ?></span>
  <a href="<?= base_url('admin/menus/create') ?>" class="btn btn-sm text-white" style="background:#8B1A1A;">
    <i class="bi bi-plus-lg me-1"></i><?= lang('menus_tambah') ?>
  </a>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th><?= lang('menus_th_foto') ?></th>
          <th><?= lang('menus_th_nama') ?></th>
          <th><?= lang('menus_th_kategori') ?></th>
          <th><?= lang('menus_th_harga') ?></th>
          <th><?= lang('menus_th_promo') ?></th>
          <th><?= lang('menus_th_status') ?></th>
          <th><?= lang('menus_th_aksi') ?></th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($menus)): ?>
          <tr><td colspan="7" class="text-center text-muted py-4"><?= lang('menus_belum_ada') ?></td></tr>
        <?php else: ?>
          <?php foreach ($menus as $m): ?>
          <tr>
            <td>
              <?php if ($m->photo): ?>
                <img src="<?= base_url('assets/img/menus/'.$m->photo) ?>" style="width:48px;height:48px;object-fit:cover;border-radius:8px;">
              <?php else: ?>
                <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width:48px;height:48px;"><i class="bi bi-image text-muted"></i></div>
              <?php endif; ?>
            </td>
            <td class="fw-semibold"><?= $m->name ?></td>
            <td><span class="badge bg-light text-dark"><?= $m->category_name ?? '-' ?></span></td>
            <td>Rp <?= number_format($m->price,0,',','.') ?></td>
            <td><?= $m->promo_title ? '<span class="badge bg-warning text-dark">'.$m->promo_title.'</span>' : '<span class="text-muted small">-</span>' ?></td>
            <td>
              <div class="form-check form-switch">
                <input class="form-check-input toggle-menu" type="checkbox" data-id="<?= $m->menu_id ?>"
                       <?= $m->is_active ? 'checked' : '' ?>>
              </div>
            </td>
            <td>
              <a href="<?= base_url('admin/menus/edit/'.$m->menu_id) ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
              <a href="<?= base_url('admin/menus/delete/'.$m->menu_id) ?>" class="btn btn-sm btn-outline-danger"
                 onclick="return confirm('<?= addslashes(lang('menus_konfirmasi_hapus')) ?>')"><i class="bi bi-trash"></i></a>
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
document.querySelectorAll('.toggle-menu').forEach(el => {
  el.addEventListener('change', function() {
    fetch('<?= base_url('admin/menus/toggle/') ?>' + this.dataset.id, {
      method:'POST',
      headers:{'Content-Type':'application/x-www-form-urlencoded'},
      body:`<?= $this->security->get_csrf_token_name() ?>=${csrf}`
    });
  });
});
</script>