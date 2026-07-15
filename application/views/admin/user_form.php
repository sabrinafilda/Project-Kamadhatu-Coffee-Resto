<?php /* application/views/admin/user_form.php */ ?>
<?php $is_edit = !empty($user); ?>
<?php $this->data['page_title'] = $is_edit ? lang('user_form_edit_title') : lang('user_form_add_title'); ?>

<div class="card p-4" style="max-width:480px;">
  <form action="<?= base_url($is_edit ? 'admin/users/update/'.$user->user_id : 'admin/users/store') ?>" method="post">
    <?= form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()) ?>

    <div class="mb-3">
      <label class="form-label fw-semibold"><?= lang('user_form_nama') ?> <span class="text-danger">*</span></label>
      <input type="text" name="name" class="form-control" required value="<?= $user->name ?? '' ?>">
    </div>

    <div class="mb-3">
      <label class="form-label fw-semibold"><?= lang('user_form_email') ?> <span class="text-danger">*</span></label>
      <input type="email" name="email" class="form-control" required value="<?= $user->email ?? '' ?>">
    </div>

    <div class="mb-3">
      <label class="form-label fw-semibold">
        <?= lang('user_form_password') ?>
        <?= $is_edit ? '<span class="text-muted small">'.lang('user_form_password_hint').'</span>' : '<span class="text-danger">*</span>' ?>
      </label>
      <input type="password" name="password" class="form-control"
             <?= $is_edit ? '' : 'required' ?>
             placeholder="<?= lang('user_form_password_placeholder') ?>"
             autocomplete="new-password">
    </div>

    <div class="mb-4">
      <label class="form-label fw-semibold"><?= lang('user_form_role') ?> <span class="text-danger">*</span></label>
      <select name="role" class="form-select" required>
        <?php foreach ([
          'admin'  => lang('user_form_role_admin'),
          'kasir'  => lang('user_form_role_kasir'),
          'dapur'  => lang('user_form_role_dapur'),
        ] as $val => $label): ?>
          <option value="<?= $val ?>" <?= ($user->role ?? '') === $val ? 'selected' : '' ?>>
            <?= $label ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="d-flex gap-2">
      <button type="submit" class="btn text-white" style="background:#8B1A1A;">
        <i class="bi bi-save me-1"></i><?= $is_edit ? lang('user_form_simpan') : lang('user_form_tambah') ?>
      </button>
      <a href="<?= base_url('admin/users') ?>" class="btn btn-outline-secondary"><?= lang('user_form_batal') ?></a>
    </div>
  </form>
</div>