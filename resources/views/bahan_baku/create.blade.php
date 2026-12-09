@extends('layouts.dapur')

@section('isi')
    <h3>Tambah Bahan Baku</h3>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $pesan)
                <p>{{ $pesan }}</p>
            @endforeach
        </div>
    @endif

    <form action="/bahan-baku" method="POST">
        @csrf

        <p>Nama Bahan<br>
            <input type="text" name="nama_bahan" value="{{ old('nama_bahan') }}">
        </p>

        <p>Satuan (contoh: kg, gram, pcs)<br>
            <input type="text" name="satuan" value="{{ old('satuan') }}">
        </p>

        <p>Stok Minimum (batas peringatan stok menipis)<br>
            <input type="number" step="0.01" name="stok_minimum" value="{{ old('stok_minimum', 0) }}">
        </p>

        <button type="submit">Simpan</button>
        <a href="/bahan-baku">Batal</a>
    </form>
@endsection