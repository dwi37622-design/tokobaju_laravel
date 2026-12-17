@extends('layouts.app')

@section('title', 'Dashboard Super Admin')

@section('content')

<style>
.superadmin-dashboard {
    color: #344054;
    padding: 12px 0 35px;
}

.superadmin-dashboard .dashboard-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
    padding: 28px 32px;
    color: white;
    border-radius: 18px;
    background: linear-gradient(120deg, #783d59, #d77991);
    box-shadow: 0 8px 24px rgba(120, 61, 89, .16);
}

.superadmin-dashboard .dashboard-heading small {
    color: #ffeaf1;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1.5px;
}

.superadmin-dashboard .dashboard-heading h1 {
    color: white;
    font-size: 28px;
    margin: 8px 0;
}

.superadmin-dashboard .dashboard-heading p {
    color: #fff0f5;
    margin: 0;
    font-size: 14px;
}

.superadmin-dashboard .dashboard-heading-icon {
    font-size: 48px;
}

.superadmin-dashboard .stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 22px;
}

.superadmin-dashboard .stat {
    padding: 23px;
    background: white;
    border: 1px solid #f0e5eb;
    border-top: 4px solid #b96888;
    border-radius: 15px;
    box-shadow: 0 5px 18px rgba(30, 41, 59, .05);
    transition: transform .2s ease, box-shadow .2s ease;
}

.superadmin-dashboard .stat:hover {
    transform: translateY(-3px);
    box-shadow: 0 9px 22px rgba(30, 41, 59, .09);
}

.superadmin-dashboard .stat small {
    display: block;
    color: #778195;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 12px;
}

.superadmin-dashboard .stat b {
    display: block;
    color: #783d59;
    font-size: 29px;
    font-weight: 750;
}

.superadmin-dashboard .card-box {
    background: white;
    border: 1px solid #eee7ec;
    border-radius: 16px;
    padding: 24px;
    margin-top: 22px;
    box-shadow: 0 5px 18px rgba(30, 41, 59, .045);
}

.superadmin-dashboard .toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.superadmin-dashboard .toolbar h3 {
    color: #783d59 !important;
    font-size: 19px;
    margin: 0 0 7px;
}

.superadmin-dashboard .muted {
    color: #8792a3;
    font-size: 13px;
}

.superadmin-dashboard .btn {
    display: inline-block;
    padding: 10px 17px;
    color: white;
    background: #b65f82;
    border: none;
    border-radius: 9px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    transition: background .2s ease;
}

.superadmin-dashboard .btn:hover {
    background: #873f60;
}

.superadmin-dashboard .table-scroll {
    width: 100%;
    overflow-x: auto;
    border-radius: 11px;
}

.superadmin-dashboard table {
    width: 100%;
    min-width: 760px;
    border-collapse: collapse;
}

.superadmin-dashboard table thead th {
    padding: 15px 13px;
    text-align: left;
    background: #faeaf0;
    color: #783d59;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: .4px;
    white-space: nowrap;
}

.superadmin-dashboard table tbody td {
    padding: 14px 13px;
    color: #475467;
    font-size: 13px;
    border-bottom: 1px solid #f0edf0;
    vertical-align: middle;
}

.superadmin-dashboard table tbody tr:hover {
    background: #fffafd;
}

.superadmin-dashboard table tbody tr:last-child td {
    border-bottom: none;
}

.superadmin-dashboard table strong {
    color: #344054;
}

.superadmin-dashboard .activity-empty {
    padding: 35px 15px !important;
    text-align: center;
    color: #8792a3 !important;
}

@media (max-width: 850px) {
    .superadmin-dashboard .stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 600px) {
    .superadmin-dashboard .dashboard-heading {
        padding: 22px;
    }

    .superadmin-dashboard .dashboard-heading h1 {
        font-size: 22px;
    }

    .superadmin-dashboard .dashboard-heading-icon {
        font-size: 32px;
    }

    .superadmin-dashboard .stats {
        grid-template-columns: 1fr;
    }

    .superadmin-dashboard .card-box {
        padding: 16px;
    }

    .superadmin-dashboard .toolbar {
        align-items: flex-start;
    }
}
</style>

<div class="superadmin-dashboard">

    {{-- HEADER DASHBOARD --}}
    <div class="dashboard-heading">
        <div>
            <small>FASHION STORE / SUPER ADMIN</small>
            <h1>Dashboard Super Admin</h1>
            <p>Selamat datang! Pantau aktivitas dan perkembangan toko Anda.</p>
        </div>

        <div class="dashboard-heading-icon">👑</div>
    </div>

    {{-- STATISTIK PENGGUNA --}}
    <div class="stats">

        <div class="stat">
            <small>Total Pengguna</small>
            <b>{{ number_format($users_total) }}</b>
        </div>

        <div class="stat">
            <small>Super Admin / Admin / Pengguna</small>
            <b>
                {{ $users_by_role['super_admin'] ?? 0 }} /
                {{ $users_by_role['admin'] ?? 0 }} /
                {{ $users_by_role['pengguna'] ?? 0 }}
            </b>
        </div>

        <div class="stat">
            <small>Login Gagal (24 jam)</small>
            <b>{{ number_format($failed_24h) }}</b>
        </div>

    </div>

    {{-- STATISTIK TOKO --}}
    @include('partials.shop-stats')

    {{-- RIWAYAT LOGIN DAN LOGOUT --}}
    <div class="card-box">

        <div class="toolbar" style="margin-bottom:20px;">

            <div>
                <h3>Riwayat Aktivitas Login dan Logout</h3>

                <small class="muted">
                    Menampilkan 8 aktivitas terbaru seluruh pengguna.
                </small>
            </div>

            <a class="btn sm"
               href="{{ route('superadmin.login-history') }}">
                Lihat Semua →
            </a>

        </div>

        <div class="table-scroll">

            <table>

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal dan Waktu</th>
                        <th>Nama / Email</th>
                        <th>Role</th>
                        <th>Aktivitas</th>
                        <th>IP Address</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($recent_logins as $h)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $h->created_at->format('d-m-Y H:i:s') }}
                            </td>

                            <td>
                                <strong>
                                    {{ $h->user?->name ?? $h->email ?? '-' }}
                                </strong>
                                <br>
                                <small class="muted">
                                    {{ $h->email ?? '-' }}
                                </small>
                            </td>

                            <td>
                                {{ ucfirst(str_replace('_', ' ', $h->role ?? '-')) }}
                            </td>

                            <td>
                                @php
                                    $status = $h->status;
                                    $label = \App\Models\LoginHistory::STATUS_LABELS[$status] ?? $status;
                                @endphp

                                @if (in_array($status, ['success', 'otp_success']))
                                    <span style="color:#16865e; font-weight:bold;">
                                        {{ $label }}
                                    </span>

                                @elseif (in_array($status, ['logout', 'timeout']))
                                    <span style="color:#2563eb; font-weight:bold;">
                                        {{ $label }}
                                    </span>

                                @else
                                    <span style="color:#dc2626; font-weight:bold;">
                                        {{ $label }}
                                    </span>
                                @endif

                                @if ($h->keterangan)
                                    <br>
                                    <small class="muted">
                                        {{ $h->keterangan }}
                                    </small>
                                @endif
                            </td>

                            <td>
                                {{ $h->ip_address ?? '-' }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="activity-empty">
                                Belum ada aktivitas login atau logout.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

</div>

@endsection
