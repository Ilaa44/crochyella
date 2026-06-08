@extends('layout.app')

@section('content')

<style>

    .dashboard-title{

        color: #6a1b9a;

        font-weight: bold;

        margin-bottom: 25px;
    }

    .dashboard-subtitle{

        color: #777;

        margin-top: -10px;

        margin-bottom: 30px;
    }

    .dashboard-card{

        border: none;

        border-radius: 28px;

        color: white;

        padding: 30px;

        transition: 0.4s;

        overflow: hidden;

        position: relative;
    }

    .dashboard-card::before{

        content: '';

        position: absolute;

        width: 120px;
        height: 120px;

        background: rgba(255,255,255,0.15);

        border-radius: 50%;

        top: -30px;
        right: -30px;
    }

    .dashboard-card:hover{

        transform: translateY(-8px) scale(1.02);
    }

    .bg-produk{

        background:
        linear-gradient(to right,
        #8e24aa,
        #ce93d8);
    }

    .bg-customer{

        background:
        linear-gradient(to right,
        #00897b,
        #4db6ac);
    }

    .bg-transaksi{

        background:
        linear-gradient(to right,
        #fb8c00,
        #ffcc80);
    }

    .bg-pendapatan{

        background:
        linear-gradient(to right,
        #3949ab,
        #7986cb);
    }

    .dashboard-icon{

        font-size: 45px;

        opacity: 0.9;
    }

    .dashboard-number{

        font-size: 38px;

        font-weight: bold;

        margin-top: 10px;
    }

    .dashboard-text{

        font-size: 17px;

        letter-spacing: 1px;
    }

    .welcome-box{

        background: white;

        border-radius: 25px;

        padding: 25px;

        box-shadow: 0 5px 20px rgba(0,0,0,0.08);

        margin-bottom: 35px;
    }

    .welcome-box h4{

        color: #6a1b9a;

        font-weight: bold;
    }

    .welcome-box p{

        color: #666;

        margin-bottom: 0;
    }

</style>

<h2 class="dashboard-title">
    Dashboard Admin Crochyella .
</h2>

<p class="dashboard-subtitle">
    Sistem Penjualan Produk Rajutan
</p>

<div class="welcome-box">

    <h4>
        Selamat Datang 👋
    </h4>

    <p>

        Halo
        <b>{{ session('username') }}</b>

        login sebagai
        <b>{{ session('role') }}</b>

    </p>

</div>

<div class="row">

    <div class="col-md-3 mb-4">

        <div class="dashboard-card bg-produk shadow">

            <div class="dashboard-icon">
                🧶
            </div>

            <div class="dashboard-number">

                {{ $totalProduk }}

            </div>

            <div class="dashboard-text">

                Total Produk

            </div>

        </div>

    </div>

    <div class="col-md-3 mb-4">

        <div class="dashboard-card bg-customer shadow">

            <div class="dashboard-icon">
                👥
            </div>

            <div class="dashboard-number">

                {{ $totalCustomer }}

            </div>

            <div class="dashboard-text">

                Total Customer

            </div>

        </div>

    </div>

    <div class="col-md-3 mb-4">

        <div class="dashboard-card bg-transaksi shadow">

            <div class="dashboard-icon">
                🛒
            </div>

            <div class="dashboard-number">

                {{ $totalTransaksi }}

            </div>

            <div class="dashboard-text">

                Total Transaksi

            </div>

        </div>

    </div>

    <div class="col-md-3 mb-4">

        <div class="dashboard-card bg-pendapatan shadow">

            <div class="dashboard-icon">
                💰
            </div>

            <div class="dashboard-number">

                Rp {{ number_format($totalPendapatan) }}

            </div>

            <div class="dashboard-text">

                Total Pendapatan

            </div>

        </div>

    </div>

</div>

@endsection