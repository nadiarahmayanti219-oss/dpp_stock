@extends('layouts.dapur')

@section('isi')
    <h3>Rincian Checkout</h3>
    <p>Tanggal: {{ $checkout->tanggal_checkout }}</p>
    <p>Catatan: {{ $checkout->catatan }}</p>

    <table>
        <tr>
            <th>Produk</th>
            <th>Jumlah</th>
            <th>Harga</th>
            <th>Subtotal</th>
        </tr>
        @foreach ($checkout->detailCheckout as $d)
        <tr>
            <td>{{ $d->produk->nama_produk }}</td>
            <td>{{ $d->jumlah + 0 }}</td>
            <td>Rp{{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
            <td>Rp{{ number_format($d->subtotal, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </table>

    <p><a href="/checkout">Kembali</a></p>
@endsection
