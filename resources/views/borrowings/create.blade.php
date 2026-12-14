@extends('layouts.app')

@section('title', 'Tambah Peminjaman')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <div class="page-heading">Tambah Data Peminjaman</div>
        <div class="page-description">Catat transaksi peminjaman buku baru oleh anggota.</div>
    </div>
    <a href="{{ route('borrowings.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="modern-card p-4" style="max-width: 820px;">
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($books->isEmpty())
        <div class="alert alert-warning">
            Belum ada buku dengan stok tersedia. Tambahkan buku dan stok terlebih dahulu.
        </div>
    @endif

    @if($members->isEmpty())
        <div class="alert alert-warning">
            Belum ada anggota perpustakaan. Tambahkan anggota terlebih dahulu.
        </div>
    @endif

    <form action="{{ route('borrowings.store') }}" method="POST">
        @csrf

        <div class="row g-3">
            <div class="col-12">
                <label class="form-label fw-semibold">Anggota Peminjam</label>
                <select name="member_id" class="form-select" required>
                    <option value="">-- Pilih Anggota --</option>
                    @foreach($members as $member)
                        <option value="{{ $member->id }}"
                            {{ old('member_id') == $member->id ? 'selected' : '' }}>
                            {{ $member->name }} ({{ $member->member_code }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Tanggal Peminjaman</label>
                <input type="date"
                       name="borrow_date"
                       class="form-control"
                       value="{{ old('borrow_date', date('Y-m-d')) }}"
                       required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Tanggal Pengembalian</label>
                <input type="date"
                       name="due_date"
                       class="form-control"
                       value="{{ old('due_date', date('Y-m-d', strtotime('+7 days'))) }}"
                       required>
            </div>
        </div>

        <hr class="my-4">

        <h5 class="fw-bold mb-3">Buku yang Dipinjam</h5>

        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label fw-semibold">Pilih Buku</label>
                <select name="books[0][book_id]" class="form-select" required>
                    <option value="">-- Pilih Buku --</option>
                    @foreach($books as $book)
                        <option value="{{ $book->id }}"
                            {{ old('books.0.book_id') == $book->id ? 'selected' : '' }}>
                            {{ $book->code }} - {{ $book->title }} (Stok: {{ $book->stock }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">Jumlah Buku</label>
                <input type="number"
                       name="books[0][quantity]"
                       class="form-control"
                       value="{{ old('books.0.quantity', 1) }}"
                       min="1"
                       required>
            </div>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="submit"
                    class="btn btn-primary"
                    {{ $books->isEmpty() || $members->isEmpty() ? 'disabled' : '' }}>
                <i class="bi bi-check-lg me-1"></i> Simpan Pinjaman
            </button>
            <a href="{{ route('borrowings.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

@endsection
