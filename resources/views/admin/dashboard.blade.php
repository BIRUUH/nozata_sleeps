@extends('layouts.app', ['title' => 'Admin Dashboard - NozataSleep'])

@section('content')
    <div class="grid three">
        <section class="card">
            <h2 class="title">Total Users</h2>
            <p class="subtitle">{{ $totalUsers }}</p>
        </section>
        <section class="card">
            <h2 class="title">Daily Active Users</h2>
            <p class="subtitle">{{ $dailyActiveUsers }}</p>
        </section>
        <section class="card">
            <h2 class="title">Avg Global Sleep Score</h2>
            <p class="subtitle">{{ $avgGlobalScore }}/100</p>
        </section>
    </div>

    <div class="grid two" style="margin-top: 16px;">
        <section class="card">
            <h2 class="title">Rata-rata Durasi Global</h2>
            <p class="subtitle">{{ $avgGlobalDuration }} menit / malam</p>

            <h3 class="title" style="margin-top: 14px;">Tren Pertumbuhan User (7 hari)</h3>
            <table>
                <thead>
                    <tr>
                        <th>Hari</th>
                        <th>Registrasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($growthTrend as $row)
                        <tr>
                            <td>{{ \Illuminate\Support\Carbon::parse($row->day)->format('d M Y') }}</td>
                            <td>{{ $row->total }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>

        <section class="card">
            <h2 class="title">Sound Paling Populer</h2>
            <table>
                <thead>
                    <tr>
                        <th>Sound</th>
                        <th>Kategori</th>
                        <th>Play</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($popularSounds as $sound)
                        <tr>
                            <td>{{ $sound->title }}</td>
                            <td>{{ $sound->category }}</td>
                            <td>{{ $sound->play_count }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3">Belum ada data sound.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </div>
@endsection
