@extends('layouts.app')

@section('title', 'Beranda - Perpustakaan')

@section('content')
<div class="text-center mb-5">
    <h1 class="fw-bold text-primary mb-3">Selamat Datang di Perpustakaan Sederhana</h1>
    <p class="lead text-secondary">
        Jelajahi dunia pengetahuan melalui koleksi buku-buku pilihan.  
        Situs ini dirancang untuk membantu pengguna memahami konsep routing dan template di Laravel dengan cara yang menarik dan elegan.
    </p>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card p-3 text-center">
            <h5 class="fw-semibold text-primary">📖 Koleksi Buku</h5>
            <p class="text-muted">Lihat berbagai buku fiksi, ilmiah, hingga teknologi yang tersimpan rapi di perpustakaan ini.</p>
            <a href="{{ route('books.index') }}" class="btn btn-outline-primary btn-sm">Lihat Buku</a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 text-center">
            <h5 class="fw-semibold text-success">💡 Informasi Menarik</h5>
            <p class="text-muted">Pelajari bagaimana website ini dibuat menggunakan framework Laravel dan Blade Template.</p>
            <a href="{{ route('about') }}" class="btn btn-outline-success btn-sm">Pelajari</a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 text-center">
            <h5 class="fw-semibold text-danger">🎯 Tujuan Proyek</h5>
            <p class="text-muted">Menunjukkan pemahaman dasar konsep routing, layout, dan komponen dalam Laravel.</p>
        </div>
    </div>
</div>
@endsection
