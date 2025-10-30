@extends('layouts.app')

@section('title', 'Portfolio - DeCodein')

@section('content')

<main class="main">

  <!-- Page Title -->
  <div class="page-title light-background">
    <div class="container">
      <nav class="breadcrumbs">
        <ol>
          <li><a href="{{ url('/') }}">Home</a></li>
          <li class="current">Portfolio</li>
        </ol>
      </nav>
      <h1>Portfolio</h1>
    </div>
  </div>
  <!-- End Page Title -->

  <!-- Portfolio Section -->
  <section id="portfolio" class="portfolio section">
    <div class="container">

      <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

        <ul class="portfolio-filters isotope-filters" data-aos="fade-up" data-aos-delay="100">
          <li data-filter="*" class="filter-active">All</li>
          <li data-filter=".filter-app">App</li>
          <li data-filter=".filter-product">Ui&Analisis</li>
          <li data-filter=".filter-branding">Web</li>
        </ul>
        <!-- End Portfolio Filters -->

        <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">

          <!-- Portfolio Item 1 -->
          <div class="col-12 col-md-6 col-lg-4 col-xl-4 portfolio-item isotope-item filter-branding">
            <img src="{{ asset('assets/img/masonry-portfolio/company.jpg') }}" class="img-fluid" alt="">
            <div class="portfolio-info">
              <h4>Website Company Profile</h4>
              <a href="{{ asset('assets/img/masonry-portfolio/company.jpg') }}" data-gallery="portfolio-gallery-app" class="glightbox preview-link" title="Website Company Profile">
                <i class="bi bi-zoom-in"></i>
              </a>
            </div>
          </div>

          <!-- Portfolio Item 2 -->
          <div class="col-12 col-md-6 col-lg-4 col-xl-4 portfolio-item isotope-item filter-app">
            <img src="{{ asset('assets/img/masonry-portfolio/mobile.jpg') }}" class="img-fluid" alt="">
            <div class="portfolio-info">
              <h4>Aplikasi Mobile Absensi</h4>
              <a href="{{ asset('assets/img/masonry-portfolio/mobile.jpg') }}" data-gallery="portfolio-gallery-product" class="glightbox preview-link" title="Aplikasi Mobile Absensi">
                <i class="bi bi-zoom-in"></i>
              </a>
            </div>
          </div>

          <!-- Portfolio Item 3 -->
          <div class="col-12 col-md-6 col-lg-4 col-xl-4 portfolio-item isotope-item filter-product">
            <img src="{{ asset('assets/img/masonry-portfolio/uiux.jpg') }}" class="img-fluid" alt="">
            <div class="portfolio-info">
              <h4>Desain UI/UX Modern</h4>
              <a href="{{ asset('assets/img/masonry-portfolio/uiux.jpg') }}" data-gallery="portfolio-gallery-branding" class="glightbox preview-link" title="Desain UI/UX Modern">
                <i class="bi bi-zoom-in"></i>
              </a>
            </div>
          </div>

          <!-- Portfolio Item 4 -->
          <div class="col-12 col-md-6 col-lg-4 col-xl-4 portfolio-item isotope-item filter-product">
            <img src="{{ asset('assets/img/masonry-portfolio/analisis.jpg') }}" class="img-fluid" alt="">
            <div class="portfolio-info">
              <h4>Dashboard Analisis Data</h4>
              <a href="{{ asset('assets/img/masonry-portfolio/analisis.jpg') }}" data-gallery="portfolio-gallery-app" class="glightbox preview-link" title="Dashboard Analisis Data">
                <i class="bi bi-zoom-in"></i>
              </a>
            </div>
          </div>

          <!-- Portfolio Item 5 -->
          <div class="col-12 col-md-6 col-lg-4 col-xl-4 portfolio-item isotope-item filter-branding">
            <img src="{{ asset('assets/img/masonry-portfolio/akademik.jpg') }}" class="img-fluid" alt="">
            <div class="portfolio-info">
              <h4>Sistem Informasi Akademik</h4>
              <a href="{{ asset('assets/img/masonry-portfolio/akademik.jpg') }}" data-gallery="portfolio-gallery-product" class="glightbox preview-link" title="Sistem Informasi Akademik">
                <i class="bi bi-zoom-in"></i>
              </a>
            </div>
          </div>

          <!-- Portfolio Item 6 -->
          <div class="col-12 col-md-6 col-lg-4 col-xl-4 portfolio-item isotope-item filter-branding">
            <img src="{{ asset('assets/img/masonry-portfolio/e.jpg') }}" class="img-fluid" alt="">
            <div class="portfolio-info">
              <h4>Website E-Commerce</h4>
              <a href="{{ asset('assets/img/masonry-portfolio/e.jpg') }}" data-gallery="portfolio-gallery-branding" class="glightbox preview-link" title="Website E-Commerce">
                <i class="bi bi-zoom-in"></i>
              </a>
            </div>
          </div>

          <!-- Portfolio Item 7 -->
          <div class="col-12 col-md-6 col-lg-4 col-xl-4 portfolio-item isotope-item filter-branding">
            <img src="{{ asset('assets/img/masonry-portfolio/promosi.jpg') }}" class="img-fluid" alt="">
            <div class="portfolio-info">
              <h4>Landing Page Promosi</h4>
              <a href="{{ asset('assets/img/masonry-portfolio/promosi.jpg') }}" data-gallery="portfolio-gallery-app" class="glightbox preview-link" title="Landing Page Promosi">
                <i class="bi bi-zoom-in"></i>
              </a>
            </div>
          </div>

          <!-- Portfolio Item 8 -->
          <div class="col-12 col-md-6 col-lg-4 col-xl-4 portfolio-item isotope-item filter-app">
            <img src="{{ asset('assets/img/masonry-portfolio/booking.jpg') }}" class="img-fluid" alt="">
            <div class="portfolio-info">
              <h4>Aplikasi Booking Online</h4>
              <a href="{{ asset('assets/img/masonry-portfolio/booking.jpg') }}" data-gallery="portfolio-gallery-product" class="glightbox preview-link" title="Aplikasi Booking Online">
                <i class="bi bi-zoom-in"></i>
              </a>
            </div>
          </div>

          <!-- Portfolio Item 9 -->
          <div class="col-12 col-md-6 col-lg-4 col-xl-4 portfolio-item isotope-item filter-branding">
            <img src="{{ asset('assets/img/masonry-portfolio/porto.jpg') }}" class="img-fluid" alt="">
            <div class="portfolio-info">
              <h4>Website portofolio</h4>
              <a href="{{ asset('assets/img/masonry-portfolio/porto.jpg') }}" data-gallery="portfolio-gallery-branding" class="glightbox preview-link" title="Website portofolio">
                <i class="bi bi-zoom-in"></i>
              </a>
            </div>
          </div>

        </div><!-- End Portfolio Container -->
      </div>
    </div>
  </section>
  <!-- /Portfolio Section -->

</main>

@endsection
