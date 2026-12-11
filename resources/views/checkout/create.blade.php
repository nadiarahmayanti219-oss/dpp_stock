@extends('layouts.dapur')

@section('isi')
    <h3>Checkout Pengambilan Produk</h3>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $pesan)
                <p>{{ $pesan }}</p>
            @endforeach
        </div>
    @endif

    <form action="/checkout" method="POST">
        @csrf

        <p>Tanggal<br>
            <input type="date" name="tanggal_checkout" value="{{ old('tanggal_checkout') }}">
        </p>

        <p>Catatan (boleh kosong)<br>
            <textarea name="catatan">{{ old('catatan') }}</textarea>
        </p>

        <h4>Produk yang diambil</h4>
        <table>
            <tr>
                <th>No</th>
                <th>Produk</th>
                <th>Jumlah</th>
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
                <td><input type="number" name="jumlah[]" value="{{ old('jumlah.'.$i) }}"></td>
            </tr>
            @endfor
        </table>

        <p>
            <button type="submit">Checkout</button>
            <a href="/karyawan">Batal</a>
        </p>
    </form>
@endsection
