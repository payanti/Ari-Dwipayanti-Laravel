<header>
<nav class="navbar navbar-expand-lg navbar-dark py-3">
  <div class="container">
    <a class="navbar-brand fw-bold fs-4" href="{{ route('home') }}">📚 Perpustakaan</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item mx-2"><a class="nav-link {{ Request::is('/') ? 'active fw-semibold' : '' }}" href="{{ route('home') }}">Beranda</a></li>
        <li class="nav-item mx-2"><a class="nav-link {{ Request::is('about') ? 'active fw-semibold' : '' }}" href="{{ route('about') }}">Tentang</a></li>
        <li class="nav-item mx-2"><a class="nav-link {{ Request::is('books') ? 'active fw-semibold' : '' }}" href="{{ route('books.index') }}">Daftar Buku</a></li>
      </ul>
    </div>
  </div>
</nav>
</header>
