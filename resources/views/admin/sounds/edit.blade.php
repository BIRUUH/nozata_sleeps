@extends('layouts.app', ['title' => 'Edit Sound - NozataSleep'])

@section('content')
    <section class="card">
        <div class="section-head">
            <a href="{{ route('admin.sounds.index') }}" class="button ghost">← Kembali</a>
        </div>
        <h2 class="title">Edit Global Sound</h2>

        <form method="POST" action="{{ route('admin.sounds.update', $sound) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <label>
                Judul
                <input type="text" name="title" value="{{ old('title', $sound->title) }}" required>
            </label>
            <label>
                Kategori
                <select name="category" required>
                    @foreach($categories as $category)
                        <option value="{{ $category }}" @selected(old('category', $sound->category) === $category)>{{ $category }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                Deskripsi
                <textarea name="description">{{ old('description', $sound->description) }}</textarea>
            </label>
            <div class="grid two">
                <label>
                    Ganti audio utama
                    <input type="file" name="audio" accept=".mp3,.wav,.ogg">
                </label>
                <label>
                    Ganti preview
                    <input type="file" name="preview" accept=".mp3,.wav,.ogg">
                </label>
            </div>
            <div class="grid two">
                <label>
                    Aktif
                    <select name="is_active">
                        <option value="1" @selected(old('is_active', $sound->is_active) == 1)>Ya</option>
                        <option value="0" @selected(old('is_active', $sound->is_active) == 0)>Tidak</option>
                    </select>
                </label>
                <label>
                    Featured
                    <select name="is_featured">
                        <option value="1" @selected(old('is_featured', $sound->is_featured) == 1)>Ya</option>
                        <option value="0" @selected(old('is_featured', $sound->is_featured) == 0)>Tidak</option>
                    </select>
                </label>
            </div>
            <button class="button primary" type="submit">Update Sound</button>
        </form>
    </section>
@endsection
