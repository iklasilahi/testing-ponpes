<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ponpes Thyyiba - @yield('title', 'Website Resmi')</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    body {
      background-color: #ffffff;
      font-family: 'Segoe UI', Arial, sans-serif;
      margin: 0;
      overflow-x: hidden;
    }

    /* ======== NAVBAR ======== */
    .navbar {
      background-color: #b80000 !important;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      padding: 0;
      min-height: 72px;
      position: relative;
      overflow: visible;
    }

    /* ======== AREA PUTIH LOGO (FULL KE KIRI) ======== */
    .logo-area {
      background-color: #ffffff;
      border-top-right-radius: 14px;
      border-bottom-right-radius: 14px;
      box-shadow: 3px 0 6px rgba(0,0,0,0.15);
      display: flex;
      align-items: center;
      justify-content: center;
      height: 72px;
      width: 180px;
      flex-shrink: 0;
      overflow: hidden;
      margin-left: 0; /* biar nempel kiri */
      padding: 0;
    }

    .logo-area img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      border-top-right-radius: 14px;
      border-bottom-right-radius: 14px;
    }

    /* ======== MENU ======== */
    .navbar-nav {
      margin-left: 1rem;
    }

    .navbar-nav .nav-link {
      color: #ffffff !important;
      padding: 0.9rem 1rem;
      font-weight: 600;
      font-size: 1rem;
      border-radius: 6px;
      transition: 0.3s ease;
    }

    .navbar-nav .nav-link:hover,
    .navbar-nav .nav-link.active {
      background-color: #ffcc00 !important;
      color: #b80000 !important;
    }

    /* ======== DROPDOWN ======== */
    .dropdown-menu {
      background-color: #ffffff;
      border: 2px solid #b80000;
      border-radius: 10px;
      overflow: hidden;
      animation: fadeIn 0.25s ease-in-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(6px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .dropdown-item {
      color: #b80000 !important;
      font-weight: 500;
      padding: 0.7rem 1rem;
      transition: background 0.3s ease;
    }

    .dropdown-item:hover {
      background-color: #ffcc00;
      color: #b80000 !important;
    }

    /* ======== FOOTER ======== */
    footer {
      background-color: #b80000;
      color: #ffffff;
      text-align: center;
      padding: 20px 0;
      margin-top: 40px;
    }

    footer a {
      color: #ffcc00;
      text-decoration: none;
    }

    footer a:hover {
      text-decoration: underline;
    }

    /* ======== RESPONSIVE ======== */
    @media (max-width: 992px) {
      .navbar {
        flex-wrap: wrap;
      }
      .logo-area {
        width: 150px;
        height: 62px;
        border-radius: 10px;
        box-shadow: 2px 0 5px rgba(0,0,0,0.12);
      }
      .navbar-nav {
        text-align: center;
        margin-left: 0;
      }
      .navbar-nav .nav-link {
        display: block;
        padding: 0.8rem;
      }
    }

    @media (max-width: 576px) {
      .logo-area {
        width: 130px;
        height: 55px;
      }
    }
  </style>

  @stack('styles')
</head>
<body>

  <!-- ======== NAVBAR ======== -->
  <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container-fluid d-flex align-items-center px-0">
      
      <!-- AREA PUTIH LOGO -->
      <div class="logo-area">
        <img src="{{ asset('images/logo/log.jpg') }}" alt="Logo Ponpes Thyyiba">
      </div>

      <!-- TOGGLER -->
      <button class="navbar-toggler ms-auto me-3" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- MENU -->
      <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
        <ul class="navbar-nav align-items-center">
          <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Beranda</a></li>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Profil</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ url('/profil/sejarah') }}">Sejarah Pesantren</a></li>
              <li><a class="dropdown-item" href="{{ url('/profil/keunggulan') }}">Keunggulan</a></li>
              <li><a class="dropdown-item" href="{{ url('/profil/tatatertib') }}">Tata Tertib</a></li>
              <li><a class="dropdown-item" href="{{ url('/profil/visimisi') }}">Visi & Misi</a></li>
              <li><a class="dropdown-item" href="{{ url('/profil/fasilitas') }}">Fasilitas</a></li>
            </ul>
          </li>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Program</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ url('/program/akidah') }}">Akidah</a></li>
              <li><a class="dropdown-item" href="{{ url('/program/bahasaarab') }}">Bahasa Arab</a></li>
              <li><a class="dropdown-item" href="{{ url('/program/fikih') }}">Fikih</a></li>
              <li><a class="dropdown-item" href="{{ url('/program/kitabkuning') }}">Kitab Kuning</a></li>
              <li><a class="dropdown-item" href="{{ url('/program/tahfiz') }}">Tahfiz</a></li>
            </ul>
          </li>

          <li class="nav-item"><a class="nav-link" href="{{ url('/galeri') }}">Galeri</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ url('/berita') }}">Berita</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ url('/psb') }}">PSB</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- ======== HALAMAN DINAMIS ======== -->
  <main>
    @yield('content')
  </main>

  <!-- ======== FOOTER ======== -->
  <footer>
    &copy; {{ date('Y') }} Pondok Pesantren Thyyiba. All rights reserved.
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')
</body>
</html>
