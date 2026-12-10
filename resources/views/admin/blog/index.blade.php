@extends('layouts.admin')

@section('title', 'Artikel Blog')
@section('page_title', 'Kelola Artikel Blog')

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-newspaper" style="margin-right: 8px; color: var(--accent);"></i> Daftar Artikel Blog</h3>
        <a href="{{ route('admin.blog.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tulis Artikel Baru
        </a>
    </div>
    <div class="card-body" style="padding: 0;">
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 70px;">Gambar</th>
                    <th>Judul Artikel</th>
                    <th>Kategori</th>
                    <th>Penulis</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th style="width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($posts as $post)
                    <tr>
                        <td>
                            <img src="{{ $post->image ?? '/assets/images/Untitled-2-2.jpg' }}" alt="Thumb" style="width: 55px; height: 40px; object-fit: cover; border-radius: 4px;">
                        </td>
                        <td>
                            <strong>{{ $post->title }}</strong>
                            <div style="font-size: 12px; color: var(--text-muted);">/blog/{{ $post->slug }}</div>
                        </td>
                        <td><span class="badge badge-primary">{{ $post->category }}</span></td>
                        <td>{{ $post->author }}</td>
                        <td>
                            @if($post->is_published)
                                <span class="badge badge-success">Terbit</span>
                            @else
                                <span class="badge badge-warning">Draft</span>
                            @endif
                        </td>
                        <td>{{ $post->created_at ? $post->created_at->format('d/m/Y') : '-' }}</td>
                        <td>
                            <div style="display: flex; gap: 6px;">
                                <a href="{{ route('admin.blog.edit', $post->id) }}" class="btn btn-dark btn-sm" style="padding: 4px 8px;"><i class="fas fa-pen"></i></a>
                                <form action="{{ route('admin.blog.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Hapus artikel ini?');" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" style="padding: 4px 8px;"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 30px; color: var(--text-muted);">
                            Belum ada artikel yang dipublikasikan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

