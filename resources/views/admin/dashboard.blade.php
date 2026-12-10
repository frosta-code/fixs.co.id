@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Ringkasan Dashboard')

@section('content')

<!-- STATS CARDS -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 30px;">
    <div class="card" style="margin-bottom: 0;">
        <div class="card-body" style="display: flex; align-items: center; gap: 20px;">
            <div style="width: 50px; height: 50px; border-radius: 8px; background: #e0f2fe; color: #0284c7; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                <i class="fas fa-envelope"></i>
            </div>
            <div>
                <div style="font-size: 13px; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Pesan Masuk</div>
                <div style="font-size: 24px; font-weight: 700; color: #0f172a;">{{ $stats['inquiries_count'] }}</div>
                @if($stats['unread_inquiries'] > 0)
                    <span class="badge badge-warning">{{ $stats['unread_inquiries'] }} belum dibaca</span>
                @else
                    <span class="badge badge-success">Semua terbaca</span>
                @endif
            </div>
        </div>
    </div>

    <div class="card" style="margin-bottom: 0;">
        <div class="card-body" style="display: flex; align-items: center; gap: 20px;">
            <div style="width: 50px; height: 50px; border-radius: 8px; background: #fef3c7; color: #d97706; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                <i class="fas fa-hard-hat"></i>
            </div>
            <div>
                <div style="font-size: 13px; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Layanan Aktif</div>
                <div style="font-size: 24px; font-weight: 700; color: #0f172a;">{{ $stats['services_count'] }}</div>
                <span class="badge badge-primary">Konstruksi & Precast</span>
            </div>
        </div>
    </div>

    <div class="card" style="margin-bottom: 0;">
        <div class="card-body" style="display: flex; align-items: center; gap: 20px;">
            <div style="width: 50px; height: 50px; border-radius: 8px; background: #dcfce7; color: #16a34a; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                <i class="fas fa-newspaper"></i>
            </div>
            <div>
                <div style="font-size: 13px; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Artikel Blog</div>
                <div style="font-size: 24px; font-weight: 700; color: #0f172a;">{{ $stats['posts_count'] }}</div>
                <span class="badge badge-success">Terpublikasi</span>
            </div>
        </div>
    </div>

    <div class="card" style="margin-bottom: 0;">
        <div class="card-body" style="display: flex; align-items: center; gap: 20px;">
            <div style="width: 50px; height: 50px; border-radius: 8px; background: #f3e8ff; color: #9333ea; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                <i class="fas fa-bars-staggered"></i>
            </div>
            <div>
                <div style="font-size: 13px; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Menu Navbar</div>
                <div style="font-size: 24px; font-weight: 700; color: #0f172a;">{{ $stats['menus_count'] }}</div>
                <span class="badge badge-primary">Bersarang Dinamis</span>
            </div>
        </div>
    </div>
</div>

<!-- RECENT INQUIRIES & QUICK LINKS -->
<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 25px;">
    <!-- Recent Inquiries -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-inbox" style="margin-right: 8px; color: var(--accent);"></i> Pesan Masuk Terbaru (Leads)</h3>
            <a href="{{ route('admin.inquiries.index') }}" class="btn btn-dark btn-sm">Lihat Semua</a>
        </div>
        <div class="card-body" style="padding: 0;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Pengirim</th>
                        <th>Kontak</th>
                        <th>Subjek / Kebutuhan</th>
                        <th>Status</th>
                        <th>Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentInquiries as $inq)
                        <tr>
                            <td><strong>{{ $inq->name }}</strong></td>
                            <td>
                                <div>{{ $inq->email }}</div>
                                <small style="color: var(--text-muted);">{{ $inq->phone }}</small>
                            </td>
                            <td>{{ Str::limit($inq->subject, 30) }}</td>
                            <td>
                                @if(!$inq->is_read)
                                    <span class="badge badge-warning">Baru</span>
                                @else
                                    <span class="badge badge-success">Dibaca</span>
                                @endif
                            </td>
                            <td>{{ $inq->created_at ? $inq->created_at->diffForHumans() : '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 30px; color: var(--text-muted);">
                                Belum ada pesan masuk dari pengunjung.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-bolt" style="margin-right: 8px; color: var(--accent);"></i> Pintasan Cepat</h3>
        </div>
        <div class="card-body" style="display: flex; flex-direction: column; gap: 12px;">
            <a href="{{ route('admin.menu.index') }}" class="btn btn-primary" style="justify-content: flex-start;">
                <i class="fas fa-bars-staggered"></i>
                <span>Kelola Menu & Sub-Navbar</span>
            </a>
            <a href="{{ route('admin.pages.index') }}" class="btn btn-dark" style="justify-content: flex-start;">
                <i class="fas fa-file-pen"></i>
                <span>Edit Copywriting & Hero Banner</span>
            </a>
            <a href="{{ route('admin.services.create') }}" class="btn btn-dark" style="justify-content: flex-start;">
                <i class="fas fa-plus-circle"></i>
                <span>Tambah Layanan Baru</span>
            </a>
            <a href="{{ route('admin.blog.create') }}" class="btn btn-dark" style="justify-content: flex-start;">
                <i class="fas fa-newspaper"></i>
                <span>Tulis Artikel Blog Baru</span>
            </a>
            <a href="{{ route('admin.settings.index') }}" class="btn btn-dark" style="justify-content: flex-start;">
                <i class="fas fa-phone"></i>
                <span>Ubah Nomor Telepon / Kontak</span>
            </a>
        </div>
    </div>
</div>

@endsection

