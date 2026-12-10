@extends('layouts.admin')

@section('title', 'Pengaturan Website')
@section('page_title', 'Pengaturan Website & Kontak Resmi')

@section('content')

<div class="card" style="max-width: 900px;">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-sliders" style="margin-right: 8px; color: var(--accent);"></i> Informasi Perusahaan & Kontak Resmi</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label class="form-label">Nama Perusahaan *</label>
                    <input type="text" name="site_name" class="form-control" value="{{ $settings['site_name'] ?? 'PT. Frosta Inti Kreasi' }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Tagline Perusahaan</label>
                    <input type="text" name="site_tagline" class="form-control" value="{{ $settings['site_tagline'] ?? 'General Contractor & Infrastructure Solutions' }}">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label class="form-label">Nomor Telepon Tampil (Header & Footer) *</label>
                    <input type="text" name="company_phone" class="form-control" value="{{ $settings['company_phone'] ?? '(021) 7579 - 2500' }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Nomor Telepon Panggilan Bersih (Click-to-Call) *</label>
                    <input type="text" name="company_phone_clean" class="form-control" value="{{ $settings['company_phone_clean'] ?? '+622175792500' }}" required>
                    <small style="color: var(--text-muted);">Format internasional tanpa spasi/tanda hubung, misal: +622175792500</small>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label class="form-label">Email Resmi Dukungan (Support Email) *</label>
                    <input type="email" name="company_email" class="form-control" value="{{ $settings['company_email'] ?? 'support@fixs.co.id' }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Alamat Kantor Lengkap *</label>
                    <input type="text" name="company_address" class="form-control" value="{{ $settings['company_address'] ?? 'Palma One, Rasuna Said, Kuningan, Jakarta' }}" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Deskripsi Profil Singkat di Footer</label>
                <textarea name="footer_about" rows="3" class="form-control">{{ $settings['footer_about'] ?? 'PT. Frosta Inti Kreasi adalah perusahaan kontraktor umum terpercaya...' }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Teks Hak Cipta (Copyright)</label>
                <input type="text" name="copyright_text" class="form-control" value="{{ $settings['copyright_text'] ?? 'Copyright © 2026 PT. Frosta Inti Kreasi. All Rights Reserved.' }}">
            </div>

            <h4 style="font-size: 16px; margin: 25px 0 15px; padding-top: 15px; border-top: 1px solid var(--border); color: #0f172a;">Tautan Media Sosial</h4>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="form-group">
                    <label class="form-label"><i class="fab fa-facebook" style="color: #1877f2;"></i> Facebook URL</label>
                    <input type="text" name="social_facebook" class="form-control" value="{{ $settings['social_facebook'] ?? '' }}">
                </div>
                <div class="form-group">
                    <label class="form-label"><i class="fab fa-twitter" style="color: #1da1f2;"></i> Twitter / X URL</label>
                    <input type="text" name="social_twitter" class="form-control" value="{{ $settings['social_twitter'] ?? '' }}">
                </div>
                <div class="form-group">
                    <label class="form-label"><i class="fab fa-instagram" style="color: #e1306c;"></i> Instagram URL</label>
                    <input type="text" name="social_instagram" class="form-control" value="{{ $settings['social_instagram'] ?? '' }}">
                </div>
                <div class="form-group">
                    <label class="form-label"><i class="fab fa-youtube" style="color: #ff0000;"></i> YouTube URL</label>
                    <input type="text" name="social_youtube" class="form-control" value="{{ $settings['social_youtube'] ?? '' }}">
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="margin-top: 15px;">
                <i class="fas fa-save"></i> <span>SIMPAN SEMUA PENGATURAN</span>
            </button>
        </form>
    </div>
</div>

@endsection

