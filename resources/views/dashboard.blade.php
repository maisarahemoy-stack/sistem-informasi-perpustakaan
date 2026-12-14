
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="mb-4">
    <div class="page-heading">Dashboard</div>
    <div class="page-description">
        Selamat datang kembali, {{ Auth::user()->name }}!
        Berikut menu pengelolaan perpustakaan kamu.
    </div>
</div>

<div class="p-4 p-md-5 rounded-4 mb-4 text-white"
     style="background: linear-gradient(115deg, #213b63, #4776e6);">
    <div class="row align-items-center">
        <div class="col-md-8">
            <div class="text-white-50 mb-2">LIBRARY MANAGEMENT SYSTEM</div>
            <h2 class="fw-bold mb-3">
                Selamat Datang, {{ Auth::user()->name }}!
            </h2>
            <p class="mb-0 text-white-50">
                Kelola koleksi buku, anggota, kategori, serta transaksi
                perpustakaan dengan lebih mudah dan terorganisir.
            </p>
        </div>
        <div class="col-md-4 text-md-end mt-4 mt-md-0">
            <i class="bi bi-journal-bookmark-fill"
               style="font-size: 100px; opacity: .25;"></i>
        </div>
    </div>
</div>

<div class="mb-3">
    <h5 class="fw-bold mb-1">Menu Pengelolaan</h5>
    <p class="page-description">Pilih fitur yang ingin kamu gunakan.</p>
</div>

<div class="row g-4">

    <div class="col-md-6 col-xl-3">
        <a href="{{ route('books.index') }}" class="menu-card">
            <div class="menu-icon icon-blue">
                <i class="bi bi-book-half"></i>
            </div>
            <h5 class="fw-bold">Data Buku</h5>
            <p class="text-secondary small mb-3">
                Kelola koleksi buku, informasi, dan jumlah stok.
            </p>
            <span class="text-primary fw-semibold small">
                Buka menu <i class="bi bi-arrow-right"></i>
            </span>
        </a>
    </div>

    <div class="col-md-6 col-xl-3">
        <a href="{{ route('categories.index') }}" class="menu-card">
            <div class="menu-icon icon-cyan">
                <i class="bi bi-tags-fill"></i>
            </div>
            <h5 class="fw-bold">Kategori</h5>
            <p class="text-secondary small mb-3">
                Atur dan kelompokkan kategori koleksi buku.
            </p>
            <span class="text-primary fw-semibold small">
                Buka menu <i class="bi bi-arrow-right"></i>
            </span>
        </a>
    </div>

    <div class="col-md-6 col-xl-3">
        <a href="{{ route('members.index') }}" class="menu-card">
            <div class="menu-icon icon-purple">
                <i class="bi bi-people-fill"></i>
            </div>
            <h5 class="fw-bold">Data Anggota</h5>
            <p class="text-secondary small mb-3">
                Kelola informasi dan data anggota perpustakaan.
            </p>
            <span class="text-primary fw-semibold small">
                Buka menu <i class="bi bi-arrow-right"></i>
            </span>
        </a>
    </div>

    <div class="col-md-6 col-xl-3">
        <a href="{{ route('borrowings.index') }}" class="menu-card">
            <div class="menu-icon icon-orange">
                <i class="bi bi-arrow-left-right"></i>
            </div>
            <h5 class="fw-bold">Peminjaman</h5>
            <p class="text-secondary small mb-3">
                Kelola transaksi peminjaman dan pengembalian.
            </p>
            <span class="text-primary fw-semibold small">
                Buka menu <i class="bi bi-arrow-right"></i>
            </span>
        </a>
    </div>

</div>

<div class="modern-card p-4 mt-4">
    <div class="d-flex align-items-center gap-3">
        <div class="menu-icon icon-cyan mb-0">
            <i class="bi bi-shield-check"></i>
        </div>
        <div>
            <h6 class="fw-bold mb-1">Sistem Perpustakaan Aktif</h6>
            <p class="text-secondary small mb-0">
                Kamu masuk sebagai administrator. Gunakan menu di samping
                untuk mengelola seluruh aktivitas perpustakaan.
            </p>
        </div>
    </div>
</div>

@endsection
