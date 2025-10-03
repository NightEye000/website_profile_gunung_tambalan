@extends('web.layouts.app')

@section('title', 'Sejarah - Profil Gunung Tambalan')

@section('content')
    @if ($sejarah)
        <!-- Hero Section -->
        <section class="page-hero">
            <div class="page-hero-background">
                <div class="page-hero-overlay"></div>
                @if($sejarah->gambar)
                    <img src="{{ asset('storage/' . $sejarah->gambar) }}" alt="{{ $sejarah->judul }}" class="page-hero-image">
                @endif
            </div>
            
            <div class="page-hero-content">
                <div class="container">
                    <!-- Breadcrumb -->
                    <nav class="breadcrumb" aria-label="Breadcrumb">
                        <ol class="breadcrumb-list">
                            <li class="breadcrumb-item">
                                <a href="{{ route('beranda') }}" class="breadcrumb-link">
                                    <i class="fas fa-home"></i>
                                    Beranda
                                </a>
                            </li>
                            <li class="breadcrumb-separator">
                                <i class="fas fa-chevron-right"></i>
                            </li>
                            <li class="breadcrumb-item breadcrumb-current">
                                <span>Sejarah</span>
                            </li>
                        </ol>
                    </nav>

                    <!-- Hero Title -->
                    <div class="page-hero-text">
                        <div class="page-badge">
                            <i class="fas fa-book-open"></i>
                            <span>Sejarah & Warisan</span>
                        </div>
                        
                        <h1 class="page-title">{{ $sejarah->judul }}</h1>
                        
                        <div class="page-meta">
                            <div class="meta-item">
                                <i class="fas fa-clock"></i>
                                <span>Estimasi baca: {{ ceil(str_word_count(strip_tags($sejarah->isi)) / 200) }} menit</span>
                            </div>
                            <div class="meta-divider"></div>
                            <div class="meta-item">
                                <i class="fas fa-calendar"></i>
                                <span>Dipublikasikan: {{ \Carbon\Carbon::parse($sejarah->created_at)->format('d M Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Scroll Indicator -->
            <div class="scroll-indicator">
                <div class="scroll-mouse">
                    <div class="scroll-wheel"></div>
                </div>
                <span class="scroll-text">Scroll untuk membaca</span>
            </div>
        </section>

        <!-- Article Content -->
        <article class="article-section">
            <div class="container">
                <div class="article-container">
                    <!-- Article Header -->
                    <header class="article-header">
                        <div class="article-tools">
                            <div class="reading-progress">
                                <div class="progress-circle">
                                    <svg class="progress-ring" width="48" height="48">
                                        <circle class="progress-ring-circle" cx="24" cy="24" r="20"></circle>
                                    </svg>
                                    <span class="progress-text">0%</span>
                                </div>
                            </div>
                            
                            <div class="article-actions">
                                <button class="action-btn" onclick="toggleTextSize()" title="Ubah Ukuran Teks">
                                    <i class="fas fa-text-height"></i>
                                </button>
                                <button class="action-btn" onclick="sharePage()" title="Bagikan Halaman">
                                    <i class="fas fa-share-alt"></i>
                                </button>
                                <button class="action-btn" onclick="printPage()" title="Cetak Halaman">
                                    <i class="fas fa-print"></i>
                                </button>
                            </div>
                        </div>
                    </header>

                    <!-- Featured Image -->
                    @if ($sejarah->gambar)
                        <figure class="article-image">
                            <div class="image-container">
                                <img src="{{ asset('storage/' . $sejarah->gambar) }}" 
                                     alt="{{ $sejarah->judul }}" 
                                     class="featured-image"
                                     onclick="openImageModal(this.src, '{{ $sejarah->judul }}')"
                                     loading="lazy">
                                <div class="image-zoom-overlay">
                                    <i class="fas fa-search-plus"></i>
                                </div>
                            </div>
                            <figcaption class="image-caption">
                                {{ $sejarah->judul }} - Dokumentasi sejarah Gunung Tambalan
                            </figcaption>
                        </figure>
                    @endif

                    <!-- Article Body -->
                    <div class="article-body" id="articleContent">
                        <div class="article-intro">
                            <div class="intro-decoration"></div>
                            <p class="intro-text">
                                Kisah perjalanan panjang dan warisan budaya yang membentuk identitas Gunung Tambalan hingga saat ini.
                            </p>
                        </div>

                        <div class="content-wrapper">
                            {!! $sejarah->isi !!}
                        </div>

                        <!-- Article Footer -->
                        <footer class="article-footer">
                            <div class="article-tags">
                                <span class="tag-label">Tags:</span>
                                <span class="tag">Sejarah</span>
                                <span class="tag">Budaya</span>
                                <span class="tag">Warisan</span>
                                <span class="tag">Gunung Tambalan</span>
                            </div>
                            
                            </div>
                        </footer>
                    </div>

                    <!-- Table of Contents (if content is long) -->
                    <aside class="table-of-contents" id="tableOfContents">
                        <div class="toc-header">
                            <h3>Daftar Isi</h3>
                            <button class="toc-toggle" onclick="toggleTOC()">
                                <i class="fas fa-chevron-up"></i>
                            </button>
                        </div>
                        <ul class="toc-list" id="tocList">
                            <!-- Generated by JavaScript -->
                        </ul>
                    </aside>
                </div>
            </div>
        </article>

    @else
        <!-- Empty State -->
        <section class="empty-page">
            <div class="empty-background">
                <div class="empty-pattern"></div>
            </div>
            
            <div class="container">
                <div class="empty-content">
                    <div class="empty-illustration">
                        <div class="empty-icon">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <div class="empty-circles">
                            <div class="circle circle-1"></div>
                            <div class="circle circle-2"></div>
                            <div class="circle circle-3"></div>
                        </div>
                    </div>
                    
                    <div class="empty-text">
                        <h1 class="empty-title">Sejarah Sedang Disiapkan</h1>
                        <p class="empty-description">
                            Kami sedang mengumpulkan dan menyusun kisah-kisah bersejarah tentang Gunung Tambalan. 
                            Konten akan segera hadir dengan dokumentasi lengkap dan menarik.
                        </p>
                        
                        <div class="empty-actions">
                            <a href="{{ route('beranda') }}" class="btn btn-primary btn-lg">
                                <i class="fas fa-home"></i>
                                Kembali ke Beranda
                            </a>
                            <a href="{{ route('kontak') }}" class="btn btn-outline btn-lg">
                                <i class="fas fa-envelope"></i>
                                Hubungi Kami
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- Back to Top Button -->
    <button class="back-to-top" id="backToTop" onclick="scrollToTop()">
        <i class="fas fa-chevron-up"></i>
    </button>

    <!-- Image Modal -->
    <div class="image-modal" id="imageModal">
        <div class="modal-backdrop" onclick="closeImageModal()"></div>
        <div class="modal-content">
            <button class="modal-close" onclick="closeImageModal()">
                <i class="fas fa-times"></i>
            </button>
            <img src="" alt="" class="modal-image" id="modalImage">
            <div class="modal-caption" id="modalCaption"></div>
        </div>
    </div>

@endsection

@push('styles')
<style>
    /* Page Hero */
    .page-hero {
        position: relative;
        min-height: 80vh;
        display: flex;
        align-items: center;
        overflow: hidden;
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #059669 100%);
    }

    .page-hero-background {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
    }

    .page-hero-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 0.3;
    }

    .page-hero-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(15, 23, 42, 0.9) 0%, rgba(16, 185, 129, 0.7) 100%);
    }

    .page-hero-content {
        position: relative;
        z-index: 2;
        width: 100%;
        padding: 4rem 0;
    }

    /* Breadcrumb */
    .breadcrumb {
        margin-bottom: 3rem;
        animation: fadeInUp 0.8s ease-out;
    }

    .breadcrumb-list {
        display: flex;
        align-items: center;
        list-style: none;
        gap: 0.75rem;
    }

    .breadcrumb-link {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        font-weight: 500;
        transition: var(--transition-normal);
        padding: 0.5rem 1rem;
        border-radius: var(--radius-lg);
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
    }

    .breadcrumb-link:hover {
        color: var(--white);
        background: rgba(255, 255, 255, 0.2);
        transform: translateY(-2px);
    }

    .breadcrumb-separator {
        color: rgba(255, 255, 255, 0.5);
        font-size: 0.8rem;
    }

    .breadcrumb-current span {
        color: var(--primary-emerald-light);
        font-weight: 600;
    }

    /* Page Hero Text */
    .page-hero-text {
        max-width: 800px;
    }

    .page-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        padding: 0.75rem 1.5rem;
        border-radius: var(--radius-full);
        color: var(--white);
        font-size: 0.95rem;
        font-weight: 600;
        margin-bottom: 2rem;
        animation: slideInRight 1s ease-out 0.3s both;
    }

    .page-title {
        font-family: 'Playfair Display', serif;
        font-size: clamp(3rem, 7vw, 5rem);
        font-weight: 700;
        line-height: 1.1;
        color: var(--white);
        margin-bottom: 2rem;
        animation: fadeInUp 1s ease-out 0.5s both;
    }

    .page-meta {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        flex-wrap: wrap;
        animation: fadeInUp 1s ease-out 0.7s both;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: rgba(255, 255, 255, 0.9);
        font-size: 0.95rem;
        font-weight: 500;
    }

    .meta-divider {
        width: 1px;
        height: 20px;
        background: rgba(255, 255, 255, 0.3);
    }

    /* Scroll Indicator */
    .scroll-indicator {
        position: absolute;
        bottom: 2rem;
        left: 50%;
        transform: translateX(-50%);
        text-align: center;
        color: rgba(255, 255, 255, 0.8);
        animation: fadeInUp 1s ease-out 1s both;
    }

    .scroll-mouse {
        width: 24px;
        height: 40px;
        border: 2px solid rgba(255, 255, 255, 0.6);
        border-radius: 12px;
        margin: 0 auto 0.5rem;
        position: relative;
    }

    .scroll-wheel {
        width: 4px;
        height: 8px;
        background: rgba(255, 255, 255, 0.8);
        border-radius: 2px;
        position: absolute;
        top: 6px;
        left: 50%;
        transform: translateX(-50%);
        animation: scrollWheel 2s infinite;
    }

    @keyframes scrollWheel {
        0% { top: 6px; opacity: 1; }
        100% { top: 24px; opacity: 0; }
    }

    .scroll-text {
        font-size: 0.8rem;
        font-weight: 500;
    }

    /* Article Section */
    .article-section {
        padding: 4rem 0;
        background: var(--white);
        position: relative;
    }

    .article-container {
        max-width: 900px;
        margin: 0 auto;
        position: relative;
    }

    /* Article Header */
    .article-header {
        margin-bottom: 3rem;
        position: sticky;
        top: 100px;
        z-index: 100;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        padding: 1.5rem;
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--neutral-200);
        transition: var(--transition-normal);
    }

    .article-tools {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .reading-progress {
        display: flex;
        align-items: center;
    }

    .progress-circle {
        position: relative;
        width: 48px;
        height: 48px;
    }

    .progress-ring {
        transform: rotate(-90deg);
    }

    .progress-ring-circle {
        fill: none;
        stroke: var(--neutral-200);
        stroke-width: 3;
        stroke-dasharray: 125.6;
        stroke-dashoffset: 125.6;
        transition: stroke-dashoffset 0.1s ease;
    }

    .progress-text {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--primary-emerald);
    }

    .article-actions {
        display: flex;
        gap: 0.5rem;
    }

    .action-btn {
        width: 44px;
        height: 44px;
        background: var(--neutral-100);
        border: none;
        border-radius: var(--radius-lg);
        color: var(--neutral-600);
        cursor: pointer;
        transition: var(--transition-normal);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
    }

    .action-btn:hover {
        background: var(--primary-emerald);
        color: var(--white);
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    /* Article Image */
    .article-image {
        margin: 0 0 4rem 0;
        animation: fadeInUp 0.8s ease-out;
    }

    .image-container {
        position: relative;
        border-radius: var(--radius-2xl);
        overflow: hidden;
        box-shadow: var(--shadow-xl);
        cursor: pointer;
        transition: var(--transition-normal);
    }

    .image-container:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-2xl);
    }

    .featured-image {
        width: 100%;
        height: auto;
        max-height: 600px;
        object-fit: cover;
        transition: var(--transition-slow);
    }

    .image-container:hover .featured-image {
        transform: scale(1.05);
    }

    .image-zoom-overlay {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 60px;
        height: 60px;
        background: rgba(0, 0, 0, 0.7);
        backdrop-filter: blur(10px);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--white);
        font-size: 1.25rem;
        opacity: 0;
        transition: var(--transition-normal);
    }

    .image-container:hover .image-zoom-overlay {
        opacity: 1;
    }

    .image-caption {
        text-align: center;
        font-style: italic;
        color: var(--neutral-600);
        margin-top: 1rem;
        font-size: 0.95rem;
        line-height: 1.5;
    }

    /* Article Body */
    .article-body {
        background: var(--white);
        border-radius: var(--radius-2xl);
        padding: 3rem;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--neutral-200);
        position: relative;
        animation: fadeInUp 0.8s ease-out 0.3s both;
    }

    .article-intro {
        position: relative;
        margin-bottom: 3rem;
        padding-bottom: 2rem;
        border-bottom: 1px solid var(--neutral-200);
    }

    .intro-decoration {
        width: 60px;
        height: 4px;
        background: var(--gradient-primary);
        border-radius: var(--radius-full);
        margin-bottom: 1.5rem;
    }

    .intro-text {
        font-size: 1.3rem;
        line-height: 1.7;
        color: var(--neutral-700);
        font-weight: 500;
        font-style: italic;
    }

    /* Content Styling */
    .content-wrapper {
        font-size: 1.1rem;
        line-height: 1.8;
        color: var(--neutral-700);
    }

    .content-wrapper h2 {
        font-family: 'Playfair Display', serif;
        font-size: 2.2rem;
        font-weight: 600;
        color: var(--neutral-900);
        margin: 3rem 0 1.5rem 0;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid var(--primary-emerald-light);
        position: relative;
    }

    .content-wrapper h2::before {
        content: '';
        position: absolute;
        left: 0;
        bottom: -2px;
        width: 60px;
        height: 2px;
        background: var(--primary-emerald);
    }

    .content-wrapper h3 {
        font-size: 1.6rem;
        font-weight: 600;
        color: var(--neutral-800);
        margin: 2.5rem 0 1rem 0;
        position: relative;
        padding-left: 1.5rem;
    }

    .content-wrapper h3::before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 4px;
        height: 60%;
        background: var(--gradient-primary);
        border-radius: var(--radius-full);
    }

    .content-wrapper p {
        margin-bottom: 1.5rem;
        text-align: justify;
    }

    .content-wrapper blockquote {
        background: linear-gradient(135deg, var(--primary-emerald) 0%, var(--primary-blue) 100%);
        color: var(--white);
        padding: 2rem;
        border-radius: var(--radius-xl);
        margin: 2rem 0;
        font-style: italic;
        font-size: 1.2rem;
        position: relative;
        box-shadow: var(--shadow-lg);
    }

    .content-wrapper blockquote::before {
        content: '"';
        position: absolute;
        top: -10px;
        left: 1rem;
        font-size: 4rem;
        font-family: serif;
        opacity: 0.3;
    }

    .content-wrapper ul,
    .content-wrapper ol {
        margin: 1.5rem 0;
        padding-left: 2rem;
    }

    .content-wrapper li {
        margin-bottom: 0.75rem;
        position: relative;
    }

    .content-wrapper ul li::marker {
        color: var(--primary-emerald);
        font-size: 1.2em;
    }

    /* Article Footer */
    .article-footer {
        margin-top: 4rem;
        padding-top: 2rem;
        border-top: 1px solid var(--neutral-200);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 2rem;
    }

    .article-tags {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .tag-label {
        font-weight: 600;
        color: var(--neutral-700);
    }

    .tag {
        background: var(--primary-emerald);
        color: var(--white);
        padding: 0.5rem 1rem;
        border-radius: var(--radius-full);
        font-size: 0.85rem;
        font-weight: 500;
        transition: var(--transition-normal);
    }

    .tag:hover {
        background: var(--primary-emerald-dark);
        transform: translateY(-2px);
    }

    .article-share {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .share-label {
        font-weight: 600;
        color: var(--neutral-700);
    }

    .share-buttons {
        display: flex;
        gap: 0.5rem;
    }

    .share-btn {
        width: 44px;
        height: 44px;
        border: none;
        border-radius: var(--radius-lg);
        color: var(--white);
        cursor: pointer;
        transition: var(--transition-normal);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
    }

    .share-btn.facebook {
        background: #1877f2;
    }

    .share-btn.twitter {
        background: #1da1f2;
    }

    .share-btn.whatsapp {
        background: #25d366;
    }

    .share-btn.telegram {
        background: #0088cc;
    }

    .share-btn:hover {
        transform: translateY(-2px) scale(1.1);
        box-shadow: var(--shadow-lg);
    }

    /* Table of Contents */
    .table-of-contents {
        position: fixed;
        top: 50%;
        right: 2rem;
        transform: translateY(-50%);
        width: 280px;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--neutral-200);
        z-index: 90;
        transition: var(--transition-normal);
        max-height: 70vh;
        overflow: hidden;
    }

    .table-of-contents.collapsed .toc-list {
        max-height: 0;
        padding: 0;
    }

    .toc-header {
        padding: 1.5rem;
        border-bottom: 1px solid var(--neutral-200);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .toc-header h3 {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--neutral-800);
        margin: 0;
    }

    .toc-toggle {
        background: none;
        border: none;
        color: var(--neutral-500);
        cursor: pointer;
        transition: var(--transition-normal);
        padding: 0.25rem;
    }

    .toc-toggle:hover {
        color: var(--primary-emerald);
        transform: scale(1.1);
    }

    .toc-list {
        list-style: none;
        padding: 1rem;
        max-height: 400px;
        overflow-y: auto;
        transition: var(--transition-normal);
    }

    .toc-list li {
        margin-bottom: 0.5rem;
    }

    .toc-list a {
        display: block;
        color: var(--neutral-600);
        text-decoration: none;
        padding: 0.5rem 0.75rem;
        border-radius: var(--radius-md);
        font-size: 0.9rem;
        transition: var(--transition-normal);
        border-left: 3px solid transparent;
    }

    .toc-list a:hover,
    .toc-list a.active {
        background: var(--primary-emerald);
        color: var(--white);
        border-left-color: var(--primary-emerald-dark);
        transform: translateX(4px);
    }

    /* Article Navigation */
    .article-navigation {
        padding: 4rem 0;
        background: var(--neutral-50);
    }

    .nav-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
    }

    .nav-card {
        background: var(--white);
        padding: 2rem;
        border-radius: var(--radius-xl);
        text-decoration: none;
        color: var(--neutral-800);
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--neutral-200);
        transition: var(--transition-normal);
        display: flex;
        align-items: center;
        gap: 1.5rem;
        position: relative;
        overflow: hidden;
    }

    .nav-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: var(--gradient-primary);
        transform: scaleY(0);
        transition: var(--transition-normal);
    }

    .nav-card:hover::before {
        transform: scaleY(1);
    }

    .nav-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-xl);
        border-color: var(--primary-emerald-light);
    }

    .nav-icon {
        width: 60px;
        height: 60px;
        background: var(--gradient-primary);
        border-radius: var(--radius-lg);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--white);
        font-size: 1.5rem;
        transition: var(--transition-normal);
    }

    .nav-card:hover .nav-icon {
        transform: scale(1.1) rotate(5deg);
    }

    .next-card {
        text-align: right;
    }

    .nav-label {
        display: block;
        font-size: 0.9rem;
        color: var(--neutral-500);
        font-weight: 500;
        margin-bottom: 0.25rem;
    }

    .nav-title {
        display: block;
        font-size: 1.2rem;
        font-weight: 600;
        color: var(--neutral-800);
    }

    /* Empty Page */
    .empty-page {
        min-height: 100vh;
        display: flex;
        align-items: center;
        position: relative;
        background: linear-gradient(135deg, var(--neutral-50) 0%, var(--primary-emerald) 100%);
        overflow: hidden;
    }

    .empty-background {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
    }

    .empty-pattern {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="dots" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="10" cy="10" r="1" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23dots)"/></svg>');
        animation: movePattern 15s linear infinite;
    }

    .empty-content {
        position: relative;
        z-index: 2;
        text-align: center;
        max-width: 600px;
        margin: 0 auto;
        padding: 4rem 2rem;
    }

    .empty-illustration {
        position: relative;
        margin-bottom: 3rem;
        display: inline-block;
    }

    .empty-icon {
        width: 120px;
        height: 120px;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: var(--radius-2xl);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        color: var(--primary-emerald);
        box-shadow: var(--shadow-xl);
        border: 1px solid rgba(255, 255, 255, 0.3);
        animation: floatEmpty 3s ease-in-out infinite;
    }

    @keyframes floatEmpty {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    .empty-circles {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        pointer-events: none;
    }

    .circle {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        animation: floatCircle 4s ease-in-out infinite;
    }

    .circle-1 {
        width: 20px;
        height: 20px;
        top: -10px;
        left: -10px;
        animation-delay: 0s;
    }

    .circle-2 {
        width: 30px;
        height: 30px;
        top: -15px;
        right: -15px;
        animation-delay: 1s;
    }

    .circle-3 {
        width: 25px;
        height: 25px;
        bottom: -12px;
        left: 50%;
        transform: translateX(-50%);
        animation-delay: 2s;
    }

    @keyframes floatCircle {
        0%, 100% { transform: translateY(0) scale(1); opacity: 0.2; }
        50% { transform: translateY(-15px) scale(1.1); opacity: 0.4; }
    }

    .empty-title {
        font-family: 'Playfair Display', serif;
        font-size: clamp(2.5rem, 5vw, 3.5rem);
        font-weight: 700;
        color: var(--white);
        margin-bottom: 1.5rem;
        line-height: 1.2;
    }

    .empty-description {
        font-size: 1.2rem;
        line-height: 1.7;
        color: rgba(255, 255, 255, 0.9);
        margin-bottom: 3rem;
    }

    .empty-actions {
        display: flex;
        gap: 1.5rem;
        justify-content: center;
        flex-wrap: wrap;
    }

    /* Back to Top */
    .back-to-top {
        position: fixed;
        bottom: 2rem;
        right: 2rem;
        width: 56px;
        height: 56px;
        background: var(--gradient-primary);
        border: none;
        border-radius: 50%;
        color: var(--white);
        cursor: pointer;
        transition: var(--transition-normal);
        box-shadow: var(--shadow-lg);
        z-index: 100;
        opacity: 0;
        visibility: hidden;
        transform: translateY(20px);
    }

    .back-to-top.visible {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .back-to-top:hover {
        transform: translateY(-4px) scale(1.1);
        box-shadow: var(--shadow-xl);
    }

    /* Image Modal */
    .image-modal {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 2rem;
    }

    .image-modal.active {
        display: flex;
    }

    .modal-backdrop {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.9);
        backdrop-filter: blur(10px);
        cursor: pointer;
    }

    .modal-content {
        position: relative;
        z-index: 2;
        max-width: 90vw;
        max-height: 90vh;
        background: var(--white);
        border-radius: var(--radius-xl);
        overflow: hidden;
        box-shadow: var(--shadow-2xl);
        animation: fadeInUp 0.3s ease-out;
    }

    .modal-close {
        position: absolute;
        top: 1rem;
        right: 1rem;
        z-index: 3;
        width: 44px;
        height: 44px;
        background: rgba(0, 0, 0, 0.7);
        backdrop-filter: blur(10px);
        border: none;
        border-radius: 50%;
        color: var(--white);
        cursor: pointer;
        transition: var(--transition-normal);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .modal-close:hover {
        background: var(--primary-emerald);
        transform: scale(1.1);
    }

    .modal-image {
        width: 100%;
        height: auto;
        max-height: 75vh;
        object-fit: contain;
    }

    .modal-caption {
        padding: 1.5rem;
        text-align: center;
        font-weight: 600;
        color: var(--neutral-800);
        background: var(--white);
        font-size: 1.1rem;
    }

    /* Text Size Classes */
    .text-small .content-wrapper {
        font-size: 1rem;
    }

    .text-medium .content-wrapper {
        font-size: 1.1rem;
    }

    .text-large .content-wrapper {
        font-size: 1.3rem;
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
        .table-of-contents {
            display: none;
        }
    }

    @media (max-width: 768px) {
        .page-hero {
            min-height: 60vh;
        }

        .article-body {
            padding: 2rem 1.5rem;
        }

        .article-header {
            position: static;
            margin-bottom: 2rem;
        }

        .article-tools {
            flex-direction: column;
            gap: 1rem;
            align-items: center;
        }

        .nav-grid {
            grid-template-columns: 1fr;
        }

        .nav-card {
            justify-content: center;
            text-align: center;
        }

        .next-card {
            text-align: center;
        }

        .article-footer {
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .content-wrapper h2 {
            font-size: 1.8rem;
        }

        .content-wrapper h3 {
            font-size: 1.4rem;
        }
    }

    @media (max-width: 640px) {
        .page-meta {
            flex-direction: column;
            gap: 1rem;
        }

        .meta-divider {
            display: none;
        }

        .empty-actions {
            flex-direction: column;
            align-items: center;
        }

        .back-to-top {
            bottom: 1rem;
            right: 1rem;
            width: 48px;
            height: 48px;
        }
    }
</style>
@endpush

@push('scripts')
<script>
// Enhanced reading progress
function updateReadingProgress() {
    const article = document.getElementById('articleContent');
    const progressRing = document.querySelector('.progress-ring-circle');
    const progressText = document.querySelector('.progress-text');
    
    if (!article || !progressRing) return;
    
    const articleTop = article.offsetTop;
    const articleHeight = article.offsetHeight;
    const windowHeight = window.innerHeight;
    const scrollTop = window.scrollY;
    
    const progress = Math.max(0, Math.min(100, 
        ((scrollTop - articleTop + windowHeight) / articleHeight) * 100
    ));
    
    const circumference = 2 * Math.PI * 20;
    const offset = circumference - (progress / 100) * circumference;
    
    progressRing.style.strokeDashoffset = offset;
    progressRing.style.stroke = progress > 0 ? 'var(--primary-emerald)' : 'var(--neutral-200)';
    progressText.textContent = Math.round(progress) + '%';
}

// Back to top visibility
function updateBackToTop() {
    const backToTop = document.getElementById('backToTop');
    if (!backToTop) return;
    
    const scrollTop = window.scrollY;
    
    if (scrollTop > 300) {
        backToTop.classList.add('visible');
    } else {
        backToTop.classList.remove('visible');
    }
}

// Generate Table of Contents
function generateTOC() {
    const tocList = document.getElementById('tocList');
    const headings = document.querySelectorAll('.content-wrapper h2, .content-wrapper h3');
    
    if (!tocList || headings.length === 0) {
        const tocElement = document.querySelector('.table-of-contents');
        if (tocElement) tocElement.remove();
        return;
    }
    
    tocList.innerHTML = '';
    
    headings.forEach((heading, index) => {
        // Create unique ID for heading if it doesn't have one
        if (!heading.id) {
            heading.id = 'heading-' + index;
        }
        
        const li = document.createElement('li');
        const a = document.createElement('a');
        
        a.href = '#' + heading.id;
        a.textContent = heading.textContent.trim();
        a.className = heading.tagName.toLowerCase() === 'h3' ? 'toc-h3' : 'toc-h2';
        
        // Smooth scroll to section
        a.addEventListener('click', function(e) {
            e.preventDefault();
            const targetElement = document.getElementById(heading.id);
            if (targetElement) {
                const offsetTop = targetElement.offsetTop - 120;
                window.scrollTo({
                    top: offsetTop,
                    behavior: 'smooth'
                });
                
                // Update active state
                document.querySelectorAll('.toc-list a').forEach(link => {
                    link.classList.remove('active');
                });
                a.classList.add('active');
            }
        });
        
        li.appendChild(a);
        tocList.appendChild(li);
    });
    
    // Update active TOC item on scroll
    updateActiveTOC();
}

// Update active TOC item
function updateActiveTOC() {
    const headings = document.querySelectorAll('.content-wrapper h2, .content-wrapper h3');
    const tocLinks = document.querySelectorAll('.toc-list a');
    
    if (headings.length === 0) return;
    
    let activeHeading = null;
    const scrollTop = window.scrollY + 150;
    
    headings.forEach(heading => {
        if (heading.offsetTop <= scrollTop) {
            activeHeading = heading;
        }
    });
    
    tocLinks.forEach(link => {
        link.classList.remove('active');
        if (activeHeading && link.getAttribute('href') === '#' + activeHeading.id) {
            link.classList.add('active');
        }
    });
}

// Toggle TOC visibility
function toggleTOC() {
    const toc = document.querySelector('.table-of-contents');
    const toggle = document.querySelector('.toc-toggle i');
    
    if (!toc || !toggle) return;
    
    toc.classList.toggle('collapsed');
    
    if (toc.classList.contains('collapsed')) {
        toggle.style.transform = 'rotate(180deg)';
    } else {
        toggle.style.transform = 'rotate(0deg)';
    }
}

// Text size toggle
let currentTextSize = 'medium';
function toggleTextSize() {
    const article = document.querySelector('.article-body');
    if (!article) return;
    
    const sizes = ['small', 'medium', 'large'];
    const currentIndex = sizes.indexOf(currentTextSize);
    const nextIndex = (currentIndex + 1) % sizes.length;
    
    // Remove all size classes
    sizes.forEach(size => {
        article.classList.remove('text-' + size);
    });
    
    // Add new size class
    currentTextSize = sizes[nextIndex];
    article.classList.add('text-' + currentTextSize);
    
    // Store preference (note: localStorage might not work in all environments)
    try {
        localStorage.setItem('preferredTextSize', currentTextSize);
    } catch (e) {
        console.warn('Could not save text size preference');
    }
}

// FIXED SHARE FUNCTIONS - These should now work properly
function sharePage() {
    // Check if Web Share API is supported
    if (navigator.share) {
        navigator.share({
            title: document.title,
            text: 'Baca sejarah Gunung Tambalan',
            url: window.location.href
        }).catch(err => {
            console.log('Error sharing:', err);
            fallbackShare();
        });
    } else {
        fallbackShare();
    }
}

function fallbackShare() {
    // Fallback: copy to clipboard
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(window.location.href).then(() => {
            showNotification('Link berhasil disalin ke clipboard!');
        }).catch(() => {
            // Manual copy fallback
            copyToClipboardFallback(window.location.href);
        });
    } else {
        copyToClipboardFallback(window.location.href);
    }
}

function copyToClipboardFallback(text) {
    const textArea = document.createElement('textarea');
    textArea.value = text;
    textArea.style.position = 'fixed';
    textArea.style.left = '-999999px';
    textArea.style.top = '-999999px';
    document.body.appendChild(textArea);
    textArea.focus();
    textArea.select();
    
    try {
        document.execCommand('copy');
        showNotification('Link berhasil disalin ke clipboard!');
    } catch (err) {
        showNotification('Gagal menyalin link', 'error');
    }
    
    document.body.removeChild(textArea);
}

function shareToFacebook() {
    try {
        const url = encodeURIComponent(window.location.href);
        const title = encodeURIComponent(document.title);
        const shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${url}&t=${title}`;
        
        // Open in new window
        const popup = window.open(shareUrl, 'facebook-share', 'width=600,height=400,scrollbars=yes,resizable=yes');
        
        if (!popup) {
            // Popup blocked - show notification
            showNotification('Popup diblokir. Silakan izinkan popup untuk berbagi.', 'error');
        }
    } catch (error) {
        console.error('Error sharing to Facebook:', error);
        showNotification('Gagal berbagi ke Facebook', 'error');
    }
}

function shareToTwitter() {
    try {
        const url = encodeURIComponent(window.location.href);
        const text = encodeURIComponent('Baca sejarah Gunung Tambalan - ' + document.title);
        const shareUrl = `https://twitter.com/intent/tweet?url=${url}&text=${text}`;
        
        const popup = window.open(shareUrl, 'twitter-share', 'width=600,height=400,scrollbars=yes,resizable=yes');
        
        if (!popup) {
            showNotification('Popup diblokir. Silakan izinkan popup untuk berbagi.', 'error');
        }
    } catch (error) {
        console.error('Error sharing to Twitter:', error);
        showNotification('Gagal berbagi ke Twitter', 'error');
    }
}

function shareToWhatsApp() {
    try {
        const url = encodeURIComponent(window.location.href);
        const text = encodeURIComponent('Baca sejarah Gunung Tambalan: ' + document.title + ' - ');
        
        // Check if mobile device
        const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
        
        let shareUrl;
        if (isMobile) {
            shareUrl = `whatsapp://send?text=${text}${url}`;
        } else {
            shareUrl = `https://web.whatsapp.com/send?text=${text}${url}`;
        }
        
        window.open(shareUrl, '_blank');
    } catch (error) {
        console.error('Error sharing to WhatsApp:', error);
        showNotification('Gagal berbagi ke WhatsApp', 'error');
    }
}

function shareToTelegram() {
    try {
        const url = encodeURIComponent(window.location.href);
        const text = encodeURIComponent('Baca sejarah Gunung Tambalan: ' + document.title);
        const shareUrl = `https://t.me/share/url?url=${url}&text=${text}`;
        
        window.open(shareUrl, '_blank');
    } catch (error) {
        console.error('Error sharing to Telegram:', error);
        showNotification('Gagal berbagi ke Telegram', 'error');
    }
}

// Print page
function printPage() {
    try {
        window.print();
    } catch (error) {
        console.error('Error printing page:', error);
        showNotification('Gagal mencetak halaman', 'error');
    }
}

// Scroll to top
function scrollToTop() {
    try {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    } catch (error) {
        // Fallback for older browsers
        window.scrollTo(0, 0);
    }
}

// Image modal functions
function openImageModal(src, caption) {
    try {
        const modal = document.getElementById('imageModal');
        const modalImage = document.getElementById('modalImage');
        const modalCaption = document.getElementById('modalCaption');
        
        if (!modal || !modalImage || !modalCaption) return;
        
        modalImage.src = src;
        modalImage.alt = caption;
        modalCaption.textContent = caption;
        
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    } catch (error) {
        console.error('Error opening image modal:', error);
    }
}

function closeImageModal() {
    try {
        const modal = document.getElementById('imageModal');
        if (!modal) return;
        
        modal.classList.remove('active');
        document.body.style.overflow = '';
    } catch (error) {
        console.error('Error closing image modal:', error);
    }
}

// Enhanced notification system
function showNotification(message, type = 'success') {
    try {
        // Remove existing notifications
        const existingNotifications = document.querySelectorAll('.notification');
        existingNotifications.forEach(notification => notification.remove());
        
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.innerHTML = `
            <div class="notification-content">
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
                <span>${message}</span>
                <button class="notification-close" onclick="this.parentElement.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;
        
        // Add notification styles if not already present
        if (!document.querySelector('#notificationStyles')) {
            const style = document.createElement('style');
            style.id = 'notificationStyles';
            style.textContent = `
                .notification {
                    position: fixed;
                    top: 2rem;
                    right: 2rem;
                    z-index: 10000;
                    background: var(--white);
                    border-radius: var(--radius-lg);
                    box-shadow: var(--shadow-xl);
                    border: 1px solid var(--neutral-200);
                    padding: 1rem 1.5rem;
                    min-width: 300px;
                    max-width: 400px;
                    animation: slideInRight 0.3s ease-out;
                    transition: var(--transition-normal);
                }
                
                .notification-success {
                    border-left: 4px solid var(--primary-emerald);
                }
                
                .notification-error {
                    border-left: 4px solid #ef4444;
                }
                
                .notification-content {
                    display: flex;
                    align-items: center;
                    gap: 0.75rem;
                }
                
                .notification-success .notification-content i {
                    color: var(--primary-emerald);
                }
                
                .notification-error .notification-content i {
                    color: #ef4444;
                }
                
                .notification-close {
                    background: none;
                    border: none;
                    color: var(--neutral-400);
                    cursor: pointer;
                    padding: 0.25rem;
                    margin-left: auto;
                    border-radius: var(--radius-sm);
                    transition: var(--transition-normal);
                }
                
                .notification-close:hover {
                    color: var(--neutral-600);
                    background: var(--neutral-100);
                }
                
                @keyframes slideInRight {
                    from {
                        transform: translateX(100%);
                        opacity: 0;
                    }
                    to {
                        transform: translateX(0);
                        opacity: 1;
                    }
                }
                
                @media (max-width: 640px) {
                    .notification {
                        right: 1rem;
                        left: 1rem;
                        min-width: auto;
                        max-width: none;
                    }
                }
            `;
            document.head.appendChild(style);
        }
        
        document.body.appendChild(notification);
        
        // Auto remove after 4 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.style.animation = 'slideInRight 0.3s ease-out reverse';
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.remove();
                    }
                }, 300);
            }
        }, 4000);
        
    } catch (error) {
        console.error('Error showing notification:', error);
    }
}

// Enhanced scroll animations
function initScrollAnimations() {
    if (!('IntersectionObserver' in window)) return;
    
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '-50px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.animation = 'fadeInUp 0.8s ease-out forwards';
            }
        });
    }, observerOptions);
    
    // Observe content elements
    document.querySelectorAll('.content-wrapper p, .content-wrapper h2, .content-wrapper h3, .content-wrapper blockquote').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        observer.observe(el);
    });
}

// Keyboard navigation
function initKeyboardNavigation() {
    document.addEventListener('keydown', function(e) {
        // ESC to close modal
        if (e.key === 'Escape') {
            closeImageModal();
        }
        
        // Ctrl/Cmd + K for search (if search exists)
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            const searchInput = document.querySelector('.search-input');
            if (searchInput) {
                searchInput.focus();
            }
        }
    });
}

// Initialize share button event listeners
function initShareButtons() {
    // Remove any existing event listeners and add new ones
    const shareButtons = {
        'facebook': shareToFacebook,
        'twitter': shareToTwitter,
        'whatsapp': shareToWhatsApp,
        'telegram': shareToTelegram
    };
    
    Object.keys(shareButtons).forEach(platform => {
        const button = document.querySelector(`.share-btn.${platform}`);
        if (button) {
            // Remove existing onclick attribute
            button.removeAttribute('onclick');
            
            // Add new event listener
            button.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                console.log(`Sharing to ${platform}...`); // Debug log
                shareButtons[platform]();
            });
            
            // Add visual feedback
            button.addEventListener('mousedown', function() {
                this.style.transform = 'scale(0.95)';
            });
            
            button.addEventListener('mouseup', function() {
                this.style.transform = '';
            });
        }
    });
    
    // Also fix the main share button
    const mainShareButton = document.querySelector('button[onclick="sharePage()"]');
    if (mainShareButton) {
        mainShareButton.removeAttribute('onclick');
        mainShareButton.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            sharePage();
        });
    }
}

// Initialize other action buttons
function initActionButtons() {
    // Text size button
    const textSizeButton = document.querySelector('button[onclick="toggleTextSize()"]');
    if (textSizeButton) {
        textSizeButton.removeAttribute('onclick');
        textSizeButton.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            toggleTextSize();
        });
    }
    
    // Print button
    const printButton = document.querySelector('button[onclick="printPage()"]');
    if (printButton) {
        printButton.removeAttribute('onclick');
        printButton.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            printPage();
        });
    }
    
    // Back to top button
    const backToTopButton = document.querySelector('#backToTop');
    if (backToTopButton) {
        backToTopButton.removeAttribute('onclick');
        backToTopButton.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            scrollToTop();
        });
    }
}

// Performance optimization: throttle scroll events
function throttle(func, limit) {
    let inThrottle;
    return function() {
        const args = arguments;
        const context = this;
        if (!inThrottle) {
            func.apply(context, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    }
}

// Accessibility improvements
function initAccessibility() {
    // Add skip link
    const skipLink = document.createElement('a');
    skipLink.href = '#articleContent';
    skipLink.textContent = 'Skip to main content';
    skipLink.className = 'skip-link';
    skipLink.style.cssText = `
        position: absolute;
        top: -40px;
        left: 6px;
        background: var(--primary-emerald);
        color: white;
        padding: 8px;
        text-decoration: none;
        border-radius: 4px;
        z-index: 10001;
        transition: top 0.3s;
    `;
    
    skipLink.addEventListener('focus', function() {
        this.style.top = '6px';
    });
    
    skipLink.addEventListener('blur', function() {
        this.style.top = '-40px';
    });
    
    document.body.insertBefore(skipLink, document.body.firstChild);
    
    // Improve focus indicators
    const style = document.createElement('style');
    style.textContent = `
        .action-btn:focus,
        .share-btn:focus,
        .nav-card:focus {
            outline: 3px solid var(--primary-emerald);
            outline-offset: 2px;
        }
        
        .toc-list a:focus {
            outline: 2px solid var(--primary-emerald);
            outline-offset: 1px;
        }
    `;
    document.head.appendChild(style);
}

// Add loading states
function addLoadingStates() {
    const images = document.querySelectorAll('img');
    images.forEach(img => {
        if (!img.complete) {
            img.style.opacity = '0';
            img.addEventListener('load', function() {
                this.style.transition = 'opacity 0.3s ease';
                this.style.opacity = '1';
            });
        }
    });
}

// Touch/swipe support for mobile
let touchStartX = 0;
let touchStartY = 0;

function initTouchSupport() {
    document.addEventListener('touchstart', function(e) {
        touchStartX = e.touches[0].clientX;
        touchStartY = e.touches[0].clientY;
    }, { passive: true });

    document.addEventListener('touchend', function(e) {
        const touchEndX = e.changedTouches[0].clientX;
        const touchEndY = e.changedTouches[0].clientY;
        
        const deltaX = touchEndX - touchStartX;
        const deltaY = touchEndY - touchStartY;
        
        // Swipe detection (minimum 100px horizontal movement)
        if (Math.abs(deltaX) > Math.abs(deltaY) && Math.abs(deltaX) > 100) {
            if (deltaX > 0) {
                // Swipe right - go to previous page
                const prevLink = document.querySelector('.prev-card');
                if (prevLink) {
                    window.location.href = prevLink.href;
                }
            } else {
                // Swipe left - go to next page
                const nextLink = document.querySelector('.next-card');
                if (nextLink) {
                    window.location.href = nextLink.href;
                }
            }
        }
    }, { passive: true });
}

// Initialize everything when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    console.log('Initializing page features...'); // Debug log
    
    try {
        // Initialize core features
        generateTOC();
        initScrollAnimations();
        initKeyboardNavigation();
        initAccessibility();
        addLoadingStates();
        initTouchSupport();
        
        // IMPORTANT: Initialize share buttons after DOM is ready
        initShareButtons();
        initActionButtons();
        
        // Load saved text size preference
        try {
            const savedTextSize = localStorage.getItem('preferredTextSize');
            if (savedTextSize && ['small', 'medium', 'large'].includes(savedTextSize)) {
                const article = document.querySelector('.article-body');
                if (article) {
                    article.classList.add('text-' + savedTextSize);
                    currentTextSize = savedTextSize;
                }
            }
        } catch (e) {
            console.warn('Could not load text size preference');
        }
        
        // Update scroll-dependent elements on load
        updateReadingProgress();
        updateBackToTop();
        
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    const offsetTop = target.offsetTop - 120;
                    window.scrollTo({
                        top: offsetTop,
                        behavior: 'smooth'
                    });
                }
            });
        });
        
        // Add throttled scroll listener
        window.addEventListener('scroll', throttle(function() {
            updateReadingProgress();
            updateBackToTop();
            updateActiveTOC();
        }, 16)); // ~60fps
        
        console.log('Page features initialized successfully!'); // Debug log
        
    } catch (error) {
        console.error('Error initializing page features:', error);
    }
});

// Enhanced print styles
window.addEventListener('beforeprint', function() {
    try {
        const elementsToHide = [
            '.article-header',
            '.table-of-contents',
            '.back-to-top',
            '.scroll-indicator',
            '.article-actions',
            '.share-buttons'
        ];
        
        elementsToHide.forEach(selector => {
            const elements = document.querySelectorAll(selector);
            elements.forEach(el => {
                el.style.display = 'none';
            });
        });
    } catch (error) {
        console.error('Error preparing for print:', error);
    }
});

window.addEventListener('afterprint', function() {
    try {
        const elementsToShow = [
            '.article-header',
            '.table-of-contents',
            '.back-to-top',
            '.scroll-indicator',
            '.article-actions',
            '.share-buttons'
        ];
        
        elementsToShow.forEach(selector => {
            const elements = document.querySelectorAll(selector);
            elements.forEach(el => {
                el.style.display = '';
            });
        });
    } catch (error) {
        console.error('Error restoring after print:', error);
    }
});

// Error handling for images
document.addEventListener('error', function(e) {
    if (e.target.tagName === 'IMG') {
        e.target.style.display = 'none';
        console.warn('Failed to load image:', e.target.src);
    }
}, true);

// Image lazy loading enhancement
function initLazyLoading() {
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    if (img.dataset.src) {
                        img.src = img.dataset.src;
                        img.removeAttribute('data-src');
                        imageObserver.unobserve(img);
                    }
                }
            });
        });
        
        document.querySelectorAll('img[data-src]').forEach(img => {
            imageObserver.observe(img);
        });
    }
}

// Initialize lazy loading when DOM is ready
document.addEventListener('DOMContentLoaded', initLazyLoading);
       </script>
