<div class="container my-5">
  <h4 class="mb-3">Statistik Booking</h4>
  <div class="row">
    <div class="col-md-6">
      <div class="card p-3">
        <canvas id="chartLapangan"></canvas>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card p-3">
        <canvas id="chartStatus"></canvas>
      </div>
    </div>
  </div>
</div>

<script>
  // Chart Jumlah Booking per Lapangan
  const ctxLapangan = document.getElementById('chartLapangan').getContext('2d');
  new Chart(ctxLapangan, {
    type: 'bar',
    data: {
      labels: <?= json_encode($label_lapangan) ?>,
      datasets: [{
        label: 'Jumlah Booking',
        data: <?= json_encode($data_lapangan) ?>,
        backgroundColor: 'rgba(13, 110, 253, 0.7)',
        borderColor: 'rgba(13, 110, 253, 1)',
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      scales: {
        y: { beginAtZero: true }
      }
    }
  });

  // Chart Status Booking
  const ctxStatus = document.getElementById('chartStatus').getContext('2d');
  new Chart(ctxStatus, {
    type: 'pie',
    data: {
      labels: <?= json_encode($label_status) ?>,
      datasets: [{
        data: <?= json_encode($data_status) ?>,
        backgroundColor: ['#198754', '#dc3545', '#6c757d'] // approved, rejected, pending
      }]
    },
    options: {
      responsive: true
    }
  });
</script>
