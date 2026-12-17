@extends('layouts.app')
@section('title', 'Riwayat Login')

@section('content')
<div class="toolbar">
    <h1 class="page-title" style="margin:0;">Riwayat Login</h1>
    <form method="GET" action="{{ route('superadmin.login-history') }}">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari email..." maxlength="100">
        <select name="status" onchange="this.form.submit()">
            <option value="">Semua status</option>
            @foreach (\App\Models\LoginHistory::STATUS_LABELS as $key => $label)
                <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <button class="btn sm sec" type="submit">Filter</button>
    </form>
</div>

<div class="table-scroll">
<table>
    <thead>
        <tr><th>Waktu</th><th>Email</th><th>Role</th><th>Status</th><th>Keterangan</th><th>IP</th><th>Perangkat / Browser</th></tr>
    </thead>
    <tbody>
    @forelse ($histories as $h)
        @php
            $color = match (true) {
                in_array($h->status, ['success', 'otp_success']) => 'green',
                in_array($h->status, ['failed', 'otp_failed', 'captcha_failed']) => 'red',
                in_array($h->status, ['otp_sent', 'timeout']) => 'yellow',
                default => '',
            };
        @endphp
        <tr>
            <td style="white-space:nowrap;">{{ $h->created_at->format('d M Y H:i:s') }}</td>
            <td>{{ $h->email ?? '-' }}</td>
            <td>{{ $h->role ? (\App\Models\User::ROLES[$h->role] ?? $h->role) : '-' }}</td>
            <td><span class="badge {{ $color }}">{{ \App\Models\LoginHistory::STATUS_LABELS[$h->status] ?? $h->status }}</span></td>
            <td>{{ $h->keterangan }}</td>
            <td>{{ $h->ip_address }}</td>
            <td class="muted" style="max-width:260px;">{{ \Illuminate\Support\Str::limit($h->user_agent, 70) }}</td>
        </tr>
    @empty
        <tr><td colspan="7" class="muted">Belum ada riwayat.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $histories->links() }}
@endsection
