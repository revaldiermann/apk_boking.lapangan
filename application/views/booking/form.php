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

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-7">
      <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-primary text-white rounded-top-4">
          <h4 class="mb-0"><i class="bi bi-check2-circle me-2"></i>Konfirmasi Booking</h4>
        </div>

        <div class="card-body p-4">
          <ul class="list-group list-group-flush mb-4">
            <li class="list-group-item">
              <strong>Lapangan:</strong> <?= $jadwal->id ?>
            </li>
            <li class="list-group-item">
              <strong>Tanggal:</strong> <?= date('d-m-Y', strtotime($jadwal->tanggal)) ?>
            </li>
            <li class="list-group-item">
              <strong>Jam:</strong> <?= date('H:i', strtotime($jadwal->jam_mulai)) ?> - <?= date('H:i', strtotime($jadwal->jam_selesai)) ?>
            </li>
          </ul>
          <form method="post" action="<?= site_url('Booking/tambah_riwayat') ?>" class="d-flex justify-content-end gap-2">
          <input type="hidden" name="id_jadwal" value="<?= $jadwal->id ?>">
          <a href="<?= site_url('Booking/list') ?>" class="btn btn-outline-secondary">
         <i class="bi bi-x-circle"></i> Batal
        </a>
        <button type="submit" class="btn btn-success">
    <i class="bi bi-calendar-check"></i> Booking Sekarang
  </button>          
</form>


        </div>
      </div>
    </div>
  </div>
</div>
