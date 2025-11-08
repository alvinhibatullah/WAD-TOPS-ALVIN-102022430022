@extends('layouts.dashboard')

@section('title', 'Detail Kucing')

@section('content')
<div class="cat-card mx-auto" style="max-width: 600px;">
    <h2 class="cat-title mb-3 text-center">{{ $kucing->nama_kucing }}</h2> <!--1. Panggil variabel untuk menampilkan nama kucing -->
    <ul class="list-group list-group-flush">
        <li class="list-group-item"><strong>Ras:</strong> {{ $kucing->ras }}</li> <!--2. Panggil variabel untuk menampilkan ras kucing -->
        <li class="list-group-item"><strong>Warna Bulu:</strong> {{ $kucing->warna_bulu }}</li> <!--3. Panggil variabel untuk menampilkan warna bulu kucing -->
        <li class="list-group-item"><strong>Usia:</strong> {{ $kucing->usia }} tahun</li> <!--4. Panggil variabel untuk menampilkan usia kucing -->
        <li class="list-group-item"><strong>Deskripsi:</strong> {{ $kucing->deskripsi }}</li> <!--5. Panggil variabel untuk menampilkan deskripsi kucing -->
    </ul>
    <div class="text-center mt-4">
         <!--4. Isi value untuk atribut href agar mendirect ke halaman daftar kucing -->
        <a href="/kucing" class="btn btn-custom">Kembali ke Daftar</a>
    </div>
</div>
@endsection
