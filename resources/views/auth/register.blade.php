<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Register</title>
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">

</head>

<body>

    <div class="register-card">
        <div class="left-register"></div>

        <div class="right-register">
            <h1>Create your account</h1>

            <form action="{{ route('register') }}" method="post">
                @csrf

                <label class="form-label">nom d'utilisateure</label>
                <input type="text" class="form-control" name="name">

                <label class="form-label">age</label>
                <input type="number" class="form-control" name="age">

                <label class="form-label">numéro de téléphone</label>
                <input type="number" class="form-control" name="numero">

<br/>

                <select class="form-select" aria-label="Default select example" name="countrie">
                    <option selected>choisire votre pays</option>
                    @foreach($countries as $countrie)
                     <option value="{{$countrie}}">{{$countrie}}</option>
                    @endforeach
                </select>


                <label class="form-label mt-3">Email</label>
                <input type="email" class="form-control" name="email">

                <label class="form-label mt-3">Password</label>
                <input type="password" class="form-control" name="password">

                <button type="submit" class="btn-register mt-4">Register</button>

                <div class="mt-3 text-center">
                    <a href="{{ route('login.form') }}" class="login-link">Already have an account? Login</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
