<!DOCTYPE html>
<html>
<head>
<title>Struk Crochyella</title>

<style>

body{
    font-family: monospace;
    background: white;
}

.struk{
    width: 300px;
    margin: auto;
    padding: 10px;
    color: black;
}

.center{
    text-align: center;
}

hr{
    border-top: 1px dashed black;
}

table{
    width: 100%;
    font-size: 13px;
}

table td{
    padding: 3px 0;
}

.print{
    margin-top: 20px;
}

.bold{
    font-weight: bold;
}

@media print{
    .print{
        display: none;
    }
}

</style>

</head>

<body>

<div class="struk">

    <!-- HEADER -->
    <div class="center">

        <img src="/img/logo.png"
             width="70"
             style="filter: grayscale(100%);">

        <h3>CROCHYELLA</h3>

        <p>
            Jl. Setia Jadi <br>
            Medan, Krakatau <br>
            085154567890 <br>
            IG : @crochy_ella
        </p>

    </div>

    <hr>

    <!-- INFO TRANSAKSI -->
    <p>
        <b>ID :</b> {{ $transaksi->id_transaksi }} <br>
        <b>Tanggal :</b> {{ $transaksi->tanggal }}
    </p>

    <p>
        <b>Customer :</b> {{ $transaksi->nama_customer }} <br>
        <b>No HP :</b> {{ $transaksi->no_hp ?? '-' }} <br>
        <b>Alamat :</b> {{ $transaksi->alamat ?? '-' }}
    </p>

    <p>
        <b>Pembayaran :</b> {{ $transaksi->metode_pembayaran ?? '-' }}
    </p>

    <hr>

    <!-- DETAIL PESANAN -->
    <table>

        @php $totalItem = 0; @endphp

        @foreach($detail as $d)

        @php $totalItem += $d->jumlah; @endphp

        <tr>
            <td colspan="2" class="bold">
                {{ $d->nama_produk }}
            </td>
        </tr>

        <tr>
            <td>
                {{ $d->jumlah }} x
            </td>

            <td align="right">
                Rp {{ number_format($d->subtotal) }}
            </td>
        </tr>

        @endforeach

    </table>

    <hr>

    <!-- TOTAL -->
    <table>

        <tr>
            <td>Item</td>
            <td align="right">{{ $totalItem }}</td>
        </tr>

        <tr>
            <td class="bold">TOTAL</td>
            <td align="right" class="bold">
                Rp {{ number_format($transaksi->total_harga) }}
            </td>
        </tr>

    </table>

    <hr>

    <!-- FOOTER -->
    <div class="center">
        TERIMA KASIH <br>
        Happy Shopping
    </div>

    <button onclick="window.print()" class="print">
        CETAK STRUK
    </button>

</div>

</body>
</html>