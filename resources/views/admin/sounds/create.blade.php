@extends('layouts.app', ['title' => 'Upload Sound - NozataSleep'])

@section('content')
    <section class="card">
        <div class="section-head">
            <a href="{{ route('admin.sounds.index') }}" class="button ghost">&larr; Kembali</a>
        </div>
        <h2 class="title">Upload Global Sound</h2>
        <p class="subtitle">Batas upload audio utama 15MB dan preview 4MB untuk efisiensi storage.</p>

        <form method="POST" action="{{ route('admin.sounds.store') }}" enctype="multipart/form-data">
            @csrf
            <label>
                Judul
                <input type="text" name="title" required>
            </label>
            <label>
                Kategori
                <select name="category" required>
                    @foreach($categories as $category)
                        <option value="{{ $category }}">{{ $category }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                Deskripsi
                <textarea name="description"></textarea>
            </label>
            <div class="grid two">
                <label>
                    Audio utama
                    <input type="file" name="audio" accept=".mp3,.wav,.ogg" required>
                </label>
                <label>
                    File preview (opsional)
                    <input type="file" name="preview" accept=".mp3,.wav,.ogg">
                </label>
            </div>
            <div class="grid two">
                <label>
                    Aktif
                    <select name="is_active">
                        <option value="1">Ya</option>
                        <option value="0">Tidak</option>
                    </select>
                </label>
                <label>
                    Featured
                    <select name="is_featured">
                        <option value="0">Tidak</option>
                        <option value="1">Ya</option>
                    </select>
                </label>
            </div>
            <button class="button primary" type="submit">Simpan Sound</button>
        </form>
    </section>
@endsection
