@extends('web.layouts.app')

@section('title', 'Beranda - Profil Gunung Tambalan')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-background">
            <div class="hero-overlay"></div>
            <div class="hero-particles"></div>
        </div>
        
        <div class="hero-content">
            <div class="container">
                <div class="hero-grid">
                    <div class="hero-text">
                        <div class="hero-badge">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Dusun Kauman, Gilangharjo</span>
                        </div>
                        
                        <h1 class="hero-title">
                            Selamat Datang di
                            <span class="text-gradient">Gunung Tambalan</span>
                        </h1>
                        
                        <div class="hero-actions">
                            <a href="{{ route('potensi-desa') }}" class="btn btn-primary btn-lg">
                                <i class="fas fa-compass"></i>
                                Jelajahi Potensi Desa
                            </a>
                            <a href="{{ route('galeri') }}" class="btn btn-outline btn-lg">
                                <i class="fas fa-camera"></i>
                                Lihat Galeri
                            </a>
                        </div>
                    
                    <div class="hero-visual">
                        <div class="hero-image-container">
                            <div class="hero-image-frame">
                                <img src="/api/placeholder/600/400" alt="Gunung Tambalan" class="hero-image">
                                <div class="image-overlay">
                                    <div class="play-button" onclick="openVirtualTour()">
                                        <i class="fas fa-play"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="floating-cards">
                                <div class="floating-card card-1">
                                    <i class="fas fa-mountain text-emerald-500"></i>
                                    <span>Pemandangan Indah</span>
                                </div>
                                <div class="floating-card card-2">
                                    <i class="fas fa-leaf text-green-500"></i>
                                    <span>Udara Segar</span>
                                </div>
                                <div class="floating-card card-3">
                                    <i class="fas fa-users text-blue-500"></i>
                                    <span>Budaya Lokal</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Features -->
    <section class="features-section">
        <div class="container">
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-seedling"></i>
                    </div>
                    <h3>Potensi Desa</h3>
                    <p>Eksplorasi berbagai potensi unggulan desa yang berkelanjutan</p>
                    <a href="{{ route('potensi-desa') }}" class="feature-link">
                        Jelajahi <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-history"></i>
                    </div>
                    <h3>Sejarah Desa</h3>
                    <p>Pelajari kisah dan perjalanan panjang Gunung Tambalan</p>
                    <a href="{{ route('sejarah') }}" class="feature-link">
                        Baca Sejarah <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-images"></i>
                    </div>
                    <h3>Galeri Foto</h3>
                    <p>Nikmati koleksi foto-foto terbaik dari berbagai sudut desa</p>
                    <a href="{{ route('galeri') }}" class="feature-link">
                        Lihat Galeri <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Potensi Desa Section -->
    <section class="content-section">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">
                    <i class="fas fa-star"></i>
                    <span>Unggulan</span>
                </div>
                <h2 class="section-title">Potensi Desa Terbaru</h2>
                <p class="section-description">
                    Temukan berbagai potensi unggulan yang menjadi kebanggaan Gunung Tambalan
                </p>
            </div>

            @if($potensiTerbaru->isEmpty())
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-seedling"></i>
                    </div>
                    <h3>Belum Ada Potensi Desa</h3>
                    <p>Konten potensi desa sedang disiapkan. Silakan kembali lagi nanti.</p>
                    <a href="{{ route('kontak') }}" class="btn btn-primary">
                        <i class="fas fa-envelope"></i>
                        Hubungi Kami
                    </a>
                </div>
            @else
                <div class="content-grid">
                    @foreach($potensiTerbaru as $potensi)
                        <article class="content-card">
                            <div class="card-image">
                                @if($potensi->foto)
                                    <img src="{{ asset('storage/' . $potensi->foto) }}" 
                                         alt="{{ $potensi->judul }}" 
                                         class="image-cover">
                                @else
                                    <div class="image-placeholder">
                                        <i class="fas fa-image"></i>
                                        <span>Tidak ada gambar</span>
                                    </div>
                                @endif
                                <div class="card-overlay">
                                    <div class="card-category">
                                        <i class="fas fa-seedling"></i>
                                        Potensi Desa
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card-content">
                                <h3 class="card-title">{{ $potensi->judul }}</h3>
                                <p class="card-excerpt">
                                    {{ Str::limit(strip_tags($potensi->deskripsi), 120) }}
                                </p>
                                <div class="card-footer">
                                    <a href="{{ route('potensi-desa', $potensi->slug) }}" 
                                       class="card-link">
                                        Baca Selengkapnya
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                    <div class="card-meta">
                                        <span class="reading-time">
                                            <i class="fas fa-clock"></i>
                                            {{ ceil(str_word_count(strip_tags($potensi->deskripsi)) / 200) }} min
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
                
                <div class="section-footer">
                    <a href="{{ route('potensi-desa') }}" class="btn btn-outline btn-lg">
                        <i class="fas fa-grid-3x3"></i>
                        Lihat Semua Potensi Desa
                    </a>
                </div>
            @endif
        </div>
    </section>

    <!-- Galeri Section -->
    <section class="content-section gallery-section">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">
                    <i class="fas fa-camera"></i>
                    <span>Visual</span>
                </div>
                <h2 class="section-title">Galeri Terbaru</h2>
                <p class="section-description">
                    Saksikan keindahan Gunung Tambalan melalui lensa fotografer terbaik
                </p>
            </div>

            @if($galeriTerbaru->isEmpty())
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-images"></i>
                    </div>
                    <h3>Galeri Sedang Disiapkan</h3>
                    <p>Koleksi foto-foto indah sedang dikurasi untuk Anda.</p>
                    <a href="{{ route('kontak') }}" class="btn btn-primary">
                        <i class="fas fa-upload"></i>
                        Kirim Foto Anda
                    </a>
                </div>
            @else
                <div class="gallery-grid">
                    @foreach($galeriTerbaru as $index => $foto)
                        <div class="gallery-item" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                            <div class="gallery-card">
                                @if($foto->gambar)
                                    <img src="{{ asset('storage/' . $foto->gambar) }}" 
                                         alt="{{ $foto->judul }}" 
                                         class="gallery-image"
                                         onclick="openLightbox('{{ asset('storage/' . $foto->gambar) }}', '{{ $foto->judul }}')">
                                @else
                                    <div class="gallery-placeholder">
                                        <i class="fas fa-image"></i>
                                    </div>
                                @endif
                                
                                <div class="gallery-overlay">
                                    <div class="gallery-content">
                                        <h4 class="gallery-title">{{ $foto->judul }}</h4>
                                        <div class="gallery-actions">
                                            <button class="gallery-btn" onclick="openLightbox('{{ asset('storage/' . $foto->gambar) }}', '{{ $foto->judul }}')">
                                                <i class="fas fa-expand"></i>
                                            </button>
                                            <button class="gallery-btn" onclick="shareImage('{{ asset('storage/' . $foto->gambar) }}', '{{ $foto->judul }}')">
                                                <i class="fas fa-share"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <div class="section-footer">
                    <a href="{{ route('galeri') }}" class="btn btn-outline btn-lg">
                        <i class="fas fa-images"></i>
                        Lihat Semua Foto
                    </a>
                </div>
            @endif
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="cta-background">
            <div class="cta-pattern"></div>
        </div>
        <div class="container">
            <div class="cta-content">
                <div class="cta-text">
                    <h2 class="cta-title">Mulai Petualangan Anda</h2>
                    <p class="cta-description">
                        Bergabunglah dengan ribuan pengunjung yang telah merasakan keajaiban Gunung Tambalan
                    </p>
                </div>
                <div class="cta-actions">
                    <a href="{{ route('kontak') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-phone"></i>
                        Hubungi Kami
                    </a>
                    <a href="{{ route('sejarah') }}" class="btn btn-outline btn-lg cta-btn-white">
                        <i class="fas fa-book-open"></i>
                        Pelajari Sejarah
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Lightbox Modal -->
    <div class="lightbox" id="lightbox">
        <div class="lightbox-backdrop" onclick="closeLightbox()"></div>
        <div class="lightbox-content">
            <button class="lightbox-close" onclick="closeLightbox()">
                <i class="fas fa-times"></i>
            </button>
            <img src="" alt="" class="lightbox-image" id="lightboxImage">
            <div class="lightbox-caption" id="lightboxCaption"></div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    /* Hero Section */
    .hero-section {
        position: relative;
        min-height: 100vh;
        display: flex;
        align-items: center;
        overflow: hidden;
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 25%, #059669 75%, #10b981 100%);
    }

    .hero-background {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('/api/placeholder/1920/1080') center/cover no-repeat;
    }

    .hero-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(15, 23, 42, 0.8) 0%, rgba(16, 185, 129, 0.6) 100%);
    }

    .hero-particles {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><defs><radialGradient id="grad"><stop offset="0%" stop-color="white" stop-opacity="0.3"/><stop offset="100%" stop-color="white" stop-opacity="0"/></radialGradient></defs><circle cx="200" cy="200" r="2" fill="url(%23grad)"/><circle cx="800" cy="300" r="1.5" fill="url(%23grad)"/><circle cx="400" cy="700" r="2.5" fill="url(%23grad)"/><circle cx="600" cy="100" r="1" fill="url(%23grad)"/><circle cx="100" cy="600" r="2" fill="url(%23grad)"/></svg>');
        animation: float 20s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        33% { transform: translateY(-20px) rotate(120deg); }
        66% { transform: translateY(20px) rotate(240deg); }
    }

    .hero-content {
        position: relative;
        z-index: 2;
        width: 100%;
        padding: 2rem 0;
    }

    .hero-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 4rem;
        align-items: center;
        min-height: 80vh;
    }

    .hero-text {
        animation: fadeInUp 1s ease-out;
    }

    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        padding: 0.75rem 1.5rem;
        border-radius: var(--radius-full);
        color: var(--white);
        font-size: 0.9rem;
        font-weight: 500;
        margin-bottom: 2rem;
        animation: slideInRight 1s ease-out 0.2s both;
    }

    .hero-title {
        font-family: 'Playfair Display', serif;
        font-size: clamp(3rem, 6vw, 5rem);
        font-weight: 700;
        line-height: 1.1;
        color: var(--white);
        margin-bottom: 1.5rem;
        animation: fadeInUp 1s ease-out 0.4s both;
    }

    .hero-description {
        font-size: 1.25rem;
        line-height: 1.7;
        color: rgba(255, 255, 255, 0.9);
        margin-bottom: 3rem;
        max-width: 90%;
        animation: fadeInUp 1s ease-out 0.6s both;
    }

    .hero-actions {
        display: flex;
        gap: 1rem;
        margin-bottom: 3rem;
        animation: fadeInUp 1s ease-out 0.8s both;
    }

    .btn-lg {
        padding: 16px 32px;
        font-size: 1.1rem;
        border-radius: var(--radius-full);
    }

    .hero-stats {
        display: flex;
        align-items: center;
        gap: 2rem;
        animation: fadeInUp 1s ease-out 1s both;
    }

    .stat-item {
        text-align: center;
        color: var(--white);
    }

    .stat-number {
        font-size: 2rem;
        font-weight: 800;
        color: var(--primary-emerald-light);
        margin-bottom: 0.25rem;
    }

    .stat-label {
        font-size: 0.9rem;
        opacity: 0.8;
        font-weight: 500;
    }

    .stat-divider {
        width: 1px;
        height: 40px;
        background: rgba(255, 255, 255, 0.3);
    }

    /* Hero Visual */
    .hero-visual {
        animation: slideInRight 1s ease-out 0.5s both;
        position: relative;
    }

    .hero-image-container {
        position: relative;
        border-radius: var(--radius-2xl);
        overflow: hidden;
        transform: perspective(1000px) rotateY(-5deg) rotateX(5deg);
        transition: var(--transition-slow);
    }

    .hero-image-container:hover {
        transform: perspective(1000px) rotateY(0deg) rotateX(0deg) scale(1.02);
    }

    .hero-image-frame {
        position: relative;
        border-radius: var(--radius-2xl);
        overflow: hidden;
        box-shadow: var(--shadow-2xl);
    }

    .hero-image {
        width: 100%;
        height: 500px;
        object-fit: cover;
        transition: var(--transition-slow);
    }

    .image-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: var(--transition-normal);
    }

    .hero-image-container:hover .image-overlay {
        opacity: 1;
    }

    .play-button {
        width: 80px;
        height: 80px;
        background: rgba(255, 255, 255, 0.9);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: var(--transition-normal);
        font-size: 1.5rem;
        color: var(--primary-emerald);
    }

    .play-button:hover {
        transform: scale(1.1);
        background: var(--white);
    }

    /* Floating Cards */
    .floating-cards {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        pointer-events: none;
    }

    .floating-card {
        position: absolute;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        padding: 1rem 1.5rem;
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-lg);
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-weight: 500;
        font-size: 0.9rem;
        border: 1px solid rgba(255, 255, 255, 0.3);
        animation: floatCard 6s ease-in-out infinite;
    }

    .floating-card.card-1 {
        top: 15%;
        right: -10%;
        animation-delay: 0s;
    }

    .floating-card.card-2 {
        bottom: 30%;
        left: -15%;
        animation-delay: 2s;
    }

    .floating-card.card-3 {
        top: 60%;
        right: -5%;
        animation-delay: 4s;
    }

    @keyframes floatCard {
        0%, 100% { transform: translateY(0) scale(1); }
        50% { transform: translateY(-15px) scale(1.05); }
    }

    /* Features Section */
    .features-section {
        padding: 5rem 0;
        background: var(--white);
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
    }

    .feature-card {
        background: var(--white);
        padding: 3rem 2rem;
        border-radius: var(--radius-2xl);
        text-align: center;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--neutral-200);
        transition: var(--transition-normal);
        position: relative;
        overflow: hidden;
    }

    .feature-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--gradient-primary);
        transform: scaleX(0);
        transition: var(--transition-normal);
    }

    .feature-card:hover::before {
        transform: scaleX(1);
    }

    .feature-card:hover {
        transform: translateY(-8px);
        box-shadow: var(--shadow-xl);
        border-color: var(--primary-emerald-light);
    }

    .feature-icon {
        width: 80px;
        height: 80px;
        background: var(--gradient-primary);
        border-radius: var(--radius-xl);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 2rem;
        font-size: 1.75rem;
        color: var(--white);
        box-shadow: var(--shadow-lg);
        transition: var(--transition-normal);
    }

    .feature-card:hover .feature-icon {
        transform: scale(1.1) rotate(5deg);
    }

    .feature-card h3 {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--neutral-800);
        margin-bottom: 1rem;
    }

    .feature-card p {
        color: var(--neutral-600);
        line-height: 1.6;
        margin-bottom: 2rem;
    }

    .feature-link {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--primary-emerald);
        text-decoration: none;
        font-weight: 600;
        transition: var(--transition-normal);
    }

    .feature-link:hover {
        color: var(--primary-emerald-dark);
        gap: 1rem;
    }

    /* Content Section */
    .content-section {
        padding: 6rem 0;
        position: relative;
    }

    .content-section:nth-child(even) {
        background: var(--neutral-50);
    }

    .section-header {
        text-align: center;
        margin-bottom: 4rem;
        max-width: 800px;
        margin-left: auto;
        margin-right: auto;
    }

    .section-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: var(--gradient-primary);
        color: var(--white);
        padding: 0.75rem 1.5rem;
        border-radius: var(--radius-full);
        font-weight: 600;
        font-size: 0.9rem;
        margin-bottom: 1.5rem;
        box-shadow: var(--shadow-lg);
    }

    .section-title {
        font-family: 'Playfair Display', serif;
        font-size: clamp(2.5rem, 5vw, 3.5rem);
        font-weight: 700;
        color: var(--neutral-900);
        margin-bottom: 1.5rem;
        line-height: 1.2;
    }

    .section-description {
        font-size: 1.2rem;
        color: var(--neutral-600);
        line-height: 1.7;
        max-width: 600px;
        margin: 0 auto;
    }

    .section-footer {
        text-align: center;
        margin-top: 4rem;
    }

    /* Content Grid */
    .content-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 2.5rem;
    }

    .content-card {
        background: var(--white);
        border-radius: var(--radius-2xl);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--neutral-200);
        transition: var(--transition-normal);
        position: relative;
    }

    .content-card:hover {
        transform: translateY(-8px);
        box-shadow: var(--shadow-2xl);
        border-color: var(--primary-emerald-light);
    }

    .content-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, transparent, rgba(16, 185, 129, 0.05));
        opacity: 0;
        transition: var(--transition-normal);
        pointer-events: none;
    }

    .content-card:hover::before {
        opacity: 1;
    }

    .card-image {
        position: relative;
        height: 250px;
        overflow: hidden;
    }

    .image-cover {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: var(--transition-slow);
    }

    .content-card:hover .image-cover {
        transform: scale(1.08);
    }

    .image-placeholder {
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, var(--neutral-100), var(--neutral-200));
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: var(--neutral-400);
        font-size: 1rem;
    }

    .image-placeholder i {
        font-size: 2rem;
        margin-bottom: 0.5rem;
    }

    .card-overlay {
        position: absolute;
        top: 1rem;
        left: 1rem;
    }

    .card-category {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        padding: 0.5rem 1rem;
        border-radius: var(--radius-full);
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--primary-emerald);
        display: flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: var(--shadow-sm);
    }

    .card-content {
        padding: 2rem;
    }

    .card-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--neutral-900);
        margin-bottom: 1rem;
        line-height: 1.3;
    }

    .card-excerpt {
        color: var(--neutral-600);
        line-height: 1.6;
        margin-bottom: 2rem;
    }

    .card-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .card-link {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--primary-emerald);
        text-decoration: none;
        font-weight: 600;
        transition: var(--transition-normal);
    }

    .card-link:hover {
        color: var(--primary-emerald-dark);
        gap: 1rem;
    }

    .card-meta {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .reading-time {
        display: flex;
        align-items: center;
        gap: 0.25rem;
        font-size: 0.85rem;
        color: var(--neutral-500);
    }

    /* Gallery Section */
    .gallery-section {
        background: var(--neutral-50);
    }

    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1.5rem;
    }

    .gallery-item {
        animation: fadeInUp 0.8s ease-out;
    }

    .gallery-card {
        position: relative;
        border-radius: var(--radius-xl);
        overflow: hidden;
        aspect-ratio: 4/3;
        cursor: pointer;
        transition: var(--transition-normal);
        box-shadow: var(--shadow-sm);
    }

    .gallery-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-xl);
    }

    .gallery-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: var(--transition-slow);
    }

    .gallery-card:hover .gallery-image {
        transform: scale(1.1);
    }

    .gallery-placeholder {
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, var(--neutral-100), var(--neutral-200));
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: var(--neutral-400);
    }

    .gallery-placeholder i {
        font-size: 2rem;
        margin-bottom: 0.5rem;
    }

    .gallery-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(to top, rgba(0, 0, 0, 0.8), transparent 50%);
        display: flex;
        align-items: flex-end;
        padding: 1.5rem;
        opacity: 0;
        transition: var(--transition-normal);
    }

    .gallery-card:hover .gallery-overlay {
        opacity: 1;
    }

    .gallery-content {
        width: 100%;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .gallery-title {
        color: var(--white);
        font-weight: 600;
        font-size: 1.1rem;
    }

    .gallery-actions {
        display: flex;
        gap: 0.5rem;
    }

    .gallery-btn {
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.2);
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

    .gallery-btn:hover {
        background: var(--primary-emerald);
        transform: scale(1.1);
    }

    /* CTA Section */
    .cta-section {
        position: relative;
        padding: 6rem 0;
        background: var(--gradient-primary);
        overflow: hidden;
    }

    .cta-background {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
    }

    .cta-pattern {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
        animation: movePattern 20s linear infinite;
    }

    @keyframes movePattern {
        0% { transform: translate(0, 0); }
        100% { transform: translate(10px, 10px); }
    }

    .cta-content {
        position: relative;
        z-index: 2;
        text-align: center;
        color: var(--white);
    }

    .cta-title {
        font-family: 'Playfair Display', serif;
        font-size: clamp(2.5rem, 5vw, 4rem);
        font-weight: 700;
        margin-bottom: 1.5rem;
        line-height: 1.2;
    }

    .cta-description {
        font-size: 1.3rem;
        line-height: 1.6;
        margin-bottom: 3rem;
        opacity: 0.95;
        max-width: 700px;
        margin-left: auto;
        margin-right: auto;
    }

    .cta-actions {
        display: flex;
        gap: 1.5rem;
        justify-content: center;
        flex-wrap: wrap;
    }

    .cta-btn-white {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        border: 2px solid rgba(255, 255, 255, 0.3);
        color: var(--white);
    }

    .cta-btn-white:hover {
        background: var(--white);
        color: var(--primary-emerald);
        border-color: var(--white);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 6rem 2rem;
        background: var(--white);
        border-radius: var(--radius-2xl);
        border: 2px dashed var(--neutral-300);
        margin: 2rem 0;
    }

    .empty-icon {
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, var(--neutral-100), var(--neutral-200));
        border-radius: var(--radius-xl);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 2rem;
        font-size: 2.5rem;
        color: var(--neutral-400);
    }

    .empty-state h3 {
        font-size: 1.75rem;
        font-weight: 600;
        color: var(--neutral-700);
        margin-bottom: 1rem;
    }

    .empty-state p {
        font-size: 1.1rem;
        color: var(--neutral-500);
        margin-bottom: 2rem;
        line-height: 1.6;
    }

    /* Lightbox */
    .lightbox {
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

    .lightbox.active {
        display: flex;
    }

    .lightbox-backdrop {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.9);
        backdrop-filter: blur(10px);
        cursor: pointer;
    }

    .lightbox-content {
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

    .lightbox-close {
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

    .lightbox-close:hover {
        background: var(--primary-emerald);
        transform: scale(1.1);
    }

    .lightbox-image {
        width: 100%;
        height: auto;
        max-height: 70vh;
        object-fit: contain;
    }

    .lightbox-caption {
        padding: 1.5rem;
        text-align: center;
        font-weight: 600;
        color: var(--neutral-800);
        background: var(--white);
    }

    /* Button variations */
    .btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 12px 24px;
        border-radius: var(--radius-lg);
        text-decoration: none;
        font-weight: 600;
        transition: var(--transition-normal);
        border: none;
        cursor: pointer;
        font-size: 1rem;
        line-height: 1;
    }

    .btn-primary {
        background: var(--gradient-primary);
        color: var(--white);
        box-shadow: var(--shadow-lg);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-xl);
    }

    .btn-outline {
        background: transparent;
        color: var(--primary-emerald);
        border: 2px solid var(--primary-emerald);
    }

    .btn-outline:hover {
        background: var(--primary-emerald);
        color: var(--white);
        transform: translateY(-2px);
    }

    /* Utility classes */
    .text-gradient {
        background: linear-gradient(135deg, var(--primary-emerald-light), var(--primary-emerald));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .loading {
        opacity: 0.7;
        pointer-events: none;
    }

    .loading::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 20px;
        height: 20px;
        margin: -10px 0 0 -10px;
        border: 2px solid var(--primary-emerald);
        border-radius: 50%;
        border-top-color: transparent;
        animation: spin 1s linear infinite;
    }

    /* Animation Keyframes */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }

    /* Focus states for accessibility */
    .btn:focus,
    .card-link:focus,
    .gallery-btn:focus {
        outline: 2px solid var(--primary-emerald);
        outline-offset: 2px;
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .hero-grid {
            grid-template-columns: 1fr;
            gap: 3rem;
            text-align: center;
        }

        .hero-visual {
            order: -1;
        }

        .hero-image-container {
            transform: none;
            max-width: 500px;
            margin: 0 auto;
        }

        .floating-cards {
            display: none;
        }
    }

    @media (max-width: 768px) {
        .hero-actions {
            flex-direction: column;
            align-items: center;
        }

        .hero-stats {
            justify-content: center;
            flex-wrap: wrap;
        }

        .features-grid {
            grid-template-columns: 1fr;
        }

        .content-grid {
            grid-template-columns: 1fr;
        }

        .gallery-grid {
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        }

        .cta-actions {
            flex-direction: column;
            align-items: center;
        }
    }

    @media (max-width: 640px) {
        .content-section {
            padding: 4rem 0;
        }

        .section-header {
            margin-bottom: 3rem;
        }

        .hero-description {
            max-width: 100%;
        }
    }

    /* Print styles */
    @media print {
        .hero-section,
        .cta-section,
        .lightbox {
            display: none;
        }
        
        .content-section {
            padding: 2rem 0;
        }
        
        .content-card {
            break-inside: avoid;
            box-shadow: none;
            border: 1px solid var(--neutral-300);
        }
    }

    /* High contrast mode support */
    @media (prefers-contrast: high) {
        .hero-overlay {
            background: rgba(0, 0, 0, 0.8);
        }
        
        .btn-outline {
            border-width: 3px;
        }
        
        .card-category {
            border: 2px solid var(--primary-emerald);
        }
    }

    /* Reduced motion support */
    @media (prefers-reduced-motion: reduce) {
        * {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
        }
        
        .hero-particles,
        .cta-pattern {
            animation: none;
        }
        
        .hero-image-container:hover {
            transform: none;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    // Enhanced lightbox functionality with keyboard navigation
    let currentImageIndex = 0;
    let galleryImages = [];

    function initializeGallery() {
        galleryImages = Array.from(document.querySelectorAll('.gallery-image')).map(img => ({
            src: img.src,
            alt: img.alt
        }));
    }

    function openLightbox(imageSrc, caption, index = null) {
        const lightbox = document.getElementById('lightbox');
        const lightboxImage = document.getElementById('lightboxImage');
        const lightboxCaption = document.getElementById('lightboxCaption');
        
        lightboxImage.src = imageSrc;
        lightboxCaption.textContent = caption;
        lightbox.classList.add('active');
        document.body.style.overflow = 'hidden';
        
        if (index !== null) {
            currentImageIndex = index;
        }
        
        // Add loading state
        lightboxImage.style.opacity = '0';
        lightboxImage.onload = () => {
            lightboxImage.style.opacity = '1';
        };
    }

    function closeLightbox() {
        const lightbox = document.getElementById('lightbox');
        lightbox.classList.remove('active');
        document.body.style.overflow = '';
        currentImageIndex = 0;
    }

    function nextImage() {
        if (galleryImages.length > 0) {
            currentImageIndex = (currentImageIndex + 1) % galleryImages.length;
            const nextImg = galleryImages[currentImageIndex];
            openLightbox(nextImg.src, nextImg.alt, currentImageIndex);
        }
    }

    function previousImage() {
        if (galleryImages.length > 0) {
            currentImageIndex = currentImageIndex === 0 ? galleryImages.length - 1 : currentImageIndex - 1;
            const prevImg = galleryImages[currentImageIndex];
            openLightbox(prevImg.src, prevImg.alt, currentImageIndex);
        }
    }

    // Virtual tour with better UX
    function openVirtualTour() {
        const tourModal = document.createElement('div');
        tourModal.innerHTML = `
            <div style="
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                z-index: 10000;
                background: rgba(0, 0, 0, 0.8);
                display: flex;
                align-items: center;
                justify-content: center;
                backdrop-filter: blur(10px);
            ">
                <div style="
                    background: var(--white);
                    padding: 3rem;
                    border-radius: var(--radius-2xl);
                    text-align: center;
                    max-width: 500px;
                    margin: 2rem;
                    box-shadow: var(--shadow-2xl);
                ">
                    <div style="
                        width: 80px;
                        height: 80px;
                        background: var(--gradient-primary);
                        border-radius: 50%;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        margin: 0 auto 2rem;
                        font-size: 2rem;
                        color: var(--white);
                    ">
                        <i class="fas fa-vr-cardboard"></i>
                    </div>
                    <h3 style="font-size: 1.5rem; margin-bottom: 1rem; color: var(--neutral-800);">Virtual Tour</h3>
                    <p style="color: var(--neutral-600); margin-bottom: 2rem; line-height: 1.6;">
                        Fitur Virtual Tour 360° sedang dalam pengembangan dan akan segera hadir untuk memberikan pengalaman eksplorasi yang lebih mendalam.
                    </p>
                    <button onclick="closeTourModal()" style="
                        background: var(--gradient-primary);
                        color: var(--white);
                        border: none;
                        padding: 12px 24px;
                        border-radius: var(--radius-lg);
                        font-weight: 600;
                        cursor: pointer;
                        transition: var(--transition-normal);
                    ">
                        <i class="fas fa-check"></i> Mengerti
                    </button>
                </div>
            </div>
        `;
        
        document.body.appendChild(tourModal);
        document.body.style.overflow = 'hidden';
        
        window.closeTourModal = function() {
            document.body.removeChild(tourModal);
            document.body.style.overflow = '';
        };
    }

    // Enhanced share functionality
    function shareImage(imageSrc, title) {
        if (navigator.share) {
            navigator.share({
                title: title,
                text: `Lihat foto "${title}" dari Gunung Tambalan`,
                url: window.location.href
            }).catch(() => {
                fallbackShare(imageSrc, title);
            });
        } else {
            fallbackShare(imageSrc, title);
        }
    }

    function fallbackShare(imageSrc, title) {
        const shareUrl = `${window.location.origin}${window.location.pathname}`;
        
        if (navigator.clipboard) {
            navigator.clipboard.writeText(shareUrl).then(() => {
                showNotification('Link halaman telah disalin ke clipboard!', 'success');
            }).catch(() => {
                showShareModal(shareUrl, title);
            });
        } else {
            showShareModal(shareUrl, title);
        }
    }

    function showShareModal(url, title) {
        const shareModal = document.createElement('div');
        shareModal.innerHTML = `
            <div style="
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                z-index: 10000;
                background: rgba(0, 0, 0, 0.8);
                display: flex;
                align-items: center;
                justify-content: center;
                backdrop-filter: blur(10px);
            ">
                <div style="
                    background: var(--white);
                    padding: 2.5rem;
                    border-radius: var(--radius-2xl);
                    max-width: 400px;
                    margin: 2rem;
                    box-shadow: var(--shadow-2xl);
                ">
                    <h3 style="margin-bottom: 1.5rem; text-align: center;">Bagikan "${title}"</h3>
                    <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                        <a href="https://wa.me/?text=${encodeURIComponent(title + ' - ' + url)}" target="_blank" style="
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                            padding: 0.75rem 1rem;
                            background: #25D366;
                            color: white;
                            text-decoration: none;
                            border-radius: var(--radius-lg);
                            font-weight: 500;
                        ">
                            <i class="fab fa-whatsapp"></i> WhatsApp
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}" target="_blank" style="
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                            padding: 0.75rem 1rem;
                            background: #1877F2;
                            color: white;
                            text-decoration: none;
                            border-radius: var(--radius-lg);
                            font-weight: 500;
                        ">
                            <i class="fab fa-facebook"></i> Facebook
                        </a>
                        <a href="https://twitter.com/intent/tweet?text=${encodeURIComponent(title)}&url=${encodeURIComponent(url)}" target="_blank" style="
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                            padding: 0.75rem 1rem;
                            background: #1DA1F2;
                            color: white;
                            text-decoration: none;
                            border-radius: var(--radius-lg);
                            font-weight: 500;
                        ">
                            <i class="fab fa-twitter"></i> Twitter
                        </a>
                    </div>
                    <button onclick="closeShareModal()" style="
                        width: 100%;
                        margin-top: 1.5rem;
                        padding: 0.75rem;
                        background: var(--neutral-100);
                        border: none;
                        border-radius: var(--radius-lg);
                        cursor: pointer;
                        font-weight: 500;
                    ">
                        Tutup
                    </button>
                </div>
            </div>
        `;
        
        document.body.appendChild(shareModal);
        document.body.style.overflow = 'hidden';
        
        window.closeShareModal = function() {
            document.body.removeChild(shareModal);
            document.body.style.overflow = '';
        };
    }

    // Enhanced notification system
    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        const icons = {
            success: 'fas fa-check-circle',
            error: 'fas fa-exclamation-circle',
            warning: 'fas fa-exclamation-triangle',
            info: 'fas fa-info-circle'
        };
        
        const colors = {
            success: 'var(--primary-emerald)',
            error: '#ef4444',
            warning: '#f59e0b',
            info: 'var(--primary-emerald)'
        };
        
        notification.innerHTML = `
            <div style="
                position: fixed;
                top: 2rem;
                right: 2rem;
                z-index: 10000;
                background: var(--white);
                color: var(--neutral-800);
                padding: 1rem 1.5rem;
                border-radius: var(--radius-lg);
                box-shadow: var(--shadow-xl);
                border-left: 4px solid ${colors[type]};
                animation: slideInRight 0.3s ease-out;
                max-width: 350px;
                display: flex;
                align-items: center;
                gap: 0.75rem;
            ">
                <i class="${icons[type]}" style="color: ${colors[type]};"></i>
                <span>${message}</span>
                <button onclick="this.parentElement.parentElement.remove()" style="
                    background: none;
                    border: none;
                    color: var(--neutral-400);
                    cursor: pointer;
                    padding: 0;
                    margin-left: auto;
                    font-size: 1.2rem;
                ">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            if (notification.parentElement) {
                notification.style.animation = 'slideInRight 0.3s ease-out reverse';
                setTimeout(() => {
                    if (notification.parentElement) {
                        document.body.removeChild(notification);
                    }
                }, 300);
            }
        }, 5000);
    }

    // Enhanced scroll animations
    document.addEventListener('DOMContentLoaded', function() {
        initializeGallery();
        
        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }, index * 100);
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        // Observe elements for animation
        const animatedElements = document.querySelectorAll('.content-card, .feature-card, .gallery-item');
        animatedElements.forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'opacity 0.8s ease-out, transform 0.8s ease-out';
            observer.observe(el);
        });

        // Enhanced stats counter animation
        const heroObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    setTimeout(animateStats, 1000);
                    heroObserver.unobserve(entry.target);
                }
            });
        });

        const heroSection = document.querySelector('.hero-section');
        if (heroSection) {
            heroObserver.observe(heroSection);
        }
    });

    // Stats animation
    function animateStats() {
        const stats = document.querySelectorAll('.stat-number');
        
        stats.forEach(stat => {
            const target = parseInt(stat.textContent.replace(/[^\d]/g, ''));
            const suffix = stat.textContent.replace(/[\d]/g, '');
            let current = 0;
            const increment = target / 50;
            
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                stat.textContent = Math.floor(current) + suffix;
            }, 40);
        });
    }

    // Keyboard navigation for lightbox
    document.addEventListener('keydown', function(e) {
        if (document.getElementById('lightbox').classList.contains('active')) {
            switch(e.key) {
                case 'Escape':
                    closeLightbox();
                    break;
                case 'ArrowLeft':
                    previousImage();
                    break;
                case 'ArrowRight':
                    nextImage();
                    break;
            }
        }
    });

    // Parallax effect for hero section
    window.addEventListener('scroll', function() {
        const scrolled = window.pageYOffset;
        const heroParticles = document.querySelector('.hero-particles');
        
        if (heroParticles && scrolled < window.innerHeight) {
            heroParticles.style.transform = `translateY(${scrolled * 0.5}px)`;
        }
    });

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

    // Error handling for images
    document.addEventListener('error', function(e) {
        if (e.target.tagName === 'IMG') {
            e.target.style.display = 'none';
            const placeholder = e.target.parentElement.querySelector('.image-placeholder');
            if (placeholder) {
                placeholder.style.display = 'flex';
            }
        }
    }, true);

    // Apply throttling to scroll events
    window.addEventListener('scroll', throttle(function() {
        const scrolled = window.pageYOffset;
        const heroParticles = document.querySelector('.hero-particles');
        
        if (heroParticles && scrolled < window.innerHeight) {
            heroParticles.style.transform = `translateY(${scrolled * 0.3}px) scale(${1 + scrolled * 0.0002})`;
        }
        
        // Navbar background on scroll
        const navbar = document.querySelector('.navbar');
        if (navbar) {
            if (scrolled > 100) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        }
    }, 16)); // ~60fps
</script>
@endpush