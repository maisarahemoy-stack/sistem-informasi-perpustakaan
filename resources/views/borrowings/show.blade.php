
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Peminjaman - Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-sm border-0">

        <div class="card-header bg-primary text-white p-3">
            <h4 class="mb-0">Detail Transaksi Peminjaman</h4>
        </div>

        <div class="card-body p-4">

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

            <h5 class="mb-3">Informasi Peminjaman</h5>

            <table class="table table-bordered">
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

            <h5 class="mt-4 mb-3">Daftar Buku yang Dipinjam</h5>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-light">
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
                                <td>{{ $detail->book->code }}</td>
                                <td>{{ $detail->book->title }}</td>
                                <td>{{ $detail->book->author }}</td>
                                <td>{{ $detail->quantity }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">
                                    Belum ada buku dalam transaksi ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Tombol Pengembalian --}}
            @if($borrowing->status == 'borrowed')
                <form action="{{ route('borrowings.return', $borrowing->id) }}"
                      method="POST"
                      class="d-inline"
                      onsubmit="return confirm('Apakah buku ini benar-benar sudah dikembalikan?')">

                    @csrf

                    <button type="submit" class="btn btn-success mt-3">
                        Kembalikan Buku
                    </button>
                </form>
            @else
                <button class="btn btn-secondary mt-3" disabled>
                    Buku Sudah Dikembalikan
                </button>
            @endif

            {{-- Tombol Kembali --}}
            <a href="{{ route('borrowings.index') }}" class="btn btn-secondary mt-3">
                Kembali ke Daftar Peminjaman
            </a>

        </div>
    </div>
</div>

</body>
</html>
