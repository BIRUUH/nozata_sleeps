@extends('layouts.app', ['title' => 'Alarm - NozataSleep'])

@section('content')
    <div class="grid two">
        <section class="card">
            <h2 class="title">Tambah Alarm</h2>
            <p class="subtitle">Dukungan multi alarm, smart wake window, custom sound, dan batas snooze.</p>

            <form method="POST" action="{{ route('alarms.store') }}">
                @csrf
                <div class="grid two">
                    <label>
                        Label
                        <input type="text" name="label" required>
                    </label>
                    <label>
                        Jam bangun
                        <input type="time" name="wake_time" step="60" required>
                    </label>
                </div>
                <div class="grid two">
                    <label>
                        Smart window mulai
                        <input type="time" name="smart_window_start" step="60">
                    </label>
                    <label>
                        Smart window selesai
                        <input type="time" name="smart_window_end" step="60">
                    </label>
                </div>
                <div class="grid two">
                    <label>
                        Maksimal snooze
                        <input type="number" name="max_snooze" min="0" max="10" value="3" required>
                    </label>
                    <label>
                        Sound alarm (Global Soundscape)
                        <select name="alarm_sound">
                            <option value="">Default featured sound</option>
                            @foreach($availableSounds as $sound)
                                <option value="{{ $sound['stream_url'] }}">
                                    {{ $sound['title'] }} ({{ $sound['category'] }})
                                </option>
                            @endforeach
                        </select>
                    </label>
                </div>
                <div class="stack">
                    <span class="small muted">Hari aktif</span>
                    <div class="row wrap small">
                        <label><input type="checkbox" name="days[]" value="0"> Min</label>
                        <label><input type="checkbox" name="days[]" value="1"> Sen</label>
                        <label><input type="checkbox" name="days[]" value="2"> Sel</label>
                        <label><input type="checkbox" name="days[]" value="3"> Rab</label>
                        <label><input type="checkbox" name="days[]" value="4"> Kam</label>
                        <label><input type="checkbox" name="days[]" value="5"> Jum</label>
                        <label><input type="checkbox" name="days[]" value="6"> Sab</label>
                    </div>
                </div>
                <input type="hidden" name="is_active" value="1">
                <button class="button primary" type="submit">Simpan Alarm</button>
            </form>
        </section>

        <section class="card">
            <h2 class="title">Daftar Alarm</h2>
            <div class="stack">
                @forelse($alarms as $alarm)
                    <div class="card" style="padding: 14px;">
                        <div class="row spread">
                            <strong>{{ $alarm->label }}</strong>
                            <span class="badge {{ $alarm->is_active ? 'pill-good' : 'pill-danger' }}">
                                {{ $alarm->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        <form method="POST" action="{{ route('alarms.update', $alarm) }}">
                            @csrf
                            @method('PUT')
                            <div class="grid two">
                                <label>
                                    Jam bangun
                                    <input type="time" name="wake_time" step="60" value="{{ old('wake_time', substr((string) $alarm->wake_time, 0, 5)) }}">
                                </label>
                                <label>
                                    Max snooze
                                    <input type="number" name="max_snooze" min="0" max="10" value="{{ $alarm->max_snooze }}">
                                </label>
                            </div>
                            <div class="grid two">
                                <label>
                                    Smart window mulai
                                    <input type="time" name="smart_window_start" step="60" value="{{ old('smart_window_start', substr((string) $alarm->smart_window_start, 0, 5)) }}">
                                </label>
                                <label>
                                    Smart window selesai
                                    <input type="time" name="smart_window_end" step="60" value="{{ old('smart_window_end', substr((string) $alarm->smart_window_end, 0, 5)) }}">
                                </label>
                            </div>
                            <label>
                                Sound alarm (Global Soundscape)
                                <select name="alarm_sound">
                                    <option value="">Default featured sound</option>
                                    @if($alarm->alarm_sound && !$availableSounds->contains(fn ($sound) => $sound['stream_url'] === $alarm->alarm_sound))
                                        <option value="{{ $alarm->alarm_sound }}" selected>
                                            Custom sound (tersimpan)
                                        </option>
                                    @endif
                                    @foreach($availableSounds as $sound)
                                        <option value="{{ $sound['stream_url'] }}" @selected(old('alarm_sound', $alarm->alarm_sound) === $sound['stream_url'])>
                                            {{ $sound['title'] }} ({{ $sound['category'] }})
                                        </option>
                                    @endforeach
                                </select>
                            </label>
                            <input type="hidden" name="label" value="{{ $alarm->label }}">
                            <input type="hidden" name="is_active" value="{{ $alarm->is_active ? 1 : 0 }}">
                            <button class="button secondary" type="submit">Update</button>
                        </form>
                        <form method="POST" action="{{ route('alarms.destroy', $alarm) }}" style="margin-top: 8px;">
                            @csrf
                            @method('DELETE')
                            <button class="button danger" type="submit">Hapus</button>
                        </form>
                    </div>
                @empty
                    <p class="subtitle">Belum ada alarm.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
