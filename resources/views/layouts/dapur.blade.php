<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dapur Pak Pede</title>

    <!-- font Poppins dari Google Fonts (butuh internet, kalau offline otomatis pakai font cadangan) -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
            font-size: 15px;
            max-width: 1100px;
            margin: 0 auto;
            padding: 25px 30px;
            background: #faf7f2;
            color: #3b3a36;
        }

        h2 {
            color: #2f4f3e;
            margin: 0 0 15px 0;
        }

        h3 {
            color: #2f4f3e;
            margin-top: 25px;
        }

        h4 {
            color: #8b6b4a;
        }

        a {
            color: #2f4f3e;
        }

        /* menu di bagian atas */
        .menu {
            border-top: 3px solid #2f4f3e;
            border-bottom: 1px solid #e5ded3;
            background: white;
            padding: 14px 10px;
            margin-bottom: 25px;
        }

        .menu a {
            color: #8b6b4a;
            text-decoration: none;
            margin-right: 18px;
            font-weight: 500;
        }

        .menu a:hover {
            color: #2f4f3e;
            text-decoration: underline;
        }

        /* tombol logout di dalam menu */
        .menu button {
            background: white;
            color: #2f4f3e;
            border: 1px solid #2f4f3e;
        }

        .menu button:hover {
            background: #2f4f3e;
            color: white;
        }

        /* tabel */
        table {
            border-collapse: collapse;
            width: 100%;
            background: white;
        }

        th, td {
            border-bottom: 1px solid #e5ded3;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #f1ece3;
            color: #2f4f3e;
            font-weight: 600;
        }

        tr:hover td {
            background: #f7f3ec;
        }

        /* pesan berhasil dan error */
        .sukses {
            background: #e3eee6;
            color: #2f4f3e;
            border-left: 4px solid #2f4f3e;
            padding: 12px;
            margin-bottom: 15px;
        }

        .error {
            background: #f6e7e2;
            color: #8a3b2a;
            border-left: 4px solid #a8503a;
            padding: 12px;
            margin-bottom: 15px;
        }

        /* tombol dan isian form */
        button {
            background: #2f4f3e;
            color: white;
            border: 1px solid #2f4f3e;
            padding: 7px 16px;
            border-radius: 4px;
            font-family: inherit;
            cursor: pointer;
        }

        button:hover {
            background: #24402f;
        }

        input, select, textarea {
            padding: 7px;
            border: 1px solid #d6cdbf;
            border-radius: 4px;
            font-family: inherit;
            background: white;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #2f4f3e;
        }
    </style>
</head>

<body>
    <h2>Dapur Pak Pede</h2>

        <div class="menu">
        @if (auth()->user()->isAdmin())
            <a href="/beranda">Beranda</a>
            <a href="/kategori">Kategori</a>
            <a href="/produk">Produk</a>
            <a href="/bahan-baku">Bahan Baku</a>
            <a href="/pembelian-bahan">Pembelian Bahan</a>
            <a href="/produksi">Produksi</a>
            <a href="/stok">Stok Bahan</a>
        @else
            <a href="/karyawan">Dashboard</a>
            <a href="/checkout">Checkout</a>
            <a href="/penjualan">Penjualan</a>
        @endif

        <form action="{{ route('logout') }}" method="POST" style="display:inline">
            @csrf
            <button type="submit">Logout ({{ auth()->user()->name }})</button>
        </form>
    </div>


    @yield('isi')
</body>

</html>