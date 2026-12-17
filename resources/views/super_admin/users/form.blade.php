@extends('layouts.app')
@section('title', $user->exists ? 'Edit Pengguna' : 'Tambah Pengguna')

@section('content')
<h1>{{ $user->exists ? 'Edit Pengguna' : 'Tambah Pengguna' }}</h1>

<div class="card-box" style="max-width:560px;">
    <form method="POST" action="{{ $user->exists ? route('superadmin.users.update', $user) : route('superadmin.users.store') }}" autocomplete="off">
        @csrf
        @if ($user->exists) @method('PUT') @endif

        <div class="form-group">
            <label for="name">Nama</label>
            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="100">
            @error('name') <div class="err">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
            @error('email') <div class="err">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="role">Role</label>
            <select id="role" name="role" required>
                @foreach (\App\Models\User::ROLES as $key => $label)
                    <option value="{{ $key }}" @selected(old('role', $user->role) === $key)>{{ $label }}</option>
                @endforeach
            </select>
            @error('role') <div class="err">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="password">Password {{ $user->exists ? '(kosongkan jika tidak diganti)' : '' }}</label>
            <input type="password" id="password" name="password" {{ $user->exists ? '' : 'required' }} autocomplete="new-password">
            <div class="muted">Minimal 8 karakter, mengandung huruf dan angka.</div>
            @error('password') <div class="err">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Ulangi password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password">
        </div>

        <button class="btn" type="submit">Simpan</button>
        <a class="btn light" href="{{ route('superadmin.users.index') }}">Batal</a>
    </form>
</div>
@endsection
