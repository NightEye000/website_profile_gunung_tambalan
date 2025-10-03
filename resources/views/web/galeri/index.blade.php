@extends('web.layouts.app')

@section('title', 'Galeri - Gunung Tambalan')

@push('styles')
<style>
    :root {
        --primary-emerald: #10b981;
        --primary-emerald-light: #34d399;
        --primary-emerald-dark: #059669;
        --gradient-primary: linear-gradient(135deg, #10b981, #3b82f6);
        --gradient-surface: linear-gradient(135deg, #f8fafc, #f1f5f9);
        --white: #ffffff;
        --neutral-50: #fafafa;
        --neutral-100: #f5f5f5;
        --neutral-200: #e5e5e5;
        --neutral-300: #d4d4d4;
        --neutral-400: #a3a3a3;
        --neutral-500: #737373;
        --neutral-600: #525252;
        --neutral-700: #404040;
        --neutral-800: #262626;
        --radius-lg: 12px;
        --radius-xl: 16px;
        --radius-2xl: 20px;
        --radius-full: 9999px;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        --shadow-2xl: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        --transition-normal: all 0.3s ease;
        --transition-slow: all 0.5s ease;
    }

    /* Page Hero */
    .page-hero {
        background: var(--gradient-primary);
        padding: 6rem 0 4rem;
        margin-top: -84px;
        position: relative;
        overflow: hidden;
        min-height: 50vh;
        display: flex;
        align-items: center;
    }

    .page-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, rgba(255,255,255,0.1) 25%, transparent 25%, transparent 50%, rgba(255,255,255,0.1) 50%, rgba(255,255,255,0.1) 75%, transparent 75%, transparent);
        background-size: 20px 20px;
        animation: movePattern 20s linear infinite;
    }

    @keyframes movePattern {
        0% { background-position: 0 0; }
        100% { background-position: 20px 20px; }
    }

    .page-hero-content {
        position: relative;
        z-index: 2;
        text-align: center;
        color: var(--white);
        width: 100%;
    }

    .page-title {
        font-family: 'Playfair Display', serif;
        font-size: clamp(2.5rem, 5vw, 4rem);
        font-weight: 700;
        margin-bottom: 1rem;
        text-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .page-subtitle {
        font-size: 1.25rem;
        opacity: 0.9;
        font-weight: 400;
        max-width: 600px;
        margin: 0 auto;
        line-height: 1.6;
    }

    /* Container */
    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1rem;
    }

    /* Enhanced Gallery Styles */
    .gallery-section {
        padding: 4rem 0;
        background: #f8fafc;
        min-height: 50vh;
    }

    .gallery-empty {
        text-align: center;
        padding: 4rem 2rem;
        background: var(--white);
        border-radius: var(--radius-2xl);
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--neutral-200);
        margin: 2rem 0;
    }

    .gallery-empty-icon {
        width: 120px;
        height: 120px;
        background: var(--gradient-primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 2rem;
        font-size: 3rem;
        color: var(--white);
        box-shadow: var(--shadow-lg);
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }

    .gallery-empty-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--neutral-700);
        margin-bottom: 1rem;
    }

    .gallery-empty-text {
        font-size: 1.1rem;
        color: var(--neutral-500);
        max-width: 400px;
        margin: 0 auto;
        line-height: 1.6;
    }

    /* Modern Carousel */
    .carousel-container {
        max-width: 1000px;
        margin: 0 auto;
        position: relative;
        border-radius: var(--radius-2xl);
        overflow: hidden;
        box-shadow: var(--shadow-2xl);
        background: var(--white);
    }

    .carousel-track {
        display: flex;
        transition: transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        height: 500px;
    }

    .carousel-slide {
        flex-shrink: 0;
        width: 100%;
        position: relative;
        height: 100%;
    }

    .carousel-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .carousel-caption {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(transparent, rgba(0, 0, 0, 0.8));
        color: var(--white);
        padding: 3rem 2rem 2rem;
        font-size: 1.25rem;
        font-weight: 500;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
    }

    /* Navigation Buttons */
    .carousel-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 100%;
        display: flex;
        justify-content: space-between;
        padding: 0 1.5rem;
        pointer-events: none;
        z-index: 10;
    }

    .nav-button {
        background: rgba(255, 255, 255, 0.9);
        border: none;
        width: 56px;
        height: 56px;
        border-radius: 50%;
        font-size: 1.5rem;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition-normal);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary-emerald);
        box-shadow: var(--shadow-lg);
        pointer-events: auto;
        backdrop-filter: blur(10px);
    }

    .nav-button:hover {
        background: var(--white);
        transform: scale(1.1);
        box-shadow: var(--shadow-xl);
    }

    .nav-button:active {
        transform: scale(0.95);
    }

    .nav-button.is-hidden {
        opacity: 0;
        visibility: hidden;
        transform: scale(0.8);
    }

    /* Dots Indicator */
    .dots-container {
        position: absolute;
        bottom: 1.5rem;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 0.75rem;
        padding: 1rem 1.5rem;
        background: rgba(255, 255, 255, 0.9);
        border-radius: var(--radius-full);
        backdrop-filter: blur(10px);
        box-shadow: var(--shadow-md);
        z-index: 10;
    }

    .dot {
        width: 12px;
        height: 12px;
        background: var(--neutral-300);
        border-radius: 50%;
        cursor: pointer;
        transition: var(--transition-normal);
        position: relative;
    }

    .dot::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: var(--primary-emerald);
        opacity: 0;
        transition: var(--transition-normal);
    }

    .dot.active {
        background: var(--primary-emerald);
        transform: scale(1.2);
    }

    .dot:hover::before {
        opacity: 0.2;
    }

    /* Gallery Grid Alternative */
    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        margin-top: 3rem;
    }

    .gallery-item {
        background: var(--white);
        border-radius: var(--radius-xl);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--neutral-200);
        transition: var(--transition-normal);
        cursor: pointer;
        height: 350px;
        display: flex;
        flex-direction: column;
    }

    .gallery-item:hover {
        transform: translateY(-8px);
        box-shadow: var(--shadow-2xl);
        border-color: var(--primary-emerald-light);
    }

    .gallery-item-image {
        width: 100%;
        height: 250px;
        object-fit: cover;
        transition: var(--transition-slow);
        flex-shrink: 0;
    }

    .gallery-item:hover .gallery-item-image {
        transform: scale(1.05);
    }

    .gallery-item-content {
        padding: 1.5rem;
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .gallery-item-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--neutral-800);
        margin-bottom: 0.5rem;
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .gallery-item-meta {
        font-size: 0.9rem;
        color: var(--neutral-500);
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-top: auto;
    }

    /* View Toggle */
    .view-toggle {
        display: flex;
        justify-content: center;
        margin-bottom: 3rem;
        gap: 0.5rem;
        padding: 0.5rem;
        background: var(--white);
        border-radius: var(--radius-full);
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--neutral-200);
        width: fit-content;
        margin-left: auto;
        margin-right: auto;
    }

    .view-toggle-btn {
        padding: 0.75rem 1.5rem;
        border: none;
        background: transparent;
        color: var(--neutral-600);
        border-radius: var(--radius-full);
        cursor: pointer;
        transition: var(--transition-normal);
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .view-toggle-btn.active {
        background: var(--gradient-primary);
        color: var(--white);
        box-shadow: var(--shadow-md);
    }

    .view-toggle-btn:hover:not(.active) {
        background: var(--neutral-100);
        color: var(--neutral-700);
    }

    /* Lightbox Styles */
    .lightbox-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.9);
        backdrop-filter: blur(10px);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
        padding: 2rem;
        box-sizing: border-box;
    }

    .lightbox-overlay.active {
        opacity: 1;
    }

    .lightbox-container {
        position: relative;
        max-width: 95vw;
        max-height: 95vh;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .lightbox-image {
        max-width: 100%;
        max-height: 75vh;
        object-fit: contain;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-2xl);
    }

    .lightbox-caption {
        color: var(--white);
        font-size: 1.25rem;
        font-weight: 500;
        margin-top: 1rem;
        padding: 0 2rem;
        max-width: 600px;
        line-height: 1.4;
    }

    .lightbox-close {
        position: absolute;
        top: -3rem;
        right: 0;
        background: rgba(255, 255, 255, 0.2);
        border: none;
        color: var(--white);
        width: 48px;
        height: 48px;
        border-radius: 50%;
        font-size: 1.25rem;
        cursor: pointer;
        transition: var(--transition-normal);
        backdrop-filter: blur(10px);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .lightbox-close:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: scale(1.1);
    }

    .lightbox-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: calc(100% + 120px);
        left: -60px;
        display: flex;
        justify-content: space-between;
        pointer-events: none;
    }

    .lightbox-prev,
    .lightbox-next {
        background: rgba(255, 255, 255, 0.2);
        border: none;
        color: var(--white);
        width: 48px;
        height: 48px;
        border-radius: 50%;
        font-size: 1.25rem;
        cursor: pointer;
        transition: var(--transition-normal);
        backdrop-filter: blur(10px);
        pointer-events: auto;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .lightbox-prev:hover,
    .lightbox-next:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: scale(1.1);
    }

    /* Pagination wrapper */
    .pagination-wrapper {
        margin-top: 4rem;
        display: flex;
        justify-content: center;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .page-hero {
            padding: 5rem 0 3rem;
            margin-top: -60px;
        }

        .page-title {
            font-size: 2.5rem;
        }

        .page-subtitle {
            font-size: 1.1rem;
            padding: 0 1rem;
        }

        .carousel-container {
            border-radius: var(--radius-xl);
            margin: 0 0.5rem;
        }

        .carousel-track {
            height: 350px;
        }

        .carousel-image {
            height: 350px;
        }

        .carousel-caption {
            font-size: 1rem;
            padding: 2rem 1.5rem 1.5rem;
        }

        .nav-button {
            width: 48px;
            height: 48px;
            font-size: 1.25rem;
        }

        .carousel-nav {
            padding: 0 1rem;
        }

        .dots-container {
            padding: 0.75rem 1rem;
            bottom: 1rem;
        }

        .dot {
            width: 10px;
            height: 10px;
        }

        .gallery-grid {
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .gallery-item {
            height: 320px;
        }

        .gallery-item-image {
            height: 200px;
        }

        .gallery-item-content {
            padding: 1rem;
        }

        /* Lightbox mobile adjustments */
        .lightbox-overlay {
            padding: 1rem;
        }

        .lightbox-image {
            max-height: 70vh;
        }

        .lightbox-caption {
            font-size: 1rem;
            padding: 0 1rem;
        }

        .lightbox-close {
            top: -2.5rem;
            width: 40px;
            height: 40px;
            font-size: 1rem;
        }

        .lightbox-nav {
            width: calc(100% + 80px);
            left: -40px;
        }

        .lightbox-prev,
        .lightbox-next {
            width: 40px;
            height: 40px;
            font-size: 1rem;
        }
    }

    @media (max-width: 480px) {
        .carousel-track {
            height: 280px;
        }

        .carousel-image {
            height: 280px;
        }

        .carousel-caption {
            font-size: 0.95rem;
            padding: 1.5rem 1rem 1rem;
        }

        .view-toggle {
            margin: 0 1rem 2rem;
            width: calc(100% - 2rem);
        }

        .gallery-grid {
            grid-template-columns: 1fr;
            margin: 0 1rem;
        }
    }

    /* Error handling styles */
    .image-placeholder {
        width: 100%;
        height: 100%;
        background: var(--neutral-100);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--neutral-400);
        font-size: 3rem;
    }
