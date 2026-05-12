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
<div class="container py-5">
  <div class="card shadow-lg border-0 rounded-4">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center rounded-top-4">
      <h4 class="mb-0"><i class="bi bi-calendar-event me-2"></i>Daftar Jadwal</h4>
      <a href="<?= site_url('jadwal/create') ?>" class="btn btn-light text-primary fw-semibold">
        <i class="bi bi-plus-circle me-1"></i> Tambah Jadwal
      </a>
    </div>
    
    <div class="card-body p-4">
      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center">
          <thead class="table-light">
            <tr class="align-middle">
              <th>No</th>
              <th>Lapangan</th>
              <th>Tanggal</th>
              <th>Jam Mulai</th>
              <th>Jam Selesai</th>
              <th>status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; foreach($jadwal as $j): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= $j->lapangan_id ?></td>
                <td><?= date('d-m-Y', strtotime($j->tanggal)) ?></td>
                <td><?= date('H:i', strtotime($j->jam_mulai)) ?></td>
                <td><?= date('H:i', strtotime($j->jam_selesai)) ?></td>
                <td><?= $j->status ?></td>
                <td>
                  <a href="<?= site_url('jadwal/edit/'.$j->id) ?>" class="btn btn-sm btn-outline-warning me-1">
                    <i class="bi bi-pencil-square"></i>
                  </a>
                  <a href="<?= site_url('jadwal/delete/'.$j->id) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus?')">
                    <i class="bi bi-trash"></i> 
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
</body>


