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
<body class="bg-light">
  <div class="container py-5">
    <div class="card shadow-lg">
      <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h3 class="mb-0">Daftar Lapangan</h3>
        <a href="<?= site_url('lapangan/create') ?>" class="btn btn-light text-primary fw-bold">
          <i class="bi bi-plus-circle"></i> Tambah Lapangan
        </a>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead class="table-dark text-center">
              <tr>
                <th>id</th>
                <th>Nama</th>
                <th>Jenis</th>
                <th>Lokasi</th>
                <th>Harga per Jam</th>
                <th style="width: 160px;">Aksi</th>
              </tr>
            </thead>
            <tbody class="align-middle text-center">
              <?php foreach ($lapangan as $l): ?>
              <tr>
                <td><?= htmlspecialchars($l->id) ?></td>
                <td><?= htmlspecialchars($l->nama) ?></td>
                <td><?= htmlspecialchars($l->jenis) ?></td>
                <td><?= htmlspecialchars($l->lokasi) ?></td>
                <td>Rp<?= number_format($l->harga_per_jam, 0, ',', '.') ?></td>
                <td>
                  <div class="d-flex justify-content-center gap-2">
                    <a href="<?= site_url('lapangan/edit/' . $l->id) ?>" class="btn btn-sm btn-warning">
                      <i class="bi bi-pencil-square"></i> Edit
                    </a>

                    <!-- Hapus button trigger -->
                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal<?= $l->id ?>">
                      <i class="bi bi-trash"></i> Hapus
                    </button>
                  </div>

                  <!-- Modal Konfirmasi Hapus -->
                  <div class="modal fade" id="confirmDeleteModal<?= $l->id ?>" tabindex="-1" aria-labelledby="deleteModalLabel<?= $l->id ?>" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                      <div class="modal-content">
                        <div class="modal-header bg-danger text-white">
                          <h5 class="modal-title" id="deleteModalLabel<?= $l->id ?>">Konfirmasi Hapus</h5>
                          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body text-start">
                          Apakah kamu yakin ingin menghapus lapangan: <br><strong><?= htmlspecialchars($l->nama) ?></strong>?
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                          <a href="<?= site_url('lapangan/delete/'.$l->id) ?>" class="btn btn-danger">Hapus</a>
                        </div>
                      </div>
                    </div>
                  </div>
                  <!-- End Modal -->
                </td>
              </tr>
              <?php endforeach; ?>
              <?php if (empty($lapangan)) : ?>
              <tr>
                <td colspan="5" class="text-center text-muted">Tidak ada data lapangan.</td>
              </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
