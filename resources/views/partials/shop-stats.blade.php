<div class="stats">
    <div class="stat"><small>Total Produk</small><b>{{ $stats['products'] }}</b></div>
    <div class="stat"><small>Stok Menipis (≤5)</small><b>{{ $stats['low_stock'] }}</b></div>
    <div class="stat"><small>Total Pesanan</small><b>{{ $stats['orders'] }}</b></div>
    <div class="stat"><small>Pesanan Menunggu</small><b>{{ $stats['pending'] }}</b></div>
    <div class="stat"><small>Pendapatan</small><b>Rp{{ number_format($stats['revenue'], 0, ',', '.') }}</b></div>
</div>

<div class="card-box">
    <h3 style="color:#633b49; margin-bottom:10px;">Pesanan Terbaru</h3>
    @if ($stats['recent_orders']->isEmpty())
        <p class="muted">Belum ada pesanan.</p>
    @else
        <div class="table-scroll" style="box-shadow:none;">
        <table>
            <thead><tr><th>No.</th><th>Pemesan</th><th>Total</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @foreach ($stats['recent_orders'] as $o)
                <tr>
                    <td>#{{ $o->id }}</td>
                    <td>{{ $o->customer_name }}</td>
                    <td>Rp{{ number_format($o->total, 0, ',', '.') }}</td>
                    <td><span class="badge blue">{{ $o->statusLabel() }}</span></td>
                    <td><a class="btn sm light" href="{{ route('admin.orders.show', $o) }}">Detail</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
        </div>
    @endif
</div>