</style>
@endpush

@section('content')
<div class="page-hero">
    <div class="container">
        <div class="page-hero-content">
            <h1 class="page-title">Galeri Foto</h1>
            <p class="page-subtitle">Dokumentasi keindahan dan aktivitas Desa Gunung Tambalan</p>
        </div>
    </div>
</div>

<div class="gallery-section">
    <div class="container">
        @if($semuaGaleri->isEmpty())
            <div class="gallery-empty">
                <div class="gallery-empty-icon">
                    <i class="fas fa-camera"></i>
                </div>
                <h3 class="gallery-empty-title">Galeri Masih Kosong</h3>
                <p class="gallery-empty-text">
                    Kami sedang mengumpulkan foto-foto terbaik dari keindahan dan aktivitas di Desa Gunung Tambalan. 
                    Silakan kembali lagi nanti untuk melihat dokumentasi terbaru kami.
                </p>
            </div>
        @else
            <!-- View Toggle -->
            <div class="view-toggle">
                <button class="view-toggle-btn active" data-view="carousel">
                    <i class="fas fa-play"></i>
                    Slideshow
                </button>
                <button class="view-toggle-btn" data-view="grid">
                    <i class="fas fa-th"></i>
                    Grid
                </button>
            </div>

            <!-- Carousel View -->
            <div class="carousel-container" id="carousel-view">
                <div class="carousel-track" id="carousel-track">
                    @foreach($semuaGaleri as $foto)
                        <div class="carousel-slide">
                            @if($foto->gambar && file_exists(public_path('storage/' . $foto->gambar)))
                                <img src="{{ asset('storage/' . $foto->gambar) }}"
                                     alt="{{ $foto->judul ?? 'Foto galeri' }}"
                                     class="carousel-image"
                                     loading="lazy"
                                     onerror="this.outerHTML='<div class=&quot;image-placeholder&quot;><i class=&quot;fas fa-image&quot;></i></div>'">
                            @else
                                <div class="image-placeholder">
                                    <i class="fas fa-image"></i>
                                </div>
                            @endif
                            @if($foto->judul)
                                <div class="carousel-caption">
                                    {{ $foto->judul }}
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
                
                @if($semuaGaleri->count() > 1)
                    <div class="carousel-nav">
                        <button class="nav-button prev-button" aria-label="Foto Sebelumnya">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button class="nav-button next-button" aria-label="Foto Selanjutnya">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>

                    <div class="dots-container" id="dots-container">
                        @foreach($semuaGaleri as $index => $foto)
                            <div class="dot @if($index === 0) active @endif" 
                                 data-slide-index="{{ $index }}"
                                 aria-label="Foto {{ $index + 1 }}"></div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Grid View -->
            <div class="gallery-grid" id="grid-view" style="display: none;">
                @foreach($semuaGaleri as $foto)
                    <div class="gallery-item" onclick="openLightbox({{ $loop->index }})">
                        @if($foto->gambar && file_exists(public_path('storage/' . $foto->gambar)))
                            <img src="{{ asset('storage/' . $foto->gambar) }}"
                                 alt="{{ $foto->judul ?? 'Foto galeri' }}"
                                 class="gallery-item-image"
                                 loading="lazy"
                                 onerror="this.outerHTML='<div class=&quot;image-placeholder&quot;><i class=&quot;fas fa-image&quot;></i></div>'">
                        @else
                            <div class="image-placeholder">
                                <i class="fas fa-image"></i>
                            </div>
                        @endif
                        <div class="gallery-item-content">
                            <h4 class="gallery-item-title">{{ $foto->judul ?? 'Foto Galeri' }}</h4>
                            <div class="gallery-item-meta">
                                <i class="fas fa-calendar"></i>
                                <span>{{ optional($foto->tanggal_acara)->isoFormat('D MMMM Y') ?? 'Tanggal tidak tersedia' }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if(method_exists($semuaGaleri, 'links'))
                <div class="pagination-wrapper">
                    {{ $semuaGaleri->links() }}
                </div>
            @endif
        @endif
    </div>
</div>

<!-- Lightbox Modal -->
<div class="lightbox-overlay" id="lightbox-overlay" style="display: none;">
    <div class="lightbox-container">
        <button class="lightbox-close" onclick="closeLightbox()" aria-label="Tutup lightbox">
            <i class="fas fa-times"></i>
        </button>
        <img src="" alt="" class="lightbox-image" id="lightbox-image">
        <div class="lightbox-caption" id="lightbox-caption"></div>
        <div class="lightbox-nav">
            <button class="lightbox-prev" onclick="prevLightbox()" aria-label="Foto sebelumnya">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button class="lightbox-next" onclick="nextLightbox()" aria-label="Foto selanjutnya">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize elements with null checks
    const track = document.getElementById('carousel-track');
    const slides = track ? Array.from(track.children) : [];
    const nextButton = document.querySelector('.next-button');
    const prevButton = document.querySelector('.prev-button');
    const dotsContainer = document.getElementById('dots-container');
    const dots = dotsContainer ? Array.from(dotsContainer.children) : [];

    let currentSlideIndex = 0;
    let totalSlides = slides.length;
    let autoPlayInterval;

    // View toggle functionality
    const viewToggleBtns = document.querySelectorAll('.view-toggle-btn');
    const carouselView = document.getElementById('carousel-view');
    const gridView = document.getElementById('grid-view');

    viewToggleBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const view = this.dataset.view;
            
            // Update active button
            viewToggleBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            // Switch views with smooth transition
            if (view === 'carousel') {
                if (carouselView) carouselView.style.display = 'block';
                if (gridView) gridView.style.display = 'none';
                startAutoPlay();
            } else {
                if (carouselView) carouselView.style.display = 'none';
                if (gridView) gridView.style.display = 'grid';
                stopAutoPlay();
            }
        });
    });

    // Carousel functions
    const updateCarousel = (targetIndex) => {
        if (!track || totalSlides === 0) return;
        
        // Ensure index is within bounds
        targetIndex = Math.max(0, Math.min(targetIndex, totalSlides - 1));
        
        const slideWidth = slides[0] ? slides[0].offsetWidth : 0;
        const newTranslate = -targetIndex * slideWidth;
        track.style.transform = `translateX(${newTranslate}px)`;
        
        // Update dots
        dots.forEach((dot, index) => {
            if (dot) {
                dot.classList.toggle('active', index === targetIndex);
            }
        });

        // Update navigation buttons visibility
        if (prevButton) {
            prevButton.classList.toggle('is-hidden', targetIndex === 0);
        }
        if (nextButton) {
            nextButton.classList.toggle('is-hidden', targetIndex === totalSlides - 1);
        }

        currentSlideIndex = targetIndex;
    };

    // Navigation event listeners
    nextButton?.addEventListener('click', () => {
        if (currentSlideIndex < totalSlides - 1) {
            updateCarousel(currentSlideIndex + 1);
        }
    });

    prevButton?.addEventListener('click', () => {
        if (currentSlideIndex > 0) {
            updateCarousel(currentSlideIndex - 1);
        }
    });

    // Dots event listener
    dotsContainer?.addEventListener('click', (e) => {
        const targetDot = e.target.closest('.dot');
        if (targetDot && targetDot.dataset.slideIndex) {
            const targetIndex = parseInt(targetDot.dataset.slideIndex);
            if (!isNaN(targetIndex)) {
                updateCarousel(targetIndex);
            }
        }
    });

    // Keyboard navigation
    document.addEventListener('keydown', (e) => {
        const isCarouselActive = carouselView && carouselView.style.display !== 'none';
        const isLightboxActive = document.getElementById('lightbox-overlay')?.style.display !== 'none';
        
        if (isCarouselActive && !isLightboxActive) {
            if (e.key === 'ArrowLeft' && currentSlideIndex > 0) {
                updateCarousel(currentSlideIndex - 1);
            } else if (e.key === 'ArrowRight' && currentSlideIndex < totalSlides - 1) {
                updateCarousel(currentSlideIndex + 1);
            }
        }
    });

    // Auto-play functionality
    const startAutoPlay = () => {
        if (totalSlides <= 1) return;
        
        stopAutoPlay(); // Clear any existing interval
        autoPlayInterval = setInterval(() => {
            const nextIndex = currentSlideIndex === totalSlides - 1 ? 0 : currentSlideIndex + 1;
            updateCarousel(nextIndex);
        }, 5000);
    };

  const stopAutoPlay = () => {
        if (autoPlayInterval) {
            clearInterval(autoPlayInterval);
            autoPlayInterval = null;
        }
    };

    // Pause auto-play on hover
    const carouselContainer = document.querySelector('.carousel-container');
    carouselContainer?.addEventListener('mouseenter', stopAutoPlay);
    carouselContainer?.addEventListener('mouseleave', () => {
        const isCarouselActive = carouselView && carouselView.style.display !== 'none';
        if (isCarouselActive) {
            startAutoPlay();
        }
    });

    // Touch/swipe support for mobile
    let touchStartX = 0;
    let touchEndX = 0;

    const handleTouchStart = (e) => {
        touchStartX = e.changedTouches[0].screenX;
    };

    const handleTouchEnd = (e) => {
        touchEndX = e.changedTouches[0].screenX;
        handleSwipe();
    };

    const handleSwipe = () => {
        const swipeThreshold = 50;
        const diff = touchStartX - touchEndX;

        if (Math.abs(diff) > swipeThreshold) {
            if (diff > 0 && currentSlideIndex < totalSlides - 1) {
                // Swipe left - next slide
                updateCarousel(currentSlideIndex + 1);
            } else if (diff < 0 && currentSlideIndex > 0) {
                // Swipe right - previous slide
                updateCarousel(currentSlideIndex - 1);
            }
        }
    };

    // Add touch event listeners
    carouselContainer?.addEventListener('touchstart', handleTouchStart, { passive: true });
    carouselContainer?.addEventListener('touchend', handleTouchEnd, { passive: true });

    // Initialize carousel
    if (totalSlides > 0) {
        updateCarousel(0);
        
        // Start auto-play if carousel view is active
        const isCarouselActive = carouselView && carouselView.style.display !== 'none';
        if (isCarouselActive) {
            startAutoPlay();
        }
    }

    // Window resize handler to recalculate carousel position
    window.addEventListener('resize', () => {
        if (track && totalSlides > 0) {
            updateCarousel(currentSlideIndex);
        }
    });
});

