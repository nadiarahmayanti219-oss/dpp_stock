@extends('layouts.dapur')

@section('isi')
    <h3>Data Bahan Baku</h3>

    @if (session('sukses'))
        <div class="sukses">{{ session('sukses') }}</div>
    @endif

    <p><a class="tombol" href="/bahan-baku/create">+ Tambah Bahan Baku</a></p>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Bahan</th>
            <th>Satuan</th>
            <th>Stok Minimum</th>
            <th>Aksi</th>
        </tr>

        @forelse ($bahan as $b)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $b->nama_bahan }}</td>
            <td>{{ $b->satuan }}</td>
            <td>{{ $b->stok_minimum + 0 }}</td>
            <td>
                <a href="/bahan-baku/{{ $b->id }}/edit">Edit</a>

                <form action="/bahan-baku/{{ $b->id }}" method="POST" style="display:inline"
                      onsubmit="return confirm('Yakin hapus bahan baku ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5">Belum ada data bahan baku.</td>
        </tr>
        @endforelse
    </table>
@endsection