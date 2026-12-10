@extends('layouts.admin')

@section('title', 'Editor Konten Halaman')
@section('page_title', 'Editor Copywriting & Media Halaman Utama')

@section('content')

<!-- TAB 1: HERO BANNER -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-image" style="margin-right: 8px; color: var(--accent);"></i> Section 1: Hero Banner Utama (Homepage)</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.pages.hero') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="form-group">
                <label class="form-label">Tagline Kecil di Atas Judul</label>
                <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle', $hero->subtitle) }}">
            </div>

            <div class="form-group">
                <label class="form-label">Judul Utama (Headline Besar) *</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $hero->title) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Paragraf Deskripsi Singkat</label>
                <textarea name="content" rows="3" class="form-control">{{ old('content', $hero->content) }}</textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label class="form-label">Teks Tombol CTA Utama</label>
                    <input type="text" name="cta_text" class="form-control" value="{{ $hero->extra_data['cta_text'] ?? 'GET A QUOTE' }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Link Target Tombol CTA</label>
                    <input type="text" name="cta_link" class="form-control" value="{{ $hero->extra_data['cta_link'] ?? '/contact-us' }}">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Ganti Foto Background Banner</label>
                @if(!empty($hero->image))
                    <div style="margin-bottom: 10px;">
                        <img src="{{ $hero->image }}" alt="Hero Preview" style="height: 120px; border-radius: 4px; border: 1px solid var(--border);">
                    </div>
                @endif
                <input type="file" name="hero_image" class="form-control" accept="image/*">
                <small style="color: var(--text-muted);">Disarankan gambar beresolusi tinggi minimal 1920x1080px (format JPG/PNG/WebP).</small>
            </div>

            <button type="submit" class="btn btn-primary" style="margin-top: 10px;">
                <i class="fas fa-save"></i> <span>SIMPAN PERUBAHAN HERO BANNER</span>
            </button>
        </form>
    </div>
</div>

<!-- TAB 2: OVERVIEW & SKILL PROGRESS BARS -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-chart-bar" style="margin-right: 8px; color: var(--accent);"></i> Section 2: Overview Perusahaan & Persentase Keahlian</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.pages.overview') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="form-group">
                <label class="form-label">Judul Section *</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $overview->title) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Sub-Judul</label>
                <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle', $overview->subtitle) }}">
            </div>

            <div class="form-group">
                <label class="form-label">Teks Deskripsi Profil</label>
                <textarea name="content" rows="4" class="form-control">{{ old('content', $overview->content) }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label" style="font-size: 15px; margin-bottom: 15px;">Persentase Kesiapan / Keahlian Layanan (Progress Bars):</label>
                
                @php
                    $skills = $overview->extra_data['skills'] ?? [
                        ['label' => 'Konstruksi Beton Precast', 'percentage' => 90],
                        ['label' => 'Pembangunan Saluran & Drainase', 'percentage' => 95],
                        ['label' => 'Pekerjaan Jalan & Paving Block', 'percentage' => 88]
                    ];
                @endphp

                @foreach($skills as $idx => $sk)
                    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 15px; margin-bottom: 12px; background: #f8fafc; padding: 12px; border-radius: 6px;">
                        <div>
                            <label style="font-size: 12px; font-weight: 600; color: #64748b;">Nama Bidang Keahlian #{{ $idx+1 }}</label>
                            <input type="text" name="skill_label[]" class="form-control" value="{{ $sk['label'] }}" required>
                        </div>
                        <div>
                            <label style="font-size: 12px; font-weight: 600; color: #64748b;">Nilai Persentase (0 - 100%)</label>
                            <input type="number" name="skill_percentage[]" class="form-control" value="{{ $sk['percentage'] }}" min="1" max="100" required>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="form-group">
                <label class="form-label">Ganti Foto Samping Overview</label>
                @if(!empty($overview->image))
                    <div style="margin-bottom: 10px;">
                        <img src="{{ $overview->image }}" alt="Overview Preview" style="height: 120px; border-radius: 4px; border: 1px solid var(--border);">
                    </div>
                @endif
                <input type="file" name="overview_image" class="form-control" accept="image/*">
            </div>

            <button type="submit" class="btn btn-primary" style="margin-top: 10px;">
                <i class="fas fa-save"></i> <span>SIMPAN PERUBAHAN OVERVIEW</span>
            </button>
        </form>
    </div>
</div>

@endsection

