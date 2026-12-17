
@extends('layouts.app')

@section('title', 'Data Transaksi')

@section('content')

<div class="transactions-page">

    {{-- HEADER --}}
    <div class="transaction-header">
        <div>
            <span class="transaction-eyebrow">FASHION STORE / SUPER ADMIN</span>
            <h2>Data Transaksi</h2>
            <p>Kelola dan pantau seluruh transaksi Fashion Store.</p>
        </div>

        <div class="transaction-header-icon">🛍️</div>
    </div>

    {{-- RINGKASAN --}}
    <div class="transaction-stats">

        <div class="transaction-stat">
            <div class="transaction-stat-top">
                <span>Total Transaksi</span>
                <span class="transaction-stat-icon">📋</span>
            </div>
            <h2>{{ number_format($count) }}</h2>
            <small>Seluruh transaksi sesuai filter</small>
        </div>

        <div class="transaction-stat transaction-stat-green">
            <div class="transaction-stat-top">
                <span>Total Nilai Transaksi</span>
                <span class="transaction-stat-icon">💰</span>
            </div>
            <h2>Rp {{ number_format($value, 0, ',', '.') }}</h2>
            <small>Tidak termasuk transaksi batal</small>
        </div>

        <div class="transaction-stat transaction-stat-red">
            <div class="transaction-stat-top">
                <span>Transaksi Dibatalkan</span>
                <span class="transaction-stat-icon">✕</span>
            </div>
            <h2>{{ number_format($cancelled) }}</h2>
            <small>Jumlah transaksi batal</small>
        </div>

    </div>

    {{-- FILTER TRANSAKSI --}}
    <div class="card transaction-filter">

        <div class="transaction-section-heading">
            <div>
                <h3>Filter Transaksi</h3>
                <p>Temukan transaksi berdasarkan tanggal, status, atau pembeli.</p>
            </div>
            <span class="transaction-heading-icon">🔎</span>
        </div>

        <form method="GET"
              action="{{ route('superadmin.transactions.index') }}"
              class="transaction-filter-form">

            <div class="transaction-field">
                <label for="dari">Tanggal Mulai</label>
                <input type="date"
                       id="dari"
                       name="dari"
                       value="{{ $dari }}">
            </div>

            <div class="transaction-field">
                <label for="sampai">Tanggal Akhir</label>
                <input type="date"
                       id="sampai"
                       name="sampai"
                       value="{{ $sampai }}">
            </div>

            <div class="transaction-field">
                <label for="status">Status Transaksi</label>
                <select name="status" id="status">
                    <option value="">Semua Status</option>

                    @foreach(\App\Models\Order::STATUSES as $key => $label)
                        <option value="{{ $key }}"
                            @selected($status === (string) $key)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="transaction-field transaction-search">
                <label for="q">Cari Pembeli / ID</label>
                <input type="text"
                       id="q"
                       name="q"
                       value="{{ $search }}"
                       placeholder="Nama pembeli atau nomor transaksi">
            </div>

            <div class="transaction-filter-actions">
                <button type="submit" class="btn">
                    🔎 Filter
                </button>

                <a href="{{ route('superadmin.transactions.index') }}"
                   class="btn sec">
                    Reset
                </a>
            </div>

        </form>
    </div>

    {{-- DAFTAR TRANSAKSI --}}
    <div class="card transaction-table-card">

        <div class="transaction-section-heading">
            <div>
                <h3>Daftar Transaksi</h3>
                <p>Informasi seluruh pesanan pelanggan.</p>
            </div>

            <span class="transaction-total-badge">
                {{ number_format($orders->total()) }} Data
            </span>
        </div>

        <div class="transaction-table-wrap">

            <table class="transaction-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>ID Transaksi</th>
                        <th>Tanggal</th>
                        <th>Pembeli</th>
                        <th>Jumlah Barang</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($orders as $index => $order)

                        <tr>
                            <td>
                                {{ $orders->firstItem() + $index }}
                            </td>

                            <td>
                                <span class="transaction-id">
                                    #{{ $order->id }}
                                </span>
                            </td>

                            <td>
                                <div class="transaction-date">
                                    {{ $order->created_at?->format('d-m-Y') }}
                                    <small>
                                        {{ $order->created_at?->format('H:i') }}
                                    </small>
                                </div>
                            </td>

                            <td>
                                <span class="transaction-customer">
                                    {{ $order->customer_name }}
                                </span>
                            </td>

                            <td>
                                {{ number_format($order->qty ?? 0) }} barang
                            </td>

                            <td>
                                <span class="transaction-money">
                                    Rp {{ number_format($order->total, 0, ',', '.') }}
                                </span>
                            </td>

                            <td>
                                @php
                                    $statusClass = match($order->status) {
                                        'selesai' => 'status-done',
                                        'batal' => 'status-cancelled',
                                        'pending' => 'status-pending',
                                        default => 'status-process',
                                    };
                                @endphp

                                <span class="transaction-status {{ $statusClass }}">
                                    {{ $order->statusLabel() }}
                                </span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">
                                <div class="transaction-empty">
                                    <span>🛍️</span>
                                    <h3>Belum Ada Transaksi</h3>
                                    <p>Belum ditemukan transaksi yang sesuai dengan filter.</p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if($orders->hasPages())
            <div class="transaction-pagination">
                {{ $orders->links() }}
            </div>
        @endif

    </div>

