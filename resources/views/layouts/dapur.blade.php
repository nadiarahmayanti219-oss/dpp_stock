<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dapur Pak Pede</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #999;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #eee;
        }

        .sukses {
            background: #d4edda;
            padding: 10px;
            margin-bottom: 15px;
        }

        .error {
            color: red;
        }

        a.tombol,
        button {
            padding: 6px 12px;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <h2>Dapur Pak Pede</h2>
    <p>

<a href="/kategori">Kategori</a> |
<a href="/produk">Produk</a> |
<a href="/bahan-baku">Bahan Baku</a>
<a href="/pembelian-bahan">Pembelian Bahan</a>

    <form action="{{ route('logout') }}" method="POST" style="display:inline">
        @csrf
       <button type="submit">Logout ({{ auth()->user()->name }})</button>
    </form>
    </p>
    <hr>

    @yield('isi')
</body>

</html>