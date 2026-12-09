@extends('layouts.dapur')

@section('isi')
    <h3>Data Pembelian Bahan</h3>

    @if (session('sukses'))
        <div class="sukses">{{ session('sukses') }}</div>
    @endif

    <p><a class="tombol" href="/pembelian-bahan/create">+ Tambah Pembelian</a></p>

    <table>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Supplier</th>
            <th>Total Harga</th>
            <th>Aksi</th>
        </tr>

        @forelse ($pembelian as $p)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $p->tanggal_pembelian }}</td>
            <td>{{ $p->nama_supplier }}</td>
            <td>Rp{{ number_format($p->total_harga, 0, ',', '.') }}</td>
            <td>
                <a href="/pembelian-bahan/{{ $p->id }}">Lihat</a>

                <form action="/pembelian-bahan/{{ $p->id }}" method="POST" style="display:inline"
                      onsubmit="return confirm('Yakin hapus pembelian ini beserta rinciannya?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5">Belum ada data pembelian.</td>
        </tr>
        @endforelse
    </table>
@endsection