// Lightbox functionality
let lightboxImages = [];
let currentLightboxIndex = 0;

// Initialize lightbox data
document.addEventListener('DOMContentLoaded', function() {
    // Collect all gallery images for lightbox
    const galleryItems = document.querySelectorAll('.gallery-item img, .carousel-image');
    lightboxImages = Array.from(galleryItems).map(img => ({
        src: img.src,
        alt: img.alt,
        title: img.closest('.gallery-item')?.querySelector('.gallery-item-title')?.textContent || 
               img.closest('.carousel-slide')?.querySelector('.carousel-caption')?.textContent || 
               img.alt
    })).filter(item => item.src && !item.src.includes('image-placeholder'));
});

function openLightbox(index = 0) {
    const overlay = document.getElementById('lightbox-overlay');
    const image = document.getElementById('lightbox-image');
    const caption = document.getElementById('lightbox-caption');
    
    if (!overlay || !image || !caption || lightboxImages.length === 0) return;
    
    currentLightboxIndex = Math.max(0, Math.min(index, lightboxImages.length - 1));
    const currentImage = lightboxImages[currentLightboxIndex];
    
    image.src = currentImage.src;
    image.alt = currentImage.alt;
    caption.textContent = currentImage.title;
    
    // Show lightbox with animation
    overlay.style.display = 'flex';
    setTimeout(() => {
        overlay.classList.add('active');
    }, 10);
    
    // Prevent body scroll
    document.body.style.overflow = 'hidden';
    
    // Update navigation button visibility
    updateLightboxNavigation();
}

