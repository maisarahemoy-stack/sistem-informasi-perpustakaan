
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Transaksi Peminjaman - Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Transaksi Peminjaman</h2>
            <p class="text-muted">Daftar seluruh transaksi peminjaman buku.</p>
        </div>

        <a href="{{ route('borrowings.create') }}" class="btn btn-primary">
            + Tambah Peminjaman
        </a>
    </div>

    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary mb-3">
        Kembali ke Dashboard
    </a>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body table-responsive">

            <table class="table table-striped table-hover align-middle">
                <thead class="table-primary">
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
                                {{ $borrowing->member->name }}
                                <br>
                                <small class="text-muted">
                                    {{ $borrowing->member->member_code }}
                                </small>
                            </td>

                            <td>{{ $borrowing->borrow_date }}</td>

                            <td>{{ $borrowing->due_date }}</td>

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
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                Belum ada transaksi peminjaman.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $borrowings->links() }}

        </div>
    </div>

</div>

</body>
</html>
