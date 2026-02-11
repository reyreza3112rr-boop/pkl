<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex justify-content-center align-items-center" style="min-height:100vh;">

<div class="card shadow p-4" style="max-width: 420px; width:100%; border-radius: 16px;">
    <h3 class="fw-bold mb-1">Register</h3>
    <small class="text-muted">Buat akun baru</small>

    @if(session('error'))
        <div class="alert alert-danger mt-3">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger mt-3">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register.post') }}" method="POST" class="mt-3">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama</label>
            <input type="text" name="name" class="form-control"
                   value="{{ old('name') }}" placeholder="Nama kamu" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Email</label>
            <input type="email" name="email" class="form-control"
                   value="{{ old('email') }}" placeholder="contoh@gmail.com" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Password</label>
            <input type="password" name="password" class="form-control"
                   placeholder="Password" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="form-control"
                   placeholder="Ulangi password" required>
        </div>

        <button type="submit" class="btn btn-success w-100 fw-semibold">
            Register
        </button>

        <div class="text-center mt-3">
            <span class="text-muted">Sudah punya akun?</span>
            <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Login</a>
        </div>
    </form>
</div>

</body>
</html>