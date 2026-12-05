<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>PharmaCare | Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f4fbfa;
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            width: 420px;
            max-width: 95%;
            background: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0,0,0,.06);
        }

        .brand {
            color: #3ebbb1;
            font-size: 32px;
            font-weight: 700;
        }

        .btn-login {
            background: #3ebbb1;
            color: white;
            border: none;
            padding: 12px;
        }

        .btn-login:hover {
            background: #299e95;
            color: white;
        }

        .form-control {
            padding: 12px;
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="text-center mb-4">

        <div class="brand">
            <i class="bi bi-capsule"></i>
            PharmaCare
        </div>

        <p class="text-muted mt-2">
            Pharmacy Management System
        </p>

    </div>

    <h4 class="mb-4">Welcome Back</h4>

    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.submit') }}">

        @csrf

        <div class="mb-3">
            <label class="form-label">Username</label>

            <input type="text"
                   name="Username"
                   class="form-control"
                   value="{{ old('Username') }}"
                   placeholder="Enter username"
                   required>
        </div>

        <div class="mb-4">
            <label class="form-label">Password</label>

            <input type="password"
                   name="password"
                   class="form-control"
                   placeholder="Enter password"
                   required>
        </div>

        <button type="submit"
                class="btn btn-login w-100">

            <i class="bi bi-box-arrow-in-right me-2"></i>
            Sign In

        </button>

    </form>

    <p class="text-center text-muted small mt-4 mb-0">
        &copy; {{ date('Y') }} PharmaCare
    </p>

</div>

</body>
</html>