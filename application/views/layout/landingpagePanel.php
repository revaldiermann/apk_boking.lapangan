<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <meta name="description" content="<?php echo $_meta_deskripsi; ?>">
  <meta name="keywords" content="<?php echo $_meta_keyword; ?>">
  <meta name="author" content="reval">
  <title>booking</title>
  <!-- Favicon-->
  <link rel="icon" href="<?php echo (!empty($_logo_website) ? base_url('uploads/situs/' . $_logo_website) : base_url('assets/favicon.ico')); ?>" type="image/x-icon">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css">
  <!-- Bootstrap core CSS -->
  <link href="<?php echo base_url('assets/landing-page'); ?>/css/bootstrap.min.css" rel="stylesheet">
  <!-- Material Design Bootstrap -->
  <link href="<?php echo base_url('assets/landing-page'); ?>/css/mdb.min.css" rel="stylesheet">

  <?php echo (isset($additional_head) ? $additional_head : ''); ?>
  <style type="text/css">
    html,
    body,
    header,
    .jarallax {
      height: 100%;
    }

    @media (min-width: 560px) and (max-width: 740px) {

      html,
      body,
      header,
      .jarallax {
        height: 500px;
      }
    }

    @media (min-width: 800px) and (max-width: 850px) {

      html,
      body,
      header,
      .jarallax {
        height: 500px;
      }
    }

    @media (min-width: 800px) and (max-width: 850px) {
      .navbar:not(.top-nav-collapse) {
        background: #1C2A48 !important;
      }

      .navbar {
        box-shadow: 0 2px 5px 0 rgba(0, 0, 0, .16), 0 2px 10px 0 rgba(0, 0, 0, .12) !important;
      }
    }

    .map-container-5 {
      overflow: hidden;
      padding-bottom: 56.25%;
      position: relative;
      height: 0;
    }

    .map-container-5 iframe {
      left: 0;
      top: 0;
      height: 100%;
      width: 100%;
      position: absolute;
    }
  </style>
</head>

