@extends('layouts.auth', ['title' => 'Atur Ulang Password - NozataSleep'])

@section('content')
    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <label>
            Email akun
            <input type="email" name="email" value="{{ old('email', $email) }}" required>
        </label>
        <label>
            Password baru
            <input type="password" name="password" required>
        </label>
        <label>
            Konfirmasi password baru
            <input type="password" name="password_confirmation" required>
        </label>

        <button class="button primary" type="submit">Simpan Password Baru</button>
    </form>
@endsection
