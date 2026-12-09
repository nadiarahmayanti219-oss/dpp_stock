@extends('layouts.dapur')

@section('isi')
    <h3>Tambah Pembelian Bahan</h3>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $pesan)
                <p>{{ $pesan }}</p>
            @endforeach
        </div>
    @endif

    <form action="/pembelian-bahan" method="POST">
        @csrf

        <p>Tanggal Pembelian<br>
            <input type="date" name="tanggal_pembelian" value="{{ old('tanggal_pembelian') }}">
        </p>

        <p>Nama Supplier (boleh kosong)<br>
            <input type="text" name="nama_supplier" value="{{ old('nama_supplier') }}">
        </p>

        <p>Catatan (boleh kosong)<br>
            <textarea name="catatan">{{ old('catatan') }}</textarea>
        </p>

        <h4>Bahan yang dibeli</h4>
        <p>Isi dari baris 1. Baris yang tidak dipakai biarkan kosong.</p>

        <table>
            <tr>
                <th>No</th>
                <th>Bahan</th>
                <th>Jumlah</th>
                <th>Harga Satuan</th>
            </tr>

            @for ($i = 0; $i < 5; $i++)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>
                    <select name="bahan_baku_id[]">
                        <option value="">-- Pilih Bahan --</option>
                        @foreach ($bahan as $b)
                            <option value="{{ $b->id }}" {{ old('bahan_baku_id.'.$i) == $b->id ? 'selected' : '' }}>
                                {{ $b->nama_bahan }} ({{ $b->satuan }})
                            </option>
                        @endforeach
                    </select>
                </td>
                <td><input type="number" step="0.01" name="jumlah[]" value="{{ old('jumlah.'.$i) }}"></td>
                <td><input type="number" step="0.01" name="harga_satuan[]" value="{{ old('harga_satuan.'.$i) }}"></td>
            </tr>
            @endfor
        </table>

        <p>
            <button type="submit">Simpan</button>
            <a href="/pembelian-bahan">Batal</a>
        </p>
    </form>
@endsection