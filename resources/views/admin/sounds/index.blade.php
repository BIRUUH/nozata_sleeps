@extends('layouts.app', ['title' => 'Global Sounds - NozataSleep'])

@section('content')
    <section class="card">
        <div class="row spread">
            <h2 class="title">Global Soundscape Management</h2>
            <a class="button primary" href="{{ route('admin.sounds.create') }}">Upload Sound</a>
        </div>

        <form method="GET" action="{{ route('admin.sounds.index') }}">
            <label>
                Cari sound
                <input type="text" name="search" value="{{ $search }}" placeholder="judul sound">
            </label>
            <button class="button secondary" type="submit">Cari</button>
        </form>

        <div style="overflow-x: auto; margin-top: 14px;">
            <table>
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Aktif</th>
                        <th>Featured</th>
                        <th>Diputar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sounds as $sound)
                        <tr>
                            <td>{{ $sound->title }}</td>
                            <td>{{ $sound->category }}</td>
                            <td>{{ $sound->is_active ? 'Ya' : 'Tidak' }}</td>
                            <td>{{ $sound->is_featured ? 'Ya' : 'Tidak' }}</td>
                            <td>{{ $sound->play_count }}</td>
                            <td>
                                <div class="row wrap">
                                    <button
                                        type="button"
                                        class="button secondary"
                                        data-sound-preview="{{ route('admin.sounds.stream', $sound) }}"
                                        data-timer-seconds="30"
                                    >
                                        Play
                                    </button>
                                    <a class="button ghost" href="{{ route('admin.sounds.edit', $sound) }}">Edit</a>
                                    <form method="POST" action="{{ route('admin.sounds.destroy', $sound) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="button danger" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Belum ada sound global.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 12px;">
            {{ $sounds->links() }}
        </div>
    </section>
@endsection
