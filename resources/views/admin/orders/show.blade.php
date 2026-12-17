@extends('layouts.app')
@section('title', 'Detail Pesanan')

@section('content')
<h1>Pesanan #{{ $order->id }}</h1>

<div class="card-box">
    <p><b>Pemesan:</b> {{ $order->customer_name }} ({{ $order->user?->email ?? 'akun dihapus' }})</p>
    <p><b>Tanggal:</b> {{ $order->created_at->format('d M Y H:i') }}</p>
    <p><b>Alamat:</b> {{ $order->address }}</p>

    <form method="POST" action="{{ route('admin.orders.status', $order) }}" style="margin-top:14px; display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
        @csrf @method('PATCH')
        <label for="status" style="margin:0;">Status:</label>
        <select id="status" name="status" style="width:auto;">
            @foreach (\App\Models\Order::STATUSES as $key => $label)
                <option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <button class="btn sm" type="submit">Simpan</button>
    </form>
</div>

<div class="table-scroll">
<table>
    <thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th></tr></thead>
    <tbody>
    @foreach ($order->items as $i)
        <tr>
            <td>{{ $i->product_name }}</td>
            <td>Rp{{ number_format($i->price, 0, ',', '.') }}</td>
            <td>{{ $i->quantity }}</td>
            <td>Rp{{ number_format($i->price * $i->quantity, 0, ',', '.') }}</td>
        </tr>
    @endforeach
    </tbody>
    <tfoot><tr><th colspan="3" style="text-align:right;">Total</th><th>Rp{{ number_format($order->total, 0, ',', '.') }}</th></tr></tfoot>
</table>
</div>

<a class="btn light" href="{{ route('admin.orders.index') }}">&larr; Kembali</a>
@endsection
