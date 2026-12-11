@extends('layouts.dapur')

@section('isi')
    <h3>Rincian Produksi</h3>

    <p>Tanggal: {{ $produksi->tanggal_produksi }}</p>
    <p>Catatan: {{ $produksi->catatan }}</p>

    <h4>Produk yang dihasilkan</h4>
    <table>
        <tr>
            <th>No</th>
            <th>Produk</th>
            <th>Jumlah Hasil</th>
        </tr>
        @foreach ($produksi->detailProduksi as $d)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $d->produk->nama_produk }}</td>
            <td>{{ $d->jumlah_hasil + 0 }} {{ $d->produk->satuan }}</td>
        </tr>
        @endforeach
    </table>

    <h4>Bahan baku yang dipakai</h4>
    <table>
        <tr>
            <th>No</th>
            <th>Bahan</th>
            <th>Jumlah Dipakai</th>
        </tr>
        @forelse ($produksi->pemakaianBahan as $m)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $m->bahanBaku->nama_bahan }}</td>
            <td>{{ $m->jumlah_dipakai + 0 }} {{ $m->bahanBaku->satuan }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="3">Tidak ada bahan tercatat.</td>
        </tr>
        @endforelse
    </table>

    <p><a href="/produksi">Kembali</a></p>
@endsection