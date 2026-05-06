@extends('layouts.auth', ['title' => 'Register - NozataSleep'])

@section('content')
    <form method="POST" action="{{ route('register.submit') }}">
        @csrf
        <label>
            Nama
            <input type="text" name="name" value="{{ old('name') }}" required>
        </label>
        <label>
            Username
            <input type="text" name="username" value="{{ old('username') }}" required>
        </label>
        <label>
            Email
            <input type="email" name="email" value="{{ old('email') }}" required>
        </label>
        <label>
            Password
            <input type="password" name="password" required>
        </label>
        <label>
            Konfirmasi Password
            <input type="password" name="password_confirmation" required>
        </label>
        <button class="button primary" type="submit">Buat Akun</button>
    </form>

    <div class="small auth-links">
        Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
    </div>
@endsection
