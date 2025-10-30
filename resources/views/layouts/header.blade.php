<header id="header" class="header d-flex align-items-center sticky-top">
  <div class="container-fluid container-xl position-relative d-flex align-items-center">

  <a href="{{ url('/') }}" class="logo d-flex align-items-center me-auto">
    <img src="{{ asset('assets/img/logo1.png') }}" alt="DeCodein Logo" class="sitename" style="height: 100px;">
</a>


  <nav id="navmenu" class="navmenu">
    <ul>
      <li><a href="{{ route('home') }}" class="{{ request()->is('/') || request()->is('home') ? 'active' : '' }}">Home</a></li>
      <li><a href="{{ route('about') }}" class="{{ request()->is('about') ? 'active' : '' }}">About</a></li>
      <li><a href="{{ route('service') }}" class="{{ request()->is('service') ? 'active' : '' }}">Service</a></li>
      <li><a href="{{ route('porto') }}" class="{{ request()->is('porto') ? 'active' : '' }}">Portfolio</a></li>
      <li><a href="{{ route('contact') }}" class="{{ request()->is('contact') ? 'active' : '' }}">Contact</a></li>
    </ul>
    <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
  </nav>

  {{-- <a class="btn-getstarted" href="{{ route('about') }}">Mulai Sekarang</a> --}}

</div>

</header>