function closeLightbox() {
    const overlay = document.getElementById('lightbox-overlay');
    if (!overlay) return;
    
    overlay.classList.remove('active');
    setTimeout(() => {
        overlay.style.display = 'none';
    }, 300);
    
    // Restore body scroll
    document.body.style.overflow = '';
}

function nextLightbox() {
    if (currentLightboxIndex < lightboxImages.length - 1) {
        openLightbox(currentLightboxIndex + 1);
    }
}

function prevLightbox() {
    if (currentLightboxIndex > 0) {
        openLightbox(currentLightboxIndex - 1);
    }
}

function updateLightboxNavigation() {
    const prevBtn = document.querySelector('.lightbox-prev');
    const nextBtn = document.querySelector('.lightbox-next');
    
    if (prevBtn) {
        prevBtn.style.display = currentLightboxIndex === 0 ? 'none' : 'flex';
    }
    if (nextBtn) {
        nextBtn.style.display = currentLightboxIndex === lightboxImages.length - 1 ? 'none' : 'flex';
    }
}

// Lightbox keyboard navigation
document.addEventListener('keydown', function(e) {
    const overlay = document.getElementById('lightbox-overlay');
    const isLightboxActive = overlay && overlay.style.display !== 'none';
    
    if (!isLightboxActive) return;
    
    switch(e.key) {
        case 'Escape':
            closeLightbox();
            break;
        case 'ArrowLeft':
            e.preventDefault();
            prevLightbox();
            break;
        case 'ArrowRight':
            e.preventDefault();
            nextLightbox();
            break;
    }
});