</div>

@endsection

<style>
.transactions-page {
    color: #263247;
    padding: 12px 0 35px;
}

.transactions-page .transaction-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
    padding: 28px 32px;
    border-radius: 18px;
    color: white;
    background: linear-gradient(120deg, #8e4568, #d77991);
    box-shadow: 0 8px 24px rgba(142,69,104,.16);
}

.transactions-page .transaction-eyebrow {
    font-size: 12px;
    letter-spacing: 1.5px;
    font-weight: 700;
    opacity: .85;
}

.transactions-page .transaction-header h2 {
    margin: 8px 0;
    font-size: 28px;
    color: white;
}

.transactions-page .transaction-header p {
    margin: 0;
    color: #fff;
    opacity: .9;
}

.transactions-page .transaction-header-icon {
    font-size: 48px;
}

.transactions-page .transaction-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 22px;
}

.transactions-page .transaction-stat {
    background: white;
    padding: 23px;
    border-radius: 15px;
    border: 1px solid #f0e5eb;
    box-shadow: 0 5px 18px rgba(30,41,59,.05);
}

.transactions-page .transaction-stat-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #64748b;
    font-weight: 600;
    gap: 10px;
}

.transactions-page .transaction-stat-icon {
    font-size: 25px;
}

.transactions-page .transaction-stat h2 {
    margin: 14px 0 5px;
    color: #29364b;
    font-size: 27px;
}

.transactions-page .transaction-stat small {
    color: #8792a3;
}

.transactions-page .transaction-stat-green {
    border-top: 4px solid #20a779;
}

.transactions-page .transaction-stat-red {
    border-top: 4px solid #e45b70;
}

.transactions-page .transaction-filter,
.transactions-page .transaction-table-card {
    background: white;
    padding: 24px;
    border: 1px solid #eee7ec;
    border-radius: 16px;
    margin-bottom: 22px;
    box-shadow: 0 5px 18px rgba(30,41,59,.045);
}

.transactions-page .transaction-section-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
}

.transactions-page .transaction-section-heading h3 {
    font-size: 19px;
    margin: 0 0 6px;
    color: #29364b;
}

.transactions-page .transaction-section-heading p {
    color: #8792a3;
    font-size: 13px;
    margin: 0;
}

.transactions-page .transaction-heading-icon {
    font-size: 25px;
}

.transactions-page .transaction-filter-form {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 17px;
}

