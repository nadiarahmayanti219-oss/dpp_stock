@extends('layouts.dapur')

@section('isi')
    <h3>Rincian Penjualan</h3>
    <p>Tanggal: {{ $penjualan->tanggal_penjualan }}</p>
    <p>Pembayaran: {{ $penjualan->metode_pembayaran }}</p>

    <table>
        <tr>
            <th>Produk</th>
            <th>Jumlah</th>
            <th>Harga Satuan</th>
            <th>Subtotal</th>
        </tr>
        @foreach ($penjualan->detailPenjualan as $d)
        <tr>
            <td>{{ $d->produk->nama_produk }}</td>
            <td>{{ $d->jumlah }}</td>
            <td>Rp{{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
            <td>Rp{{ number_format($d->subtotal, 0, ',', '.') }}</td>
        </tr>
        @endforeach
        <tr>
            <th colspan="3">Total</th>
            <th>Rp{{ number_format($penjualan->total_harga, 0, ',', '.') }}</th>
        </tr>
    </table>

    <p><a href="/penjualan">Kembali</a></p>
@endsection