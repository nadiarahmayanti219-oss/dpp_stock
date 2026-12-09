@extends('layouts.dapur')

@section('isi')
    <h3>Ubah Bahan Baku</h3>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $pesan)
                <p>{{ $pesan }}</p>
            @endforeach
        </div>
    @endif

    <form action="/bahan-baku/{{ $bahan->id }}" method="POST">
        @csrf
        @method('PUT')

        <p>Nama Bahan<br>
            <input type="text" name="nama_bahan" value="{{ old('nama_bahan', $bahan->nama_bahan) }}">
        </p>

        <p>Satuan<br>
            <input type="text" name="satuan" value="{{ old('satuan', $bahan->satuan) }}">
        </p>

        <p>Stok Minimum<br>
            <input type="number" step="0.01" name="stok_minimum" value="{{ old('stok_minimum', $bahan->stok_minimum + 0) }}">
        </p>

        <button type="submit">Simpan Perubahan</button>
        <a href="/bahan-baku">Batal</a>
    </form>
@endsection