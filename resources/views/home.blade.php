@extends('layouts.app')

@section('title', 'Beranda - DeCodein')

@section('content')

  <!-- Hero Section -->
  <section id="hero" class="hero section">
    <img src="{{ asset('assets/img/hero.jpg') }}" alt="Hero Background" data-aos="zoom-out" data-aos-delay="100">
    <div class="container text-center" data-aos="zoom-out" data-aos-delay="100">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <h2>Selamat Datang di DeCodein</h2>
          <p>Kami adalah tim kreatif profesional yang menghadirkan solusi desain website inovatif dan modern untuk kebutuhan bisnis Anda.</p>
          <a href="#about" class="btn-get-started">Mulai Sekarang</a>
        </div>
      </div>
    </div>
  </section>

  <!-- About Section -->
  <section id="about" class="about section">
    <div class="container section-title" data-aos="fade-up">{{--  --}}
      <h2>About Us</h2>
      <p>Kami adalah tim profesional yang berfokus pada pengembangan website modern, efisien, dan berorientasi hasil untuk kesuksesan bisnis Anda.</p>
    </div>

    <div class="container" data-aos="fade-up">
      <div class="row g-4 g-lg-5" data-aos="fade-up" data-aos-delay="200">
        <div class="col-lg-5">
          <div class="about-img">
            <img src="{{ asset('assets/img/about-portrait.jpg') }}" class="img-fluid" alt="Tentang Kami">
          </div>
        </div>

        <div class="col-lg-7">
          <h3 class="pt-0 pt-lg-5">Kami Berdedikasi Memberikan Layanan Terbaik</h3>
          {{-- <p class="fst-italic">Kami adalah tim profesional yang berfokus pada pengembangan website modern, efisien, dan berorientasi hasil untuk kesuksesan bisnis Anda.</p> --}}
          <p>Dengan pengalaman lebih dari 5 tahun di industri digital, kami telah membantu ratusan perusahaan mencapai tujuan bisnis mereka melalui solusi teknologi yang inovatif dan terpercaya.</p>
          <ul>
            <li><i class=""></i> <span>Desain dan Pengembangan Web yang Responsif</span></li>
            <li><i class=""></i> <span>Solusi E-Commerce yang Aman dan Scalable</span></li>
            <li><i class=""></i> <span>Tim Profesional dengan Sertifikasi Internasional</span></li>
            <li><i class=""></i> <span>Dukungan Teknis 24/7 untuk Semua Klien</span></li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section id="cta" class="cta section">
    <div class="container" data-aos="zoom-in">
      <div class="row justify-content-center">
        <div class="col-lg-8 text-center">
          <h3>Siap Mengembangkan Bisnis Anda?</h3>
          <p>Hubungi kami hari ini dan dapatkan konsultasi gratis untuk mengubah visi digital Anda menjadi kenyataan.</p>
          <a class="cta-btn" href="{{ route('contact') }}">Hubungi Kami Sekarang</a>
        </div>
      </div>
    </div>
  </section>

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
    </div>
  </section>

  <!-- Portfolio Section -->
  {{-- <section id="portfolio" class="portfolio section bg-light">
    <div class="container">
      <div class="section-title" data-aos="fade-up">
        <h2>Portofolio Us</h2>
        <p>Beberapa karya terbaru yang menampilkan kreativitas dan inovasi tim DeCodein</p>
      </div>

      <div class="row g-5">
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
          <div class="portfolio-item card shadow-sm overflow-hidden">
            <a href="{{ asset('assets/img/masonry-portfolio/company.jpg') }}" data-gallery="portfolio-gallery-home" class="glightbox">
              <img src="{{ asset('assets/img/masonry-portfolio/company.jpg') }}" class="card-img-top" alt="Website Company Profile">
            </a>
            <div class="card-body text-center">
              <h5 class="card-title">Website Company Profile</h5>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
          <div class="portfolio-item card shadow-sm overflow-hidden">
            <a href="{{ asset('assets/img/masonry-portfolio/mobile.jpg') }}" data-gallery="portfolio-gallery-home" class="glightbox">
              <img src="{{ asset('assets/img/masonry-portfolio/mobile.jpg') }}" class="card-img-top" alt="Aplikasi Mobile">
            </a>
            <div class="card-body text-center">
              <h5 class="card-title">Aplikasi Mobile Absensi</h5>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
          <div class="portfolio-item card shadow-sm overflow-hidden">
            <a href="{{ asset('assets/img/masonry-portfolio/uiux.jpg') }}" data-gallery="portfolio-gallery-home" class="glightbox">
              <img src="{{ asset('assets/img/masonry-portfolio/uiux.jpg') }}" class="card-img-top" alt="Desain UI/UX">
            </a>
            <div class="card-body text-center">
              <h5 class="card-title">Desain UI/UX Modern</h5>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
          <div class="portfolio-item card shadow-sm overflow-hidden">
            <a href="{{ asset('assets/img/masonry-portfolio/analisis.jpg') }}" data-gallery="portfolio-gallery-home" class="glightbox">
              <img src="{{ asset('assets/img/masonry-portfolio/analisis.jpg') }}" class="card-img-top" alt="Dashboard Analisis">
            </a>
            <div class="card-body text-center">
              <h5 class="card-title">Dashboard Analisis Data</h5>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
          <div class="portfolio-item card shadow-sm overflow-hidden">
            <a href="{{ asset('assets/img/masonry-portfolio/akademik.jpg') }}" data-gallery="portfolio-gallery-home" class="glightbox">
              <img src="{{ asset('assets/img/masonry-portfolio/akademik.jpg') }}" class="card-img-top" alt="Sistem Akademik">
            </a>
            <div class="card-body text-center">
              <h5 class="card-title">Sistem Informasi Akademik</h5>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
          <div class="portfolio-item card shadow-sm overflow-hidden">
            <a href="{{ asset('assets/img/masonry-portfolio/porto.jpg') }}" data-gallery="portfolio-gallery-home" class="glightbox">
              <img src="{{ asset('assets/img/masonry-portfolio/porto.jpg') }}" class="card-img-top" alt="Website Portfolio">
            </a>
            <div class="card-body text-center">
              <h5 class="card-title">Website Portfolio</h5>
            </div>
          </div>
        </div>
      </div>

      <div class="text-center mt-4">
        <a href="{{ route('porto') }}" class="btn btn-primary">Lihat Semua Proyek</a>
      </div>
    </div>
  </section> --}}

  <!-- Contact Section -->
  <section id="contact" class="contact section">
    <div class="container" data-aos="fade-up">
      <div class="section-title">
        <h2>Contact</h2>
        <p>Hubungi kami untuk kolaborasi atau pertanyaan proyek.</p>
      </div>

      <div class="row gy-4">
        <div class="col-lg-5">
          <div class="info-item d-flex align-items-center">
            <i class="bi bi-geo-alt flex-shrink-0"></i>
            <div>
              <h4>Lokasi:</h4>
              <p>Jl. Merdeka No. 123, Padang, Indonesia</p>
            </div>
          </div>

          <div class="info-item d-flex align-items-center">
            <i class="bi bi-envelope flex-shrink-0"></i>
            <div>
              <h4>Email:</h4>
              <p>info@decodein.com</p>
            </div>
          </div>

          <div class="info-item d-flex align-items-center">
            <i class="bi bi-phone flex-shrink-0"></i>
            <div>
              <h4>WhatsApp</h4>
              <p>+62 851 5644 2813</p>
            </div>
          </div>
        </div>

        <div class="col-lg-7">
          <form action="{{ route('contact.send') }}" method="post" class="php-email-form" data-aos="fade-up" data-aos-delay="100">
            @csrf
            <div class="row gy-4">
              <div class="col-md-6">
                <input type="text" name="name" class="form-control" placeholder="Nama Anda" required>
              </div>
              <div class="col-md-6">
                <input type="email" class="form-control" name="email" placeholder="Email Anda" required>
              </div>
              <div class="col-md-12">
                <textarea class="form-control" name="message" rows="6" placeholder="Pesan Anda" required></textarea>
              </div>
              <div class="col-md-12 text-center">
                <button type="submit" class="btn btn-primary">Kirim Pesan</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>

@endsection
