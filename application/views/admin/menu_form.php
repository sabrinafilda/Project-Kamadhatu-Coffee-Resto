<?php /* application/views/admin/menu_form.php */ ?>
<?php $is_edit = !empty($menu); ?>
<?php $this->data['page_title'] = $is_edit ? lang('menu_form_edit_title') : lang('menu_form_add_title'); ?>

<div class="card p-4" style="max-width:600px;">
  <form action="<?= base_url($is_edit ? 'admin/menus/update/'.$menu->menu_id : 'admin/menus/store') ?>" method="post" enctype="multipart/form-data">
    <?= form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()) ?>

    <div class="mb-3">
      <label class="form-label fw-semibold"><?= lang('menu_form_nama') ?> <span class="text-danger">*</span></label>
      <input type="text" name="name" class="form-control" required value="<?= $menu->name ?? '' ?>">
    </div>

    <div class="mb-3">
      <label class="form-label fw-semibold"><?= lang('menu_form_deskripsi') ?></label>
      <textarea name="description" class="form-control" rows="2"><?= $menu->description ?? '' ?></textarea>
    </div>

    <div class="row g-3 mb-3">
      <div class="col-6">
        <label class="form-label fw-semibold"><?= lang('menu_form_harga') ?> <span class="text-danger">*</span></label>
        <input type="number" name="price" class="form-control" required min="0" value="<?= $menu->price ?? '' ?>">
      </div>
      <div class="col-6">
        <label class="form-label fw-semibold"><?= lang('menu_form_kategori') ?></label>
        <select name="category_id" class="form-select">
          <option value=""><?= lang('menu_form_pilih') ?></option>
          <?php foreach ($categories as $c): ?>
            <option value="<?= $c->category_id ?>" <?= ($menu->category_id ?? '') == $c->category_id ? 'selected' : '' ?>>
              <?= $c->name ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label fw-semibold"><?= lang('menu_form_promo') ?></label>
      <select name="promo_id" class="form-select">
        <option value=""><?= lang('menu_form_tanpa_promo') ?></option>
        <?php foreach ($promos as $p): ?>
          <option value="<?= $p->promo_id ?>" <?= ($menu->promo_id ?? '') == $p->promo_id ? 'selected' : '' ?>>
            <?= $p->title ?> (<?= $p->discount_pct ?>%)
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="mb-4">
      <label class="form-label fw-semibold"><?= lang('menu_form_foto') ?></label>
      <?php if ($is_edit && $menu->photo): ?>
        <div class="mb-2">
          <img src="<?= base_url('assets/img/menus/'.$menu->photo) ?>" style="height:80px;border-radius:8px;" alt="">
        </div>
      <?php endif; ?>
      <input type="file" name="photo" class="form-control" accept="image/jpg,image/jpeg,image/png,image/webp">
      <div class="form-text"><?= lang('menu_form_foto_hint') ?></div>
    </div>

    <div class="d-flex gap-2">
      <button type="submit" class="btn text-white" style="background:#8B1A1A;">
        <i class="bi bi-save me-1"></i><?= $is_edit ? lang('menu_form_simpan') : lang('menu_form_tambah') ?>
      </button>
      <a href="<?= base_url('admin/menus') ?>" class="btn btn-outline-secondary"><?= lang('menu_form_batal') ?></a>
    </div>
  </form>
</div>