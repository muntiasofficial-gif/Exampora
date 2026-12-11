<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login | Exampora</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f3f6fc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            padding: 20px;
        }

        .login-card {
            background: white;
            padding: 40px 35px;
            border-radius: 18px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.06);
        }

        .brand {
            color: #198754;
            font-size: 30px;
            text-align: center;
        }

        .subtitle {
            color: #7b8495;
            text-align: center;
            font-size: 13px;
            margin-bottom: 30px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
        }

        .form-control {
            padding: 12px;
            border-radius: 9px;
            font-size: 13px;
        }

        .btn-login {
            background: #198754;
            color: white;
            padding: 12px;
            border-radius: 9px;
            font-weight: 600;
            width: 100%;
            border: none;
        }

        .btn-login:hover {
            background: #157347;
            color: white;
        }

        .form-control:focus {
            border-color: #75b798;
            box-shadow: 0 0 0 0.25rem rgba(0, 0, 0, 0.15);
        }

        .footer-text {
            text-align: center;
            font-size: 11px;
            color: #9ca3af;
            margin-top: 25px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="brand">Exampora</div>
            <div class="subtitle">Online Examplation Management System</div>
            <h5 class="fw-bold mb-1">Wellcome, Everyone!</h5>
            <p class="text-secondary small mb-4">Silahkan login untuk melanjutkan...</p>
            @if ($errors->any())
                <div class="alert alert-danger small">{{ $errors->first() }}</div>
            @endif
            <form action="{{ route('login.process') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="Masukan email" value="{{ old('email') }}" required>
                </div>
                <div class="mb-4">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Masukan password" required>
                </div>
                <button type="submit" class="btn-login">Login</button>
            </form>
            <div class="footer-text">Copyright &copy; {{ date('Y') }} Exampora. Ini Punya Gw Ya...</div>
        </div>
    </div>
</body>
</html>