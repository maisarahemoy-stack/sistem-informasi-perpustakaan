@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <div class="page-heading">Detail Transaksi Peminjaman</div>
        <div class="page-description">Informasi lengkap peminjaman dan daftar buku.</div>
    </div>
    <a href="{{ route('borrowings.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="modern-card p-4 mb-4">
    <h5 class="fw-bold mb-3">Informasi Peminjaman</h5>

    <table class="table table-bordered mb-0">
        <tr>
            <th width="30%">Kode Anggota</th>
            <td>{{ $borrowing->member->member_code }}</td>
        </tr>
        <tr>
            <th>Nama Anggota</th>
            <td>{{ $borrowing->member->name }}</td>
        </tr>
        <tr>
            <th>Email</th>
            <td>{{ $borrowing->member->email }}</td>
        </tr>
        <tr>
            <th>Tanggal Peminjaman</th>
            <td>{{ $borrowing->borrow_date->format('d-m-Y') }}</td>
        </tr>
        <tr>
            <th>Batas Pengembalian</th>
            <td>{{ $borrowing->due_date->format('d-m-Y') }}</td>
        </tr>
        @if($borrowing->returned_at)
        <tr>
            <th>Tanggal Dikembalikan</th>
            <td>{{ $borrowing->returned_at->format('d-m-Y') }}</td>
        </tr>
        @endif
        <tr>
            <th>Status</th>
            <td>
                @if($borrowing->status == 'borrowed')
                    <span class="badge bg-warning text-dark">Sedang Dipinjam</span>
                @else
                    <span class="badge bg-success">Sudah Dikembalikan</span>
                @endif
            </td>
        </tr>
    </table>
</div>

<div class="modern-card p-4">
    <h5 class="fw-bold mb-3">Daftar Buku yang Dipinjam</h5>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Jumlah</th>
                </tr>
            </thead>

            <tbody>
                @forelse($borrowing->details as $index => $detail)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $detail->book->code }}</span></td>
                        <td class="fw-semibold">{{ $detail->book->title }}</td>
                        <td>{{ $detail->book->author }}</td>
                        <td>{{ $detail->quantity }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            Belum ada buku dalam transaksi ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex gap-2 mt-4">
        @if($borrowing->status == 'borrowed')
            <form action="{{ route('borrowings.return', $borrowing->id) }}"
                  method="POST"
                  onsubmit="return confirm('Apakah buku ini benar-benar sudah dikembalikan?')">
                @csrf
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check2-circle me-1"></i> Kembalikan Buku
                </button>
            </form>
        @else
            <button class="btn btn-secondary" disabled>
                <i class="bi bi-check2-all me-1"></i> Buku Sudah Dikembalikan
            </button>
        @endif

        <a href="{{ route('borrowings.index') }}" class="btn btn-outline-secondary">
            Kembali ke Daftar Peminjaman
        </a>
    </div>
</div>

@endsection
