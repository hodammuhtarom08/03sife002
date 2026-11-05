<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Admin</title>
    @vite(['resources/css/app.css'])
</head>
<style>
    body {
        background-image: url('{{ asset('images/unpam.jpg') }}');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        min-height: 100vh;
        position: relative;
        margin: 0;
        padding: 0;
    }
    body::before {
        content: "";
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 0;
    }

    .login-wrapper {
        position: relative;
        z-index: 1;
        display: flex;
        justify-content: center;
        min-height: 100vh;
        padding: 20px;
        align-items: center;
        height: 100vh;
    }
    .card {
        border-radius: 15px;
        overflow: hidden;
        width: 100%;
        max-width: 400px;
    }
    .btn-warning:hover {
        background-color: #e0a800;
        border-color: #d39e00;
    }
</style>

<body>
    <div class="login-wrapper">
        <div class="card shadow">
            <div class="card-header">
                <h3 class="text-center">Admin Login</h3>
            </div>
            <div class="card-body p-4">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form method="POST" action="{{ route('admin.login.submit') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input type="email" class="form-control" id="email" name="email" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-warning w-100 py-2 fw-bold">Login</button>
                </form>
                <div class="text-center mt-4 pt-2 text-muted border-top">
                    <small>Demo Login: admin@example.com / password</small>
                </div>
            </div>
        </div>
    </div>
</body>
</html>