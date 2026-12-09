@extends('layouts.dapur')

@section('isi')
    <h3>Rincian Pembelian Bahan</h3>

    <p>Tanggal: {{ $pembelian->tanggal_pembelian }}</p>
    <p>Supplier: {{ $pembelian->nama_supplier }}</p>
    <p>Catatan: {{ $pembelian->catatan }}</p>

    <table>
        <tr>
            <th>No</th>
            <th>Bahan</th>
            <th>Jumlah</th>
            <th>Harga Satuan</th>
            <th>Subtotal</th>
        </tr>

        @foreach ($pembelian->detailPembelian as $d)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $d->bahanBaku->nama_bahan }}</td>
            <td>{{ $d->jumlah + 0 }} {{ $d->bahanBaku->satuan }}</td>
            <td>Rp{{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
            <td>Rp{{ number_format($d->subtotal, 0, ',', '.') }}</td>
        </tr>
        @endforeach

        <tr>
            <th colspan="4">Total</th>
            <th>Rp{{ number_format($pembelian->total_harga, 0, ',', '.') }}</th>
        </tr>
    </table>

    <p><a href="/pembelian-bahan">Kembali</a></p>
@endsection