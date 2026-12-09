@extends('layouts.dapur')

@section('isi')
    <h3>Data Produk</h3>

    @if (session('sukses'))
        <div class="sukses">{{ session('sukses') }}</div>
    @endif

    <p><a class="tombol" href="{{ route('produk.create') }}">+ Tambah Produk</a></p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Satuan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($produk as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama_produk }}</td>
                    <td>{{ $item->kategori->nama_kategori }}</td>
                    <td>Rp{{ number_format($item->harga, 0, ',', '.') }}</td>
                    <td>{{ $item->satuan }}</td>
                    <td>{{ $item->status ? 'Aktif' : 'Nonaktif' }}</td>
                    <td>
                        <a href="{{ route('produk.edit', $item->id) }}">Edit</a>
                        <form action="{{ route('produk.destroy', $item->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada data produk.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection