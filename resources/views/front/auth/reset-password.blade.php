```html
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | Online Auction</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: #f5f7fb;
        }
        .reset-card{
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }
        .reset-header{
            font-weight: 600;
            color:#333;
        }
        .btn-reset{
            background:#0d6efd;
            border:none;
            font-weight:500;
        }
        .btn-reset:hover{
            background:#0b5ed7;
        }
    </style>
</head>
<body>

<div class="container d-flex align-items-center justify-content-center min-vh-100">

    <div class="col-md-5 col-lg-4">
        <div class="card reset-card p-4">

            <h4 class="text-center mb-4 reset-header">
                Reset Your Password
            </h4>
<form method="POST" action="{{ route('password.update') }}">
    @csrf

    <input type="hidden" name="token" value="{{ request()->route('token') }}">

    <div class="mb-3">
        <label>Email</label>
        <input type="email" 
               name="email" 
               value="{{ request()->email }}" 
               class="form-control" 
               required>
    </div>

    <div class="mb-3">
        <label>New Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary w-100">
        Reset Password
    </button>

</form>

        </div>
    </div>

</div>

</body>
</html>
```