<body>
  <!-------------------navbar------------------  -->
  <nav class="navbar  navbar-expand-lg navbar-dark scrolling-navbar bg-dark">
    <div class="container">
      <a class="navbar-brand" href="#">
        <strong class="text-italic">BOKING LAPANGAN VALB0_0X</strong>
      </a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <!--Links-->
        <ul class="navbar-nav mr-auto smooth-scroll">
        </ul>
        <!--Social Icons-->
        <ul class="navbar-nav nav-flex-icons">
          <li class="nav-item">
            <?php echo (!empty($kontak['facebook_url']) ? anchor($kontak['facebook_url'], '<i class="fab fa-facebook-f"></i>', 'class="nav-link"') : '<a href="#" class="nav-link"><i class="fab fa-facebook-f"></i></a>'); ?>
          </li>
          <li class="nav-item">
            <?php echo (!empty($kontak['twitter_url']) ? anchor($kontak['twitter_url'], '<i class="fab fab fa-twitter"></i>', 'class="nav-link"') : '<a href="#" class="nav-link"><i class="fab fab fa-twitter"></i></a>'); ?>
          </li>
          <li class="nav-item">
            <?php echo (!empty($kontak['instagram_url']) ? anchor($kontak['instagram_url'], '<i class="fab fa-instagram"></i>', 'class="nav-link"') : '<a href="#" class="nav-link"><i class="fab fa-instagram"></i></a>'); ?>
          </li>
        </ul>
      </div>
    </div>
  </nav>
  <!------------------Navbar end--------------->
  <!--------------- ---  Intro Section ----------->
  <div id="home" class="view jarallax" data-jarallax='{"speed": 0.2}' style="background-image: url('<?php echo base_url('assets/landing-page/images/g2.jpeg'); ?>'); background-repeat: no-repeat; background-size: cover; background-position: center center;">
    <div class="mask rgba-black-strong">
      <div class="container h-100 d-flex justify-content-center align-items-center">
        <div class="row smooth-scroll">
          <div class="col-md-12 white-text text-center">
            <div class="wow fadeInDown" data-wow-delay="0.2s">
              <h2 class="display-3 font-weight-bold mb-2">VALB00X</h2>
              <hr class="hr-light">
              <h3 class="subtext-header mt-4 mb-5">BEROLAHRAGALAH SELAGI MASIH HIDUP</h3>
            </div>
            <li class="nav-item">
              <a href="<?= site_url('auth/register') ?>" class="btn btn-info wow fadeInLeft" data-wow-delay="0.2s">Daftar</a>
              <a href="<?= site_url('auth') ?>" data-offset="100" class="btn btn-warning wow fadeInRight" data-wow-delay="0.2s">Login</a>
          </div>
        </div>
      </div>
    </div>
  </div>
  </header>


  <footer class="page-footer indigo darken-3 text-center text-md-left pt-5">

    <!--Footer Links-->
    <div class="container mb-3 bg-dark">
      <!--First row-->
      <div class="row">
        <!--First column-->
        <div class="col-md-4 mt-1 mb-1 wow fadeIn" data-wow-delay="0.3s">
          <!--About-->
          <h5 class="title mb-4 font-weight-bold">Tentang valbox</h5>
          <p align="justify">
            Lorem, ipsum dolor sit amet consectetur adipisicing elit. Aut deleniti necessitatibus repellat quasi quam, similique repellendus magnam quidem eligendi, sequi vel voluptatem voluptas nesciunt sint sunt delectus sed quo odio maiores debitis iusto perspiciatis accusantium nihil.
          </p>
          <p align="justify">
            Hasil dari pemetaan lulusan ini nantinya diharapkan dapat digunakan dalam penyusunan kurikulum
            yang berbasis pada kebutuhan terkini pada institusi dan sebagai salah satu syarat dalam akreditasi.
          </p>
          <!--/About -->
        </div>
        <!--/First column-->
        <hr class="w-100 clearfix d-md-none">
        <!--Second column-->
        <div class="col-lg-3 ml-lg-auto col-md-4 mt-1 mb-1 wow fadeIn" data-wow-delay="0.3s">
          <!--Search-->
          <h5 class="text-uppercase mb-4 font-weight-bold">Hubungi Kami</h5>

          <!--Info-->
          <p><i class="fas fa-home pr-1"></i> <?php echo (!empty($kontak['alamat']) ? $kontak['alamat'] : 'Jl. Riau Ujung, Kota Pekanbaru, Riau'); ?></p>
          <p><i class="fas fa-envelope pr-1"></i> <?php echo (!empty($kontak['email']) ? $kontak['email'] : 'adminvalboxx27@gmail.com'); ?></p>
          <p><i class="fas fa-phone pr-1"></i> <?php echo (!empty($kontak['no_telp']) ? $kontak['no_telp'] : '089670114935'); ?></p>
          <p><i class="fas fa-print pr-1"></i> <?php echo (!empty($kontak['no_fax']) ? $kontak['no_fax'] : '+ 01 2344 5667 869'); ?></p>

        </div>
        <!--/Second column-->

        <hr class="w-100 clearfix d-md-none">

        <!--Third column-->
        <div class="col-lg-3 ml-lg-auto col-md-4 mt-1 mb-1 wow fadeIn" data-wow-delay="0.3s">
          <!--Contact-->
          <h5 class="text-uppercase mb-4 font-weight-bold">Peta Lokasi</h5>

          <!--Google map-->
          <div id="map-container-google-9" class="z-depth-1-half map-container-5" style="height: 300px">
            <?php echo (!empty($kontak['maps_iframe']) ? $kontak['maps_iframe'] : '
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.644377802594!2d101.4135055!3d0.5350145!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31d5ab9560cc7361%3A0x596c236f59cc1dfe!2sJl.%20Riau%20Ujung%2C%20Kec.%20Payung%20Sekaki%2C%20Kota%20Pekanbaru%2C%20Riau!5e0!3m2!1sid!2sid!4v1750684912755!5m2!1sid!2sid" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" frameborder="0"
            style="border:0" allowfullscreen>
          </iframe>
          '); ?>
          </div>
          <!--Google Maps-->

        </div>
        <!--/Third column-->

      </div>
      <!--/First row-->

    </div>
    <!--/Footer Links-->

    <!--Copyright-->
    <div class="footer-copyright py-3 text-center">
      <div class="container-fluid">
        © 2025 Copyright: <a href="https://mdbootstrap.com/education/bootstrap/" target="_blank"> revaldi27@gmail.com </a>
      </div>
    </div>
    <!--/Copyright-->

  </footer>
  <!--/Footer-->

  <!--SCRIPTS-->

  <!--JQuery-->
  <script type="text/javascript" src="<?php echo base_url('assets/landing-page'); ?>/js/jquery-3.4.0.min.js"></script>

  <!--Bootstrap tooltips-->
  <script type="text/javascript" src="<?php echo base_url('assets/landing-page'); ?>/js/popper.min.js"></script>

  <!--Bootstrap core JavaScript-->
  <script type="text/javascript" src="<?php echo base_url('assets/landing-page'); ?>/js/bootstrap.min.js"></script>

  <!--MDB core JavaScript-->
  <script type="text/javascript" src="<?php echo base_url('assets/landing-page'); ?>/js/mdb.min.js"></script>
  <?php echo (isset($additional_body) ? $additional_body : ''); ?>
  <script>
    //Animation init
    new WOW().init();

    // Material Select Initialization
    $(document).ready(function() {
      $('.mdb-select').material_select();

    });
  </script>
  <?php if (isset($kontak['whatsapp_number'])) { ?>
    <!-- GetButton.io widget -->
    <script type="text/javascript">
      (function() {
        var options = {
          whatsapp: "<?php echo $kontak['whatsapp_number']; ?>", // WhatsApp number
          call_to_action: "Butuh Bantuan?", // Call to action
          position: "right", // Position may be 'right' or 'left'
        };
        var proto = document.location.protocol,
          host = "getbutton.io",
          url = proto + "//static." + host;
        var s = document.createElement('script');
        s.type = 'text/javascript';
        s.async = true;
        s.src = url + '/widget-send-button/js/init.js';
        s.onload = function() {
          WhWidgetSendButton.init(host, proto, options);
        };
        var x = document.getElementsByTagName('script')[0];
        x.parentNode.insertBefore(s, x);
      })();
    </script>
    <!-- /GetButton.io widget -->
  <?php } ?>
</body>

</html>
