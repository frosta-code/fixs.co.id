@extends('layouts.admin')

@section('title', 'Detail Pesan Masuk')
@section('page_title', 'Detail Pesan Masuk')

@section('content')

<div class="card" style="max-width: 800px;">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-envelope-open-text" style="margin-right: 8px; color: var(--accent);"></i> Pesan dari: {{ $inquiry->name }}</h3>
        <a href="{{ route('admin.inquiries.index') }}" class="btn btn-dark btn-sm"><i class="fas fa-arrow-left"></i> Kembali ke Kotak Masuk</a>
    </div>
    <div class="card-body">
        <div style="background: #f8fafc; padding: 20px; border-radius: 6px; margin-bottom: 25px;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 12px;">
                <div>
                    <label style="font-size: 12px; color: var(--text-muted); text-transform: uppercase; font-weight: 700;">Nama Pengirim</label>
                    <div style="font-size: 16px; font-weight: 600;">{{ $inquiry->name }}</div>
                </div>
                <div>
                    <label style="font-size: 12px; color: var(--text-muted); text-transform: uppercase; font-weight: 700;">Waktu Pengiriman</label>
                    <div style="font-size: 14px;">{{ $inquiry->created_at ? $inquiry->created_at->format('d F Y, H:i WIB') : '-' }}</div>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div>
                    <label style="font-size: 12px; color: var(--text-muted); text-transform: uppercase; font-weight: 700;">Email Pengirim</label>
                    <div><a href="mailto:{{ $inquiry->email }}" style="color: #0284c7; font-weight: 500;">{{ $inquiry->email }}</a></div>
                </div>
                <div>
                    <label style="font-size: 12px; color: var(--text-muted); text-transform: uppercase; font-weight: 700;">Telepon / WhatsApp</label>
                    <div>
                        @if($inquiry->phone)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $inquiry->phone) }}" target="_blank" style="color: #16a34a; font-weight: 600;">
                                <i class="fab fa-whatsapp"></i> {{ $inquiry->phone }}
                            </a>
                        @else
                            <span style="color: var(--text-muted);">-</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Subjek / Kategori Proyek</label>
            <div style="font-size: 16px; font-weight: 600; color: #1e293b; background: #ffffff; border: 1px solid var(--border); padding: 10px 14px; border-radius: 6px;">
                {{ $inquiry->subject ?? 'Konsultasi Proyek Baru' }}
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Isi Pesan / Rincian Kebutuhan</label>
            <div style="font-size: 15px; line-height: 1.8; color: #334155; background: #ffffff; border: 1px solid var(--border); padding: 18px; border-radius: 6px; white-space: pre-line;">
                {{ $inquiry->message }}
            </div>
        </div>

        <div style="display: flex; gap: 12px; margin-top: 25px;">
            <a href="mailto:{{ $inquiry->email }}?subject=Balasan: {{ rawurlencode($inquiry->subject) }}" class="btn btn-primary">
                <i class="fas fa-reply"></i> <span>BALAS VIA EMAIL</span>
            </a>
            @if($inquiry->phone)
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $inquiry->phone) }}" target="_blank" class="btn btn-dark" style="background: #16a34a;">
                    <i class="fab fa-whatsapp"></i> <span>HUBUNGI VIA WHATSAPP</span>
                </a>
            @endif
        </div>
    </div>
</div>

@endsection

