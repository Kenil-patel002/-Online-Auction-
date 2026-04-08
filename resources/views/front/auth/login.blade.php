<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }
        .login-card {
            max-width: 420px;
            margin: auto;
            margin-top: 10vh;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="login-card">
        <div class="card shadow">
            <div class="card-body p-4">

                <h3 class="text-center mb-4">User Login</h3>

                {{-- Error Message --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('user.login.submit') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Email address</label>
                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ old('email') }}"
                               placeholder="Enter email"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password"
                               name="password"
                               class="form-control"
                               placeholder="Enter password"
                               required>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            Login
                        </button>
                    </div>

                    <div class="text-center mt-2">
    <a href="{{ route('password.request') }}">Forgot Password?</a>
</div>
                </form>

                <div class="text-center mt-3">
                    <small>
                        Don’t have an account?
                        <a href="{{ route('user.register') }}">Register</a>
                    </small>
                </div>

            </div>
        </div>
    </div>
</div>

</body>
</html>
