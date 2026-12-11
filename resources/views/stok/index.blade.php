@extends('layouts.dapur')

@section('isi')
    <h3>Stok Bahan Baku</h3>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Bahan</th>
            <th>Total Dibeli</th>
            <th>Total Dipakai</th>
            <th>Stok Sekarang</th>
            <th>Stok Minimum</th>
            <th>Status</th>
        </tr>
        @forelse ($bahan as $b)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $b->nama_bahan }}</td>
            <td>{{ $b->total_beli + 0 }} {{ $b->satuan }}</td>
            <td>{{ $b->total_pakai + 0 }} {{ $b->satuan }}</td>
            <td>{{ $b->stok + 0 }} {{ $b->satuan }}</td>
            <td>{{ $b->stok_minimum + 0 }} {{ $b->satuan }}</td>
            <td>
                @if ($b->stok <= $b->stok_minimum)
                    <span style="color:red">Menipis</span>
                @else
                    Aman
                @endif
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7">Belum ada data bahan baku.</td>
        </tr>
        @endforelse
    </table>
@endsection