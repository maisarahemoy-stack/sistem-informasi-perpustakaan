@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <div class="page-heading">Edit Buku</div>
        <div class="page-description">Perbarui informasi data buku perpustakaan.</div>
    </div>
    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="modern-card p-4" style="max-width: 820px;">
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('books.update', $book->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Kode Buku</label>
                <input type="text" name="code" class="form-control"
                       value="{{ old('code', $book->code) }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Kategori Buku</label>
                <select name="category_id" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">Judul Buku</label>
                <input type="text" name="title" class="form-control"
                       value="{{ old('title', $book->title) }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Penulis</label>
                <input type="text" name="author" class="form-control"
                       value="{{ old('author', $book->author) }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Penerbit</label>
                <input type="text" name="publisher" class="form-control"
                       value="{{ old('publisher', $book->publisher) }}">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Tahun Terbit</label>
                <input type="number" name="published_year" class="form-control"
                       value="{{ old('published_year', $book->published_year) }}" min="1000" max="2100">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Stok Buku</label>
                <input type="number" name="stock" class="form-control"
                       value="{{ old('stock', $book->stock) }}" min="0" max="999999" required>
            </div>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
            </button>
            <a href="{{ route('books.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

@endsection
