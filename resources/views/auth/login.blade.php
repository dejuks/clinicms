<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Niyana Medium Clinic - Login</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome.min.css') }}">

    <style>
        body {
            background: linear-gradient(135deg, #0d6efd, #20c997);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .login-card {
            background: #fff;
            width: 100%;
            max-width: 420px;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .logo {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo img {
            width: 90px;
        }

        .form-control {
            height: 45px;
            border-radius: 10px;
        }

        .btn-login {
            background: linear-gradient(135deg, #0d6efd, #20c997);
            border: none;
            height: 45px;
            border-radius: 10px;
            font-weight: bold;
        }

        .btn-login:hover {
            opacity: 0.9;
        }

        .form-group i {
            position: absolute;
            margin-top: 14px;
            margin-left: 10px;
            color: #888;
            z-index: 10;
        }

        .input-group-custom {
            position: relative;
        }

        .input-group-custom input {
            padding-left: 35px;
        }

        .footer-text {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
        }

        .footer-text a {
            color: #0d6efd;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="logo">
        <img src="{{ asset('assets/img/logo-dark.png') }}" alt="Clinic Logo">

        <h5 class="mt-2">
            Niyana Medium Clinic
        </h5>

        <small class="text-muted">
            Secure Login Portal
        </small>
    </div>

    <!-- SUCCESS MESSAGE -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}

            <button type="button"
                    class="close"
                    data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    <!-- ERROR MESSAGE -->
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}

            <button type="button"
                    class="close"
                    data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    <!-- VALIDATION ERRORS -->
    @if($errors->any())

        <div class="alert alert-danger alert-dismissible fade show">

            <ul class="mb-0">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

            <button type="button"
                    class="close"
                    data-dismiss="alert">
                <span>&times;</span>
            </button>

        </div>

    @endif

    <form method="POST" action="{{ route('checklogin') }}">

        @csrf

        <!-- USERNAME -->
        <div class="form-group input-group-custom mb-3">

            <i class="fa fa-user"></i>

            <input type="text"
                   name="username"
                   class="form-control"
                   placeholder="Username"
                   value="{{ old('username') }}"
                   required>

        </div>

        <!-- PASSWORD -->
        <div class="form-group input-group-custom mb-3">

            <i class="fa fa-lock"></i>

            <input type="password"
                   name="password"
                   class="form-control"
                   placeholder="Password"
                   required>

        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">

            <label>
                <input type="checkbox" name="remember">
                Remember me
            </label>

            <a href="#" class="text-decoration-none">
                Forgot password?
            </a>

        </div>

        <button type="submit"
                class="btn btn-login w-100 text-white">

            Login

        </button>

        <div class="footer-text">

            Don’t have an account?
            <a href="#">
                Register
            </a>

        </div>

    </form>

</div>

<script src="{{ asset('assets/js/jquery-3.2.1.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>

</body>
</html>
