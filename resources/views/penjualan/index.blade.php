@extends('layouts.dapur')

@section('isi')
    <h3>Riwayat Penjualan Saya</h3>

    @if (session('sukses'))
        <div class="sukses">{{ session('sukses') }}</div>
    @endif

    <p><a href="/penjualan/create">+ Catat Penjualan</a></p>

    <table>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Total Nilai</th>
            <th>Aksi</th>
        </tr>
        @forelse ($penjualan as $p)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $p->tanggal_penjualan }}</td>
            <td>Rp{{ number_format($p->total_harga, 0, ',', '.') }}</td>
            <td><a href="/penjualan/{{ $p->id }}">Lihat</a></td>
        </tr>
        @empty
        <tr>
            <td colspan="4">Belum ada penjualan.</td>
        </tr>
        @endforelse
    </table>
@endsection
