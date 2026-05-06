<!DOCTYPE html>
<html lang="id" data-theme="{{ auth()->check() ? auth()->user()->theme_preference : 'dark' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'NozataSleep' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body data-start-sleep-fx="{{ session('start_sleep_fx') ? '1' : '0' }}">
    <div class="sleep-overlay" data-sleep-overlay></div>
    <div class="page-shell">
        <header class="topbar">
            <div>
                <p class="brand">NozataSleep</p>
                <p class="subtitle">Personal sleep companion</p>
            </div>
            <nav class="menu">
                @if(auth()->check() && auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
                    <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Users</a>
                    <a href="{{ route('admin.messages.index') }}" class="{{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">Pesan</a>
                    <a href="{{ route('admin.sounds.index') }}" class="{{ request()->routeIs('admin.sounds.*') ? 'active' : '' }}">Global Sounds</a>
                    <a href="{{ route('admin.system.index') }}" class="{{ request()->routeIs('admin.system.*') ? 'active' : '' }}">System</a>
                @elseif(auth()->check())
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                    <a href="{{ route('sleep-sessions.index') }}" class="{{ request()->routeIs('sleep-sessions.*') ? 'active' : '' }}">Sleep</a>
                    <a href="{{ route('soundscape.index') }}" class="{{ request()->routeIs('soundscape.*') ? 'active' : '' }}">Soundscape</a>
                    <a href="{{ route('alarms.index') }}" class="{{ request()->routeIs('alarms.*') ? 'active' : '' }}">Alarm</a>
                    <a href="{{ route('coach.index') }}" class="{{ request()->routeIs('coach.*') ? 'active' : '' }}">Coach</a>
                    <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">Lapor</a>
                    <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">Profil</a>
                @endif

                @auth
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit">Logout</button>
                    </form>
                @endauth
            </nav>
        </header>

        @if(session('status'))
            <div class="flash">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="errors">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <main data-page-content>
            @yield('content')
        </main>
    </div>

    @auth
        @if(!auth()->user()->isAdmin())
            <div
                data-alarm-config
                data-timezone="{{ config('app.timezone') }}"
                data-alarms='@json($clientAlarms ?? [])'
            ></div>
            @if(!empty($persistentSleepSound))
                <div
                    data-sleep-sound-config
                    data-sound='@json($persistentSleepSound)'
                ></div>
            @endif
        @endif
    @endauth
</body>
</html>
