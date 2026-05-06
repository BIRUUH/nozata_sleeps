@extends('layouts.app', ['title' => 'Soundscape - NozataSleep'])

@section('content')
    <div class="grid two">
        <section class="card">
            <h2 class="title">Global Soundscape</h2>
            <p class="subtitle">Nature, Urban, White Noise, Fantasy, dan Focus dengan preview, timer, fade-in/out.</p>

            <form method="GET" action="{{ route('soundscape.index') }}">
                <label>
                    Kategori
                    <select name="category" onchange="this.form.submit()">
                        <option value="">Semua</option>
                        @foreach($categories as $item)
                            <option value="{{ $item }}" @selected($category === $item)>{{ $item }}</option>
                        @endforeach
                    </select>
                </label>
            </form>

            <div class="grid" style="grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); margin-top: 12px;">
                @foreach($sounds as $sound)
                    <article class="card" style="padding: 14px;">
                        <div class="row spread">
                            <strong>{{ $sound->title }}</strong>
                            <span class="badge">{{ $sound->category }}</span>
                        </div>
                        <p class="subtitle">{{ $sound->description ?: 'Ambient sound lembut untuk tidur.' }}</p>
                        <div class="row wrap">
                            <button
                                type="button"
                                class="button ghost"
                                data-sound-preview="{{ route('soundscape.stream', $sound) }}"
                                data-timer-seconds="35"
                            >
                                Play
                            </button>

                            <form method="POST" action="{{ route('soundscape.favorites.toggle', $sound) }}">
                                @csrf
                                <button type="submit" class="button secondary">
                                    {{ $sound->is_favorited ? 'Unfavorite' : 'Favorite' }}
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>

            <div style="margin-top: 12px;">
                {{ $sounds->links() }}
            </div>
        </section>

        <section class="card">
            <h2 class="title">Personal Preset Builder</h2>
            <p class="subtitle">Gabungkan beberapa global sound dalam satu komposisi personal.</p>

            <form method="POST" action="{{ route('soundscape.presets.store') }}">
                @csrf
                <label>
                    Nama preset
                    <input type="text" name="name" required>
                </label>
                <label>
                    Jadikan default
                    <select name="is_default">
                        <option value="0">Tidak</option>
                        <option value="1">Ya</option>
                    </select>
                </label>

                <div class="grid two">
                    <label>
                        Layer 1 - Sound
                        <select name="layers[0][global_sound_id]" required>
                            @foreach($sounds as $sound)
                                <option value="{{ $sound->id }}">{{ $sound->title }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label>
                        Layer 1 - Volume
                        <input type="number" name="layers[0][volume]" min="0" max="100" value="70" required>
                    </label>
                </div>
                <input type="hidden" name="layers[0][fade_in_seconds]" value="3">
                <input type="hidden" name="layers[0][fade_out_seconds]" value="3">

                <button class="button primary" type="submit">Simpan Preset</button>
            </form>
        </section>
    </div>

    <section class="card" style="margin-top: 16px;">
        <h2 class="title">Preset Saya & Analitik</h2>
        <table>
            <thead>
                <tr>
                    <th>Preset</th>
                    <th>Layer</th>
                    <th>Default</th>
                    <th>Avg Sleep Score</th>
                    <th>Sample</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($presets as $preset)
                    @php
                        $entry = $analytics->get($preset->id);
                    @endphp
                    <tr>
                        <td>{{ $preset->name }}</td>
                        <td>{{ $preset->details->count() }}</td>
                        <td>{{ $preset->is_default ? 'Ya' : 'Tidak' }}</td>
                        <td>{{ $entry?->avg_score ?? '-' }}</td>
                        <td>{{ $entry?->sample_count ?? 0 }}</td>
                        <td>
                            <div class="row wrap">
                                <form method="POST" action="{{ route('soundscape.presets.default', $preset) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="button ghost" type="submit">Set Default</button>
                                </form>
                                <form method="POST" action="{{ route('soundscape.presets.destroy', $preset) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="button danger" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="muted">Belum ada preset personal.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection
