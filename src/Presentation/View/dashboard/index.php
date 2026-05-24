<?php
$title = 'Admin Dashboard';
$active = 'dashboard';
require __DIR__ . '/../layouts/header.php';
?>
<?php require __DIR__ . '/../layouts/flash.php'; ?>
<div class="row">
  <div class="col-12 mb-4">
    <div class="card shadow">
      <div class="card-body">
        <form method="get" action="index.php" class="form-inline">
          <input type="hidden" name="r" value="dashboard">
          <div class="form-group mr-2">
            <label class="mr-2" for="start-date">Mulai</label>
            <input id="start-date" type="date" name="start" class="form-control" value="<?= htmlspecialchars((string) ($startDate ?? '')) ?>">
          </div>
          <div class="form-group mr-2">
            <label class="mr-2" for="end-date">Akhir</label>
            <input id="end-date" type="date" name="end" class="form-control" value="<?= htmlspecialchars((string) ($endDate ?? '')) ?>">
          </div>
          <button type="submit" class="btn btn-primary">Filter</button>
        </form>
      </div>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card border-left-primary shadow h-100 py-2">
      <div class="card-body">
        <div class="row no-gutters align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Modal Usaha</div>
            <div class="h5 mb-0 font-weight-bold text-gray-800"><b>Rp.<?= number_format((int) $summary['modal_total']) ?>,-</b></div>
          </div>
          <div class="col-auto"><i class="fas fa-wallet fa-2x"></i></div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card border-left-success shadow h-100 py-2">
      <div class="card-body">
        <div class="row no-gutters align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Uang Masuk</div>
            <div class="h5 mb-0 font-weight-bold text-gray-800"><b>Rp.<?= number_format((int) $summary['revenue_total']) ?>,-</b></div>
          </div>
          <div class="col-auto"><i class="fas fa-cash-register fa-2x"></i></div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card border-left-info shadow h-100 py-2">
      <div class="card-body">
        <div class="row no-gutters align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Barang</div>
            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format((int) $summary['item_count']) ?> Barang</div>
          </div>
          <div class="col-auto"><i class="fas fa-box fa-2x"></i></div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card border-left-warning shadow h-100 py-2">
      <div class="card-body">
        <div class="row no-gutters align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Stock</div>
            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= (int) $summary['stock_count'] ?> Produk</div>
          </div>
          <div class="col-auto"><i class="fas fa-chart-line fa-2x"></i></div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-12 mb-4">
    <div class="card shadow">
      <div class="card-body">
        <h5 class="mb-3">Grafik Penjualan</h5>
        <canvas id="salesChart" height="120"></canvas>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const chartLabels = <?= json_encode($chart['labels'] ?? []) ?>;
  const chartValues = <?= json_encode($chart['values'] ?? []) ?>;

  const ctx = document.getElementById('salesChart');
  if (ctx) {
    new Chart(ctx, {
      type: 'line',
      data: {
        labels: chartLabels,
        datasets: [{
          label: 'Total Penjualan',
          data: chartValues,
          borderColor: '#4e73df',
          backgroundColor: 'rgba(78, 115, 223, 0.1)',
          tension: 0.3,
          fill: true
        }]
      },
      options: {
        responsive: true,
        scales: {
          y: {
            beginAtZero: true
          }
        }
      }
    });
  }
</script>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
