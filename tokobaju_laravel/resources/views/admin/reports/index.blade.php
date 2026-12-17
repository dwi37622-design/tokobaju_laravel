@extends('layouts.app')
@section('title', 'Laporan Penjualan')

@section('content')
<style>
    @media print {
        .sidebar, .mobile-bar, nav.top, .side-backdrop, footer.site, .no-print { display:none !important; }
        .main { margin-left:0 !important; }
        .wrap { padding:0 !important; }
        body { background:#fff; }
        .card-box, .stat, .table-scroll { box-shadow:none !important; border:1px solid #ddd; }
    }
</style>

<h1>Laporan Penjualan</h1>
<p class="muted" style="margin-bottom:14px;">Periode {{ \Illuminate\Support\Carbon::parse($dari)->format('d M Y') }} – {{ \Illuminate\Support\Carbon::parse($sampai)->format('d M Y') }}
    · dicetak {{ now()->format('d M Y H:i') }}</p>

<div class="card-box no-print">
    <form method="GET" action="{{ route('admin.reports.index') }}" style="display:flex; gap:10px; flex-wrap:wrap; align-items:flex-end;">
        <div><label for="dari">Dari</label><input type="date" id="dari" name="dari" value="{{ $dari }}" required></div>
        <div><label for="sampai">Sampai</label><input type="date" id="sampai" name="sampai" value="{{ $sampai }}" required></div>
        <button class="btn" type="submit">Tampilkan</button>
        <a class="btn light" href="{{ route('admin.reports.index', ['dari' => now()->toDateString(), 'sampai' => now()->toDateString()]) }}">Hari ini</a>
        <a class="btn light" href="{{ route('admin.reports.index', ['dari' => now()->subDays(6)->toDateString(), 'sampai' => now()->toDateString()]) }}">7 hari</a>
        <a class="btn light" href="{{ route('admin.reports.index', ['dari' => now()->startOfMonth()->toDateString(), 'sampai' => now()->toDateString()]) }}">Bulan ini</a>
        <a class="btn light" href="{{ route('admin.reports.index', ['dari' => now()->startOfYear()->toDateString(), 'sampai' => now()->toDateString()]) }}">Tahun ini</a>
    </form>
    <div style="margin-top:12px; display:flex; gap:8px; flex-wrap:wrap;">
        <button type="button" class="btn sec" onclick="window.print()">🖨️ Cetak / Simpan PDF</button>
        <a class="btn sec" href="{{ route('admin.reports.export', ['dari' => $dari, 'sampai' => $sampai]) }}">⬇️ Unduh Excel (CSV)</a>
    </div>
</div>

<div class="stats">
    <div class="stat"><small>Pendapatan (pesanan selesai)</small><b>Rp{{ number_format($revenue, 0, ',', '.') }}</b></div>
    <div class="stat"><small>Pesanan Selesai</small><b>{{ $doneCount }}</b></div>
    <div class="stat"><small>Rata-rata per Pesanan</small><b>Rp{{ number_format($average, 0, ',', '.') }}</b></div>
    <div class="stat"><small>Barang Terjual</small><b>{{ $itemsSold }} pcs</b></div>
    <div class="stat"><small>Pesanan Berjalan</small><b>{{ $ongoingCount }}</b><div class="muted">Rp{{ number_format($ongoingValue, 0, ',', '.') }}</div></div>
    <div class="stat"><small>Dibatalkan</small><b>{{ $cancelled }}</b></div>
</div>

<div class="card-box">
    <h3 style="color:#4a1d33; margin-bottom:10px;">Rincian per Status</h3>
    <div class="table-scroll" style="box-shadow:none;">
    <table>
        <thead><tr><th>Status</th><th>Jumlah Pesanan</th><th>Nilai</th></tr></thead>
        <tbody>
        @foreach (\App\Models\Order::STATUSES as $key => $label)
            <tr>
                <td>{{ $label }}</td>
                <td>{{ (int) ($perStatus[$key]->jml ?? 0) }}</td>
                <td>Rp{{ number_format((int) ($perStatus[$key]->nilai ?? 0), 0, ',', '.') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
    </div>
</div>

<div class="card-box">
    <h3 style="color:#4a1d33; margin-bottom:10px;">Penjualan per Hari (pesanan selesai)</h3>
    <div class="table-scroll" style="box-shadow:none;">
    <table>
        <thead><tr><th>Tanggal</th><th>Jumlah Pesanan</th><th>Pendapatan</th></tr></thead>
        <tbody>
        @forelse ($perDay as $d)
            <tr>
                <td>{{ \Illuminate\Support\Carbon::parse($d->tgl)->format('d M Y') }}</td>
                <td>{{ $d->jml }}</td>
                <td>Rp{{ number_format((int) $d->omzet, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="3" class="muted">Belum ada pesanan selesai pada periode ini.</td></tr>
        @endforelse
        </tbody>
        @if ($perDay->isNotEmpty())
            <tfoot><tr><th>Total</th><th>{{ $doneCount }}</th><th>Rp{{ number_format($revenue, 0, ',', '.') }}</th></tr></tfoot>
        @endif
    </table>
    </div>
</div>

<div class="card-box">
    <h3 style="color:#4a1d33; margin-bottom:10px;">10 Produk Terlaris</h3>
    <div class="table-scroll" style="box-shadow:none;">
    <table>
        <thead><tr><th>#</th><th>Produk</th><th>Terjual</th><th>Pendapatan</th></tr></thead>
        <tbody>
        @forelse ($topProducts as $i => $t)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $t->product_name }}</td>
                <td>{{ (int) $t->qty }} pcs</td>
                <td>Rp{{ number_format((int) $t->omzet, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="4" class="muted">Belum ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
</div>
@endsection
