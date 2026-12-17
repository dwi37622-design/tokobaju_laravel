
@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('content')

<div class="sales-report-page">

    {{-- HEADER --}}
    <div class="report-header">
        <div>
            <span class="report-eyebrow">FASHION STORE / SUPER ADMIN</span>
            <h2>Laporan Penjualan</h2>
            <p>Ringkasan dan statistik penjualan Fashion Store.</p>
        </div>

        <a href="{{ route('superadmin.reports.export', ['dari' => $dari, 'sampai' => $sampai]) }}"
           class="btn report-export">
            Export CSV
        </a>
    </div>

    {{-- FILTER TANGGAL --}}
    <div class="card report-filter-card">
        <div class="report-section-heading">
            <div>
                <h3>Filter Periode Laporan</h3>
                <p>Pilih rentang tanggal untuk melihat laporan penjualan.</p>
            </div>
            <span class="report-icon">📅</span>
        </div>

        <form method="GET"
              action="{{ route('superadmin.reports.index') }}"
              class="report-filter-form">

            <div class="report-field">
                <label for="dari">Tanggal Mulai</label>
                <input type="date" name="dari" id="dari"
                       value="{{ $dari }}" required>
            </div>

            <div class="report-field">
                <label for="sampai">Tanggal Akhir</label>
                <input type="date" name="sampai" id="sampai"
                       value="{{ $sampai }}" required>
            </div>

            <button type="submit" class="btn">
                Tampilkan
            </button>

            <a href="{{ route('superadmin.reports.index') }}"
               class="btn sec report-reset">
                Reset
            </a>
        </form>
    </div>

    {{-- RINGKASAN PENJUALAN --}}
    <div class="report-stats">

        <div class="report-stat revenue">
            <div class="report-stat-top">
                <span>Total Omzet</span>
                <span class="report-stat-icon">💰</span>
            </div>
            <h2>Rp {{ number_format($revenue, 0, ',', '.') }}</h2>
            <small>Transaksi selesai</small>
        </div>

        <div class="report-stat">
            <div class="report-stat-top">
                <span>Transaksi Selesai</span>
                <span class="report-stat-icon">🛍️</span>
            </div>
            <h2>{{ number_format($doneCount) }}</h2>
            <small>Jumlah pesanan selesai</small>
        </div>

        <div class="report-stat">
            <div class="report-stat-top">
                <span>Rata-rata Transaksi</span>
                <span class="report-stat-icon">📊</span>
            </div>
            <h2>Rp {{ number_format($average, 0, ',', '.') }}</h2>
            <small>Rata-rata nilai pesanan</small>
        </div>

        <div class="report-stat">
            <div class="report-stat-top">
                <span>Barang Terjual</span>
                <span class="report-stat-icon">📦</span>
            </div>
            <h2>{{ number_format($itemsSold) }}</h2>
            <small>Total jumlah barang</small>
        </div>

        <div class="report-stat">
            <div class="report-stat-top">
                <span>Pesanan Berjalan</span>
                <span class="report-stat-icon">⏳</span>
            </div>
            <h2>{{ number_format($ongoingCount) }}</h2>
            <small>Belum selesai atau batal</small>
        </div>

        <div class="report-stat cancelled">
            <div class="report-stat-top">
                <span>Transaksi Dibatalkan</span>
                <span class="report-stat-icon">✕</span>
            </div>
            <h2>{{ number_format($cancelled) }}</h2>
            <small>Jumlah pesanan batal</small>
        </div>

    </div>

    {{-- NILAI PESANAN BERJALAN --}}
    <div class="card report-value-card">
        <div>
            <span class="report-value-label">Nilai Pesanan Berjalan</span>
            <h2>Rp {{ number_format($ongoingValue, 0, ',', '.') }}</h2>
            <small>Total nilai pesanan yang belum selesai atau batal.</small>
        </div>
        <span class="report-value-icon">💳</span>
    </div>

    {{-- PENJUALAN HARIAN --}}
    <div class="card report-content-card">

        <div class="report-section-heading">
            <div>
                <h3>Statistik Penjualan Harian</h3>
                <p>Perkembangan omzet berdasarkan tanggal transaksi selesai.</p>
            </div>
            <span class="report-icon">📈</span>
        </div>

        @php
            $maxOmzet = max(1, (int) $perDay->max('omzet'));
        @endphp

        @if($perDay->isEmpty())

            <div class="report-empty">
                <span>📊</span>
                <p>Belum ada penjualan selesai pada periode ini.</p>
            </div>

        @else

            <div class="report-table-wrap">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Jumlah Transaksi</th>
                            <th>Omzet</th>
                            <th>Grafik Penjualan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($perDay as $day)
                            <tr>
                                <td>
                                    {{ \Illuminate\Support\Carbon::parse($day->tgl)->format('d-m-Y') }}
                                </td>
                                <td>{{ number_format($day->jml) }}</td>
                                <td class="report-money">
                                    Rp {{ number_format($day->omzet, 0, ',', '.') }}
                                </td>
                                <td class="report-bar-cell">
                                    <div class="report-bar">
                                        <span style="width:{{ min(100, ($day->omzet / $maxOmzet) * 100) }}%"></span>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        @endif
    </div>

    {{-- PRODUK TERLARIS --}}
    <div class="card report-content-card">

        <div class="report-section-heading">
            <div>
                <h3>10 Produk Terlaris</h3>
                <p>Daftar produk berdasarkan jumlah barang yang terjual.</p>
            </div>
            <span class="report-icon">🏆</span>
        </div>

        @if($topProducts->isEmpty())

            <div class="report-empty">
                <span>🛍️</span>
                <p>Belum ada data produk terjual.</p>
            </div>

        @else

            <div class="report-table-wrap">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Produk</th>
                            <th>Jumlah Terjual</th>
                            <th>Total Omzet</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($topProducts as $index => $product)
                            <tr>
                                <td>
                                    <span class="report-rank">{{ $index + 1 }}</span>
                                </td>
                                <td class="report-product-name">
                                    {{ $product->product_name }}
                                </td>
                                <td>{{ number_format($product->qty) }} barang</td>
                                <td class="report-money">
                                    Rp {{ number_format($product->omzet, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        @endif
    </div>

    {{-- RINGKASAN STATUS --}}
    <div class="card report-content-card">

        <div class="report-section-heading">
            <div>
                <h3>Ringkasan Status Transaksi</h3>
                <p>Jumlah dan nilai transaksi berdasarkan status pesanan.</p>
            </div>
            <span class="report-icon">📋</span>
        </div>

        @if($perStatus->isEmpty())

            <div class="report-empty">
                <span>📋</span>
                <p>Belum ada transaksi pada periode ini.</p>
            </div>

        @else

            <div class="report-table-wrap">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>Status</th>
                            <th>Jumlah Transaksi</th>
                            <th>Nilai Transaksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($perStatus as $status => $item)
                            <tr>
                                <td>
                                    <span class="report-status report-status-{{ strtolower($status) }}">
                                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                                    </span>
                                </td>
                                <td>{{ number_format($item->jml) }}</td>
                                <td class="report-money">
                                    Rp {{ number_format($item->nilai ?? 0, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        @endif
    </div>

    {{-- DOWNLOAD --}}
    <div class="report-download">
        <a href="{{ route('superadmin.reports.export', ['dari' => $dari, 'sampai' => $sampai]) }}"
           class="btn">
            ⬇ Download Laporan CSV
        </a>
    </div>

</div>

@endsection

<style>
.sales-report-page {
    padding: 12px 0 35px;
    color: #263247;
}

.sales-report-page .report-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    padding: 28px 32px;
    margin-bottom: 22px;
    border-radius: 18px;
    color: white;
    background: linear-gradient(120deg, #8e4568, #d77991);
    box-shadow: 0 8px 24px rgba(142,69,104,.16);
}

.sales-report-page .report-eyebrow {
    font-size: 12px;
    letter-spacing: 1.5px;
    font-weight: 700;
    opacity: .85;
}

.sales-report-page .report-header h2 {
    margin: 8px 0;
    color: white;
    font-size: 28px;
}

.sales-report-page .report-header p {
    margin: 0;
    color: white;
}

.sales-report-page .report-export {
    background: white;
    color: #a64f75;
    padding: 12px 18px;
    border-radius: 9px;
    text-decoration: none;
    font-weight: 700;
    white-space: nowrap;
}

.sales-report-page .report-filter-card,
.sales-report-page .report-content-card {
    background: white;
    border: 1px solid #eee7ec;
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 22px;
    box-shadow: 0 5px 18px rgba(30,41,59,.045);
}

.sales-report-page .report-section-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
}

.sales-report-page .report-section-heading h3 {
    font-size: 19px;
    margin: 0 0 6px;
    color: #29364b;
}

.sales-report-page .report-section-heading p {
    color: #8792a3;
    font-size: 13px;
    margin: 0;
}

.sales-report-page .report-icon {
    font-size: 25px;
}

.sales-report-page .report-filter-form {
    display: flex;
    flex-wrap: wrap;
    align-items: end;
    gap: 15px;
}

.sales-report-page .report-field {
    flex: 1;
    min-width: 180px;
}

.sales-report-page .report-field label {
    display: block;
    margin-bottom: 7px;
    font-size: 13px;
    font-weight: 700;
    color: #475569;
}

.sales-report-page .report-field input {
    width: 100%;
    min-height: 43px;
    box-sizing: border-box;
    padding: 10px 12px;
    border: 1px solid #dce2e9;
    border-radius: 9px;
}

.sales-report-page .report-filter-form .btn {
    border: 0;
    padding: 12px 19px;
    border-radius: 9px;
    background: #a64f75;
    color: white;
    text-decoration: none;
    font-weight: 600;
    cursor: pointer;
}

.sales-report-page .report-filter-form .btn.sec {
    background: #edf0f4;
    color: #475569;
}

.sales-report-page .report-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 17px;
    margin-bottom: 22px;
}

.sales-report-page .report-stat {
    background: white;
    padding: 21px;
    border-radius: 15px;
    border: 1px solid #eee7ec;
    border-top: 4px solid #b96b8b;
    box-shadow: 0 5px 18px rgba(30,41,59,.045);
}

.sales-report-page .report-stat.revenue {
    border-top-color: #20a779;
}

.sales-report-page .report-stat.cancelled {
    border-top-color: #e45b70;
}

.sales-report-page .report-stat-top {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    color: #64748b;
    font-size: 13px;
    font-weight: 600;
}

.sales-report-page .report-stat-icon {
    font-size: 24px;
}

.sales-report-page .report-stat h2 {
    margin: 14px 0 5px;
    color: #29364b;
    font-size: 25px;
    overflow-wrap: anywhere;
}

.sales-report-page .report-stat small {
    color: #8792a3;
}

.sales-report-page .report-value-card {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding: 23px 26px;
    margin-bottom: 22px;
    border-radius: 15px;
    background: #f9edf2;
    border: 1px solid #f1dce5;
}

.sales-report-page .report-value-label {
    color: #8e4568;
    font-weight: 700;
    font-size: 13px;
}

.sales-report-page .report-value-card h2 {
    margin: 8px 0;
    color: #8e4568;
}

.sales-report-page .report-value-card small {
    color: #7b7180;
}

.sales-report-page .report-value-icon {
    font-size: 35px;
}

.sales-report-page .report-table-wrap {
    width: 100%;
    overflow-x: auto;
}

.sales-report-page .report-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 600px;
}

.sales-report-page .report-table th {
    padding: 14px;
    background: #faf1f5;
    color: #84425f;
    text-align: left;
    font-size: 12px;
    text-transform: uppercase;
}

.sales-report-page .report-table td {
    padding: 14px;
    border-bottom: 1px solid #f0edf0;
    color: #475569;
    font-size: 13px;
}

.sales-report-page .report-table tbody tr:hover {
    background: #fffafd;
}

.sales-report-page .report-money {
    color: #16865e !important;
    font-weight: 700;
    white-space: nowrap;
}

.sales-report-page .report-bar {
    height: 10px;
    min-width: 100px;
    background: #f0e8ed;
    border-radius: 20px;
    overflow: hidden;
}

.sales-report-page .report-bar span {
    display: block;
    height: 100%;
    border-radius: 20px;
    background: linear-gradient(90deg, #a64f75, #e69ab3);
}

.sales-report-page .report-rank {
    display: inline-flex;
    width: 28px;
    height: 28px;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #f8eaf0;
    color: #a64f75;
    font-weight: 700;
}

.sales-report-page .report-product-name {
    font-weight: 700;
    color: #29364b !important;
}

.sales-report-page .report-status {
    display: inline-block;
    padding: 6px 11px;
    border-radius: 20px;
    background: #edf0f4;
    color: #475569;
    font-size: 11px;
    font-weight: 700;
}

.sales-report-page .report-empty {
    padding: 40px 15px;
    text-align: center;
    color: #8792a3;
}

.sales-report-page .report-empty span {
    font-size: 40px;
}

.sales-report-page .report-download {
    text-align: right;
    margin-top: 10px;
}

.sales-report-page .report-download .btn {
    display: inline-block;
    padding: 13px 20px;
    border-radius: 9px;
    background: #a64f75;
    color: white;
    text-decoration: none;
    font-weight: 700;
}

@media(max-width: 850px) {
    .sales-report-page .report-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width: 600px) {
    .sales-report-page .report-header {
        padding: 22px;
        align-items: flex-start;
        flex-direction: column;
    }

    .sales-report-page .report-header h2 {
        font-size: 22px;
    }

    .sales-report-page .report-stats {
        grid-template-columns: 1fr;
    }

    .sales-report-page .report-filter-card,
    .sales-report-page .report-content-card {
        padding: 16px;
    }

    .sales-report-page .report-download {
        text-align: left;
    }
}
</style>

