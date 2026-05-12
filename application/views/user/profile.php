<section class="content">
     <div class="container-fluid">
         <div class="block-header">
             <h2>Data Diri</h2>
         </div>
         <div class="row clearfix">
             <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                 <div class="card">
                     <div class="header">
                         <h2>Lengkapi data diri anda dengan sebenar-benarnya!</h2>
                         <ul class="header-dropdown m-r--5">
                             <li class="dropdown">
                                 <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                     <i class="material-icons">more_vert</i>
                                 </a>
                                 <ul class="dropdown-menu pull-right">
                                     <li><a href="javascript:void(0);">Action</a></li>
                                     <li><a href="javascript:void(0);">Another action</a></li>
                                     <li><a href="javascript:void(0);">Something else here</a></li>
                                 </ul>
                             </li>
                         </ul>
                     </div>
                     <div class="body">
                         <div class="alert alert-warning alert-dismissible" role="alert">
                             <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                             <i class="material-icons">warning</i> Menu akan tampil jika anda telah mengisi dan melengkapi data diri.
                         </div>
                         <?php echo form_open('data-diri', 'class="form-horizontal"'); ?>
                         <h2 class="card-inside-title">Data Pribadi</h2>
                         <hr>
                         <div class="container-fluid">
                           <h4>Data Pribadi</h4>
    <!-- Nama -->
    <div class="row clearfix">
        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-5 form-control-label">
            <label for="nama">Nama</label>
        </div>
        <div class="col-lg-10 col-md-10 col-sm-8 col-xs-7">
            <div class="form-group">
                <?php
                echo form_input([
                    'name' => 'nama',
                    'id' => 'nama',
                    'class' => 'form-control',
                    'placeholder' => 'Masukkan Nama Lengkap',
                    'value' => isset($nama['value']) ? $nama['value'] : ''
                ]);
                ?>
            </div>
        </div>
    </div>

    <!-- Alamat Surel -->
    <div class="row clearfix">
        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-5 form-control-label">
            <label for="email">Alamat Surel</label>
        </div>
        <div class="col-lg-10 col-md-10 col-sm-8 col-xs-7">
            <div class="form-group">
                <?php
                echo form_input([
                    'name' => 'email',
                    'id' => 'email',
                    'type' => 'email',
                    'class' => 'form-control',
                    'placeholder' => 'Masukkan Email Aktif',
                    'value' => isset($email['value']) ? $email['value'] : ''
                ]);
                ?>
            </div>
        </div>
    </div>
</div>

                         
                       
                         <div class="row clearfix">
                             <div class="col-lg-2 col-md-2 col-sm-4 col-xs-5 form-control-label">
                                 <label for="jenis_kelamin">Jenis Kelamin</label>
                             </div>
                             <div class="col-lg-10 col-md-10 col-sm-8 col-xs-7">
                                 <div class="form-group">
                                     <?php
                                        $options = array(
                                            'LAKI-LAKI' => 'LAKI-LAKI',
                                            'PEREMPUAN' => 'PEREMPUAN',
                                        );
                                        echo form_dropdown($jenis_kelamin, $options, 'LAKI-LAKI', 'required'); ?>
                                 </div>
                             </div>
                         </div>
                         <div class="row clearfix">
                             <div class="col-lg-offset-2 col-md-offset-2 col-sm-offset-4 col-xs-offset-5">
                                 <?php echo form_submit('simpan-data-diri', 'Submit', 'class="btn btn-primary m-t-15 waves-effect"'); ?>
                             </div>
                         </div>
                         <?php echo form_close(); ?>
                     </div>
                 </div>
             </div>
         </div>
     </div>
 </section>

 <!-- <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Profil Saya</title>
  <link href="<?= base_url('assets/css/bootstrap.min.css') ?>" rel="stylesheet">
  <style>
    body {
      background-color: #f4f6f9;
    }
    .profile-card {
      max-width: 500px;
      margin: 50px auto;
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .profile-img {
      width: 120px;
      height: 120px;
      object-fit: cover;
      border-radius: 50%;
      margin-bottom: 15px;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="profile-card text-center">
    <img src="<?= base_url('assets/img/' . ($this->session->userdata('foto') ?: 'default.png')) ?>" class="profile-img shadow" alt="Foto Profil">
    <h3><?= $this->session->userdata('username') ?: 'Nama Tidak Diketahui' ?></h3>
    <p class="text-muted"><?= $this->session->userdata('email') ?></p>
    
    <table class="table table-bordered mt-4 text-start">
      <tr>
        <th>Nama lengkap</th>
        <td><?= $this->session->userdata('nama_lengkap') ?></td>
      </tr>
      <tr>
        <th>penguna</th>
        <td><?= $this->session->userdata('username') ?></td>
      </tr>
      <tr>
        <th>Role</th>
        <td><?= $this->session->userdata('role') ?></td>
      </tr>
    </table>

    <a href="<?= site_url('auth/logout') ?>" class="btn btn-danger mt-3">Logout</a>
  </div>
</div>

</body>
</html> -->
