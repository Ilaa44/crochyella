<!DOCTYPE html>
<html>
<head>

    <title>Login Admin Crochyella .</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body{

            background:
            linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
            url('img/9.jpg');

            background-size: cover;
            background-position: center;

            height: 100vh;

            overflow: hidden;

            font-family: Arial, Helvetica, sans-serif;
        }

        .login-container{

            width: 100%;
            height: 100vh;

            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-box{

            width: 430px;

            background: rgba(255,255,255,0.15);

            backdrop-filter: blur(15px);

            border-radius: 30px;

            padding: 45px;

            box-shadow: 0 8px 32px rgba(0,0,0,0.3);

            transition: 0.5s;
        }

        .login-box:hover{

            transform: scale(1.02);

            background: rgba(255,255,255,0.20);
        }

        .logo{

            width: 230px;

            display: block;

            margin: auto;
            margin-bottom: 30px;
        }

        .title{

            text-align: center;

            color: white;

            font-size: 30px;

            font-weight: bold;

            margin-bottom: 10px;
        }

        .subtitle{

            text-align: center;

            color: #dcdcdc;

            margin-bottom: 35px;
        }

        label{

            color: white;

            margin-bottom: 8px;

            font-weight: 500;
        }

        .form-control{

            height: 50px;

            border-radius: 15px;

            border: none;

            background: rgba(255,255,255,0.85);
        }

        .form-control:focus{

            box-shadow: none;

            border: 2px solid #0d6efd;
        }

        .btn-login{

            background: #0d47a1;

            color: white;

            height: 50px;

            border-radius: 15px;

            border: none;

            font-weight: bold;

            transition: 0.3s;
        }

        .btn-login:hover{

            background: #1565c0;

            transform: translateY(-2px);
        }

        .alert{

            border-radius: 15px;
        }

    </style>

</head>

<body>

<div class="login-container">

    <div class="login-box">

        <img src="img/logo.png"
             class="logo">

        <h2 class="title">
            Login Admin
        </h2>

        <p class="subtitle">
            Crochyella Crochet Handmade
        </p>

        @if(session('error'))

            <div class="alert alert-danger">

                {{ session('error') }}

            </div>

        @endif

        <form method="POST" action="/login">

            @csrf

            <div class="mb-4">

                <label>Username</label>

                <input type="text"
                       name="username"
                       class="form-control"
                       placeholder="Masukkan Username"
                       required>

            </div>

            <div class="mb-4">

                <label>Password</label>

                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="Masukkan Password"
                       required>

            </div>

            <button class="btn btn-login w-100">

                Login

            </button>

        </form>

    </div>

</div>

</body>
</html>