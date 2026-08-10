<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register — ClientFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7fc; font-family: 'Segoe UI', sans-serif; }
        .card { border: none; border-radius: 14px; box-shadow: 0 4px 24px rgba(0,0,0,.08); }
        .btn-primary { background: #2e7df7; border: none; }
        .brand { color: #1a3c5e; font-weight: 700; font-size: 1.5rem; }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100">
    <div class="col-md-4">
        <div class="text-center mb-4">
            <a href="/" class="brand text-decoration-none">&#9646; ClientFlow</a>
        </div>
        <div class="card p-4">
            <h5 class="fw-bold mb-1">Create an account</h5>
            <p class="text-muted small mb-4">Get started with ClientFlow</p>

            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="/register">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Full Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Create Account</button>
            </form>
        </div>
        <p class="text-center text-muted mt-3 small">
            Already have an account? <a href="/login">Sign in</a>
        </p>
    </div>
</body>
</html>