@extends('layouts.auth', ['title' => 'Login - NozataSleep'])

@section('content')
    <form method="POST" action="{{ route('login.submit') }}">
        @csrf
        <label>
            Email atau Username
            <input type="text" name="login" value="{{ old('login') }}" required autofocus>
        </label>
        <label>
            Password
            <input type="password" name="password" required>
        </label>
        <label class="checkline">
            <input type="checkbox" name="remember" value="1">
            <span>Ingat saya</span>
        </label>
        <button class="button primary" type="submit">Masuk</button>
    </form>

    <div class="row spread small auth-links">
        <a href="{{ route('register') }}">Daftar akun baru</a>
        <a href="{{ route('password.request') }}">Lupa password</a>
    </div>

    @if(session('inactive_report'))
        <details class="report-box">
            <summary>Lapor admin</summary>
            <p class="small muted">Gunakan form ini jika akun Anda dinonaktifkan dan ingin diaktifkan kembali.</p>
            <form method="POST" action="{{ route('reports.guest.store') }}">
                @csrf
                <input type="hidden" name="source" value="inactive_login">
                <label>
                    Username
                    <input type="text" name="username" value="{{ old('username', session('inactive_report.username')) }}" required>
                </label>
                <label>
                    Email
                    <input type="email" name="email" value="{{ old('email', session('inactive_report.email')) }}" required>
                </label>
                <label>
                    Pesan
                    <textarea name="message" required>{{ old('message', 'Halo admin, akun saya dinonaktifkan. Mohon bantu aktivasi kembali akun saya.') }}</textarea>
                </label>
                <button class="button secondary" type="submit">Kirim Laporan</button>
            </form>
        </details>
    @endif
@endsection
