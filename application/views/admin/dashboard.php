<?php /* application/views/admin/dashboard.php */ ?>
<?php $this->data['page_title'] = lang('sidebar_dashboard'); ?>

<?php if (in_array($current_user->role, ['superadmin', 'admin'], true)): ?>

<!-- Omzet & Menu Terjual Cards -->
<div class="row g-3 mb-4">
  <div class="col-6 col-md-3">
    <div class="stat-card" style="background:linear-gradient(135deg,#6F4E37,#A9744F);">
      <div class="small opacity-75"><?= lang('dashboard_omzet_hari_ini') ?></div>
      <div class="fs-5 fw-bold">Rp <?= number_format($revenue_today,0,',','.') ?></div>
      <div class="small opacity-75 mt-1"><i class="bi bi-cash-stack"></i></div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card" style="background:linear-gradient(135deg,#8B5E3C,#C4895A);">
      <div class="small opacity-75"><?= lang('dashboard_omzet_bulan_ini') ?></div>
      <div class="fs-5 fw-bold">Rp <?= number_format($revenue_this_month,0,',','.') ?></div>
      <div class="small opacity-75 mt-1"><i class="bi bi-graph-up"></i></div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card" style="background:linear-gradient(135deg,#A0522D,#D2874F);">
      <div class="small opacity-75"><?= lang('dashboard_menu_terjual_hari_ini') ?></div>
      <div class="fs-2 fw-bold"><?= $items_sold_today ?> <small class="fs-6 fw-normal opacity-75">pcs</small></div>
      <div class="small opacity-75 mt-1"><i class="bi bi-bag-check"></i></div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card" style="background:linear-gradient(135deg,#4E342E,#795548);">
      <div class="small opacity-75"><?= lang('dashboard_menu_terjual_bulan_ini') ?></div>
      <div class="fs-2 fw-bold"><?= $items_sold_month ?> <small class="fs-6 fw-normal opacity-75">pcs</small></div>
      <div class="small opacity-75 mt-1"><i class="bi bi-bag"></i></div>
    </div>
  </div>
</div>

<!-- Grafik Pesanan dengan toggle Harian/Bulanan -->
<div class="row g-3 mb-4">
  <div class="col-12">
    <div class="card p-3">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0" style="color:#6F4E37;"><?= lang('dashboard_grafik_pesanan') ?></h6>
        <div class="btn-group btn-group-sm">
          <button id="btnHarian" class="btn btn-sm active"
            style="background:#6F4E37;color:#fff;border-color:#6F4E37;"
            onclick="switchChart('harian')">
            <?= lang('dashboard_harian') ?>
          </button>
          <button id="btnBulanan" class="btn btn-sm btn-outline-secondary"
            style="border-color:#6F4E37;color:#6F4E37;"
            onclick="switchChart('bulanan')">
            <?= lang('dashboard_bulanan') ?>
          </button>
        </div>
      </div>
      <canvas id="mainChart" height="80"></canvas>
    </div>
  </div>
</div>

<!-- Menu Terlaris dengan filter periode -->
<div class="row g-3 mb-4">
  <div class="col-12">
    <div class="card p-3">
      <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h6 class="fw-bold mb-0" style="color:#6F4E37;"><?= lang('dashboard_menu_terlaris') ?></h6>
        <div class="d-flex gap-1 flex-wrap">
          <?php foreach ([
            'today' => lang('dashboard_hari_ini'),
            'week'  => lang('dashboard_pekan_ini'),
            'month' => lang('dashboard_bulan_ini'),
            'year'  => lang('dashboard_tahun_ini'),
            'all'   => lang('dashboard_semua'),
          ] as $key => $label): ?>
            <button class="btn btn-sm btn-filter-menu <?= $key === 'all' ? 'active-filter' : '' ?>"
              data-period="<?= $key ?>"
              style="border:1px solid #6F4E37;color:#6F4E37;border-radius:20px;padding:.2rem .75rem;font-size:.78rem;background:<?= $key === 'all' ? '#6F4E37' : 'transparent' ?>;color:<?= $key === 'all' ? '#fff' : '#6F4E37' ?>;">
              <?= $label ?>
            </button>
          <?php endforeach; ?>
        </div>
      </div>
      <div id="topMenuList">
        <?php if (empty($top_menus)): ?>
          <p class="text-muted small text-center py-3"><?= lang('dashboard_belum_ada_data') ?></p>
        <?php else: ?>
          <?php foreach ($top_menus as $i => $m): ?>
          <div class="d-flex align-items-center gap-3 py-2 <?= $i < count($top_menus)-1 ? 'border-bottom' : '' ?>">
            <span class="fw-bold" style="color:#6F4E37;min-width:20px;"><?= $i+1 ?>.</span>
            <div class="flex-grow-1 fw-semibold small"><?= $m->name ?></div>
            <span class="badge" style="background:#6F4E37;"><?= $m->total_qty ?> pcs</span>
          </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<script>
(function() {
  // Data dari PHP
  var dataHarian  = {
    labels: <?= json_encode(array_column($sales_chart, 'tgl')) ?>,
    values: <?= json_encode(array_map(fn($r)=>(float)$r->total, $sales_chart)) ?>
  };
  var dataBulanan = {
    labels: <?= json_encode(array_column($monthly_sales, 'label')) ?>,
    values: <?= json_encode(array_map(fn($r)=>(float)$r->total, $monthly_sales)) ?>
  };

  var activeChart = 'harian';
  var chartInstance = null;

  function makeGradient(ctx, area) {
    var g = ctx.createLinearGradient(0, area.top, 0, area.bottom);
    g.addColorStop(0,   'rgba(111,78,55,.35)');
    g.addColorStop(1,   'rgba(111,78,55,.02)');
    return g;
  }

  function buildChart(data) {
    if (chartInstance) chartInstance.destroy();
    var ctx = document.getElementById('mainChart');
    chartInstance = new Chart(ctx, {
      type: 'line',
      data: {
        labels: data.labels,
        datasets: [{
          data: data.values,
          borderColor: '#6F4E37',
          borderWidth: 2.5,
          pointBackgroundColor: '#6F4E37',
          pointRadius: 4,
          pointHoverRadius: 6,
          fill: true,
          backgroundColor: function(context) {
            var chart = context.chart;
            if (!chart.chartArea) return 'rgba(111,78,55,.1)';
            return makeGradient(chart.ctx, chart.chartArea);
          },
          tension: 0.4,
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { display: false },
          tooltip: {
            callbacks: {
              label: function(ctx) {
                return 'Rp ' + ctx.parsed.y.toLocaleString('id-ID');
              }
            }
          }
        },
        scales: {
          x: {
            grid: { display: false },
            ticks: { color: '#8B6347', font: { size: 11 } }
          },
          y: {
            beginAtZero: true,
            grid: { color: 'rgba(111,78,55,.08)' },
            ticks: {
              color: '#8B6347',
              font: { size: 11 },
              callback: function(v) {
                if (v >= 1000000) return 'Rp' + (v/1000000).toFixed(1) + 'jt';
                if (v >= 1000) return 'Rp' + (v/1000).toFixed(0) + 'rb';
                return 'Rp' + v;
              }
            }
          }
        }
      }
    });
  }

  window.switchChart = function(type) {
    activeChart = type;
    var btnH = document.getElementById('btnHarian');
    var btnB = document.getElementById('btnBulanan');
    if (type === 'harian') {
      btnH.style.background = '#6F4E37'; btnH.style.color = '#fff'; btnH.style.borderColor = '#6F4E37';
      btnB.style.background = 'transparent'; btnB.style.color = '#6F4E37'; btnB.style.borderColor = '#6F4E37';
      buildChart(dataHarian);
    } else {
      btnB.style.background = '#6F4E37'; btnB.style.color = '#fff'; btnB.style.borderColor = '#6F4E37';
      btnH.style.background = 'transparent'; btnH.style.color = '#6F4E37'; btnH.style.borderColor = '#6F4E37';
      buildChart(dataBulanan);
    }
  };

  // Filter menu terlaris
  document.querySelectorAll('.btn-filter-menu').forEach(function(btn) {
    btn.addEventListener('click', function() {
      document.querySelectorAll('.btn-filter-menu').forEach(function(b) {
        b.style.background = 'transparent'; b.style.color = '#6F4E37';
      });
      this.style.background = '#6F4E37'; this.style.color = '#fff';

      var period = this.dataset.period;
      fetch('<?= base_url('admin/dashboard/topMenus') ?>?period=' + period)
        .then(function(r){ return r.json(); })
        .then(function(d) {
          var list = document.getElementById('topMenuList');
          if (!d.menus || d.menus.length === 0) {
            list.innerHTML = '<p class="text-muted small text-center py-3"><?= lang('dashboard_belum_ada_data') ?></p>';
            return;
          }
          list.innerHTML = d.menus.map(function(m, i) {
            return '<div class="d-flex align-items-center gap-3 py-2 ' + (i < d.menus.length-1 ? 'border-bottom' : '') + '">' +
              '<span class="fw-bold" style="color:#6F4E37;min-width:20px;">' + (i+1) + '.</span>' +
              '<div class="flex-grow-1 fw-semibold small">' + m.name + '</div>' +
              '<span class="badge" style="background:#6F4E37;">' + m.total_qty + ' pcs</span>' +
            '</div>';
          }).join('');
        });
    });
  });

  // Init saat Chart.js ready
  var attempts = 0;
  var timer = setInterval(function() {
    attempts++;
    if (typeof Chart === 'undefined') {
      if (attempts > 60) clearInterval(timer);
      return;
    }
    clearInterval(timer);
    buildChart(dataHarian);
  }, 50);

  // Auto refresh stats
  setInterval(function() {
    fetch('<?= base_url('admin/dashboard/stats') ?>').then(function(r){ return r.json(); }).then(function(d){
      // update kalau ada elemen statPending/statProcess
    });
  }, 30000);
})();
</script>

<?php endif; ?>