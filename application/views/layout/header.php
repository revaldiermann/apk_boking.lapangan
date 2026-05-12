<!DOCTYPE html>
<html lang="en">
<head>
  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> 
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
  <style>
    .user-header img {
  object-fit: cover;
}
.user-header h6,
.user-header small {
  margin: 0;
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
      font-weight: 700;
    }
    body {
      background-color: #f8f9fa;
    }
    .navbar-brand {
      font-weight: bold;
    }
    @keyframes scrollText {
    0% { transform: translateX(100%); }
    100% { transform: translateX(-100%); }
  }

  .scroll-text {
    display: inline-block;
    padding-left: 100%;
  }

  .scroll-banner {
    width: 100%;
  }
    
  </style>
<body>
  <nav class="navbar navbar-expand bg-body px-3">
    <div class="d-flex align-items-center flex-grow-1">
    <!-- <div class="container"> -->
         <!-- Logo -->
         <a class="navbar-brand d-flex align-items-center me-3" href="#">
        <img src="<?= base_url('assets/img/r2.png') ?>" alt="Logo" width="40" height="40">
      </a>
      <!-- Teks Berjalan -->
    </div>
    <div class="scroll-banner overflow-hidden flex-grow-1">
        <div class="scroll-text text-light fw-semibold" style="white-space: nowrap; animation: scrollText 10s linear infinite;">
          🎉 Daftar sekarang untuk booking lapangan olahraga favoritmu! ⚽🏸🏀 #Cepat #Mudah #Aman
        </div>
      </div>
    </div>
    <ul class="navbar-nav ms-auto ">
      <li class="nav-item dropdown">
        <button
        class="btn btn-link nav-link py-1 px-0 px-lg-2 dropdown-toggle d-flex align-items-center"
          id="bd-theme"
          type="button"
          aria-expanded="false"
          data-bs-toggle="dropdown"
          data-bs-display="static">
          <span class="theme-icon-active">
            <i class="my-1"></i>
          </span>
          <span class="d-lg-none ms-2" id="bd-theme-text">Toggle theme</span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="bd-theme-text" style="--bs-dropdown-min-width: 8rem;">
        <li>
            <button class="dropdown-item d-flex align-items-center active" data-bs-theme-value="light">
              <i class="bi bi-sun-fill me-2"></i> Light
            </button>
          </li>
            <button class="dropdown-item d-flex align-items-center" data-bs-theme-value="dark">
              <i class="bi bi-moon-fill me-2"></i> Dark
            </button>
          </li>
          <li>
          <button class="dropdown-item d-flex align-items-center" data-bs-theme-value="auto">
              <i class="bi bi-circle-half me-2"></i> Auto
            </button>
          </li>
        </ul>
      </li>
      <li class="nav-item dropdown user-menu">
      <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
          <img src="<?= base_url('assets/img/tes1.png') ?>" class="rounded-circle shadow" alt="User" width="40" height="40">
        </a>
        
        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
  <!--begin::User Image & Info-->
  <li class="user-header bg-dark text-white text-center p-3">
    <img
      src="<?= base_url('assets/img/tes1.png') ?>"
      class="rounded-circle shadow mb-2"
      alt="User Image"
      width="80"
      height="80"
    />
    <h6><?= $this->session->userdata('nama') ?: 'Guest' ?></h6>
    <small><?= $this->session->userdata('email') ?: 'Belum login' ?></small>
  </li>

  <!--begin::Menu Footer-->
  <li class="user-footer d-flex justify-content-between px-3 py-2">
    <a href="<?= site_url('auth/profile') ?>" class="btn btn-sm btn-primary">Profile</a>
    <a href="<?= site_url('auth/logout') ?>" class="btn btn-sm btn-danger">Logout</a>
  </li>
</ul>   
  </div>
</nav>

<script>
   (() => {
  "use strict";

  const storedTheme = localStorage.getItem("theme");

  const getPreferredTheme = () => {
    if (storedTheme) {
      return storedTheme;
    }

    return window.matchMedia("(prefers-color-scheme: dark)").matches
      ? "dark"
      : "light";
  };

  const setTheme = function (theme) {
    if (
      theme === "auto" &&
      window.matchMedia("(prefers-color-scheme: dark)").matches
    ) {
      document.documentElement.setAttribute("data-bs-theme", "dark");
    } else {
      document.documentElement.setAttribute("data-bs-theme", theme);
    }
  };

  setTheme(getPreferredTheme());

  const showActiveTheme = (theme, focus = false) => {
    const themeSwitcher = document.querySelector("#bd-theme");

    if (!themeSwitcher) {
      return;
    }

    const themeSwitcherText = document.querySelector("#bd-theme-text");
    const activeThemeIcon = document.querySelector(".theme-icon-active i");
    const btnToActive = document.querySelector(
      `[data-bs-theme-value="${theme}"]`
    );
    const svgOfActiveBtn = btnToActive.querySelector("i").getAttribute("class");

    for (const element of document.querySelectorAll("[data-bs-theme-value]")) {
      element.classList.remove("active");
      element.setAttribute("aria-pressed", "false");
    }

    btnToActive.classList.add("active");
    btnToActive.setAttribute("aria-pressed", "true");
    activeThemeIcon.setAttribute("class", svgOfActiveBtn);
    const themeSwitcherLabel = `${themeSwitcherText.textContent} (${btnToActive.dataset.bsThemeValue})`;
    themeSwitcher.setAttribute("aria-label", themeSwitcherLabel);

    if (focus) {
      themeSwitcher.focus();
    }
  };

  window
    .matchMedia("(prefers-color-scheme: dark)")
    .addEventListener("change", () => {
      if (storedTheme !== "light" || storedTheme !== "dark") {
        setTheme(getPreferredTheme());
      }
    });

  window.addEventListener("DOMContentLoaded", () => {
    showActiveTheme(getPreferredTheme());

    for (const toggle of document.querySelectorAll("[data-bs-theme-value]")) {
      toggle.addEventListener("click", () => {
        const theme = toggle.getAttribute("data-bs-theme-value");
        localStorage.setItem("theme", theme);
        setTheme(theme);
        showActiveTheme(theme, true);
      });
    }
  });
})();
</script>



</body>


