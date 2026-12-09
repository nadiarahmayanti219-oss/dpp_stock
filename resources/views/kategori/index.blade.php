@extends('layouts.dapur')

@section('isi')
    <h3>Data Kategori</h3>

    @if (session('success'))
        <div class="sukses">{{ session('success') }}</div>
    @endif

    <p><a class="tombol" href="{{ route('kategori.create') }}">+ Tambah Kategori</a></p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kategori</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kategori as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama_kategori }}</td>
                    <td>
                        <a href="{{ route('kategori.edit', $item->id) }}">Edit</a>
                        <form action="{{ route('kategori.destroy', $item->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Belum ada data kategori.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection