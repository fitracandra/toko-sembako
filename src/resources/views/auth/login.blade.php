<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Toko Sembako</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-success-subtle">
<div class="container min-vh-100 d-flex align-items-center justify-content-center">
    <div class="card shadow border-0" style="max-width: 420px; width: 100%;">
        <div class="card-body p-4">
            <h4 class="fw-bold text-center mb-1">Toko Sembako</h4>
            <p class="text-center text-muted mb-4">Login Admin / Kasir</p>

            @if($errors->any())
                <div class="alert alert-danger">
                    Email atau password salah.
                </div>
            @endif

            <form method="POST" action="{{ route('login.process') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required autofocus>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <button class="btn btn-success w-100">
                    Login
                </button>
            </form>
        </div>
    </div>
</div>
</body>
</html>