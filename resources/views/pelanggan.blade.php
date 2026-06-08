<!DOCTYPE html>
<html>
<head>

    <title>Crochet Handmade</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

<style>

body{

    background: #dfbddc;
}

/* NAVBAR */

.navbar{

    background: rgba(0, 0, 0, 0);
}

.logo-anim{

    font-size: 28px;

    color: #ffffff !important;

    letter-spacing: 2px;

    animation: glow 2s infinite alternate;
}

@keyframes glow{

    0%{

        text-shadow:
        0 0 5px #8e24aa,
        0 0 10px #6a1b9a;

        transform: scale(1);
    }

    100%{

        text-shadow:
        0 0 15px #f06292,
        0 0 25px #f06292;

        transform: scale(1.05);
    }
}

/* HERO */

.hero{

    height: 85vh;

    background:
    linear-gradient(rgba(0,0,0,0.5),
    rgba(0,0,0,0.5));

    background-size: cover;

    background-position: center;

    display: flex;

    justify-content: center;

    align-items: center;

    text-align: center;

    color: white;

    animation: slideBg 20s infinite;
}

@keyframes slideBg{

    0%{

        background:
        linear-gradient(rgba(0,0,0,0.5),
        rgba(0,0,0,0.5)),
        url('/img/2.jpg');

        background-size: cover;
        background-position: center;
    }

    25%{

        background:
        linear-gradient(rgba(0,0,0,0.5),
        rgba(0,0,0,0.5)),
        url('/img/3.jpg');

        background-size: cover;
        background-position: center;
    }

    50%{

        background:
        linear-gradient(rgba(0,0,0,0.5),
        rgba(0,0,0,0.5)),
        url('/img/4.jpg');

        background-size: cover;
        background-position: center;
    }

    75%{

        background:
        linear-gradient(rgba(0,0,0,0.5),
        rgba(0,0,0,0.5)),
        url('/img/5.jpg');

        background-size: cover;
        background-position: center;
    }

    100%{

        background:
        linear-gradient(rgba(0,0,0,0.5),
        rgba(0,0,0,0.5)),
        url('/img/6.jpg');

        background-size: cover;
        background-position: center;
    }
}

.hero h1{

    font-size: 70px;

    font-weight: bold;
}

.hero p{

    font-size: 22px;
}

/* PRODUK */

.title-section{

    color: #6a1b9a;

    font-weight: bold;

    margin-bottom: 40px;
}

.product-card{

    border: none;

    border-radius: 25px;

    overflow: hidden;

    transition: 0.3s;
}

.product-card:hover{

    transform: translateY(-8px);
}

.product-img{

    height: 300px;

    object-fit: cover;
}

.price{

    color: #711d89;

    font-size: 22px;

    font-weight: bold;
}

/* FOOTER */

.footer{

    background:
    linear-gradient(to right,
    #5c297b,
    #ab53c3);

    border-top-left-radius: 40px;
    border-top-right-radius: 40px;
}

.footer p{

    opacity: 0.9;
}

</style>

</head>

<body>

@if(session('success'))

<div class="alert alert-success text-center m-0">

    {{ session('success') }}

</div>

@endif

<!-- NAVBAR -->

<nav class="navbar navbar-dark px-4 fixed-top">

    <img src="/img/logo.png"
             width="50"
             class="mb-4">

    <a href="/cart"
       class="btn btn-warning">

       🛒 Keranjang

       (

       {{ count(session('cart', [])) }}

       )

    </a>

</nav>

<!-- HERO -->

<section class="hero">

    <div>

        <img src="/img/logo.png"
             width="140"
             class="mb-4">

        <h1>
            Crochet Store
        </h1>

        <p>
            Rajutan Handmade Lucu & Estetik
        </p>

        <a href="#produk"
           class="btn btn-warning btn-lg mt-3">

           Belanja Sekarang

        </a>

    </div>

</section>

<!-- PRODUK -->

<section class="container py-5"
         id="produk">

    <h2 class="text-center title-section">

        Produk Rajutan Crcohyella

    </h2>

    <div class="row">

        @foreach($produk as $p)

        <div class="col-md-4 mb-4">

            <div class="card shadow-lg product-card">

                <img src="/img/{{ $p->id_produk }}.jpg"
                     class="product-img">

                <div class="card-body">

                    <h4>

                        {{ $p->nama_produk }}

                    </h4>

                    <div class="price mb-2">

                        Rp {{ number_format($p->harga) }}

                    </div>

                    <p>

                        Stok :
                        {{ $p->stok }}

                    </p>

                    <form action="/cart/tambah/{{ $p->id_produk }}"
                          method="GET">

                        <div class="d-flex align-items-center gap-2">

                        <button type="button"
                                class="btn btn-danger"
                                onclick="kurang({{ $p->id_produk }})">

                            -

                        </button>

                        <input type="text"
                            id="qty{{ $p->id_produk }}"
                            name="jumlah"
                            value="1"
                            class="form-control text-center"
                            style="width:70px;">

                        <button type="button"
                                class="btn btn-success"
                                onclick="tambah({{ $p->id_produk }})">

                            +

                        </button>

                        <button class="btn btn-warning">

                            🛒

                        </button>

                    </div>

                    </form>

                </div>

            </div>

        </div>

        @endforeach

    </div>

</section>

<script>

function tambah(id)
{
    let qty =
    document.getElementById('qty'+id);

    qty.value =
    parseInt(qty.value) + 1;
}

function kurang(id)
{
    let qty =
    document.getElementById('qty'+id);

    if(parseInt(qty.value) > 1)
    {
        qty.value =
        parseInt(qty.value) - 1;
    }
}

</script>

<!-- FOOTER -->

<footer class="footer text-white mt-5">

    <div class="container py-5">

        <div class="row">

            <div class="col-md-4 mb-4">

                <img src="/img/logo.png"
                     width="90"
                     class="mb-3">

                <h4>

                    Handmade Crochet 

                </h4>

                <p>

                    Produk rajutan handmade lucu,
                    estetik yang sangat cocok untuk gift orang kesayangan  ❤️

                </p>

            </div>

            <div class="col-md-4 mb-4">

                <h5 class="mb-3">

                    Sosial Media

                </h5>

                <p>

                    📸 Instagram :
                    @crochy_ella

                </p>

                <p>

                    💬 WhatsApp :
                    081376587786

                </p>

            </div>

            <div class="col-md-4 mb-4">

                <h5 class="mb-3">

                    Informasi

                </h5>

                <p>

                    📍 Medan, Indonesia

                </p>

                <p>

                    🕒 Open:
                    09:00 - 21:00

                </p>

                <p>

                    🧶 Handmade With Love

                </p>

            </div>

        </div>

        <hr class="border-light">

        <div class="text-center">

            © 2026 Crochyella.
            All Rights Reserved.

        </div>

    </div>

</footer>

</body>
</html>