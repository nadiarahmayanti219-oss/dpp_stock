@extends('layouts.dapur')

@section('isi')
    <h3>Data Penjualan</h3>

    @if (session('sukses'))
        <div class="sukses">{{ session('sukses') }}</div>
    @endif

    <p><a href="/penjualan/create">+ Catat Penjualan</a></p>

    <table>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Pembayaran</th>
            <th>Total</th>
            <th>Aksi</th>
        </tr>
        @forelse ($penjualan as $p)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $p->tanggal_penjualan }}</td>
            <td>{{ $p->metode_pembayaran }}</td>
            <td>Rp{{ number_format($p->total_harga, 0, ',', '.') }}</td>
            <td>
                <a href="/penjualan/{{ $p->id }}">Lihat</a>
                <form action="/penjualan/{{ $p->id }}" method="POST" style="display:inline"
                      onsubmit="return confirm('Yakin hapus penjualan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5">Belum ada data penjualan.</td>
        </tr>
        @endforelse
    </table>
@endsection