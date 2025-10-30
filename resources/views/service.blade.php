@extends('layouts.app')

@section('title', 'Layanan - DeCodein')

@section('content')

  <!-- Page Title -->
  <div class="page-title light-background">
    <div class="container">
      <nav class="breadcrumbs">
        <ol>
          <li><a href="{{ route('home') }}">Beranda</a></li>
          <li class="current">Service</li>
        </ol>
      </nav>
      <h1>Service</h1>
    </div>
  </div>

  <!-- Services Section -->
  <section id="services" class="services section">
    <div class="container">
      <div class="section-title" data-aos="fade-up">
        <h2>Services Us</h2>
        <p>Kami menyediakan berbagai layanan digital terbaik untuk mendukung kesuksesan bisnis Anda</p>
      </div>

      <div class="row gy-4">
        <div class="col-xl-4 col-lg-4 col-md-6 service-item" data-aos="fade-up" data-aos-delay="100">
          <div class="icon"><i class="bi bi-palette"></i></div>
          <h4 class="title">Desain Web</h4>
          <p class="description">Desain website modern, responsif, dan menarik sesuai identitas brand Anda dengan UI/UX terbaik.</p>
        </div>

        <div class="col-xl-4 col-lg-4 col-md-6 service-item" data-aos="fade-up" data-aos-delay="200">
          <div class="icon"><i class="bi bi-code-slash"></i></div>
          <h4 class="title">Pengembangan Web</h4>
          <p class="description">Pembuatan website fungsional, cepat, dan aman menggunakan teknologi terkini dan best practices.</p>
        </div>

        <div class="col-xl-4 col-lg-4 col-md-6 service-item" data-aos="fade-up" data-aos-delay="300">
          <div class="icon"><i class="bi bi-graph-up"></i></div>
          <h4 class="title">Pemasaran Digital</h4>
          <p class="description">Strategi digital marketing yang efektif untuk meningkatkan visibility dan jangkauan bisnis Anda.</p>
        </div>

        <div class="col-xl-4 col-lg-4 col-md-6 service-item" data-aos="fade-up" data-aos-delay="400">
          <div class="icon"><i class="bi bi-shop"></i></div>
          <h4 class="title">E-Commerce</h4>
          <p class="description">Solusi toko online yang aman, scalable, dan mudah dikelola untuk meningkatkan penjualan online Anda.</p>
        </div>

        <div class="col-xl-4 col-lg-4 col-md-6 service-item" data-aos="fade-up" data-aos-delay="500">
          <div class="icon"><i class="bi bi-phone"></i></div>
          <h4 class="title">Aplikasi Mobile</h4>
          <p class="description">Pengembangan aplikasi mobile native dan cross-platform untuk iOS dan Android dengan performa optimal.</p>
        </div>

        <div class="col-xl-4 col-lg-4 col-md-6 service-item" data-aos="fade-up" data-aos-delay="600">
          <div class="icon"><i class="bi bi-headset"></i></div>
          <h4 class="title">Dukungan Teknis</h4>
          <p class="description">Layanan support 24/7 dan maintenance berkala untuk memastikan website Anda selalu berjalan optimal.</p>
        </div>
    </div>
  </section>

  <!-- Features Section -->
  <section id="features" class="features section bg-light">
    <div class="container section-title" data-aos="fade-up">
      <h2>Keunggulan Layanan Kami</h2>
      <p>Mengapa memilih DeCodein untuk kebutuhan digital Anda</p>
    </div>

    <div class="container">
      <div class="row align-items-center" data-aos="fade-up" data-aos-delay="100">
        <div class="col-12 col-lg-6">
          <img src="{{ asset('assets/img/working-1.jpg') }}" alt="Keunggulan Layanan" class="img-fluid rounded shadow">
        </div>
        <div class="col-12 col-lg-6 mt-4 mt-lg-0">
          <h3 style="font-size: clamp(1.5rem, 5vw, 2rem);">Solusi Digital Terpadu untuk Bisnis Anda</h3>
          <ul class="list-unstyled">
            <li><i class="bi bi-check-circle"></i> <span>Desain UI/UX yang intuitif dan user-friendly</span></li>
            <li><i class="bi bi-check-circle"></i> <span>Kinerja website cepat dan efisien</span></li>
            <li><i class="bi bi-check-circle"></i> <span>Tim profesional dengan pengalaman lebih dari 5 tahun</span></li>
            <li><i class="bi bi-check-circle"></i> <span>Dukungan teknis 24/7 untuk semua klien</span></li>
            <li><i class="bi bi-check-circle"></i> <span>Harga kompetitif dan transparan</span></li>
          </ul>
        </div>
      </div>
    </div>
  </section>

@endsection
