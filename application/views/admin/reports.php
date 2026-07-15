<?php /* application/views/admin/reports.php */ ?>
<?php $this->data['page_title'] = lang('reports_title'); ?>

<div class="card p-3 mb-4">
  <form action="<?= base_url('admin/reports') ?>" method="get" class="row g-2 align-items-end">
    <div class="col-md-4">
      <label class="form-label fw-semibold small"><?= lang('reports_dari_tanggal') ?></label>
      <input type="date" name="from" class="form-control" value="<?= $from ?>">
    </div>
    <div class="col-md-4">
      <label class="form-label fw-semibold small"><?= lang('reports_sampai_tanggal') ?></label>
      <input type="date" name="to" class="form-control" value="<?= $to ?>">
    </div>
    <div class="col-md-4 d-flex gap-2">
      <button type="submit" class="btn text-white flex-grow-1" style="background:#8B1A1A;">
        <i class="bi bi-funnel me-1"></i><?= lang('reports_filter') ?>
      </button>
      <a href="<?= base_url('admin/reports/export?from='.$from.'&to='.$to) ?>" class="btn btn-outline-success">
        <i class="bi bi-download"></i>
      </a>
    </div>
  </form>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="card p-3 text-center">
      <div class="text-muted small"><?= lang('reports_total_transaksi') ?></div>
      <div class="fs-3 fw-bold"><?= count($orders) ?></div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card p-3 text-center">
      <div class="text-muted small"><?= lang('reports_pesanan_selesai') ?></div>
      <div class="fs-3 fw-bold text-success">
        <?= count(array_filter($orders, fn($o) => $o->status === 'selesai')) ?>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card p-3 text-center">
      <div class="text-muted small"><?= lang('reports_total_pendapatan') ?></div>
      <div class="fs-4 fw-bold" style="color:#8B1A1A;">Rp <?= number_format($revenue, 0, ',', '.') ?></div>
    </div>
  </div>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0 small">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th><?= lang('reports_th_customer') ?></th>
          <th><?= lang('reports_th_meja') ?></th>
          <th><?= lang('reports_th_total') ?></th>
          <th><?= lang('reports_th_metode') ?></th>
          <th><?= lang('reports_th_status_order') ?></th>
          <th><?= lang('reports_th_status_bayar') ?></th>
          <th><?= lang('reports_th_waktu') ?></th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($orders)): ?>
          <tr><td colspan="8" class="text-center text-muted py-4"><?= lang('reports_tidak_ada_data') ?></td></tr>
        <?php else: ?>
          <?php foreach ($orders as $o): ?>
          <tr>
            <td>#<?= str_pad($o->order_id, 4, '0', STR_PAD_LEFT) ?></td>
            <td><?= $o->customer_name ?></td>
            <td><?= $o->table_no ?? '-' ?></td>
            <td class="fw-semibold">Rp <?= number_format($o->total, 0, ',', '.') ?></td>
            <td><?= $o->method ?? '-' ?></td>
            <td>
              <?php $sc = ['selesai'=>'success','diproses'=>'primary','diterima'=>'warning','dibatalkan'=>'danger'][$o->status]??'secondary'; ?>
              <span class="badge bg-<?= $sc ?>"><?= lang('status_'.$o->status) ?></span>
            </td>
            <td>
              <?php $pc = ['success'=>'success','pending'=>'warning','failed'=>'danger'][$o->pay_status??'']??'secondary'; ?>
              <span class="badge bg-<?= $pc ?>"><?= lang('status_'.($o->pay_status ?? 'pending')) ?></span>
            </td>
            <td class="text-muted"><?= date('d/m/Y H:i', strtotime($o->created_at)) ?></td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>