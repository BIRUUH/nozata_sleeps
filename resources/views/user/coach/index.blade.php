@extends('layouts.app', ['title' => 'Sleep Coach - NozataSleep'])

@section('content')
    <div class="grid three">
        <section class="card">
            <h2 class="title">Rata-rata Durasi Mingguan</h2>
            <p class="subtitle">{{ $weeklyDuration }} menit per malam</p>
        </section>
        <section class="card">
            <h2 class="title">Rata-rata Sleep Score</h2>
            <p class="subtitle">{{ $weeklyScore }}/100</p>
        </section>
        <section class="card">
            <h2 class="title">Streak Konsistensi</h2>
            <p class="subtitle">{{ $streak }} hari</p>
        </section>
    </div>

    <section class="card" style="margin-top: 16px;">
        <h2 class="title">Weekly Evaluation</h2>
        <p class="subtitle">
            @if($weeklyScore >= 85)
                Pola tidur sangat stabil. Pertahankan jam tidur agar ritme sirkadian tetap kuat.
            @elseif($weeklyScore >= 70)
                Kualitas tidur baik. Coba kurangi gangguan malam untuk naik ke level excellent.
            @elseif($weeklyScore >= 55)
                Kualitas sedang. Fokus pada konsistensi jam tidur selama 7 hari ke depan.
            @else
                Kualitas tidur masih rendah. Prioritaskan rutinitas tidur dan batasi stimulasi sebelum tidur.
            @endif
        </p>
    </section>

    <section class="card" style="margin-top: 16px;">
        <h2 class="title">Badge Konsistensi</h2>
        <div class="row wrap">
            @forelse($badges as $badge)
                <span class="badge">{{ $badge->label }} ({{ $badge->earned_at->format('d M Y') }})</span>
            @empty
                <p class="subtitle">Belum ada badge. Capai 3 hari konsisten untuk badge pertama.</p>
            @endforelse
        </div>
    </section>
@endsection
