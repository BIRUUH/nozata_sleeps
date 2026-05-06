@extends('layouts.app', ['title' => 'Dashboard - NozataSleep'])

@section('content')
    <div class="grid two">
        <section class="card">
            <h2 class="title">Tonight Companion</h2>
            <p class="subtitle">Skor tidur terbaru Anda, dihitung dari durasi, konsistensi, gangguan, dan mood.</p>

            <div class="score-wrap">
                <div class="score-ring" data-score-ring data-score-target="{{ $latestScore }}" data-score-category="{{ $latestCategory }}">
                    <div class="score-ring-content">
                        <div class="score-ring-value" data-score-value>0</div>
                        <div class="score-ring-label">{{ $latestCategory }}</div>
                    </div>
                </div>
            </div>

            <p class="subtitle text-center">{{ $dailyInsight }}</p>
        </section>

        <section class="card">
            <h2 class="title">Sleep Session</h2>
            @if($activeSession)
                <span class="badge pill-good">Sesi aktif sejak {{ $activeSession->started_at->format('H:i') }}</span>
                @php
                    $defaultLayer = $activeSession->soundPreset?->details?->first();
                @endphp
                @if($defaultLayer && $defaultLayer->sound)
                    <div
                        class="small muted"
                        data-auto-sound
                        data-sound-src="{{ route('soundscape.stream', $defaultLayer->sound) }}"
                        data-volume="{{ max(0, min(1, $defaultLayer->volume / 100)) }}"
                        data-fade-seconds="{{ $defaultLayer->fade_in_seconds }}"
                    >
                        Sound aktif: {{ $defaultLayer->sound->title }} (fade-in {{ $defaultLayer->fade_in_seconds }}s)
                    </div>
                @endif

                <form method="POST" action="{{ route('sleep-sessions.stop') }}" style="margin-top: 12px;" data-stop-sleep-form>
                    @csrf
                    <div class="grid two">
                        <label>
                            Gangguan tidur
                            <input type="number" name="disturbance_count" min="0" max="30" value="0">
                        </label>
                        <label>
                            Rating subjektif (1-10)
                            <input type="number" name="subjective_rating" min="1" max="10">
                        </label>
                    </div>
                    <div class="grid two">
                        <label>
                            Mood setelah bangun
                            <select name="mood_after">
                                <option value="">Pilih mood</option>
                                <option value="calm">Calm</option>
                                <option value="fresh">Fresh</option>
                                <option value="neutral">Neutral</option>
                                <option value="tired">Tired</option>
                            </select>
                        </label>
                        <label>
                            Catatan
                            <input type="text" name="notes" placeholder="Opsional">
                        </label>
                    </div>
                    <button class="button primary" type="submit">Stop Sleep</button>
                </form>
            @else
                <p class="subtitle">Belum ada sesi aktif malam ini.</p>

                <form method="POST" action="{{ route('sleep-sessions.start') }}" data-start-sleep-form>
                    @csrf
                    <div class="grid two">
                        <label>
                            Mood sebelum tidur
                            <select name="mood_before">
                                <option value="">Pilih mood</option>
                                <option value="calm">Calm</option>
                                <option value="focused">Focused</option>
                                <option value="anxious">Anxious</option>
                                <option value="tired">Tired</option>
                            </select>
                        </label>
                        <label>
                            Catatan singkat
                            <input type="text" name="notes" placeholder="Opsional">
                        </label>
                    </div>
                    <button class="button primary" type="submit">Start Sleep</button>
                </form>
            @endif

            <hr style="border: none; border-top: 1px solid var(--border); margin: 16px 0;">
            <a class="button secondary" href="{{ route('sleep-sessions.index') }}">Input Manual / Riwayat</a>
        </section>
    </div>

    <section class="card" style="margin-top: 16px;">
        <div class="row spread">
            <h2 class="title">Tren Sleep Score 7 Hari</h2>
            <span class="badge">Hari ini ditandai titik terang</span>
        </div>
        <div class="trend-chart">
            <div data-trend-chart data-trend='@json($trend)'></div>
            <div class="trend-labels">
                @foreach($trend as $point)
                    <span>{{ $point['label'] }}</span>
                @endforeach
            </div>
        </div>
    </section>
@endsection
