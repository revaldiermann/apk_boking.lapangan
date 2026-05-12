<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>"> 
<link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/style.css') ?>">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto+Flex:opsz,wght@8..144,100..1000&family=Roboto+Slab:wght@100..900&family=Roboto:ital,wght@0,100;0,400;0,700;1,100;1,400&family=Rowdies:wght@300;400;700&display=swap" rel="stylesheet">
</head>
<style>
    /* Efek Ketik Teks */
    .typewriter {
    display: inline-block;
    overflow: hidden;
    border-right: .15em solid #0d6efd;
    white-space: nowrap;
    animation: typing 3s steps(30, end), blink-caret .75s step-end infinite;
    font-weight: bold;
  }

  @keyframes typing {
    from { width: 0 }
    to { width: 100% }
  }

  @keyframes blink-caret {
    from, to { border-color: transparent }
    50% { border-color: #0d6efd }
  }
  #carouselInner img {
    height: 250px; /* Atur tinggi gambar sesuai kebutuhan */
    width: auto; /* Pastikan lebar gambar proporsional */
    max-width: 100%; /* Batasi lebar maksimal gambar (misalnya 80% dari container) */
    }
    .hero {
	/* min-height: 100vh; */
  /* font-family: Lato; */
	display: flex;
	align-items: center;
	background-image: url("https://i.pinimg.com/736x/04/82/6d/04826dce193bf7644357aed28652d7a3.jpg");
	background-repeat: no-repeat;
	background-size: cover;
	background-position: center;
	position: relative;
}
h1{
  font-family: 'Montserrat ', Courier, monospace;
}
  
  /* Efek Fade-in */
  .fade-in {
    opacity: 0;
    animation: fadeIn ease 2s forwards;
    animation-delay: 2s;
  }

  @keyframes fadeIn {
    to { opacity: 1; }
  }

  .cta {
    font-weight: bold;
    padding: 12px 24px;
    border-radius: 8px;
  }
</style>
</head> 
<body> 
<div class="app-content">
  <section class="hero bg-light py-5" id="Home">
    <main class="content text-center">
      <!-- Teks utama dengan animasi ketik -->
      <h1 class="typewriter">Dashboard <span class= >user</span></h1>
      <!-- Teks sambutan -->
      <p class="fade-in mt-3 fs-5">Selamat datang, <strong><?= $username ?></strong>!</p>
      <!-- Tombol -->
      <!-- <a href="#" class="btn btn-dark mt-4 cta">Booking Lapangan</a> -->
      <a class=" btn btn-dark mt-4 cta nav-link navbar-brand brand-hover px-8 rounded font-monospace" href="<?= site_url('booking/list') ?>">Booking</a>
    </main>
  </section>
