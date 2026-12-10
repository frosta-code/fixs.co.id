@extends('layouts.admin')

@section('title', 'Layanan Konstruksi')
@section('page_title', 'Kelola Layanan Konstruksi')

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-hard-hat" style="margin-right: 8px; color: var(--accent);"></i> Daftar Layanan Konstruksi</h3>
        <a href="{{ route('admin.services.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Layanan Baru
        </a>
    </div>
    <div class="card-body" style="padding: 0;">
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 70px;">Gambar</th>
                    <th>Judul Layanan</th>
                    <th>Deskripsi Singkat</th>
                    <th>Keahlian</th>
                    <th>Urutan</th>
                    <th style="width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services as $srv)
                    <tr>
                        <td>
                            <img src="{{ $srv->image ?? '/assets/images/Untitled-2-2.jpg' }}" alt="Thumb" style="width: 55px; height: 40px; object-fit: cover; border-radius: 4px;">
                        </td>
                        <td>
                            <strong>{{ $srv->title }}</strong>
                            <div style="font-size: 12px; color: var(--text-muted);">Icon: {{ $srv->icon }}</div>
                        </td>
                        <td>{{ Str::limit($srv->short_description, 60) }}</td>
                        <td><span class="badge badge-success">{{ $srv->percentage }}%</span></td>
                        <td>{{ $srv->order }}</td>
                        <td>
                            <div style="display: flex; gap: 6px;">
                                <a href="{{ route('admin.services.edit', $srv->id) }}" class="btn btn-dark btn-sm" style="padding: 4px 8px;"><i class="fas fa-pen"></i></a>
                                <form action="{{ route('admin.services.destroy', $srv->id) }}" method="POST" onsubmit="return confirm('Hapus layanan ini?');" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" style="padding: 4px 8px;"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 30px; color: var(--text-muted);">
                            Belum ada data layanan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

