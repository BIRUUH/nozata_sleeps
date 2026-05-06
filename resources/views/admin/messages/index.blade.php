@extends('layouts.app', ['title' => 'Pesan User - NozataSleep'])

@section('content')
    <section class="card">
        <h2 class="title">Pesan / Laporan User</h2>

        <form method="GET" action="{{ route('admin.messages.index') }}">
            <div class="grid two">
                <label>
                    Cari (username/email/pesan)
                    <input type="text" name="search" value="{{ $search }}" placeholder="cari laporan">
                </label>
                <label>
                    Filter status
                    <select name="status">
                        <option value="">Semua</option>
                        <option value="pending" @selected($status === 'pending')>Pending</option>
                        <option value="proses" @selected($status === 'proses')>Proses</option>
                        <option value="selesai" @selected($status === 'selesai')>Selesai</option>
                    </select>
                </label>
            </div>
            <button class="button secondary" type="submit">Terapkan Filter</button>
        </form>

        <div style="overflow-x: auto; margin-top: 14px;">
            <table>
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>User</th>
                        <th>Email</th>
                        <th>Sumber</th>
                        <th>Pesan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports as $report)
                        <tr>
                            <td>{{ $report->created_at->format('d M Y H:i') }}</td>
                            <td>
                                {{ $report->username }}
                                @if($report->user && !$report->user->is_active)
                                    <span class="badge pill-danger">Nonaktif</span>
                                @endif
                            </td>
                            <td>{{ $report->email }}</td>
                            <td>{{ $report->source }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($report->message, 120) }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.messages.status', $report) }}">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" onchange="this.form.submit()">
                                        <option value="pending" @selected($report->status === 'pending')>Pending</option>
                                        <option value="proses" @selected($report->status === 'proses')>Proses</option>
                                        <option value="selesai" @selected($report->status === 'selesai')>Selesai</option>
                                    </select>
                                </form>
                            </td>
                            <td>
                                <div class="row wrap">
                                    <a href="{{ route('admin.messages.show', $report) }}" class="button secondary">Detail</a>
                                    <form method="POST" action="{{ route('admin.messages.destroy', $report) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="button danger" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="muted">Belum ada laporan user.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 12px;">
            {{ $reports->links() }}
        </div>
    </section>
@endsection
