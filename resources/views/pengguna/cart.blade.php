@extends('layouts.app')
@section('title', 'Keranjang')

@section('content')
<h1>Keranjang Belanja</h1>

@if ($items->isEmpty())
    <div class="card-box">Keranjang masih kosong. <a href="{{ route('pengguna.dashboard') }}">Mulai belanja</a></div>
@else
<div class="table-scroll">
<table>
    <thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th></th></tr></thead>
    <tbody>
    @foreach ($items as $item)
        <tr>
            <td>{{ $item->product?->name ?? '(produk dihapus)' }}</td>
            <td>Rp{{ number_format($item->product?->price ?? 0, 0, ',', '.') }}</td>
            <td>
                <form method="POST" action="{{ route('pengguna.cart.update', $item->id) }}" class="inline">
                    @csrf @method('PATCH')
                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="99" style="width:70px;">
                    <button class="btn sm light" type="submit">Ubah</button>
                </form>
            </td>
            <td>Rp{{ number_format($item->subtotal(), 0, ',', '.') }}</td>
            <td>
                <form method="POST" action="{{ route('pengguna.cart.remove', $item->id) }}" class="inline">
                    @csrf @method('DELETE')
                    <button class="btn sm danger" type="submit">Hapus</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
    <tfoot>
        <tr><th colspan="3" style="text-align:right;">Total</th><th colspan="2">Rp{{ number_format($total, 0, ',', '.') }}</th></tr>
    </tfoot>
</table>
</div>

<div class="card-box">
    <h3 style="color:#633b49; margin-bottom:12px;">Checkout</h3>
    <form method="POST" action="{{ route('pengguna.checkout') }}">
        @csrf
        <div class="form-group">
            <label for="address">Alamat pengiriman</label>
            <textarea id="address" name="address" rows="3" required minlength="10" maxlength="500">{{ old('address') }}</textarea>
            @error('address') <div class="err">{{ $message }}</div> @enderror
        </div>
        <button class="btn" type="submit">Buat Pesanan</button>
    </form>
</div>
@endif
@endsection
