@extends('layouts.app')

@section('title', ($post->title ?? 'Single Post') . ' - ' . ($siteSettings['site_name'] ?? 'PT. Frosta Inti Kreasi'))

@section('page_css')
<link rel="stylesheet" href="{{ asset('assets/css/fixs-blog.css') }}">
@endsection

@section('content')

<!-- PAGE BANNER -->
<section class="single-post-hero" style="background-image: url('{{ $post->image ?? asset('assets/images/header-main-scaled.jpg') }}');">
    <div class="hero-overlay"></div>
    <div class="container">
        <div class="hero-content" style="max-width: 800px; padding: 40px 0;">
            <span class="hero-tagline">{{ $post->category ?? 'Konstruksi & Infrastruktur' }}</span>
            <h1 class="hero-title" style="font-size: 38px;">{{ $post->title ?? 'Pentingnya Sistem Drainase yang Efektif' }}</h1>
            <div class="blog-meta" style="color: #cbd5e1; font-size: 14px;">
                <span><i class="far fa-calendar-alt"></i> {{ isset($post->created_at) ? $post->created_at->format('d F Y') : '10 Jan 2026' }}</span>
                <span style="margin-left: 20px;"><i class="far fa-user"></i> Ditulis oleh {{ $post->author ?? 'Admin Fixs' }}</span>
            </div>
        </div>
    </div>
</section>

<!-- ARTICLE CONTENT -->
<section class="section">
    <div class="container" style="max-width: 900px;">
        <div style="background: #ffffff; padding: 40px; border-radius: 6px; box-shadow: var(--card-shadow); line-height: 1.9; font-size: 16px;">
            @if(!empty($post->image))
                <div style="margin-bottom: 30px; border-radius: 6px; overflow: hidden;">
                    <img src="{{ $post->image }}" alt="{{ $post->title }}" style="width: 100%; max-height: 480px; object-fit: cover;">
                </div>
            @endif

            <div class="post-body" style="color: #374151;">
                {!! $post->content ?? '<p>Konten artikel sedang dimuat...</p>' !!}
            </div>

            <hr style="margin: 40px 0; border: none; border-top: 1px solid #e5e7eb;">

            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
                <a href="/blog" class="btn btn-dark" style="padding: 10px 22px; font-size: 13px;">
                    <i class="fas fa-arrow-left"></i>
                    <span>KEMBALI KE BLOG</span>
                </a>
                <a href="/contact-us" class="btn btn-primary" style="padding: 10px 22px; font-size: 13px;">
                    <span>KONSULTASI PROYEK</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

@endsection

