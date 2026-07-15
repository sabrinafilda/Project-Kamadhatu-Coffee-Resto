<?php /* application/views/admin/users.php */ ?>
<?php $this->data['page_title'] = lang('users_title'); ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <span class="text-muted small"><?= count($users) ?> <?= lang('users_terdaftar') ?></span>
  <a href="<?= base_url('admin/users/create') ?>" class="btn btn-sm text-white" style="background:#8B1A1A;">
    <i class="bi bi-plus-lg me-1"></i><?= lang('users_tambah') ?>
  </a>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th><?= lang('users_th_nama') ?></th>
          <th><?= lang('users_th_email') ?></th>
          <th><?= lang('users_th_role') ?></th>
          <th><?= lang('users_th_dibuat') ?></th>
          <th><?= lang('users_th_aksi') ?></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u): ?>
        <tr>
          <td class="text-muted small"><?= $u->user_id ?></td>
          <td class="fw-semibold">
            <?= $u->name ?>
            <?php if ($u->user_id == $current_user->user_id): ?>
              <span class="badge bg-secondary ms-1"><?= lang('users_anda') ?></span>
            <?php endif; ?>
          </td>
          <td class="small"><?= $u->email ?></td>
          <td>
            <?php $roleColor = ['superadmin'=>'danger','kasir'=>'primary','dapur'=>'success'][$u->role] ?? 'secondary'; ?>
            <span class="badge bg-<?= $roleColor ?>"><?= ucfirst($u->role) ?></span>
          </td>
          <td class="text-muted small"><?= date('d/m/Y', strtotime($u->created_at)) ?></td>
          <td>
            <a href="<?= base_url('admin/users/edit/'.$u->user_id) ?>" class="btn btn-sm btn-outline-secondary">
              <i class="bi bi-pencil"></i>
            </a>
            <?php if ($u->user_id != $current_user->user_id): ?>
              <a href="<?= base_url('admin/users/delete/'.$u->user_id) ?>"
                 class="btn btn-sm btn-outline-danger"
                 onclick="return confirm('<?= addslashes(lang('users_konfirmasi_hapus')) ?>')">
                <i class="bi bi-trash"></i>
              </a>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>