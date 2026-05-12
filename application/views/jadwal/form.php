<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Form Jadwal</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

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

    .btn-secondary {
      border-radius: 8px;
    }

    .card-header {
      background-color: #28a745;
    }

    label {
      font-weight: 500;
    }
  </style>
</head>
<body>

<div class="container py-5">
  <div class="col-md-8 mx-auto">
    <div class="form-card shadow-lg p-4">
      <div class="text-center mb-4">
        <h4 class="text-light">
          <i class="bi bi-pencil-square me-2"></i>
          <?= isset($jadwal) ? 'Edit' : 'Tambah' ?> Jadwal
        </h4>
      </div>

      <form method="post">
        <div class="mb-3">
          <label class="form-label">Lapangan</label>
          <select name="lapangan_id" class="form-select" required>
            <option disabled selected>Pilih Lapangan</option>
            <?php foreach($lapangan as $l): ?>
              <option value="<?= $l->id ?>" <?= isset($jadwal) && $jadwal->lapangan_id == $l->id ? 'selected' : '' ?>>
                <?= $l->nama ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Tanggal</label>
          <input type="date" name="tanggal" class="form-control" value="<?= @$jadwal->tanggal ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Jam Mulai</label>
          <input type="time" name="jam_mulai" class="form-control" value="<?= @$jadwal->jam_mulai ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Jam Selesai</label>
          <input type="time" name="jam_selesai" class="form-control" value="<?= @$jadwal->jam_selesai ?>" required>
        </div>

        <div class="d-flex justify-content-end mt-4">
          <a href="<?= site_url('jadwal') ?>" class="btn btn-secondary me-2">
            <i class="bi bi-arrow-left"></i> Batal
          </a>
          <button type="submit" class="btn btn-success">
            <i class="bi bi-save"></i> Simpan
          </button>
        </div>
      </form>

    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