</div>
          
  <section class="py-3">
  <div class="container">
    <div class="row">
    <section class="py-2">
  <div class="container">
    <div class="row">
      <!-- SCROLLSPY MENU (KIRI) -->
      <div class="col-md-2">
        <div id="list-example" class="list-group sticky-top">
          <a class="list-group-item list-group-item-action" href="#list-item-1">lapangan fudsal ⚽️</a>
          <a class="list-group-item list-group-item-action" href="#list-item-2">lapangan basket 🏀</a>
          <a class="list-group-item list-group-item-action" href="#list-item-3">lapangan badminton 🏸</a>
          <a class="list-group-item list-group-item-action" href="#list-item-4">lapangan voli 🏐</a>
        </div>
      </div>
      <!-- SCROLLSPY KONTEN (TENGAH) -->
      <div class="col-md-4 text-primary-emphasis">
        <div 
          data-bs-spy="scroll" 
          data-bs-target="#list-example" 
          data-bs-smooth-scroll="true" 
          class="scrollspy-example p-3 border rounded" 
          tabindex="0" 
          style="height: 200px; overflow-y: scroll;"
        >
          <h4 id="list-item-1">lapangan fudsal ⚽️</h4>
          <p>Konten deskripsi untuk item 1... Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet consectetur adipisicing elit. Nam, eligendi labore totam dignissimos aut odit necessitatibus quam sequi officiis doloremque, magni tenetur facere minus temporibus esse? Incidunt ab dolores praesentium?  Lorem, ipsum dolor sit amet consectetur adipisicing elit. Hic harum soluta consequatur magnam eos distinctio esse veniam aperiam adipisci natus!</p>
          <h4 id="list-item-2">lapangan basket 🏀</h4>
          <p>Konten deskripsi untuk item 2... Lorem ipsum dolor sit amet. Lorem ipsum, dolor sit amet consectetur adipisicing elit. Impedit accusantium aliquam totam ut quibusdam architecto quae aut corrupti sint. Adipisci dignissimos iusto velit fugit, vel repellat beatae neque omnis iste! Lorem ipsum dolor, sit amet consectetur adipisicing elit. Ratione voluptatibus fuga sapiente ea ullam, officia mollitia repellendus exercitationem quas eligendi porro, quos, quis dignissimos dolorem voluptas. Debitis, illo?</p>
          <h4 id="list-item-3">lapangan badminton 🏸</h4>
          <p>Konten deskripsi untuk item 3... Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, consectetur adipisicing elit. Temporibus itaque in perferendis ipsa delectus qui, quisquam facilis iste dolores cum soluta consequuntur? Sapiente aperiam molestiae dicta fugiat voluptates laudantium non. Lorem ipsum, dolor sit amet consectetur adipisicing elit. Architecto ullam, dolores earum beatae suscipit laudantium veritatis repudiandae nostrum assumenda, porro enim laboriosam pariatur aliquid. Obcaecati sequi dolor iure esse!</p>
          <h4 id="list-item-4">lapangan voli 🏐</h4>
          <p>Konten deskripsi untuk item 4... Lorem ipsum dolor sit amet.Lorem ipsum dolor sit amet, consectetur adipisicing elit. Temporibus itaque in perferendis ipsa delectus qui, quisquam facilis iste dolores cum soluta consequuntur? Sapiente aperiam molestiae dicta fugiat voluptates laudantium non Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eligendi quasi iusto recusandae, perferendis quis! Cum labore enim tempora deserunt illum accusantium eum ut deleniti, eveniet quod, repudiandae, unde sapiente.</p>
        </div>
      </div>

      <!-- CAROUSEL (KANAN) -->
      <div class="col-md-6">
        <div id="carouselExampleDark" class="carousel carousel-dark slide mb-2" data-bs-ride="carousel" data-bs-interval="4000">
          <div class="carousel-indicators" id="carouselIndicators"></div>
          <div class="carousel-inner" id="carouselInner">
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<script>
  const images = [
    "https://i.pinimg.com/736x/c2/e1/96/c2e196a612e01aa4ace76e57b254cbdc.jpg",
    "https://i.pinimg.com/736x/13/42/e6/1342e646e79823c37b68756d72c72d01.jpg",
    "https://i.pinimg.com/736x/b6/64/89/b66489f6c69c296718b7387a17902787.jpg",
    "https://i.pinimg.com/736x/55/60/87/556087c12668f2cf608c2a274fb074e6.jpg",
    "https://i.pinimg.com/736x/e1/8c/68/e18c689606de32f3f15524f7fd006797.jpg",
    "https://i.pinimg.com/736x/d4/40/4a/d4404a00dad5edf21194422b90d2250a.jpg",
  ];
  
  const carouselInner = document.getElementById("carouselInner");
  const carouselIndicators = document.getElementById("carouselIndicators");
  
  images.forEach((image, index) => {
    // Tambahkan item carousel
    const carouselItem = document.createElement("div");
    carouselItem.className = `carousel-item ${index === 0 ? "active" : ""}`;
    carouselItem.innerHTML = `<img src="${image}" class="d-block w-100" alt="Slide ${index + 1}">
    <div class="carousel-caption d-none d-md-block">
    </div>
    `;
    carouselInner.appendChild(carouselItem);
    
    // Tambahkan indikator
    const indicator = document.createElement("button");
    indicator.type = "button";
    indicator.dataset.bsTarget = "#carouselExampleDark";
    indicator.dataset.bsSlideTo = index;
    indicator.className = index === 0 ? "active" : "";
    indicator.ariaLabel = `Slide ${index + 1}`;
    if (index === 0) indicator.ariaCurrent = "true";
    carouselIndicators.appendChild(indicator);
  });
</script>

</body> 
</html>
