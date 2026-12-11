@extends('layouts.dapur')

@section('isi')
    <h3>Riwayat Checkout Saya</h3>

    @if (session('sukses'))
        <div class="sukses">{{ session('sukses') }}</div>
    @endif

    <p><a href="/checkout/create">+ Checkout Baru</a></p>

    <table>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Catatan</th>
            <th>Aksi</th>
        </tr>
        @forelse ($checkout as $c)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $c->tanggal_checkout }}</td>
            <td>{{ $c->catatan }}</td>
            <td><a href="/checkout/{{ $c->id }}">Lihat</a></td>
        </tr>
        @empty
        <tr>
            <td colspan="4">Belum ada checkout.</td>
        </tr>
        @endforelse
    </table>
@endsection
