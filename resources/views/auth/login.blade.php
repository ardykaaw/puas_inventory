<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Gudang PT PUAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #e9f7ef 0%, #fff 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            border: none;
            border-radius: 1.5rem;
            box-shadow: 0 8px 32px 0 rgba(34, 139, 34, 0.15);
            padding: 2.5rem 2rem 2rem 2rem;
            background: #fff;
            max-width: 380px;
            width: 100%;
        }
        .login-logo {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        .login-logo img {
            height: 60px;
            margin-bottom: 0.5rem;
        }
        .login-title {
            font-weight: 700;
            color: #198754;
            font-size: 1.6rem;
        }
        .btn-success {
            background: linear-gradient(90deg, #198754 60%, #27ae60 100%);
            border: none;
        }
        .btn-success:hover {
            background: #145c32;
        }
        .alert-danger {
            background: #dc3545;
            color: #fff;
            border: none;
        }
    </style>
</head>
<body>
    <div class="login-card mx-auto">
        <div class="login-logo">
            <span style="height:60px;display:flex;align-items:center;justify-content:center;color:#198754;">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-box-icon lucide-box"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
            </span>
            <div class="login-title">PUAS Inventory</div>
        </div>
        <form method="POST" action="{{ url('/login') }}" autocomplete="off">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autofocus>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            @if($errors->any())
                <div class="alert alert-danger text-center mb-3">
                    {{ $errors->first() }}
                </div>
            @endif
            <button type="submit" class="btn btn-success w-100 py-2">Login</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
