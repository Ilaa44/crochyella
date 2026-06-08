<!DOCTYPE html>
<html>
<head>

<title>Keranjang Produk</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

<style>

body{

    background:#f4f7fb;
}

.title{

    color:#0d47a1;

    font-weight:bold;
}

.card{

    border-radius:25px;
}

.btn-checkout{

    background:#0d47a1;

    color:white;

    border:none;

    border-radius:15px;

    height:50px;

    font-weight:bold;
}

.btn-checkout:hover{

    background:#1565c0;

    color:white;
}

</style>

</head>

<body>

<div class="container py-5">

<h2 class="mb-4 title">
    Keranjang Belanja Produk
</h2>

<div class="card shadow-lg border-0">

<div class="card-body">

@php

$total = 0;

@endphp

@if(session('cart'))

<table class="table align-middle">

<thead>

<tr>

<th>Produk</th>
<th>Harga</th>
<th>Jumlah</th>
<th>Subtotal</th>
<th>Aksi</th>

</tr>

</thead>

<tbody>

@foreach(session('cart') as $id => $cart)

@php

$subtotal =
$cart['harga'] *
$cart['jumlah'];

$total += $subtotal;

@endphp

<tr>

<td>

{{ $cart['nama_produk'] }}

</td>

<td>

Rp {{ number_format($cart['harga']) }}

</td>

<td>

<div class="d-flex align-items-center gap-2">

<a href="/cart/update/{{ $id }}?aksi=-1"
   class="btn btn-danger btn-sm">

-

</a>

<span>

{{ $cart['jumlah'] }}

</span>

<a href="/cart/update/{{ $id }}?aksi=1"
   class="btn btn-success btn-sm">

+

</a>

</div>

</td>

<td>

Rp {{ number_format($subtotal) }}

</td>

<td>

<a href="/cart/hapus/{{ $id }}"
class="btn btn-danger btn-sm">

Hapus

</a>

</td>

</tr>

@endforeach

</tbody>

</table>

<h4 class="text-end mb-4">

Total :
Rp {{ number_format($total) }}

</h4>

<hr>

<form action="/checkout"
      method="POST">

@csrf

<div class="mb-3">

    <label>Nama Customer</label>

    <input type="text"
           name="nama_customer"
           class="form-control"
           required>

</div>

<div class="mb-3">

    <label>No HP</label>

    <input type="text"
           name="no_hp"
           class="form-control"
           required>

</div>

<div class="mb-3">

    <label>Alamat</label>

    <textarea name="alamat"
              class="form-control"
              required></textarea>

</div>

<h5 class="mb-3">
Metode Pembayaran
</h5>

<select class="form-select mb-4"
        name="metode_pembayaran"
        required>

    <option value="">
        -- Pilih Pembayaran --
    </option>

    <option value="COD">
        COD
    </option>

    <option value="QRIS">
        QRIS
        <img src="qris.jpeg" alt="qris">
    </option>

    <option value="DANA">
        DANA
    </option>

    <option value="OVO">
        OVO
    </option>

    <option value="GOPAY">
        GOPAY
    </option>

</select>

<div id="payment-info"
     class="mt-3 text-center">

</div>

<div class="d-flex gap-2 mt-4">

<button class="btn btn-checkout w-100">

    Checkout

</button>

<a href="/cart/batal"
   class="btn btn-danger w-100"
   onclick="return confirm('Batalkan semua pesanan?')">

   Batal

</a>

</div>

</form>

@else

<div class="text-center py-5">

<h4>
Keranjang masih kosong
</h4>

</div>

@endif

</div>

</div>

</div>

<script>

const metode =
document.querySelector(
'[name="metode_pembayaran"]'
);

const info =
document.getElementById(
'payment-info'
);

metode.addEventListener(
'change',
function()
{
    if(this.value == 'QRIS')
    {
        info.innerHTML = `

        <div class="card p-3 shadow border-0">

            <h5 class="mb-3">
                Scan QRIS
            </h5>

            <img src="/img/qris.jpeg"
                 width="250"
                 class="mx-auto">

        </div>

        `;
    }

    else if(this.value == 'DANA')
    {
        info.innerHTML = `

        <div class="alert alert-info">

            Nomor DANA:
            <br>

            <b>081376547786</b>

        </div>

        `;
    }

    else if(this.value == 'OVO')
    {
        info.innerHTML = `

        <div class="alert alert-warning">

            Nomor OVO:
            <br>

            <b>081376547786</b>

        </div>

        `;
    }

    else if(this.value == 'GOPAY')
    {
        info.innerHTML = `

        <div class="alert alert-success">

            Nomor GOPAY:
            <br>

            <b>081376547786</b>

        </div>

        `;
    }

    else
    {
        info.innerHTML = '';
    }
});

</script>

</body>
</html>