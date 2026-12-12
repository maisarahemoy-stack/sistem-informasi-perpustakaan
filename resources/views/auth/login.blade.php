
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #e0ecff, #f5f7ff);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            border: none;
            border-radius: 18px;
            box-shadow: 0 12px 35px rgba(30, 60, 100, .12);
        }
        .brand-icon {
            width: 65px;
            height: 65px;
            border-radius: 18px;
            background: #e5efff;
            color: #2456a6;
            display: grid;
            place-items: center;
            font-size: 30px;
            margin: auto;
        }
        .btn-primary {
            background: #2456a6;
            border: none;
            padding: 11px;
        }
        .btn-primary:hover {
            background: #193f7d;
        }
    </style>
</head>
<body>

<div class="card login-card p-4 p-md-5">
    <div class="text-center mb-4">
        <div class="brand-icon mb-3">📚</div>
        <h3 class="fw-bold">Perpustakaan</h3>
        <p class="text-secondary">Silakan login sebagai Admin</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Email Admin</label>
            <input type="email" name="email"
                class="form-control"
                value="{{ old('email') }}"
                placeholder="Masukkan email"
                required autofocus>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password"
                class="form-control"
                placeholder="Masukkan password"
                required>
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox"
                name="remember" value="1" id="remember">
            <label class="form-check-label" for="remember">
                Ingat saya
            </label>
        </div>

        <button type="submit" class="btn btn-primary w-100">
            Login
        </button>
    </form>

    <p class="text-center text-secondary small mt-4 mb-0">
        Sistem Informasi Perpustakaan
    </p>
</div>

</body>
</html>
