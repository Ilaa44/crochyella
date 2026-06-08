<!DOCTYPE html>
<html>
<head>

    <title>LAPORAN PENJUALAN</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>

        body{

            background: #f4f1fb;

            font-family: Arial, Helvetica, sans-serif;
        }

        /* SIDEBAR */

        .sidebar{

            width: 260px;

            height: 100vh;

            background:
            linear-gradient(to bottom,
            #a57dcf,
            #c59dcc);

            position: fixed;

            padding-top: 20px;

            box-shadow: 5px 0 20px rgba(0,0,0,0.15);
        }

        .sidebar-logo{

            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating{

            0%{
                transform: translateY(0px);
            }

            50%{
                transform: translateY(-5px);
            }

            100%{
                transform: translateY(0px);
            }
        }

        .sidebar h3{

            font-weight: bold;

            letter-spacing: 1px;
        }

        .sidebar a{

            display: flex;

            align-items: center;

            gap: 12px;

            color: white;

            text-decoration: none;

            padding: 15px 20px;

            margin: 10px 15px;

            border-radius: 15px;

            transition: 0.3s;

            font-weight: 600;

            font-size: 15px;
        }

        .sidebar a:hover{

            background: rgba(255,255,255,0.18);

            transform: translateX(5px);
        }

        .sidebar a.active{

            background: white;

            color: #6a1b9a;

            font-weight: bold;
        }

        /* CONTENT */

        .content{

            margin-left: 260px;

            padding: 30px;
        }

        .card{

            border-radius: 25px;

            border: none;
        }

        /* TOPBAR */

        .topbar{

            background: white;

            border-radius: 20px;

            padding: 15px 25px;

            margin-bottom: 25px;

            display: flex;

            justify-content: space-between;

            align-items: center;

            box-shadow: 0 5px 15px rgba(0,0,0,0.06);
        }

        .topbar h5{

            margin: 0;

            color: #6a1b9a;

            font-weight: bold;
        }

        .admin-badge{

            background:
            linear-gradient(to right,
            #3f074f,
            #c59dcc);

            color: white;

            padding: 10px 18px;

            border-radius: 30px;

            font-size: 14px;

            font-weight: bold;
        }

    </style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

    <div class="text-center mb-4">

        <img src="/img/logo.png"
             width="90"
             class="mb-3 sidebar-logo">

        <h3 class="text-white">
            CROCHYELLA
        </h3>

    </div>

    <a href="/dashboard">

        📊 Dashboard

    </a>

    <a href="/produk">

        🧶 Data Produk

    </a>

    <a href="/customer">

        👥 Customer

    </a>

    <a href="/transaksi">

        🛒 Transaksi

    </a>

    <a href="/laporan">

        📑 Laporan

    </a>

    <a href="/logout">

        🚪 Logout

    </a>

</div>

<!-- CONTENT -->

<div class="content">

    <div class="topbar">

        <h5>
            Sistem Penjualan Produk Rajutan
        </h5>

        <div class="admin-badge">

            {{ session('role') }}

        </div>

    </div>

    @yield('content')

</div>

</body>
</html>