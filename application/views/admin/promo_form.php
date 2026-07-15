<?php /* application/views/admin/promo_form.php */ ?>
<?php $is_edit = !empty($promo); ?>
<?php $this->data['page_title'] = $is_edit ? lang('promo_form_edit_title') : lang('promo_form_add_title'); ?>

<div class="card p-4" style="max-width:520px;">
  <form action="<?= base_url($is_edit ? 'admin/promos/update/'.$promo->promo_id : 'admin/promos/store') ?>" method="post">
    <?= form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()) ?>

    <div class="mb-3">
      <label class="form-label fw-semibold"><?= lang('promo_form_judul') ?> <span class="text-danger">*</span></label>
      <input type="text" name="title" class="form-control" required value="<?= $promo->title ?? '' ?>">
    </div>

    <div class="mb-3">
      <label class="form-label fw-semibold"><?= lang('promo_form_deskripsi') ?></label>
      <textarea name="description" class="form-control" rows="2"><?= $promo->description ?? '' ?></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label fw-semibold"><?= lang('promo_form_diskon') ?> <span class="text-danger">*</span></label>
      <div class="input-group">
        <input type="number" name="discount_pct" class="form-control" required min="1" max="100" step="0.01"
               value="<?= $promo->discount_pct ?? '' ?>">
        <span class="input-group-text">%</span>
      </div>
    </div>

    <div class="row g-3 mb-3">
      <div class="col-6">
        <label class="form-label fw-semibold"><?= lang('promo_form_mulai') ?> <span class="text-danger">*</span></label>
        <input type="date" name="start_date" class="form-control" required value="<?= $promo->start_date ?? '' ?>">
      </div>
      <div class="col-6">
        <label class="form-label fw-semibold"><?= lang('promo_form_selesai') ?> <span class="text-danger">*</span></label>
        <input type="date" name="end_date" class="form-control" required value="<?= $promo->end_date ?? '' ?>">
      </div>
    </div>

    <div class="mb-4">
      <div class="form-check form-switch">
        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive"
               <?= ($promo->is_active ?? 1) ? 'checked' : '' ?>>
        <label class="form-check-label fw-semibold" for="isActive"><?= lang('promo_form_aktifkan') ?></label>
      </div>
    </div>

    <div class="d-flex gap-2">
      <button type="submit" class="btn text-white" style="background:#8B1A1A;">
        <i class="bi bi-save me-1"></i><?= $is_edit ? lang('promo_form_simpan') : lang('promo_form_tambah') ?>
      </button>
      <a href="<?= base_url('admin/promos') ?>" class="btn btn-outline-secondary"><?= lang('promo_form_batal') ?></a>
    </div>
  </form>
</div>