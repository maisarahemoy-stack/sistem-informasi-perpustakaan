@extends('layouts.app')

@section('title', 'Transaksi Peminjaman')

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <div class="page-heading">Transaksi Peminjaman</div>
        <div class="page-description">Daftar seluruh transaksi peminjaman dan pengembalian buku.</div>
    </div>
    <a href="{{ route('borrowings.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Peminjaman
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="modern-card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Anggota</th>
                    <th>Tanggal Pinjam</th>
                    <th>Batas Pengembalian</th>
                    <th>Jumlah Jenis Buku</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($borrowings as $borrowing)
                    <tr>
                        <td>{{ $borrowings->firstItem() + $loop->index }}</td>
                        <td>
                            <div class="fw-semibold">{{ $borrowing->member->name }}</div>
                            <small class="text-muted">{{ $borrowing->member->member_code }}</small>
                        </td>
                        <td>{{ $borrowing->borrow_date->format('d-m-Y') }}</td>
                        <td>{{ $borrowing->due_date->format('d-m-Y') }}</td>
                        <td>{{ $borrowing->details->count() }}</td>
                        <td>
                            @if($borrowing->status == 'borrowed')
                                <span class="badge bg-warning text-dark">Dipinjam</span>
                            @else
                                <span class="badge bg-success">Dikembalikan</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('borrowings.show', $borrowing) }}"
                               class="btn btn-info btn-sm text-white">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Belum ada transaksi peminjaman.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($borrowings->hasPages())
        <div class="mt-3">
            {{ $borrowings->links() }}
        </div>
    @endif
</div>

@endsection
