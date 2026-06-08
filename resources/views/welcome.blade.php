<!DOCTYPE html>
<html>
<head>

    <title>Crochyella Handmade Crcochet</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{

            background: url('img/9.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;

            height: 100vh;
            overflow: hidden;
        }

        .overlay{

            width: 100%;
            height: 100vh;

            background: rgba(0,0,0,0.4);

            display: flex;
            justify-content: center;
            align-items: center;
        }

        .welcome-box{

            width: 700px;

            background: rgba(255,255,255,0.15);

            backdrop-filter: blur(15px);

            border-radius: 25px;

            padding: 50px;

            text-align: center;

            transition: 0.5s;

            opacity: 0.5;
            transform: scale(0.95);
        }

        .welcome-box:hover{

            backdrop-filter: blur(0px);

            background: rgba(255,255,255,0.95);

            opacity: 1;

            transform: scale(1);
        }

        .welcome-box img{

            width: 120px;

            margin-bottom: 20px;
        }

        .title{

            font-size: 50px;
            font-weight: bold;

            color: white;

            transition: 0.5s;
        }

        .welcome-box:hover .title{

            color: black;
        }

        .desc{

            color: white;

            margin-bottom: 40px;

            transition: 0.5s;
        }

        .welcome-box:hover .desc{

            color: black;
        }

        .btn-custom{

            padding: 15px;

            border-radius: 15px;

            font-weight: bold;
        }

        .btn-loginCust{
            background: #9c63ab;
            color: white;
        }

        .btn-loginCust:hover{
            background: #99849f;
            color: white;
            transform: translateY(-2px);
        }

    </style>

</head>

<body>

<div class="overlay">

    <div class="welcome-box shadow-lg">

        <img src="img/logo.png">

        <h1 class="title">
            CROCHYELLA
        </h1>

        <p class="desc">
            Crochet Handmade
        </p>

        <div class="row">

            <div class="col-md-6 mb-3">

                <a href="/login"
                   class="btn btn-dark w-100 btn-custom">

                    Login Admin 

                </a>

            </div>

            <div class="col-md-6 mb-3">

                <a href="/pelanggan"
                   class="btn w-100 btn-loginCust btn-custom">

                    Masuk Sebagai Pelanggan

                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>