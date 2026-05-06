@extends('layouts.app', ['title' => 'System & Audit - NozataSleep'])

@section('content')
    <div class="grid two">
        <section class="card">
            <h2 class="title">Backup & Restore Database</h2>
            <p class="subtitle">Backup SQLite disimpan pada `storage/app/backups`.</p>

            <form method="POST" action="{{ route('admin.system.backup') }}">
                @csrf
                <button class="button primary" type="submit">Create Backup</button>
            </form>

            <form method="POST" action="{{ route('admin.system.restore') }}">
                @csrf
                <label>
                    Pilih file backup
                    <select name="filename" required>
                        <option value="">-- pilih file --</option>
                        @foreach($backups as $backup)
                            <option value="{{ $backup }}">{{ $backup }}</option>
                        @endforeach
                    </select>
                </label>
                <button class="button danger" type="submit">Restore Backup</button>
            </form>
        </section>

        <section class="card">
            <h2 class="title">Daftar Backup</h2>
            <div class="stack">
                @forelse($backups as $backup)
                    <span class="badge">{{ $backup }}</span>
                @empty
                    <p class="subtitle">Belum ada backup.</p>
                @endforelse
            </div>
        </section>
    </div>

    <section class="card" style="margin-top: 16px;">
        <h2 class="title">Audit Log Admin</h2>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Admin</th>
                        <th>Aksi</th>
                        <th>Target</th>
                        <th>Payload</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td>{{ $log->created_at->format('d M Y H:i') }}</td>
                            <td>{{ $log->admin?->username ?? 'n/a' }}</td>
                            <td>{{ $log->action }}</td>
                            <td>{{ class_basename($log->target_type) }}#{{ $log->target_id }}</td>
                            <td><code>{{ json_encode($log->payload) }}</code></td>
                        </tr>
                    @empty
                        <tr><td colspan="5">Belum ada aktivitas admin.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="margin-top: 12px;">{{ $logs->links() }}</div>
    </section>
@endsection
