@extends('layouts.app', ['title' => 'Profil - NozataSleep'])

@section('content')
    <section class="card">
        <h2 class="title">Pengaturan Profil & Preferensi</h2>
        <p class="subtitle">Atur target tidur, notifikasi, dan tampilan agar pengalaman tetap tenang.</p>

        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PATCH')

            <div class="grid two">
                <label>
                    Nama
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
                </label>
                <label>
                    Username
                    <input type="text" name="username" value="{{ old('username', $user->username) }}" required>
                </label>
            </div>

            <div class="grid two">
                <label>
                    Email
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
                </label>
                <label>
                    Target tidur harian (menit)
                    <input type="number" min="1" max="720" name="daily_sleep_target_minutes" value="{{ old('daily_sleep_target_minutes', $user->daily_sleep_target_minutes) }}" required>
                </label>
            </div>

            <div class="grid two">
                <label>
                    Preferensi tampilan
                    <select name="theme_preference" required>
                        <option value="dark" @selected(old('theme_preference', $user->theme_preference) === 'dark')>Dark</option>
                        <option value="light" @selected(old('theme_preference', $user->theme_preference) === 'light')>Light</option>
                    </select>
                </label>
                <label>
                    Preset sound default
                    <select name="default_sound_preset_id">
                        <option value="">Tidak ada</option>
                        @foreach($presets as $preset)
                            <option value="{{ $preset->id }}" @selected((int) old('default_sound_preset_id', $user->default_sound_preset_id) === $preset->id)>
                                {{ $preset->name }}
                            </option>
                        @endforeach
                    </select>
                </label>
            </div>

            <div class="grid two">
                <label>
                    Notifikasi
                    <select name="notification_enabled" required>
                        <option value="1" @selected((int) old('notification_enabled', $user->notification_enabled) === 1)>Aktif</option>
                        <option value="0" @selected((int) old('notification_enabled', $user->notification_enabled) === 0)>Nonaktif</option>
                    </select>
                </label>
                <label>
                    Auto start sound default saat Start Sleep
                    <select name="auto_start_default_sound" required>
                        <option value="1" @selected((int) old('auto_start_default_sound', $user->auto_start_default_sound) === 1)>Aktif</option>
                        <option value="0" @selected((int) old('auto_start_default_sound', $user->auto_start_default_sound) === 0)>Nonaktif</option>
                    </select>
                </label>
            </div>

            <button class="button primary" type="submit">Simpan Perubahan</button>
        </form>
    </section>
@endsection
