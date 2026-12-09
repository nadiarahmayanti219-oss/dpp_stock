@extends('layouts.dapur')

@section('isi')
    <h3>Tambah Produk</h3>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $pesan)
                <p>{{ $pesan }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('produk.store') }}" method="POST">
        @csrf
        <p>Kategori<br>
            <select name="kategori_id">
                @foreach ($kategori as $k)
                    <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                @endforeach
            </select>
        </p>
        <p>Nama Produk<br><input type="text" name="nama_produk" value="{{ old('nama_produk') }}"></p>
        <p>Deskripsi<br><textarea name="deskripsi">{{ old('deskripsi') }}</textarea></p>
        <p>Harga<br><input type="number" name="harga" value="{{ old('harga') }}"></p>
        <p>Satuan<br><input type="text" name="satuan" value="{{ old('satuan') }}"></p>
        <p>Status<br>
            <select name="status">
                <option value="1">Aktif</option>
                <option value="0">Nonaktif</option>
            </select>
        </p>
        <button type="submit">Simpan</button>
        <a href="{{ route('produk.index') }}">Batal</a>
    </form>
@endsection