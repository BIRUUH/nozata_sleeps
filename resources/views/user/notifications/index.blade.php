@extends('layouts.app', ['title' => 'Notifications - NozataSleep'])

@section('content')
    <section class="card">
        <h2 class="title">Notifikasi & Reminder</h2>
        <p class="subtitle">Pengingat tidur harian dan insight mingguan Anda.</p>

        <div class="stack" style="margin-top: 10px;">
            @forelse($notifications as $notification)
                <article class="card" style="padding: 14px;">
                    <div class="row spread">
                        <strong>{{ $notification->title }}</strong>
                        <span class="badge {{ $notification->read_at ? '' : 'pill-fair' }}">
                            {{ $notification->read_at ? 'Read' : 'Unread' }}
                        </span>
                    </div>
                    <p class="subtitle">{{ $notification->message }}</p>
                    <p class="small muted">
                        {{ $notification->scheduled_at?->format('d M Y H:i') ?? $notification->created_at->format('d M Y H:i') }}
                    </p>
                    @if(!$notification->read_at)
                        <form method="POST" action="{{ route('notifications.read', $notification) }}">
                            @csrf
                            @method('PATCH')
                            <button class="button ghost" type="submit">Tandai Dibaca</button>
                        </form>
                    @endif
                </article>
            @empty
                <p class="subtitle">Belum ada notifikasi.</p>
            @endforelse
        </div>

        <div style="margin-top: 12px;">
            {{ $notifications->links() }}
        </div>
    </section>
@endsection
