@extends('layouts.dapur')

@section('isi')
    <h3>Ubah Produk</h3>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $pesan)
                <p>{{ $pesan }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('produk.update', $produk->id) }}" method="POST">
        @csrf
        @method('PUT')
        <p>Kategori<br>
            <select name="kategori_id">
                @foreach ($kategori as $k)
                    <option value="{{ $k->id }}" {{ $produk->kategori_id == $k->id ? 'selected' : '' }}>
                        {{ $k->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </p>
        <p>Nama Produk<br><input type="text" name="nama_produk" value="{{ old('nama_produk', $produk->nama_produk) }}"></p>
        <p>Deskripsi<br><textarea name="deskripsi">{{ old('deskripsi', $produk->deskripsi) }}</textarea></p>
        <p>Harga<br><input type="number" name="harga" value="{{ old('harga', $produk->harga) }}"></p>
        <p>Satuan<br><input type="text" name="satuan" value="{{ old('satuan', $produk->satuan) }}"></p>
        <p>Status<br>
            <select name="status">
                <option value="1" {{ $produk->status ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ !$produk->status ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </p>
        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('produk.index') }}">Batal</a>
    </form>
@endsection