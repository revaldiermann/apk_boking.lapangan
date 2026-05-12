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
<div class="container mt-4">
    <h3>Jadwal Lapangan Tersedia</h3>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Lapangan</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($jadwal as $j): ?>
                <tr>
                    <td><?= $j->nama_lapangan ?></td>
                    <td><?= $j->tanggal ?></td>
                    <td><?= $j->jam_mulai ?> - <?= $j->jam_selesai ?></td>
                    <td><a href="<?= site_url('booking/create/' . $j->id) ?>" class="btn btn-success btn-sm">Bookkking</a></td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>
