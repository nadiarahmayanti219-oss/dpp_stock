@extends('layouts.dapur')

@section('isi')
    <h3>Catat Penjualan</h3>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $pesan)
                <p>{{ $pesan }}</p>
            @endforeach
        </div>
    @endif

    <form action="/penjualan" method="POST">
        @csrf

        <p>Tanggal<br><input type="date" name="tanggal_penjualan"></p>

        <p>Metode Pembayaran<br>
            <select name="metode_pembayaran">
                <option value="Tunai">Tunai</option>
                <option value="Transfer">Transfer</option>
                <option value="QRIS">QRIS</option>
            </select>
        </p>

        <h4>Produk yang terjual</h4>
        @for ($i = 1; $i <= 3; $i++)
        <p>
            <select name="produk_id[]">
                <option value="">-- Pilih Produk --</option>
                @foreach ($produk as $p)
                    <option value="{{ $p->id }}">{{ $p->nama_produk }} (Rp{{ number_format($p->harga, 0, ',', '.') }})</option>
                @endforeach
            </select>
            Jumlah: <input type="number" name="jumlah[]">
        </p>
        @endfor

        <button type="submit">Simpan</button>
        <a href="/penjualan">Batal</a>
    </form>
@endsection