.transactions-page .transaction-field label {
    display: block;
    margin-bottom: 7px;
    font-size: 13px;
    font-weight: 700;
    color: #475569;
}

.transactions-page .transaction-field input,
.transactions-page .transaction-field select {
    width: 100%;
    min-height: 43px;
    padding: 10px 12px;
    border: 1px solid #dce2e9;
    border-radius: 9px;
    background: #fff;
    color: #334155;
    font-size: 14px;
    box-sizing: border-box;
}

.transactions-page .transaction-field input:focus,
.transactions-page .transaction-field select:focus {
    outline: none;
    border-color: #c56b8c;
    box-shadow: 0 0 0 3px rgba(197,107,140,.12);
}

.transactions-page .transaction-search {
    grid-column: 1 / -1;
}

.transactions-page .transaction-filter-actions {
    grid-column: 1 / -1;
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.transactions-page .transaction-filter-actions .btn {
    border: 0;
    padding: 11px 20px;
    border-radius: 9px;
    background: #a64f75;
    color: white;
    text-decoration: none;
    cursor: pointer;
    font-weight: 600;
}

.transactions-page .transaction-filter-actions .btn.sec {
    background: #edf0f4;
    color: #475569;
}

.transactions-page .transaction-total-badge {
    background: #f8eaf0;
    color: #a64f75;
    padding: 8px 13px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
}

.transactions-page .transaction-table-wrap {
    width: 100%;
    overflow-x: auto;
}

.transactions-page .transaction-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 750px;
}

.transactions-page .transaction-table th {
    background: #faf1f5;
    color: #84425f;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: .4px;
    padding: 15px 13px;
    text-align: left;
    white-space: nowrap;
}

.transactions-page .transaction-table td {
    padding: 15px 13px;
    border-bottom: 1px solid #f0edf0;
    font-size: 13px;
    color: #475569;
}

.transactions-page .transaction-table tbody tr:hover {
    background: #fffafd;
}

.transactions-page .transaction-id {
    color: #a64f75;
    font-weight: 700;
}

.transactions-page .transaction-customer {
    font-weight: 600;
    color: #29364b;
}

.transactions-page .transaction-date small {
    display: block;
    color: #94a3b8;
    margin-top: 4px;
}

.transactions-page .transaction-money {
    font-weight: 700;
    color: #16865e;
    white-space: nowrap;
}

.transactions-page .transaction-status {
    display: inline-block;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.transactions-page .status-done {
    color: #16865e;
    background: #e5f7ef;
}

.transactions-page .status-cancelled {
    color: #c43d50;
    background: #ffeaed;
}

.transactions-page .status-pending {
    color: #a16a13;
    background: #fff4d9;
}

.transactions-page .status-process {
    color: #2867b2;
    background: #e9f2ff;
}

.transactions-page .transaction-empty {
    padding: 45px 15px;
    text-align: center;
}

.transactions-page .transaction-empty span {
    font-size: 42px;
}

.transactions-page .transaction-empty h3 {
    margin: 12px 0 5px;
}

.transactions-page .transaction-empty p {
    color: #8792a3;
}

.transactions-page .transaction-pagination {
    padding-top: 20px;
}

@media(max-width: 850px) {
    .transactions-page .transaction-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width: 600px) {
    .transactions-page .transaction-header {
        padding: 22px;
    }

    .transactions-page .transaction-header h2 {
        font-size: 22px;
    }

    .transactions-page .transaction-header-icon {
        font-size: 32px;
    }

    .transactions-page .transaction-stats,
    .transactions-page .transaction-filter-form {
        grid-template-columns: 1fr;
    }

    .transactions-page .transaction-search,
    .transactions-page .transaction-filter-actions {
        grid-column: auto;
    }

    .transactions-page .transaction-filter,
    .transactions-page .transaction-table-card {
        padding: 16px;
    }
}
</style>
