
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary shadow-sm">
    <div class="container">
        <span class="navbar-brand fw-bold">📚 Sistem Informasi Perpustakaan</span>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-light btn-sm">
                Logout
            </button>
        </form>
    </div>
</nav>

<div class="container py-5">
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 p-md-5">
            <h2 class="fw-bold">Selamat Datang, {{ Auth::user()->name }}!</h2>
            <p class="text-secondary mb-0">
                Kamu berhasil login ke Sistem Informasi Perpustakaan.
            </p>
        </div>
    </div>
</div>

</body>
</html>
