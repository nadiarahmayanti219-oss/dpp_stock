@extends('layouts.dapur')

@section('isi')
    <h3>Dashboard Karyawan</h3>

    @if (session('sukses'))
        <div class="sukses">{{ session('sukses') }}</div>
    @endif

    <p>
        <a href="/checkout/create">+ Checkout (Ambil Produk)</a> |
        <a href="/penjualan/create">+ Catat Penjualan</a>
    </p>

    <table>
        <tr>
            <th>No</th>
            <th>Produk</th>
            <th>Harga</th>
            <th>Satuan</th>
            <th>Stok Dapur</th>
            <th>Stok Saya</th>
        </tr>
        @forelse ($produk as $p)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $p->nama_produk }}</td>
            <td>Rp{{ number_format($p->harga, 0, ',', '.') }}</td>
            <td>{{ $p->satuan }}</td>
            <td>{{ $p->stok_dapur + 0 }}</td>
            <td>{{ $p->stok_saya + 0 }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="6">Belum ada produk aktif.</td>
        </tr>
        @endforelse
    </table>
@endsection
