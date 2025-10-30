@extends('layouts.app')

@section('title', 'Tentang Kami - DeCodein')

@section('content')

  <!-- Page Title -->
  <div class="page-title light-background">
    <div class="container">
      <nav class="breadcrumbs">
        <ol>
          <li><a href="{{ url('/') }}">Beranda</a></li>
          <li class="current">About</li>
        </ol>
      </nav>
      <h1>About</h1>
    </div>
  </div>

  <!-- About 2 Section -->
  <section id="about-2" class="about-2 section">
    <div class="container" data-aos="fade-up">
      <div class="row g-4 g-lg-5" data-aos="fade-up" data-aos-delay="200">
        <div class="col-12 col-md-6 col-lg-5">
          <div class="about-img">
            <img src="{{ asset('assets/img/about-portrait.jpg') }}" class="img-fluid" alt="Tentang Kami">
          </div>
        </div>

        <div class="col-12 col-md-6 col-lg-7">
          <h3 class="pt-0 pt-md-3 pt-lg-5" style="font-size: clamp(1.5rem, 5vw, 2rem);">Kami Berdedikasi Memberikan Layanan Terbaik</h3>
          <p class="fst-italic" style="font-size: clamp(0.95rem, 2vw, 1rem);">Kami adalah tim profesional yang berfokus pada pengembangan website modern, efisien, dan berorientasi hasil untuk kesuksesan bisnis Anda.</p>
          <p style="font-size: clamp(0.95rem, 2vw, 1rem);">Dengan pengalaman lebih dari 5 tahun di industri digital, kami telah membantu ratusan perusahaan mencapai tujuan bisnis mereka melalui solusi teknologi yang inovatif dan terpercaya.</p>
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

  <!-- Skills Section -->
  <section id="skills" class="skills section bg-light">
    <div class="container section-title" data-aos="fade-up">
      <h2>Keahlian Kami</h2>
      <p>Teknologi dan Kemampuan yang Kami Kuasai</p>
    </div>
    <div class="container" data-aos="fade-up" data-aos-delay="100">
      <div class="row">
        <div class="col-12 col-lg-6 d-flex align-items-center">
          <img src="{{ asset('assets/img/skills.png') }}" class="img-fluid" alt="Keahlian">
        </div>
        <div class="col-12 col-lg-6 pt-4 pt-lg-0 content">
          <h3 style="font-size: clamp(1.5rem, 5vw, 2rem);">Keahlian Kami dalam Pengembangan Digital</h3>
          <p class="fst-italic" style="font-size: clamp(0.95rem, 2vw, 1rem);">Tim kami menguasai berbagai teknologi terkini untuk memberikan hasil terbaik bagi klien.</p>
          <div class="skills-content skills-animation">
            <div class="progress">
              <span class="skill"><span>JavaScript & React</span> <i class="val">100%</i></span>
              <div class="progress-bar-wrap"><div class="progress-bar" role="progressbar" aria-valuenow="100"></div></div>
            </div>
            <div class="progress">
              <span class="skill"><span>Laravel & PHP</span> <i class="val">95%</i></span>
              <div class="progress-bar-wrap"><div class="progress-bar" role="progressbar" aria-valuenow="95"></div></div>
            </div>
            <div class="progress">
              <span class="skill"><span>HTML & CSS</span> <i class="val">90%</i></span>
              <div class="progress-bar-wrap"><div class="progress-bar" role="progressbar" aria-valuenow="90"></div></div>
            </div>
            <div class="progress">
              <span class="skill"><span>Database & SQL</span> <i class="val">88%</i></span>
              <div class="progress-bar-wrap"><div class="progress-bar" role="progressbar" aria-valuenow="88"></div></div>
            </div>
            <div class="progress">
              <span class="skill"><span>UI/UX Design</span> <i class="val">85%</i></span>
              <div class="progress-bar-wrap"><div class="progress-bar" role="progressbar" aria-valuenow="85"></div></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

@endsection
