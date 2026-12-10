@extends('layouts.admin')

@section('title', ($service->exists ? 'Edit' : 'Tambah') . ' Layanan')
@section('page_title', ($service->exists ? 'Edit' : 'Tambah') . ' Layanan Konstruksi')

@section('content')

<div class="card" style="max-width: 800px;">
    <div class="card-header">
        <h3 class="card-title">{{ $service->exists ? 'Formulir Edit Layanan' : 'Formulir Tambah Layanan Baru' }}</h3>
        <a href="{{ route('admin.services.index') }}" class="btn btn-dark btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <div class="card-body">
        <form action="{{ $service->exists ? route('admin.services.update', $service->id) : route('admin.services.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if($service->exists)
                @method('PUT')
            @endif

            <div class="form-group">
                <label class="form-label">Nama / Judul Layanan *</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $service->title) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Deskripsi Singkat (Ringkasan di Kartu) *</label>
                <textarea name="short_description" rows="3" class="form-control" required>{{ old('short_description', $service->short_description) }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Deskripsi Lengkap</label>
                <textarea name="description" rows="5" class="form-control">{{ old('description', $service->description) }}</textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px;">
                <div class="form-group">
                    <label class="form-label">Persentase Keahlian (%)</label>
                    <input type="number" name="percentage" class="form-control" value="{{ old('percentage', $service->percentage ?? 90) }}" min="1" max="100" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Class Icon (FontAwesome)</label>
                    <input type="text" name="icon" class="form-control" value="{{ old('icon', $service->icon ?? 'fas fa-hard-hat') }}" placeholder="fas fa-water">
                </div>
                <div class="form-group">
                    <label class="form-label">Urutan Tampil</label>
                    <input type="number" name="order" class="form-control" value="{{ old('order', $service->order ?? 0) }}">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Foto / Gambar Layanan</label>
                @if(!empty($service->image))
                    <div style="margin-bottom: 10px;">
                        <img src="{{ $service->image }}" alt="Preview" style="height: 100px; border-radius: 4px; border: 1px solid var(--border);">
                    </div>
                @endif
                <input type="file" name="image_file" class="form-control" accept="image/*">
            </div>

            <button type="submit" class="btn btn-primary" style="margin-top: 15px;">
                <i class="fas fa-save"></i> <span>{{ $service->exists ? 'SIMPAN PERUBAHAN' : 'TAMBAHKAN LAYANAN' }}</span>
            </button>
        </form>
    </div>
</div>

@endsection

