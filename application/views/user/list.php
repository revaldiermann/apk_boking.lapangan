<div class="container py-4">
  <h4 class="mb-3">Kelola User</h4>
  <a href="<?= site_url('user/create') ?>" class="btn btn-primary mb-3">
    <i class="bi bi-person-plus"></i> Tambah User
  </a>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>No</th>
        <th>Username</th>
        <th>Nama Lengkap</th>
        <th>Role</th>
        <th>Dibuat</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!empty($user)) : ?>
        <?php foreach ($user as $i => $u) : ?>
          <tr>
            <td><?= $i + 1 ?></td>
            <td><?= $u->username ?></td>
            <td><?= $u->nama_lengkap ?></td>
            <td>
              <span class="badge bg-<?= $u->role == 'admin' ? 'primary' : ($u->role == 'pengelola' ? 'warning text-dark' : 'secondary') ?>">
                <?= ucfirst($u->role) ?>
              </span>
            </td>
            <td><?= date('d-m-Y H:i', strtotime($u->created_at)) ?></td>
            <td>
              <a href="<?= site_url('user/edit/' . $u->id) ?>" class="btn btn-sm btn-warning">Edit</a>
              <a href="<?= site_url('user/delete/' . $u->id) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus user ini?')">Hapus</a>
            </td>
          </tr>
        <?php endforeach ?>
      <?php else : ?>
        <tr>
          <td colspan="6" class="text-center">Belum ada user.</td>
        </tr>
      <?php endif ?>
    </tbody>
  </table>
</div>
