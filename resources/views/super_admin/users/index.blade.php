@extends('layouts.app')
@section('title', 'Kelola Pengguna')

@section('content')
<div class="toolbar">
    <h1 class="page-title" style="margin:0;">Kelola Pengguna</h1>
    <div style="display:flex; gap:8px; flex-wrap:wrap;">
        <form method="GET" action="{{ route('superadmin.users.index') }}">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama / email..." maxlength="100">
            <button class="btn sm sec" type="submit">Cari</button>
        </form>
        <a class="btn" href="{{ route('superadmin.users.create') }}">+ Tambah Pengguna</a>
    </div>
</div>

<div class="table-scroll">
<table>
    <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Terdaftar</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse ($users as $u)
        <tr>
            <td>{{ $u->name }}</td>
            <td>{{ $u->email }}</td>
            <td><span class="badge {{ $u->role === 'super_admin' ? 'red' : ($u->role === 'admin' ? 'yellow' : 'green') }}">{{ $u->roleLabel() }}</span></td>
            <td>{{ $u->created_at->format('d M Y') }}</td>
            <td>
                <div class="row-actions">
                    <a class="btn sm light" href="{{ route('superadmin.users.edit', $u) }}">Edit</a>
                    @if ($u->id !== auth()->id())
                        <form method="POST" action="{{ route('superadmin.users.destroy', $u) }}" class="inline"
                              onsubmit="return confirm('Hapus pengguna {{ e($u->email) }}?')">
                            @csrf @method('DELETE')
                            <button class="btn sm danger" type="submit">Hapus</button>
                        </form>
                    @else
                        <span class="muted">(akun Anda)</span>
                    @endif
                </div>
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="muted">Tidak ada pengguna.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $users->links() }}
@endsection
