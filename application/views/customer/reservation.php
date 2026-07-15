<?php /* application/views/customer/reservation.php */ ?>

<div class="d-flex align-items-center gap-2 mb-3">
  <div style="width:42px;height:42px;border-radius:12px;background:linear-gradient(135deg,#6F4E37,#A9744F);display:flex;align-items:center;justify-content:center;">
    <i class="bi bi-calendar-plus text-white fs-5"></i>
  </div>
  <div>
    <h5 class="fw-bold mb-0" style="color:#4E342E;"><?= $this->lang->line('reservation_title') ?></h5>
    <small class="text-muted">Kamadhatu Coffee & Resto</small>
  </div>
</div>

<?php if ($res_code = $this->session->flashdata('res_success')): ?>
  <div class="alert border-0 mb-3 p-3" style="background:linear-gradient(135deg,#f0f9f0,#e8f5e9);border-radius:14px;">
    <div class="d-flex align-items-center gap-2 mb-1">
      <i class="bi bi-check-circle-fill text-success fs-5"></i>
      <strong><?= sprintf($this->lang->line('reservation_success'), $res_code) ?></strong>
    </div>
    <div class="small text-muted mb-3"><?= $this->lang->line('show_code') ?></div>
    <a href="<?= base_url('menu') ?>" class="btn btn-brand w-100" style="border-radius:10px;">
      <i class="bi bi-grid me-2"></i><?= $lang === 'en' ? 'View Menu' : 'Lihat Menu' ?>
    </a>
  </div>
<?php endif; ?>

<div class="card p-3 mb-3">
  <form action="<?= base_url('reservation/store') ?>" method="post">
    <?= form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()) ?>

    <!-- Nama -->
    <div class="mb-3">
      <label class="form-label fw-semibold small" style="color:#4E342E;">
        <i class="bi bi-person me-1"></i><?= $this->lang->line('your_name') ?> <span class="text-danger">*</span>
      </label>
      <input type="text" name="customer_name" class="form-control" required
             value="<?= $this->session->userdata('customer_name') ?? '' ?>"
             style="border-radius:10px;">
    </div>

    <!-- No. Telepon -->
    <div class="mb-3">
      <label class="form-label fw-semibold small" style="color:#4E342E;">
        <i class="bi bi-telephone me-1"></i><?= $this->lang->line('phone') ?>
      </label>
      <input type="tel" name="customer_phone" class="form-control" placeholder="08xxx"
             style="border-radius:10px;">
    </div>

    <!-- Tanggal & Jam -->
    <div class="row g-2 mb-3">
      <div class="col-6">
        <label class="form-label fw-semibold small" style="color:#4E342E;">
          <i class="bi bi-calendar3 me-1"></i><?= $this->lang->line('date') ?> <span class="text-danger">*</span>
        </label>
        <input type="date" name="res_date" class="form-control" required
               min="<?= date('Y-m-d') ?>" style="border-radius:10px;">
      </div>
      <div class="col-6">
        <label class="form-label fw-semibold small" style="color:#4E342E;">
          <i class="bi bi-clock me-1"></i><?= $this->lang->line('time_label') ?> <span class="text-danger">*</span>
        </label>
        <input type="time" name="res_time" class="form-control" required style="border-radius:10px;">
      </div>
    </div>

    <!-- Jumlah Tamu -->
    <div class="mb-3">
      <label class="form-label fw-semibold small" style="color:#4E342E;">
        <i class="bi bi-people me-1"></i><?= $this->lang->line('guests') ?> <span class="text-danger">*</span>
      </label>
      <input type="number" name="guests" class="form-control" min="1" max="20" required value="2"
             style="border-radius:10px;">
    </div>

    <!-- Preferensi Meja -->
    <div class="mb-3">
      <label class="form-label fw-semibold small" style="color:#4E342E;">
        <i class="bi bi-grid me-1"></i><?= $this->lang->line('table_pref') ?>
      </label>
      <select name="table_id" class="form-select" style="border-radius:10px;">
        <option value=""><?= $this->lang->line('table_optional') ?></option>
        <?php foreach ($tables as $t): ?>
          <option value="<?= $t->table_id ?>"><?= sprintf($this->lang->line('table_capacity'), $t->table_no, $t->capacity) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <!-- Catatan -->
    <div class="mb-4">
      <label class="form-label fw-semibold small" style="color:#4E342E;">
        <i class="bi bi-chat-left-text me-1"></i><?= $this->lang->line('notes') ?>
      </label>
      <textarea name="notes" class="form-control" rows="2"
                placeholder="<?= $this->lang->line('notes_placeholder') ?>"
                style="border-radius:10px;"></textarea>
    </div>

    <button type="submit" class="btn btn-brand w-100 py-2 fw-semibold" style="border-radius:12px;font-size:1rem;">
      <i class="bi bi-calendar-check me-2"></i><?= $this->lang->line('submit_reservation') ?>
    </button>
  </form>
</div>

<a href="<?= site_url() ?>" class="btn btn-outline-secondary w-100 mb-3" style="border-radius:12px;border-color:#d5b99a;color:#6F4E37;">
  <?= $this->lang->line('back') ?>
</a>