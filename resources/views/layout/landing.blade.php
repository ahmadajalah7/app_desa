<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Desa Kita')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: rgba(0,0,0,0.7);">
  <div class="container">
    <!-- Brand dengan logo -->
    <a class="navbar-brand fw-bold text-light d-flex align-items-center" href="{{ route('landing.index') }}">
        <img src="{{ asset('images/logo.png') }}" alt="Logo Desa" style="height:35px; width:auto; margin-right:10px;">
        DESA KADULIMUS
    </a>

    <!-- Toggler -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menu -->
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link fw-bold text-light" href="{{ route('landing.index') }}">Beranda</a></li>
        <li class="nav-item"><a class="nav-link fw-bold text-light" href="{{ route('landing.struktur') }}">Struktur</a></li>
        <li class="nav-item"><a class="nav-link fw-bold text-light" href="{{ route('landing.profil') }}">Profil</a></li>
        <li class="nav-item"><a class="nav-link fw-bold text-light" href="{{ route('landing.pengumuman') }}">Berita</a></li>
        <li class="nav-item"><a class="nav-link fw-bold text-light" href="{{ route('landing.potensi') }}">Potensi</a></li>
        <li class="nav-item"><a class="nav-link fw-bold text-light" href="{{ route('landing.galeri') }}">Galeri</a></li>
        <li class="nav-item"><a class="nav-link fw-bold text-light" href="{{ route('landing.kontak') }}">Kontak</a></li>
        <li class="nav-item">
            <a class="btn btn-light btn-sm ms-3 fw-bold" href="{{ route('login') }}">Login</a>
        </li>

      </ul>
    </div>
  </div>
</nav>

<!-- Content -->
<!-- NOTE: jangan pakai container biasa jika ingin hero full height -->
@yield('content')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
