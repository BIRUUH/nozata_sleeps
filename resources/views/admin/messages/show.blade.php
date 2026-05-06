@extends('layouts.app', ['title' => 'Detail Pesan - NozataSleep'])

@php
    $statusClass = match ($report->status) {
        'selesai' => 'badge pill-good',
        'proses' => 'badge pill-fair',
        default => 'badge pill-danger',
    };
@endphp

@section('content')
    <section class="card">
        <div class="section-head">
            <a href="{{ route('admin.messages.index') }}" class="button ghost">&larr; Kembali</a>
            <form method="POST" action="{{ route('admin.messages.destroy', $report) }}" onsubmit="return confirm('Hapus laporan ini?')">
                @csrf
                @method('DELETE')
                <button class="button danger" type="submit">Hapus Laporan</button>
            </form>
        </div>

        <h2 class="title">Detail Pesan User</h2>
        <p class="subtitle">Laporan dikirim pada {{ $report->created_at->format('d M Y H:i') }}</p>

        <div class="grid two" style="margin-top: 12px;">
            <div class="card" style="padding: 14px;">
                <p class="subtitle">Pelapor</p>
                <strong>{{ $report->username }}</strong>
                <p class="subtitle">{{ $report->email }}</p>
            </div>

            <div class="card" style="padding: 14px;">
                <p class="subtitle">Info Laporan</p>
                <p><span class="badge">{{ $report->source }}</span> <span class="{{ $statusClass }}">{{ ucfirst($report->status) }}</span></p>
                <p class="subtitle">Terakhir update: {{ $report->updated_at->format('d M Y H:i') }}</p>
            </div>
        </div>

        @if($report->user)
            <div class="card" style="padding: 14px; margin-top: 12px;">
                <p class="subtitle">Akun Terhubung</p>
                <p><strong>{{ $report->user->username }}</strong> ({{ $report->user->email }})</p>
                <p class="subtitle">
                    Role: {{ $report->user->role }} |
                    Status akun: {{ $report->user->is_active ? 'Aktif' : 'Nonaktif' }}
                </p>
            </div>
        @endif

        <div class="card" style="padding: 14px; margin-top: 12px;">
            <p class="subtitle">Isi Pesan</p>
            <p style="margin: 8px 0 0; white-space: pre-wrap;">{{ $report->message }}</p>
        </div>

        <form method="POST" action="{{ route('admin.messages.status', $report) }}" style="margin-top: 12px;">
            @csrf
            @method('PATCH')
            <div class="row wrap">
                <label style="min-width: 220px; margin: 0;">
                    Ubah Status
                    <select name="status">
                        <option value="pending" @selected($report->status === 'pending')>Pending</option>
                        <option value="proses" @selected($report->status === 'proses')>Proses</option>
                        <option value="selesai" @selected($report->status === 'selesai')>Selesai</option>
                    </select>
                </label>
                <div style="margin-left: auto; padding-top: 26px;">
                    <button class="button primary" type="submit">Simpan Status</button>
                </div>
            </div>
        </form>
    </section>
@endsection

