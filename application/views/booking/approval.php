<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/style.css') ?>">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>


  <div class="container py-4">
    <h4 class="mb-3">Persetujuan Booking</h4>
    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>No</th>
          <th>User</th>
          <th>Lapangan</th>
          <th>Tanggal</th>
          <th>Jam</th>
          <th>Tanggal Booking</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($booking)) : ?>
          <?php foreach ($booking as $i => $b) : ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td><?= $b->nama_user ?></td>
              <td><?= $b->nama_lapangan ?></td>
              <td><?= date('d-m-Y', strtotime($b->tanggal)) ?></td>
              <td><?= date('H:i', strtotime($b->jam_mulai)) ?> - <?= date('H:i', strtotime($b->jam_selesai)) ?></td>
              <td><?= $b->tanggal_booking ?></td>
              <td>
                <a href="<?= site_url('booking/approve/' . $b->id) ?>" class="btn btn-success btn-sm">
                  <i class="bi bi-check-circle"></i> Setujui
                </a>
                <a href="<?= site_url('booking/reject/' . $b->id) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Tolak booking ini?')">
                  <i class="bi bi-x-circle"></i> Tolak
                </a>
              </td>
            </tr>
          <?php endforeach ?>
        <?php else : ?>
          <tr>
            <td colspan="7" class="text-center">Tidak ada booking pending.</td>
          </tr>
        <?php endif ?>
      </tbody>
    </table>
  </div>


</body>
