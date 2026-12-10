@extends('layouts.admin')

@section('title', 'Pesan Masuk (Leads)')
@section('page_title', 'Pesan Kontak Masuk & Permintaan Penawaran')

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-inbox" style="margin-right: 8px; color: var(--accent);"></i> Daftar Pesan Masuk</h3>
    </div>
    <div class="card-body" style="padding: 0;">
        <table class="table">
            <thead>
                <tr>
                    <th>Status</th>
                    <th>Nama Pengirim</th>
                    <th>Email & Telepon</th>
                    <th>Subjek / Topik</th>
                    <th>Tanggal Masuk</th>
                    <th style="width: 140px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($inquiries as $inq)
                    <tr style="{{ !$inq->is_read ? 'background-color: #fefce8; font-weight: 500;' : '' }}">
                        <td>
                            @if(!$inq->is_read)
                                <span class="badge badge-warning">Belum Dibaca</span>
                            @else
                                <span class="badge badge-success">Sudah Dibaca</span>
                            @endif
                        </td>
                        <td><strong>{{ $inq->name }}</strong></td>
                        <td>
                            <div><a href="mailto:{{ $inq->email }}" style="color: #0284c7;">{{ $inq->email }}</a></div>
                            @if($inq->phone)
                                <small style="color: var(--text-muted);"><i class="fas fa-phone"></i> {{ $inq->phone }}</small>
                            @endif
                        </td>
                        <td>{{ Str::limit($inq->subject, 35) }}</td>
                        <td>{{ $inq->created_at ? $inq->created_at->format('d M Y, H:i') : '-' }}</td>
                        <td>
                            <div style="display: flex; gap: 6px;">
                                <a href="{{ route('admin.inquiries.show', $inq->id) }}" class="btn btn-dark btn-sm" style="padding: 4px 8px;" title="Lihat Detail Pesan"><i class="fas fa-eye"></i> Baca</a>
                                <form action="{{ route('admin.inquiries.destroy', $inq->id) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?');" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" style="padding: 4px 8px;" title="Hapus"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px; color: var(--text-muted);">
                            Belum ada pesan kontak yang masuk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div style="margin-top: 20px;">
    {{ $inquiries->links() }}
</div>

@endsection

