@extends('layouts.app')

@section('title', 'Tentang Aplikasi - Perpustakaan')

@section('content')
<div class="card shadow-sm p-4">
    <h2 class="fw-bold text-primary mb-3">Tentang Aplikasi</h2>
    <p class="fs-5 text-muted">
        Aplikasi <strong>Perpustakaan Sederhana</strong> ini dibuat sebagai bagian dari tugas eksplorasi <em>Routing</em> dan <em>Template</em> dalam framework Laravel.  
        Tujuan utama proyek ini adalah memberikan pemahaman dasar tentang bagaimana struktur halaman web dapat diatur dengan efisien menggunakan <code>Blade</code> layout dan <code>route</code> Laravel.
    </p>

    <p class="fs-6 mt-3">
        Website ini masih bersifat sederhana, namun dirancang dengan tampilan elegan agar mudah dipahami.  
        Setiap halaman menampilkan konten yang berbeda menggunakan layout utama yang konsisten.
    </p>

    <div class="alert alert-info mt-4">
        <strong>Catatan:</strong> Proyek ini dibuat murni untuk pembelajaran dan pengembangan kemampuan dalam pemrograman web modern.
    </div>
</div>
@endsection
