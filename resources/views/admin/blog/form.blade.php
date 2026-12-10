@extends('layouts.admin')

@section('title', ($post->exists ? 'Edit' : 'Tulis') . ' Artikel Blog')
@section('page_title', ($post->exists ? 'Edit' : 'Tulis') . ' Artikel Blog')

@section('content')

<div class="card" style="max-width: 900px;">
    <div class="card-header">
        <h3 class="card-title">{{ $post->exists ? 'Formulir Edit Artikel' : 'Formulir Tulis Artikel Baru' }}</h3>
        <a href="{{ route('admin.blog.index') }}" class="btn btn-dark btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <div class="card-body">
        <form action="{{ $post->exists ? route('admin.blog.update', $post->id) : route('admin.blog.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if($post->exists)
                @method('PUT')
            @endif

            <div class="form-group">
                <label class="form-label">Judul Artikel *</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $post->title) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Kategori *</label>
                <input type="text" name="category" class="form-control" value="{{ old('category', $post->category ?? 'Konstruksi & Drainase') }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Ringkasan Singkat (Excerpt) *</label>
                <textarea name="excerpt" rows="2" class="form-control" required>{{ old('excerpt', $post->excerpt) }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Konten Lengkap Artikel (Format Teks/HTML) *</label>
                <textarea name="content" rows="10" class="form-control" required>{{ old('content', $post->content) }}</textarea>
                <small style="color: var(--text-muted);">Mendukung tag HTML standar paragraf (&lt;p&gt;), tebal (&lt;strong&gt;), heading (&lt;h3&gt;), dsb.</small>
            </div>

            <div class="form-group">
                <label class="form-label">Gambar Thumbnail Artikel</label>
                @if(!empty($post->image))
                    <div style="margin-bottom: 10px;">
                        <img src="{{ $post->image }}" alt="Preview" style="height: 120px; border-radius: 4px; border: 1px solid var(--border);">
                    </div>
                @endif
                <input type="file" name="image_file" class="form-control" accept="image/*">
            </div>

            <div class="form-group" style="display: flex; align-items: center; gap: 10px; margin-top: 15px;">
                <input type="checkbox" name="is_published" id="isPublished" value="1" {{ old('is_published', $post->is_published ?? true) ? 'checked' : '' }} style="width: 18px; height: 18px;">
                <label for="isPublished" style="font-size: 14px; font-weight: 500; cursor: pointer;">Publikasikan Sekarang (Aktif di Website)</label>
            </div>

            <button type="submit" class="btn btn-primary" style="margin-top: 15px;">
                <i class="fas fa-save"></i> <span>{{ $post->exists ? 'SIMPAN PERUBAHAN ARTIKEL' : 'PUBLIKASIKAN ARTIKEL' }}</span>
            </button>
        </form>
    </div>
</div>

@endsection

