<?php /* application/views/admin/qr.php */ ?>
<?php $this->data['page_title'] = lang('qr_title'); ?>

<p class="text-muted small mb-3"><?= lang('qr_deskripsi') ?></p>

<div class="row g-3">
  <?php foreach ($tables as $t): ?>
  <div class="col-6 col-md-4 col-lg-3">
    <div class="card p-3 text-center">
      <div class="fw-bold mb-2"><?= lang('qr_meja') ?> <?= $t->table_no ?></div>
      <div class="text-muted small mb-2"><?= lang('qr_kapasitas') ?>: <?= $t->capacity ?> <?= lang('qr_orang') ?></div>
      <div id="qr-<?= $t->table_id ?>" class="mx-auto mb-3" style="width:140px;height:140px;"></div>
      <div class="d-flex gap-2 justify-content-center">
        <button class="btn btn-sm btn-outline-secondary btn-print" data-id="<?= $t->table_id ?>" data-no="<?= $t->table_no ?>">
          <i class="bi bi-printer"></i> <?= lang('qr_print') ?>
        </button>
        <button class="btn btn-sm btn-outline-primary btn-download" data-id="<?= $t->table_id ?>" data-no="<?= $t->table_no ?>">
          <i class="bi bi-download"></i>
        </button>
        <button class="btn btn-sm btn-outline-danger btn-regen" data-id="<?= $t->table_id ?>">
          <i class="bi bi-arrow-repeat"></i>
        </button>
      </div>
      <a href="<?= base_url('scan/'.$t->qr_token) ?>" target="_blank" class="text-muted mt-2 d-block" style="font-size:.65rem;word-break:break-all;" id="url-<?= $t->table_id ?>">
        <?= base_url('scan/'.$t->qr_token) ?>
      </a>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
const tables = <?= json_encode(array_map(fn($t) => [
  'id'  => $t->table_id,
  'no'  => $t->table_no,
  'url' => base_url('scan/'.$t->qr_token),
], $tables)) ?>;
const csrf     = '<?= $this->security->get_csrf_hash() ?>';
const csrfName = '<?= $this->security->get_csrf_token_name() ?>';
const msgNotReady = '<?= addslashes(lang('qr_belum_siap')) ?>';
const msgRegen    = '<?= addslashes(lang('qr_konfirmasi_regen')) ?>';
const msgScan     = '<?= addslashes(lang('qr_scan_untuk_pesan')) ?>';
const labelMeja   = '<?= addslashes(lang('qr_meja')) ?>';

tables.forEach(t => {
  new QRCode(document.getElementById('qr-' + t.id), {
    text: t.url, width: 140, height: 140,
    colorDark: '#6F4E37', colorLight: '#ffffff',
    correctLevel: QRCode.CorrectLevel.H
  });
});

document.querySelectorAll('.btn-print').forEach(btn => {
  btn.addEventListener('click', function() {
    const id  = this.dataset.id;
    const no  = this.dataset.no;
    const url = document.getElementById('url-' + id).textContent.trim();
    const win = window.open('', '_blank');
    win.document.write(`
      <html><head><title>QR ${labelMeja} ${no}</title></head><body style="text-align:center;padding:40px;">
      <h2>Kamadhatu — ${labelMeja} ${no}</h2>
      <div id="qr" style="display:inline-block;margin:20px auto;"></div>
      <p style="font-size:12px;">${url}</p>
      <p style="font-size:11px;color:#999;">${msgScan}</p>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"><\/script>
      <script>
        new QRCode(document.getElementById('qr'),{text:'${url}',width:200,height:200,colorDark:'#6F4E37'});
        setTimeout(()=>window.print(), 800);
      <\/script>
      </body></html>
    `);
  });
});

document.querySelectorAll('.btn-download').forEach(btn => {
  btn.addEventListener('click', function() {
    const id = this.dataset.id;
    const no = this.dataset.no;
    const el = document.getElementById('qr-' + id);
    const canvas = el.querySelector('canvas');
    if (!canvas) { alert(msgNotReady); return; }
    const link = document.createElement('a');
    link.download = `qr-meja-${no}.png`;
    link.href = canvas.toDataURL('image/png');
    link.click();
  });
});

document.querySelectorAll('.btn-regen').forEach(btn => {
  btn.addEventListener('click', function() {
    if (!confirm(msgRegen)) return;
    const id = this.dataset.id;
    fetch('<?= base_url('admin/qr/regenerate/') ?>' + id, {
      method: 'POST',
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: `${csrfName}=${csrf}`
    }).then(r => r.json()).then(d => {
      if (d.success) {
        document.getElementById('url-' + id).textContent = d.url;
        const el = document.getElementById('qr-' + id);
        el.innerHTML = '';
        new QRCode(el, {text: d.url, width: 140, height: 140, colorDark: '#6F4E37'});
      }
    });
  });
});
</script>