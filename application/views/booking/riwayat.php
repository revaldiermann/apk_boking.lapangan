<head>
  <link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/style.css') ?>">
</head>
<div class="container py-4">
  <h3 class="mb-3">Riwayat Booking</h3>
  <table class="table table-bordered table-striped">
    <thead class="table-light">
      <tr>
        <th>No</th>
        <th>Lapangan</th>
        <th>Tanggal</th>
        <th>Jam</th>
        <th>Status</th>
        <th>Alasan Penolakan</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!empty($data_riwayat)) : ?>
        <?php foreach ($data_riwayat as $i => $b) : ?>
          <tr>
            <td><?= $i + 1 ?></td>
            <td><?= $b->nama_lapangan ?></td>
            <td><?= date('d-m-Y', strtotime($b->tanggal)) ?></td>
            <td><?= date('H:i', strtotime($b->jam_mulai)) ?> - <?= date('H:i', strtotime($b->jam_selesai)) ?></td>
            <td>
              <span class="badge bg-<?=
                                    $b->status == 'approved' ? 'success' : ($b->status == 'rejected' ? 'danger' : 'secondary') ?>">
                <?= ucfirst($b->status) ?>
              </span>
            </td>
            <td>
              <?php if ($b->status == 'ditolak' && !empty($b->alasan_ditolak)) : ?>
                <span class="text-danger"><?= $b->alasan_ditolak ?></span>
              <?php else : ?>
                <em class="text-muted">-</em>
              <?php endif ?>
            </td>
          </tr>
        <?php endforeach ?>
      <?php else : ?>
        <tr>
          <td colspan="6" class="text-center">Belum ada riwayat booking.</td>
        </tr>
      <?php endif ?>
    </tbody>
  </table>
</div>
