@extends('layouts.app', ['title' => 'Lapor Kendala - NozataSleep'])

@section('content')
    <div class="grid two">
        <section class="card">
            <h2 class="title">Lapor Kendala / Bug</h2>
            <p class="subtitle">Form semi-otomatis: username dan email terisi dari akun Anda, tapi tetap bisa diedit.</p>

            <form method="POST" action="{{ route('reports.store') }}">
                @csrf
                <input type="hidden" name="source" value="in_app">
                <label>
                    Username
                    <input type="text" name="username" value="{{ old('username', $reportUser->username) }}" required>
                </label>
                <label>
                    Email
                    <input type="email" name="email" value="{{ old('email', $reportUser->email) }}" required>
                </label>
                <label>
                    Pesan
                    <textarea name="message" required>{{ old('message') }}</textarea>
                </label>
                <button class="button primary" type="submit">Kirim ke Admin</button>
            </form>
        </section>

        <section class="card">
            <h2 class="title">Riwayat Laporan Anda</h2>
            <p class="subtitle">Status internal dikelola admin. Anda cukup melihat laporan yang pernah dikirim.</p>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Pesan</th>
                            <th>Sumber</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reports as $report)
                            <tr>
                                <td>{{ $report->created_at->format('d M Y H:i') }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($report->message, 100) }}</td>
                                <td>{{ $report->source }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="muted">Belum ada laporan dikirim.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div style="margin-top: 12px;">
                {{ $reports->links() }}
            </div>
        </section>
    </div>
@endsection
