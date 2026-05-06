@extends('layouts.app', ['title' => 'Detail User - NozataSleep'])

@section('content')
    <section class="card">
        <div class="section-head">
            <a href="{{ route('admin.users.index') }}" class="button ghost">← Kembali</a>
            <form method="POST" action="{{ route('admin.users.toggle-active', $managedUser) }}">
                @csrf
                @method('PATCH')
                <button class="button {{ $managedUser->is_active ? 'danger' : 'secondary' }}" type="submit">
                    {{ $managedUser->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}
                </button>
            </form>
        </div>

        <h2 class="title">Detail User: {{ $managedUser->name }}</h2>
        <div class="grid three">
            <div class="card" style="padding: 14px;">
                <p class="subtitle">Total Session</p>
                <strong>{{ $sessionCount }}</strong>
            </div>
            <div class="card" style="padding: 14px;">
                <p class="subtitle">Avg Durasi</p>
                <strong>{{ $avgDuration }} menit</strong>
            </div>
            <div class="card" style="padding: 14px;">
                <p class="subtitle">Avg Sleep Score</p>
                <strong>{{ $avgScore }}</strong>
            </div>
        </div>

        <div class="grid two" style="margin-top: 14px;">
            <form method="POST" action="{{ route('admin.users.role', $managedUser) }}">
                @csrf
                @method('PATCH')
                <label>
                    Role
                    <select name="role">
                        <option value="user" @selected($managedUser->role === 'user')>User</option>
                        <option value="admin" @selected($managedUser->role === 'admin')>Admin</option>
                    </select>
                </label>
                <button class="button secondary" type="submit">Ubah Role</button>
            </form>

            <form method="POST" action="{{ route('admin.users.reset-password', $managedUser) }}">
                @csrf
                @method('PATCH')
                <p class="subtitle">Reset password user dan tampilkan password sementara.</p>
                <button class="button danger" type="submit">Reset Password</button>
            </form>
        </div>
    </section>
@endsection
