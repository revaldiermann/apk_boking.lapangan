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
<style>
  .hero {
    display: flex;
    align-items: center;
    background-image: url("https://i.pinimg.com/736x/04/82/6d/04826dce193bf7644357aed28652d7a3.jpg");
    background-repeat: no-repeat;
    background-size: cover;
    background-position: center;
    position: relative;
  }

  h1 {
    font-family: 'Montserrat ', Courier, monospace;
  }

  /* Efek Fade-in */
  .fade-in {
    opacity: 0;
    animation: fadeIn ease 2s forwards;
    animation-delay: 2s;
  }

  @keyframes fadeIn {
    to {
      opacity: 1;
    }
  }

  .cta {
    font-weight: bold;
    padding: 12px 24px;
    border-radius: 8px;
  }
</style>

<body>
  <div class="app-content">
    <section class="hero bg-light py-5" id="Home">
      <main class="content text-center">
        <!-- Teks utama dengan animasi ketik -->
        <h1 class="typewriter">Dashboard <span class=>pengelola</span></h1>
        <!-- Teks sambutan -->
        <p class="fade-in mt-3 fs-5">Selamat datang, <strong><?= $username ?></strong>!</p>
        <!-- Tombol -->
        <div class="row">
          <div class="col-md-6">
            <a href="<?= site_url('booking/approval') ?>" class="btn btn-warning w-100 mb-3">
              <i class="bi bi-clipboard-check"></i> Approval Booking
            </a>
            <a href="<?= site_url('lapangan/index') ?>" class="btn btn-success w-100">
              <i class="bi bi-houses-fill"></i> Kelola Lapangan
            </a>
          </div>
        </div>
      </main>
    </section>
  </div>


  <div class="container mt-5">
  
  </div>

  <script>


  </script>


</body>

</html>