// Close lightbox when clicking overlay (but not the image or container)
document.getElementById('lightbox-overlay')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeLightbox();
    }
});

// Enhanced image loading with better error handling
function handleImageError(img) {
    const placeholder = document.createElement('div');
    placeholder.className = 'image-placeholder';
    placeholder.innerHTML = '<i class="fas fa-image"></i>';
    
    if (img.parentNode) {
        img.parentNode.replaceChild(placeholder, img);
    }
}

// Progressive image loading for better performance
function setupLazyLoading() {
    const images = document.querySelectorAll('img[loading="lazy"]');
    
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    if (img.dataset.src) {
                        img.src = img.dataset.src;
                        img.removeAttribute('data-src');
                    }
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });
        
        images.forEach(img => imageObserver.observe(img));
    }
}

// Initialize lazy loading
document.addEventListener('DOMContentLoaded', setupLazyLoading);

// Smooth scroll behavior for pagination
function smoothScrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}

// Add click handler for pagination links
document.addEventListener('click', function(e) {
    if (e.target.closest('.pagination')) {
        setTimeout(smoothScrollToTop, 100);
    }
});

// Performance optimization: Debounce resize events
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Debounced resize handler
const debouncedResize = debounce(() => {
    const track = document.getElementById('carousel-track');
    const slides = track ? Array.from(track.children) : [];
    
    if (track && slides.length > 0) {
        // Recalculate carousel position on resize
        const slideWidth = slides[0].offsetWidth;
        const newTranslate = -currentSlideIndex * slideWidth;
        track.style.transform = `translateX(${newTranslate}px)`;
    }
}, 250);

window.addEventListener('resize', debouncedResize);

// Accessibility improvements
document.addEventListener('DOMContentLoaded', function() {
    // Add ARIA labels and roles
    const carousel = document.querySelector('.carousel-container');
    if (carousel) {
        carousel.setAttribute('role', 'region');
        carousel.setAttribute('aria-label', 'Galeri foto slideshow');
    }
    
    const track = document.getElementById('carousel-track');
    if (track) {
        track.setAttribute('role', 'group');
        track.setAttribute('aria-live', 'polite');
    }
    
    // Add slide numbers for screen readers
    const slides = document.querySelectorAll('.carousel-slide');
    slides.forEach((slide, index) => {
        slide.setAttribute('aria-label', `Foto ${index + 1} dari ${slides.length}`);
    });
});

// Initialize everything when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    // Add loading animation for images
    const images = document.querySelectorAll('.carousel-image, .gallery-item-image');
    images.forEach(img => {
        img.addEventListener('load', function() {
            this.style.opacity = '1';
        });
        
        img.addEventListener('error', function() {
            handleImageError(this);
        });
        
        // Set initial opacity for smooth loading
        img.style.opacity = '0';
        img.style.transition = 'opacity 0.3s ease';
    });
});
</script>
