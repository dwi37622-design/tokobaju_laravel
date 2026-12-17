@extends('layouts.app')
@section('title', 'Detail Pesanan')

@section('content')
<h1>Pesanan #{{ $order->id }}</h1>

<div class="card-box">
    <p><b>Tanggal:</b> {{ $order->created_at->format('d M Y H:i') }}</p>
    <p><b>Status:</b> <span class="badge blue">{{ $order->statusLabel() }}</span></p>
    <p><b>Alamat:</b> {{ $order->address }}</p>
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

<a class="btn light" href="{{ route('pengguna.orders') }}">&larr; Kembali</a>
@endsection
