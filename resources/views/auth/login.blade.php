@extends('auth/app')

@section('title', 'Login')

@section('content')
<style>
    body {
        background: #eaf3f3;
    }

    .login-card {
        background: #ffffff;
        border-radius: 30px;
        padding: 40px 35px;
        box-shadow: 0px 10px 25px rgba(0,0,0,0.05);
    }

    .login-title {
        font-size: 20px;
        font-weight: 700;
        color: #2b7a78;
        line-height: 1.4;
    }

    .login-sub {
        font-size: 13px;
        color: #6c757d;
    }

    .form-control {
        background: #dedede;
        border: none;
        border-radius: 18px;
        height: 45px;
        font-size: 14px;
    }

    .btn-login {
        background: #2b7a78;
        border: none;
        width: 100%;
        padding: 12px;
        color: white;
        font-weight: 600;
        border-radius: 18px;
        font-size: 16px;
    }

    .forgot-link {
        font-size: 13px;
        text-align: right;
        color: #6c757d;
        text-decoration: none;
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-4">

            <div class="login-card">

                <h3 class="text-center login-title">
                    Apotek<br>Surya Pharma<br>Medika
                </h3>
                <p class="text-center login-sub mb-4">
                    Silahkan masuk untuk melanjutkan
                </p>

                <form action="/proseslogin" method="POST">
                    @csrf

                    <label class="form-label">Email</label>
                    <input type="text" name="name" class="form-control mb-3">

                    <label class="form-label">Kata Sandi</label>
                    <input type="password" name="password" class="form-control mb-2">

                    <a href="#" class="forgot-link d-block mb-3">Lupa Kata Sandi?</a>

                    <button type="submit" class="btn-login">Masuk</button>
                </form>

            </div>

        </div>
    </div>
</div>
@endsection
