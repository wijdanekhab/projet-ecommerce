<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>

    <div class="login-card">
        <div class="login-left"></div>

        <div class="login-right">
            <h2>Welcome to <span style="color:#4c6ef5;">MyProducts</span></h2>
            <p>Login to your account</p>

            <form action="{{ route('login') }}" method="post">
                @csrf

                <label class="form-label">Email</label>
                <input type="email" class="form-control" name="email">

                <label class="form-label mt-3">Password</label>
                <input type="password" class="form-control" name="password">

                @if(session('error'))
                    <div class="alert alert-danger mt-3">{{ session('error') }}</div>
                @endif

                <button type="submit" class="btn-login mt-4">Login</button>

                <div class="mt-3 text-center">
                    <a href="{{ route('register.form') }}" class="register-link">Create an account</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
