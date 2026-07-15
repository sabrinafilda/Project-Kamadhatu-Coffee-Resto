<?php /* application/views/customer/payment_status.php */ ?>
<div class="text-center py-4">
  <?php if ($payment && $payment->status === 'success'): ?>
    <div class="text-success mb-3"><i class="bi bi-check-circle-fill" style="font-size:5rem;"></i></div>
    <h4 class="fw-bold text-success"><?= $this->lang->line('payment_success') ?></h4>
    <p class="text-muted"><?= $this->lang->line('payment_processing') ?></p>
  <?php else: ?>
    <div class="text-warning mb-3"><i class="bi bi-clock-history" style="font-size:5rem;"></i></div>
    <h4 class="fw-bold"><?= $this->lang->line('waiting_confirm') ?></h4>
    <p class="text-muted"><?= $this->lang->line('payment_verifying') ?></p>
  <?php endif; ?>
</div>
<div class="card p-3 mb-3">
  <h6 class="fw-bold mb-3"><?= $this->lang->line('invoice_detail') ?></h6>
  <div class="d-flex justify-content-between mb-1 small"><span class="text-muted"><?= $this->lang->line('order_no') ?></span><span class="fw-bold">#<?= str_pad($order->order_id,5,'0',STR_PAD_LEFT) ?></span></div>
  <div class="d-flex justify-content-between mb-1 small"><span class="text-muted"><?= $this->lang->line('name') ?></span><span><?= $order->customer_name ?></span></div>
<div class="d-flex justify-content-between mb-1 small">
    <span class="text-muted"><?= $this->lang->line('table') ?></span>
    <span><?= $this->session->userdata('table_no') ?: '-' ?></span>
</div>
  <div class="d-flex justify-content-between mb-1 small"><span class="text-muted"><?= $this->lang->line('time') ?></span><span><?= date('d/m/Y H:i', strtotime($order->created_at)) ?></span></div>
  <hr class="my-2">
  <?php foreach ($order->items as $item): ?>
    <div class="d-flex justify-content-between small mb-1">
      <span><?= $item->name ?> × <?= $item->qty ?></span>
      <span>Rp <?= number_format($item->subtotal,0,',','.') ?></span>
    </div>
  <?php endforeach; ?>
  <hr class="my-2">
  <div class="d-flex justify-content-between fw-bold"><span><?= $this->lang->line('total') ?></span><span style="color:var(--brand)">Rp <?= number_format($order->total,0,',','.') ?></span></div>
</div>
<a href="<?= base_url('menu') ?>" class="btn btn-brand w-100"><i class="bi bi-arrow-left-circle me-2"></i><?= $this->lang->line('back_to_menu') ?></a>