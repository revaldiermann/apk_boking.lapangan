<!-- <nav class="navbar navbar-expand-lg navbar-light bg-light px-3 shadow-sm"> -->
<!-- CSS HOVER EFFECT -->
<style>
  .brand-hover {
    /* transition: background-color 0.3s ease, color 0.3s ease; */
    opacity: 0.7;
  transition: opacity 0.5s ease-in;
  }
  .brand-hover:hover {
    background-color: rgba(13, 110, 253, 0.3);
    color: #ffffff !important;
    text-decoration: none;
    opacity: 1;
  }
  
</style>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark-subtle px-3 shadow-sm">
  <div class="container-fluid col-md-9 ">
  <a class="navbar-brand brand-hover px-3 rounded text-uppercase fs-1 fst-italic font-monospace text-info-emphasis"  href="<?= site_url('dashboard') ?>">🏟 BookingLapangan</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarContent">
      <ul class="navbar-nav ms-auto mb-9 mb-lg-0">

        <?php if ($this->session->userdata('role') == 'admin'): ?>
          <li class="nav-item">
            <a class="nav-link navbar-brand brand-hover px-8 rounded font-monospace" href="<?= base_url('admin/users') ?>">Kelola User</a>
          </li>
        <?php elseif ($this->session->userdata('role') == 'pengelola'): ?>
          <li class="nav-item">
            <a class="nav-link navbar-brand brand-hover px-8 rounded font-monospace" href="<?= base_url('index.php/lapangan') ?>">Kelola Lapangan</a>
          </li>
          <li class="nav-item">
            <a class="nav-link navbar-brand brand-hover px-8 rounded font-monospace " href="<?= base_url('index.php/jadwal') ?>">Kelola Jadwal</a>
          </li>
        <?php elseif ($this->session->userdata('role') == 'user'): ?>
          <li class="nav-item">
            <h3>
              <a class="nav-link navbar-brand brand-hover px-8 rounded font-monospace" href="<?= site_url('booking/list') ?>">Booking</a>
            </h3>
          </li>
          <li class="nav-item">
            <h3>
              <a class="nav-link navbar-brand brand-hover px-8 rounded font-monospace" href="<?= site_url('booking/riwayat') ?>">Riwayat</a>
            </h3>
          </li>
          
        <?php endif; ?>
        



      </ul>
    </div>
  </div>
</nav>

<!-- <div class="container mt-4"> -->
