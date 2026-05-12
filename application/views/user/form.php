<div class="container py-4">
  <h4 class="mb-3"><?= isset($user) ? 'Edit' : 'Tambah' ?> User</h4>

  <form method="post">
    <div class="mb-3">
      <label for="username" class="form-label">Username</label>
      <input type="text" name="username" id="username" class="form-control" required
             value="<?= isset($user) ? $user->username : '' ?>">
    </div>

    <div class="mb-3">
      <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
      <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control" required
             value="<?= isset($user) ? $user->nama_lengkap : '' ?>">
    </div>

    <div class="mb-3">
      <label for="role" class="form-label">Role</label>
      <select name="role" id="role" class="form-control" required>
        <option value="">-- Pilih Role --</option>
        <option value="admin" <?= isset($user) && $user->role == 'admin' ? 'selected' : '' ?>>Admin</option>
        <option value="pengelola" <?= isset($user) && $user->role == 'pengelola' ? 'selected' : '' ?>>Pengelola</option>
        <option value="user" <?= isset($user) && $user->role == 'user' ? 'selected' : '' ?>>User</option>
      </select>
    </div>

    <div class="mb-3">
      <label for="password" class="form-label">Password <?= isset($user) ? '(Biarkan kosong jika tidak diubah)' : '' ?></label>
      <input type="password" name="password" id="password" class="form-control" <?= isset($user) ? '' : 'required' ?>>
    </div>

    <div class="d-flex justify-content-between">
      <a href="<?= site_url('user') ?>" class="btn btn-secondary">Kembali</a>
      <button type="submit" class="btn btn-success"><?= isset($user) ? 'Update' : 'Simpan' ?></button>
    </div>
  </form>
</div>
