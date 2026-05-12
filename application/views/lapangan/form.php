<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Form Lapangan</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>"> 
<link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/style.css') ?>">

  <style>
    body {
      background-color: #102f24;
      font-family: 'Segoe UI', sans-serif;
    }

    .form-card {
      background-color: #1c3f33;
      border-radius: 12px;
      color: white;
    }

    .form-control,
    .form-select {
      border-radius: 8px;
    }

    .form-control:focus,
    .form-select:focus {
      box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
      border-color: #28a745;
    }

    .btn-success {
      background-color: #28a745;
      border: none;
    }

    .btn-success:hover {
      background-color: #218838;
    }

    label {
      font-weight: 500;
    }
  </style>
</head>
<body>

<div class="container mt-5">
  <div class="col-md-8 mx-auto">
    <div class="p-4 shadow form-card">
      <h3 class="text-center mb-4 text-light"><?= isset($lapangan) ? 'Edit' : 'Tambah' ?> Lapangan</h3>

      <form method="post">
        <div class="mb-3">
          <label for="id">ID Lapangan</label>
          <input type="number" name="id" class="form-control" value="<?= isset($lapangan) ? $lapangan->id : '' ?>" required>
        </div>

        <div class="mb-3">
          <label for="nama">Nama Lapangan</label>
          <input type="text" name="nama" class="form-control" value="<?= isset($lapangan) ? $lapangan->nama : '' ?>" required>
        </div>

        <div class="mb-3">
          <label for="jenis">Jenis</label>
          <select name="jenis" class="form-select" required>
            <option value="">--Pilih Jenis--</option>
            <option value="Futsal" <?= isset($lapangan) && $lapangan->jenis == 'Futsal' ? 'selected' : '' ?>>Futsal</option>
            <option value="Badminton" <?= isset($lapangan) && $lapangan->jenis == 'Badminton' ? 'selected' : '' ?>>Badminton</option>
            <option value="Basket" <?= isset($lapangan) && $lapangan->jenis == 'Basket' ? 'selected' : '' ?>>Basket</option>
          </select>
        </div>

        <div class="mb-3">
          <label for="lokasi">Lokasi</label>
          <input type="text" name="lokasi" class="form-control" value="<?= isset($lapangan) ? $lapangan->lokasi : '' ?>" required>
        </div>

        <div class="mb-3">
          <label for="harga_per_jam">Harga per Jam</label>
          <input type="number" name="harga_per_jam" class="form-control" value="<?= isset($lapangan) ? $lapangan->harga_per_jam : '' ?>" required>
        </div>

        <div class="d-flex justify-content-between">
          <button type="submit" class="btn btn-success px-4">Simpan</button>
          <a href="<?= site_url('lapangan') ?>" class="btn btn-secondary px-4">Kembali</a>
        </div>
      </form>

    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
