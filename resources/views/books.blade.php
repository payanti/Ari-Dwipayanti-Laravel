@extends('layouts.app')

@section('title', 'Daftar Buku - Perpustakaan')

@section('content')
<h2 class="fw-bold text-primary mb-4 text-center">📚 Daftar Buku Perpustakaan</h2>
<p class="text-muted text-center mb-5">
    Berikut ini adalah beberapa buku dummy yang menjadi koleksi awal di perpustakaan sederhana ini.
</p>

@php
    $books = [
        ['id'=>1, 'title'=>'Pemrograman PHP Untuk Pemula', 'author'=>'Agus Santoso', 'year'=>2020],
        ['id'=>2, 'title'=>'Belajar Laravel Modern', 'author'=>'Siti Aminah', 'year'=>2022],
        ['id'=>3, 'title'=>'Basis Data MySQL', 'author'=>'Budi Setiawan', 'year'=>2019],
        ['id'=>4, 'title'=>'Kecerdasan Buatan Dasar', 'author'=>'Rina Wijaya', 'year'=>2023],
    ];
@endphp

<div class="table-responsive">
    <table class="table table-hover align-middle text-center shadow-sm">
        <thead class="table-primary">
            <tr>
                <th>#</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Tahun Terbit</th>
            </tr>
        </thead>
        <tbody>
            @foreach($books as $book)
            <tr>
                <td>{{ $book['id'] }}</td>
                <td class="text-start">{{ $book['title'] }}</td>
                <td>{{ $book['author'] }}</td>
                <td>{{ $book['year'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="text-center mt-4">
    <p class="text-secondary">Total Buku: <strong>{{ count($books) }}</strong> judul</p>
</div>
@endsection
