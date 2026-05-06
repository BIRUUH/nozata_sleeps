@extends('layouts.app', ['title' => 'Sleep Sessions - NozataSleep'])

@section('content')
    <div class="grid two">
        <section class="card">
            <h2 class="title">Sesi Tidur Aktif</h2>
            @if($activeSession)
                <p class="subtitle">Dimulai: {{ $activeSession->started_at->format('d M Y H:i') }}</p>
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
                <form method="POST" action="{{ route('sleep-sessions.stop') }}" data-stop-sleep-form>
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
                                <option value="fresh">Fresh</option>
                                <option value="calm">Calm</option>
                                <option value="neutral">Neutral</option>
                                <option value="tired">Tired</option>
                            </select>
                        </label>
                        <label>
                            Catatan
                            <input type="text" name="notes">
                        </label>
                    </div>
                    <button class="button primary" type="submit">Stop Session</button>
                </form>
            @else
                <p class="subtitle">Tidak ada sesi aktif saat ini.</p>
                <form method="POST" action="{{ route('sleep-sessions.start') }}" data-start-sleep-form>
                    @csrf
                    <label>
                        Preset sound (opsional)
                        <select name="sound_preset_id">
                            <option value="">Default profile</option>
                            @foreach($presets as $preset)
                                <option value="{{ $preset->id }}">{{ $preset->name }}</option>
                            @endforeach
                        </select>
                    </label>
                    <button class="button primary" type="submit">Start Sleep</button>
                </form>
            @endif
        </section>

        <section class="card">
            <h2 class="title">Input Manual</h2>
            <form method="POST" action="{{ route('sleep-sessions.manual.store') }}">
                @csrf
                <div class="grid two">
                    <label>
                        Waktu tidur
                        <input type="datetime-local" name="started_at" required>
                    </label>
                    <label>
                        Waktu bangun
                        <input type="datetime-local" name="ended_at" required>
                    </label>
                </div>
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
                        Mood sebelum tidur
                        <input type="text" name="mood_before">
                    </label>
                    <label>
                        Mood setelah bangun
                        <input type="text" name="mood_after">
                    </label>
                </div>
                <label>
                    Preset sound (opsional)
                    <select name="sound_preset_id">
                        <option value="">Tidak ada</option>
                        @foreach($presets as $preset)
                            <option value="{{ $preset->id }}">{{ $preset->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label>
                    Catatan
                    <textarea name="notes"></textarea>
                </label>
                <button class="button secondary" type="submit">Simpan Manual</button>
            </form>
        </section>
    </div>

    <section class="card" style="margin-top: 16px;">
        <h2 class="title">Riwayat Tidur</h2>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Durasi</th>
                        <th>Target</th>
                        <th>Debt</th>
                        <th>Score</th>
                        <th>Kategori</th>
                        <th>Mood</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sessions as $session)
                        <tr>
                            <td>{{ $session->ended_at?->format('d M Y') }}</td>
                            <td>{{ $session->duration_minutes }} menit</td>
                            <td>{{ $session->target_minutes }} menit</td>
                            <td>{{ $session->sleep_debt_minutes }} menit</td>
                            <td>{{ $session->score?->score ?? '-' }}</td>
                            <td>
                                <span class="badge">{{ $session->score?->category ?? '-' }}</span>
                            </td>
                            <td>{{ $session->mood_after ?? $session->mood_before ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="muted">Belum ada data sesi tidur.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 12px;">
            {{ $sessions->links() }}
        </div>
    </section>
@endsection
