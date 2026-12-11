@extends('layouts.dapur')

@section('isi')
    <h3>Catat Produksi</h3>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $pesan)
                <p>{{ $pesan }}</p>
            @endforeach
        </div>
    @endif

    <form action="/produksi" method="POST">
        @csrf

        <p>Tanggal Produksi<br>
            <input type="date" name="tanggal_produksi" value="{{ old('tanggal_produksi') }}">
        </p>

        <p>Catatan (boleh kosong)<br>
            <textarea name="catatan">{{ old('catatan') }}</textarea>
        </p>

        <h4>Produk yang dihasilkan</h4>
        <table>
            <tr>
                <th>No</th>
                <th>Produk</th>
                <th>Jumlah Hasil</th>
            </tr>
            @for ($i = 0; $i < 3; $i++)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>
                    <select name="produk_id[]">
                        <option value="">-- Pilih Produk --</option>
                        @foreach ($produk as $p)
                            <option value="{{ $p->id }}" {{ old('produk_id.'.$i) == $p->id ? 'selected' : '' }}>
                                {{ $p->nama_produk }} ({{ $p->satuan }})
                            </option>
                        @endforeach
                    </select>
                </td>
                <td><input type="number" step="0.01" name="jumlah_hasil[]" value="{{ old('jumlah_hasil.'.$i) }}"></td>
            </tr>
            @endfor
        </table>

        <h4>Bahan baku yang dipakai (boleh kosong)</h4>
        <table>
            <tr>
                <th>No</th>
                <th>Bahan</th>
                <th>Jumlah Dipakai</th>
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
                <td><input type="number" step="0.01" name="jumlah_dipakai[]" value="{{ old('jumlah_dipakai.'.$i) }}"></td>
            </tr>
            @endfor
        </table>

        <p>
            <button type="submit">Simpan</button>
            <a href="/produksi">Batal</a>
        </p>
    </form>
@endsection