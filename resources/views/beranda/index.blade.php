@extends('layouts.dapur')

@section('isi')
    <h3>Beranda Admin</h3>

    <table>
        <tr>
            <th>Data</th>
            <th>Jumlah</th>
        </tr>
        <tr>
            <td>Produk</td>
            <td>{{ $jumlah_produk }}</td>
        </tr>
        <tr>
            <td>Bahan Baku</td>
            <td>{{ $jumlah_bahan }}</td>
        </tr>
        <tr>
            <td>Pembelian Bahan</td>
            <td>{{ $jumlah_pembelian }}</td>
        </tr>
        <tr>
            <td>Produksi</td>
            <td>{{ $jumlah_produksi }}</td>
        </tr>
        <tr>
            <td>Penjualan</td>
            <td>{{ $jumlah_penjualan }}</td>
        </tr>
        <tr>
            <td>Total Omzet Penjualan</td>
            <td>Rp{{ number_format($omzet, 0, ',', '.') }}</td>
        </tr>
    </table>

    <h4>Bahan dengan stok menipis</h4>

    @if (count($menipis) == 0)
        <p>Semua stok bahan masih aman.</p>
    @else
        <table>
            <tr>
                <th>Nama Bahan</th>
                <th>Stok Sekarang</th>
                <th>Stok Minimum</th>
            </tr>
            @foreach ($menipis as $b)
            <tr>
                <td>{{ $b->nama_bahan }}</td>
                <td style="color:red">{{ $b->stok + 0 }} {{ $b->satuan }}</td>
                <td>{{ $b->stok_minimum + 0 }} {{ $b->satuan }}</td>
            </tr>
            @endforeach
        </table>
    @endif
@endsection