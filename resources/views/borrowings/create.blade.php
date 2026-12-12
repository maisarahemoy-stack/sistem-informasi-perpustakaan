
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Pinjaman - Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-sm border-0 mx-auto" style="max-width: 800px;">
        <div class="card-header bg-primary text-white p-3">
            <h4 class="mb-0">Tambah Data Peminjaman</h4>
        </div>

        <div class="card-body p-4">

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Terjadi kesalahan:</strong>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($books->isEmpty())
                <div class="alert alert-warning">
                    Belum ada buku dengan stok tersedia.
                    Tambahkan buku dan stok terlebih dahulu.
                </div>
            @endif

            @if($members->isEmpty())
                <div class="alert alert-warning">
                    Belum ada anggota perpustakaan.
                    Tambahkan anggota terlebih dahulu.
                </div>
            @endif

            <form action="{{ route('borrowings.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Anggota Peminjam</label>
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

                <div class="mb-3">
                    <label class="form-label">Tanggal Peminjaman</label>
                    <input type="date"
                           name="borrow_date"
                           class="form-control"
                           value="{{ old('borrow_date', date('Y-m-d')) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Pengembalian</label>
                    <input type="date"
                           name="due_date"
                           class="form-control"
                           value="{{ old('due_date', date('Y-m-d', strtotime('+7 days'))) }}"
                           required>
                </div>

                <hr>

                <h5 class="mb-3">Buku yang Dipinjam</h5>

                <div class="mb-3">
                    <label class="form-label">Pilih Buku</label>
                    <select name="books[0][book_id]" class="form-select" required>
                        <option value="">-- Pilih Buku --</option>
                        @foreach($books as $book)
                            <option value="{{ $book->id }}"
                                {{ old('books.0.book_id') == $book->id ? 'selected' : '' }}>
                                {{ $book->code }} - {{ $book->title }}
                                (Stok: {{ $book->stock }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label">Jumlah Buku</label>
                    <input type="number"
                           name="books[0][quantity]"
                           class="form-control"
                           value="{{ old('books.0.quantity', 1) }}"
                           min="1"
                           required>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit"
                            class="btn btn-primary"
                            {{ $books->isEmpty() || $members->isEmpty() ? 'disabled' : '' }}>
                        Simpan Pinjaman
                    </button>

                    <a href="{{ route('borrowings.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                </div>
            </form>

        </div>
    </div>
</div>

</body>
</html>
