@extends('layouts.app', ['title' => 'User Management - NozataSleep'])

@section('content')
    <section class="card">
        <h2 class="title">Manajemen User</h2>

        <form method="GET" action="{{ route('admin.users.index') }}">
            <div class="grid three">
                <label>
                    Cari
                    <input type="text" name="search" value="{{ $search }}" placeholder="nama / username / email">
                </label>
                <label>
                    Status
                    <select name="status">
                        <option value="">Semua</option>
                        <option value="active" @selected($status === 'active')>Aktif</option>
                        <option value="inactive" @selected($status === 'inactive')>Nonaktif</option>
                    </select>
                </label>
                <label>
                    Role
                    <select name="role">
                        <option value="">Semua</option>
                        <option value="user" @selected($role === 'user')>User</option>
                        <option value="admin" @selected($role === 'admin')>Admin</option>
                    </select>
                </label>
            </div>
            <button class="button secondary" type="submit">Filter</button>
        </form>

        <div style="overflow-x: auto; margin-top: 14px;">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->username }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->role }}</td>
                            <td>{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                            <td>
                                <div class="row wrap">
                                    <a class="button ghost" href="{{ route('admin.users.show', $user) }}">Detail</a>
                                    <form method="POST" action="{{ route('admin.users.toggle-active', $user) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button class="button secondary" type="submit">
                                            {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Tidak ada user.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 12px;">
            {{ $users->links() }}
        </div>
    </section>
@endsection
