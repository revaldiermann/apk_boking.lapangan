<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Buat Akun</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

  <style>
    body {
      background-color: rgb(33,37,41);
      background-image: url(https://i.pinimg.com/736x/dc/e7/bf/dce7bf18806d3ea9f0dd1a272b46859f.jpg);
      background-repeat: no-repeat;
        background-size: cover;
    background-position: center;
    position: relative;
      font-family: 'Poppins', sans-serif;
    }

    .scroll-text {
      white-space: nowrap;
      display: inline-block;
      animation: scroll-left 12s linear infinite;
    }

    @keyframes scroll-left {
      0% { transform: translateX(100%); }
      100% { transform: translateX(-100%); }
    }

    .card {
      border-radius: 15px;
    }

    .form-control,
    .form-select {
      border-radius: 10px;
    }

    .btn {
      border-radius: 10px;
    }

    .scroll-banner {
      background: #212529;
      color: #fff;
      padding: 10px 0;
      overflow: hidden;
      font-weight: 500;
    }
  </style>
</head>
<body>

  <!-- Teks berjalan -->
  <div class="scroll-banner">
    <div class="container">
      <div class="scroll-text">
        🎉 Daftar sekarang untuk booking lapangan olahraga favoritmu! ⚽🏸🏀 #Cepat #Mudah #Aman
      </div>
    </div>
  </div>

  <!-- Form Registrasi -->
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="card shadow bg-dark">
          <div class="card-body">
            <h4 class="card-title text-center mb-4 text-primary fw-bold">REGISTER</h4>

            <!-- Error message -->
            <?php if ($this->session->flashdata('error')): ?> 
              <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div> 
            <?php endif; ?> 

            <form method="post" action="<?= site_url('auth/register') ?>">
              <div class="mb-3">
                <label for="nama_lengkap" class="form-label text-light">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control" required>
              </div>

              <div class="mb-3">
                <label for="username" class="form-label text-light">Username</label>
                <input type="text" name="username" id="username" class="form-control" required>
              </div>

              <div class="mb-3">
                <label for="password" class="form-label text-light">Password</label>
                <input type="password" name="password" id="password" class="form-control" required>
              </div>

              <div class="mb-3">
                <label for="role" class="form-label text-light">Role</label>
                <select name="role" id="role" class="form-select" required>
                  <option value="">Pilih Role</option>
                  <option value="admin">Admin</option>
                  <option value="user">User</option>
                  <option value="pengelola">Pengelola</option>
                </select>
              </div>

              <button type="submit" class="btn btn-primary w-100">Daftar</button>

              <div class="text-center mt-3">
                <a href="<?= site_url('auth/login') ?>" class="btn btn-outline-secondary w-100">Kembali ke Login</a>
              </div>
            </form>

          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
