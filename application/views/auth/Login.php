<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Login - Booking Lapangan</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Google Font (optional) -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">

  <style>
    body {
      /* background: linear-gradient(135deg, #0d6efd, #6610f2); */
      background-image: url('https://i.pinimg.com/736x/a3/d6/af/a3d6af25d9a9baf0021add53f3f14ffa.jpg');
      background-repeat: no-repeat;
      background-size: cover;
      background-position: center;
      position: relative;
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: "poppins", sans-serif;
      font-weight: 400;
      font-style: normal;
    }

    .card {
      border: none;
      border-radius: 15px;
    }

    .card-header {
      background-color: #f8f9fa;
      border-top-left-radius: 15px;
      border-top-right-radius: 15px;
    }

    .card-header h4 {
      margin: 0;
      font-weight: bold;
    }

    .btn-home {
      float: right;
    }

    .form-control {
      border-radius: 10px;
    }

    .btn {
      border-radius: 2px;
    }

    .text-center a {
      margin-top: 10px;
    }

    .scroll-text {
      white-space: nowrap;
      display: inline-block;
      animation: scroll-left 15s linear infinite;
    }

    label,#form-control{
      background-color: rgb(40, 167, 69, 0.5);
      
    }

    @keyframes scroll-left {
      0% {
        transform: translateX(100%);
      }

      100% {
        transform: translateX(-100%);
      }
    }

  .btn-hover {
  background-color:rgba(255, 0, 0, 0.5);
  color: #333;
  padding: 11px 20px;
  border: none;
  border-radius: 14px;
  transition: background-color 0.4s ease-in-out, color 0.4s ease-in-out;
  transition-delay: 0.1s;
  cursor: pointer;
}
.btn-hover:hover {
  background-color: rgb(255, 0, 0);opacity:0.8;
  color: #fff;
}

  </style>
</head>

<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-3 col-sm-4">
        <div class="card shadow-lg bg-transparent">
          <div class="card-header d-flex justify-content-between align-items-center bg-transparent">
            <h4><i class="bi bi-person-circle me-2 "></i> Login</h4>
            <div class="btn">
              <a href="<?= base_url('#') ?>" class="btn-hover">Home</a>
            </div>
            </div>
            <div class="card-body">
            <?php if ($this->session->flashdata('error')): ?>
              <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
            <?php endif; ?>
            <form action="<?= site_url('auth/login') ?>" method="post">
              <div class="mb-2">
                <label for="username" class="form-label text-white">Username</label>
                <input type="text" 
                name="username" class="form-control bg-transparent" required placeholder="Masukkan username">
              </div>
              <div class="mb-3">
                <label for="password" class="form-label text-white">Password</label>
                <input type="password" name="password" class="form-control bg-transparent" required placeholder="Masukkan password">
              </div>
              <div class="d-grid gap-1 col-6 mx-auto">
                <button type="submit" class="btn-hover">Masuk</button>
                <a href="<?= site_url('auth/register') ?>" class="btn-hover">Buat Akun</a>
              </div>
            </form>
          </div>
          <div class="overflow-hidden bg-dark py-3 bg-transparent text-dark">
            <p class="scroll-text mb-0">
              ⚽ Selamat datang di Booking Lapangan! 🎾 Booking mudah, cepat, dan aman! 🏸
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap Icons (optional) -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <!-- Bootstrap Bundle JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body> 
</html>
