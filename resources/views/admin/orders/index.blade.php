@extends('layouts.app')
@section('title', 'Kelola Pesanan')

@section('content')
<div class="toolbar">
    <h1 class="page-title" style="margin:0;">Kelola Pesanan</h1>
    <form method="GET" action="{{ route('admin.orders.index') }}">
        <select name="status" onchange="this.form.submit()">
            <option value="">Semua status</option>
            @foreach (\App\Models\Order::STATUSES as $key => $label)
                <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </form>
</div>

<div class="table-scroll">
<table>
    <thead><tr><th>No.</th><th>Tanggal</th><th>Pemesan</th><th>Total</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse ($orders as $o)
        <tr>
            <td>#{{ $o->id }}</td>
            <td>{{ $o->created_at->format('d M Y H:i') }}</td>
            <td>{{ $o->customer_name }}</td>
            <td>Rp{{ number_format($o->total, 0, ',', '.') }}</td>
            <td><span class="badge blue">{{ $o->statusLabel() }}</span></td>
            <td><a class="btn sm light" href="{{ route('admin.orders.show', $o) }}">Detail</a></td>
        </tr>
    @empty
        <tr><td colspan="6" class="muted">Tidak ada pesanan.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $orders->links() }}
@endsection
