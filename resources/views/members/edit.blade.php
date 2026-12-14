@extends('layouts.app')

@section('title', 'Edit Anggota')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <div class="page-heading">Edit Data Anggota</div>
        <div class="page-description">Perbarui informasi anggota perpustakaan.</div>
    </div>
    <a href="{{ route('members.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="modern-card p-4" style="max-width: 750px;">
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

    <form action="{{ route('members.update', $member) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Kode Anggota</label>
                <input type="text" name="member_code" class="form-control"
                       value="{{ old('member_code', $member->member_code) }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Nama Lengkap</label>
                <input type="text" name="name" class="form-control"
                       value="{{ old('name', $member->name) }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control"
                       value="{{ old('email', $member->email) }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Nomor Telepon</label>
                <input type="text" name="phone" class="form-control"
                       value="{{ old('phone', $member->phone) }}">
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">Alamat</label>
                <textarea name="address" class="form-control" rows="3">{{ old('address', $member->address) }}</textarea>
            </div>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
            </button>
            <a href="{{ route('members.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

@endsection
