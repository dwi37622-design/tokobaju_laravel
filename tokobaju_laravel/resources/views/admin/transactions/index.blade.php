@extends('layouts.app')
@section('title', 'Transaksi')

@section('content')
<h1>Transaksi</h1>

<div class="stats">
    <div class="stat"><small>Jumlah Transaksi</small><b>{{ $count }}</b></div>
    <div class="stat"><small>Nilai Transaksi (tanpa batal)</small><b>Rp{{ number_format($value, 0, ',', '.') }}</b></div>
    <div class="stat"><small>Dibatalkan</small><b>{{ $cancelled }}</b></div>
</div>

<div class="card-box">
    <form method="GET" action="{{ route('admin.transactions.index') }}" style="display:flex; gap:10px; flex-wrap:wrap; align-items:flex-end;">
        <div><label for="dari">Dari</label><input type="date" id="dari" name="dari" value="{{ $dari }}"></div>
        <div><label for="sampai">Sampai</label><input type="date" id="sampai" name="sampai" value="{{ $sampai }}"></div>
        <div><label for="status">Status</label>
            <select id="status" name="status">
                <option value="">Semua</option>
                @foreach (\App\Models\Order::STATUSES as $key => $label)
                    <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                @endforeach
            </select></div>
        <div><label for="q">Cari (no. / nama pembeli)</label><input type="text" id="q" name="q" value="{{ $search }}" maxlength="100"></div>
        <button class="btn" type="submit">Terapkan</button>
        <a class="btn light" href="{{ route('admin.transactions.index') }}">Reset</a>
    </form>
</div>

<div class="table-scroll">
<table>
    <thead><tr><th>No.</th><th>Tanggal</th><th>Pembeli</th><th>Item</th><th>Total</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse ($orders as $o)
        <tr>
            <td>#{{ $o->id }}</td>
            <td style="white-space:nowrap;">{{ $o->created_at->format('d M Y H:i') }}</td>
            <td>{{ $o->customer_name }}</td>
            <td>{{ (int) $o->qty }} pcs ({{ $o->items_count }} produk)</td>
            <td>Rp{{ number_format($o->total, 0, ',', '.') }}</td>
            <td><span class="badge {{ $o->status === 'selesai' ? 'green' : ($o->status === 'batal' ? 'red' : 'blue') }}">{{ $o->statusLabel() }}</span></td>
            <td>@if (\Illuminate\Support\Facades\Route::has('admin.orders.show'))<a class="btn sm light" href="{{ route('admin.orders.show', $o) }}">Detail</a>@endif</td>
        </tr>
    @empty
        <tr><td colspan="7" class="muted">Tidak ada transaksi pada filter ini.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $orders->links() }}
@endsection
