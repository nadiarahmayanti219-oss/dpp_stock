@extends('layouts.dapur')

@section('isi')
    <h3>Data Produksi</h3>

    @if (session('sukses'))
        <div class="sukses">{{ session('sukses') }}</div>
    @endif

    <p><a href="/produksi/create">+ Catat Produksi</a></p>

    <table>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Catatan</th>
            <th>Aksi</th>
        </tr>
        @forelse ($produksi as $p)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $p->tanggal_produksi }}</td>
            <td>{{ $p->catatan }}</td>
            <td>
                <a href="/produksi/{{ $p->id }}">Lihat</a>
                <form action="/produksi/{{ $p->id }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="4">Belum ada data produksi.</td>
        </tr>
        @endforelse
    </table>
@endsection