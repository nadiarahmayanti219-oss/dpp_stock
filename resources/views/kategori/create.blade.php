@extends('layouts.dapur')

@section('isi')
    <h3>Tambah Kategori</h3>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $pesan)
                <p>{{ $pesan }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('kategori.store') }}" method="POST">
        @csrf
        <p>Nama Kategori<br>
            <input type="text" name="nama_kategori" value="{{ old('nama_kategori') }}">
        </p>
        <button type="submit">Simpan</button>
        <a href="{{ route('kategori.index') }}">Batal</a>
    </form>
@endsection