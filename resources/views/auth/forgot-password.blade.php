@extends('layouts.auth', ['title' => 'Reset Password - NozataSleep'])

@section('content')
    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <label>
            Email akun
            <input type="email" name="email" value="{{ old('email') }}" required>
        </label>
        <button class="button primary" type="submit">Kirim Link Reset</button>
    </form>

    <div class="small auth-links">
        <a href="{{ route('login') }}">Kembali ke login</a>
    </div>
@endsection
