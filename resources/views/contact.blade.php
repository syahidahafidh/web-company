@extends('layouts.app')

@section('title', 'Kontak - DeCodein')

@section('content')

  <!-- Page Title -->
  <div class="page-title light-background">
    <div class="container">
      <nav class="breadcrumbs">
        <ol>
          <li><a href="{{ route('home') }}">Beranda</a></li>
          <li class="current">Contact</li>
        </ol>
      </nav>
      <h1>Contact</h1>
    </div>
  </div>

  <!-- Contact Section -->
  <section id="contact" class="contact section">
    <div class="container" data-aos="fade-up" data-aos-delay="100">

      <div class="mb-4" data-aos="fade-up" data-aos-delay="200">
        <iframe style="border:0; width: 100%; height: 400px;" 
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.8217189849654!2d100.3616669!3d-0.9478859!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2fd4c5c5c5c5c5c5%3A0x1234567890!2sJl.%20Merdeka%20No.%20123%2C%20Padang%2C%20Indonesia!5e0!3m2!1sid!2sid!4v1234567890" 
          frameborder="0" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
        </iframe>
      </div>

      <div class="row gy-4">

        <div class="col-lg-4">
          <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
            <i class="bi bi-geo-alt flex-shrink-0"></i>
            <div>
              <h3>Lokasi</h3>
              <p>Jl. Merdeka No. 123, Padang, Indonesia</p>
            </div>
          </div>

          <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
            <i class="bi bi-telephone flex-shrink-0"></i>
            <div>
              <h3>WhatsApp</h3>
              <p>+62 851 5644 2813</p>
            </div>
          </div>

          <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="500">
            <i class="bi bi-envelope flex-shrink-0"></i>
            <div>
              <h3>Email</h3>
              <p>info@decodein.com</p>
            </div>
          </div>

          <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="600">
            <i class="bi bi-clock flex-shrink-0"></i>
            <div>
              <h3>Jam Operasional</h3>
              <p><strong>Senin–Jumat:</strong> 09:00 - 18:00<br><strong>Sabtu:</strong> 10:00 - 14:00<br><strong>Minggu:</strong> Tutup</p>
            </div>
          </div>
        </div>

        <div class="col-lg-8">
          <form action="{{ route('contact.send') }}" method="post" class="php-email-form" data-aos="fade-up" data-aos-delay="200">
            @csrf
            <div class="row gy-4">
              <div class="col-md-6">
                <input type="text" name="name" class="form-control" placeholder="Nama Anda" required>
              </div>

              <div class="col-md-6">
                <input type="email" name="email" class="form-control" placeholder="Email Anda" required>
              </div>

              <div class="col-md-12">
                <textarea name="message" class="form-control" rows="6" placeholder="Pesan Anda" required></textarea>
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
