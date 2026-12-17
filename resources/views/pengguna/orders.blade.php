@extends('layouts.app')
@section('title', 'Pesanan Saya')

@section('content')
<h1>Pesanan Saya</h1>

@if ($orders->isEmpty())
    <div class="card-box">Belum ada pesanan.</div>
@else
<div class="table-scroll">
<table>
    <thead><tr><th>No.</th><th>Tanggal</th><th>Total</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @foreach ($orders as $o)
        <tr>
            <td>#{{ $o->id }}</td>
            <td>{{ $o->created_at->format('d M Y H:i') }}</td>
            <td>Rp{{ number_format($o->total, 0, ',', '.') }}</td>
            <td><span class="badge blue">{{ $o->statusLabel() }}</span></td>
            <td><a class="btn sm light" href="{{ route('pengguna.orders.show', $o->id) }}">Detail</a></td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
{{ $orders->links() }}
@endif
@endsection
