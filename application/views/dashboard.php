<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>">
</head>
<body>
    <div class="container mt-5">
        <h1>Selamat Datang, <?= $this->session->userdata('nama') ?></h1>
        <p>Anda login sebagai <strong><?= $this->session->userdata('role') ?></strong></p>
        <a href="<?= site_url('auth/logout') ?>" class="btn btn-danger">Logout</a>
    </div>
</body>
</html>
