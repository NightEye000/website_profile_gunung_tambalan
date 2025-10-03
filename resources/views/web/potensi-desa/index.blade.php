@extends('web.layouts.app')

@section('title', 'Potensi Desa - Gunung Tambalan')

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
        --neutral-400: #a3a3a3;
        --neutral-500: #737373;
        --neutral-600: #525252;
        --neutral-700: #404040;
        --neutral-800: #262626;
        --radius-md: 8px;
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
        min-height: 60vh;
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
        text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
    }

    .page-subtitle {
        font-size: 1.25rem;
        opacity: 0.9;
        font-weight: 400;
        max-width: 600px;
        margin: 0 auto;
        line-height: 1.6;
    }

    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Content Section */
    .content-section {
        padding: 4rem 0;
        background: #f8fafc;
        min-height: 50vh;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1rem;
    }

    .section-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .section-title {
        font-family: 'Playfair Display', serif;
        font-size: 2.5rem;
        font-weight: 600;
        color: var(--neutral-800);
        margin-bottom: 1rem;
    }

    .section-description {
        font-size: 1.1rem;
        color: var(--neutral-600);
        max-width: 700px;
        margin: 0 auto;
        line-height: 1.7;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: var(--white);
        border-radius: var(--radius-2xl);
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--neutral-200);
        margin: 2rem 0;
    }

    .empty-state-icon {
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

    .empty-state-title {
        font-size: 1.75rem;
        font-weight: 600;
        color: var(--neutral-700);
        margin-bottom: 1rem;
    }

    .empty-state-text {
        font-size: 1.1rem;
        color: var(--neutral-500);
        max-width: 500px;
        margin: 0 auto;
        line-height: 1.6;
    }

    /* Enhanced Card Grid */
    .potensi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 2rem;
        margin-top: 2rem;
    }

    .potensi-card {
        background: var(--white);
        border-radius: var(--radius-2xl);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--neutral-200);
        transition: var(--transition-normal);
        position: relative;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .potensi-card:hover {
        transform: translateY(-8px);
        box-shadow: var(--shadow-2xl);
        border-color: var(--primary-emerald-light);
    }

    .potensi-card-image-container {
        position: relative;
        overflow: hidden;
        height: 250px;
        background: var(--neutral-100);
    }

    .potensi-card-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: var(--transition-slow);
    }

    .potensi-card:hover .potensi-card-image {
        transform: scale(1.1);
    }

    .potensi-card-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.8), rgba(59, 130, 246, 0.8));
        opacity: 0;
        transition: var(--transition-normal);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .potensi-card:hover .potensi-card-overlay {
        opacity: 1;
    }

    .potensi-card-overlay-icon {
        color: var(--white);
        font-size: 2.5rem;
        transform: scale(0.8);
        transition: var(--transition-normal);
    }

    .potensi-card:hover .potensi-card-overlay-icon {
        transform: scale(1);
    }

    .potensi-card-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--neutral-400);
        font-size: 3rem;
        background: var(--neutral-50);
        height: 100%;
    }

    .potensi-card-content {
        padding: 2rem;
        display: flex;
        flex-direction: column;
        height: calc(100% - 250px);
    }

    .potensi-card-category {
        display: inline-block;
        background: var(--gradient-primary);
        color: var(--white);
        padding: 0.5rem 1rem;
        border-radius: var(--radius-full);
        font-size: 0.85rem;
        font-weight: 500;
        margin-bottom: 1rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        align-self: flex-start;
    }

    .potensi-card-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--neutral-800);
        margin-bottom: 1rem;
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        flex-grow: 0;
    }

    .potensi-card-description {
        font-size: 1rem;
        color: var(--neutral-600);
        line-height: 1.6;
        margin-bottom: 1.5rem;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        flex-grow: 1;
    }

    .potensi-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: auto;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .potensi-card-meta {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.9rem;
        color: var(--neutral-500);
    }

    .potensi-card-link {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--primary-emerald);
        text-decoration: none;
        font-weight: 600;
        font-size: 0.95rem;
        transition: var(--transition-normal);
        padding: 0.75rem 1.5rem;
        border-radius: var(--radius-full);
        border: 2px solid var(--primary-emerald);
        background: transparent;
        white-space: nowrap;
    }

    .potensi-card-link:hover {
        background: var(--primary-emerald);
        color: var(--white);
        transform: translateX(4px);
    }

    .potensi-card-link i {
        transition: var(--transition-normal);
    }

    .potensi-card-link:hover i {
        transform: translateX(4px);
    }

    /* Filter and Search */
    .filter-section {
        background: var(--white);
        padding: 2rem;
        border-radius: var(--radius-xl);
        margin-bottom: 3rem;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--neutral-200);
    }

    .filter-row {
        display: flex;
        gap: 1rem;
        align-items: center;
        flex-wrap: wrap;
    }

    .search-input {
        flex: 1;
        min-width: 300px;
        padding: 1rem 1.5rem;
        border: 2px solid var(--neutral-200);
        border-radius: var(--radius-full);
        font-size: 1rem;
        transition: var(--transition-normal);
        background: var(--neutral-50);
    }

    .search-input:focus {
        outline: none;
        border-color: var(--primary-emerald);
        background: var(--white);
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
    }

    .filter-select {
        padding: 1rem 1.5rem;
        border: 2px solid var(--neutral-200);
        border-radius: var(--radius-full);
        font-size: 1rem;
        background: var(--white);
        color: var(--neutral-700);
        cursor: pointer;
        transition: var(--transition-normal);
        min-width: 180px;
    }

    .filter-select:focus {
        outline: none;
        border-color: var(--primary-emerald);
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
    }

    /* Stats Section */
    .stats-section {
        background: var(--white);
        padding: 3rem 2rem;
        border-radius: var(--radius-2xl);
        margin-bottom: 3rem;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--neutral-200);
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 2rem;
    }

    .stat-item {
        text-align: center;
        padding: 1.5rem;
        border-radius: var(--radius-xl);
        background: var(--gradient-surface);
        border: 1px solid var(--neutral-100);
        transition: var(--transition-normal);
    }

    .stat-item:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-lg);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        background: var(--gradient-primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 1.5rem;
        color: var(--white);
        box-shadow: var(--shadow-md);
    }

    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        color: var(--primary-emerald);
        margin-bottom: 0.5rem;
    }

    .stat-label {
        font-size: 1rem;
        color: var(--neutral-600);
        font-weight: 500;
    }

    /* Animate on scroll utility */
    .animate-on-scroll {
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.8s ease-out;
    }

    .animate-on-scroll.animated {
        opacity: 1;
        transform: translateY(0);
    }

    /* Pagination Styles */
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

        .potensi-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }

        .filter-row {
            flex-direction: column;
            align-items: stretch;
        }

        .search-input {
            min-width: auto;
        }

        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        .stat-item {
            padding: 1rem;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            font-size: 1.25rem;
        }

        .stat-number {
            font-size: 1.5rem;
        }

        .potensi-card-footer {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }

        .potensi-card-link {
            align-self: stretch;
            justify-content: center;
        }
    }

    @media (max-width: 480px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .potensi-card-content {
            padding: 1.5rem;
        }

        .filter-section {
            padding: 1.5rem;
        }

        .page-hero {
            padding: 4rem 0 2rem;
        }
    }

    /* Scroll to top button */
    .scroll-to-top-btn {
        position: fixed;
        bottom: 2rem;
        right: 2rem;
        width: 56px;
        height: 56px;
        background: var(--gradient-primary);
        border: none;
        border-radius: 50%;
        color: var(--white);
        font-size: 1.25rem;
        cursor: pointer;
        box-shadow: var(--shadow-lg);
        transition: var(--transition-normal);
        z-index: 1000;
        opacity: 0;
        transform: translateY(20px);
        pointer-events: none;
    }

    .scroll-to-top-btn.visible {
        opacity: 1;
        transform: translateY(0);
        pointer-events: auto;
    }

    .scroll-to-top-btn:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-xl);
    }

    /* Error states */
    .error-message {
        background: #fee2e2;
        border: 1px solid #fecaca;
        color: #dc2626;
        padding: 1rem 1.5rem;
        border-radius: var(--radius-xl);
        margin: 1rem 0;
        text-align: center;
        font-weight: 500;
    }

    /* Utility classes */
    .fade-in {
        opacity: 0;
        animation: fadeIn 0.6s ease-out forwards;
    }

    @keyframes fadeIn {
        to { opacity: 1; }
    }

    .fade-in-delayed {
        opacity: 0;
        animation: fadeIn 0.6s ease-out 0.3s forwards;
    }

    /* Fix for card height consistency */
    .potensi-card {
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .potensi-card-content {
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .potensi-card-description {
        flex: 1;
    }
    .modal {
        display: none; /* Hidden by default */
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0,0,0,0.6);
        justify-content: center;
        align-items: center;
        padding: 2rem;
    }

    .modal-content {
        background-color: #fff;
        padding: 2.5rem;
        border-radius: 20px;
        box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        max-width: 900px;
        width: 100%;
        position: relative;
        transform: translateY(-50px) scale(0.95);
        opacity: 0;
        transition: transform 0.4s ease-out, opacity 0.4s ease-out;
        max-height: 90vh;
        overflow-y: auto;
    }

    .modal.show {
        display: flex;
    }
    
    .modal.show .modal-content {
        transform: translateY(0) scale(1);
        opacity: 1;
    }

    .close-btn {
        color: #aaa;
        position: absolute;
        top: 1.5rem;
        right: 1.5rem;
        font-size: 2rem;
        font-weight: bold;
        cursor: pointer;
        transition: color 0.3s ease;
    }

    .close-btn:hover,
    .close-btn:focus {
        color: #333;
    }

    .modal-image {
        width: 100%;
        height: auto;
        max-height: 400px;
        object-fit: cover;
        border-radius: 12px;
        margin-bottom: 2rem;
    }

    .modal-title {
        font-size: 2.25rem;
        font-weight: 700;
        color: var(--neutral-800);
        margin-bottom: 1rem;
    }

    .modal-description {
        text-align: justify;
        font-size: 1.1rem;
        line-height: 1.8;
        color: var(--neutral-600);
    }
</style>
@endpush

@section('content')
<div class="page-hero">
    <div class="container">
        <div class="page-hero-content">
            <h1 class="page-title">Potensi Desa</h1>
            <p class="page-subtitle">
                Jelajahi kekayaan dan potensi unggulan yang dimiliki oleh Desa Gunung Tambalan
            </p>
        </div>
    </div>
</div>

<div class="content-section">
    <div class="container">
        @if($semuaPotensi->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="fas fa-seedling"></i>
                </div>
                <h3 class="empty-state-title">Potensi Desa Sedang Dikembangkan</h3>
                <p class="empty-state-text">
                    Kami sedang menyiapkan informasi lengkap tentang berbagai potensi unggulan yang dimiliki 
                    Desa Gunung Tambalan. Silakan kembali lagi nanti untuk melihat update terbaru.
                </p>
            </div>
        @else
            <div class="stats-section">
                <div class="stats-grid">
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-leaf"></i>
                        </div>
                        <div class="stat-number">{{ $semuaPotensi->count() }}</div>
                        <div class="stat-label">Total Potensi</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-mountain"></i>
                        </div>
                        <div class="stat-number">100%</div>
                        <div class="stat-label">Natural</div>
                    </div>
                </div>
            </div>

            <div class="filter-section">
                <div class="filter-row">
                    <input type="text" 
                           class="search-input" 
                           placeholder="🔍 Cari potensi desa..."
                           id="searchInput">
                </div>
            </div>

            <div class="potensi-grid" id="potensi-grid">
                @foreach($semuaPotensi as $index => $potensi)
                    <article class="potensi-card" 
                             data-potensi-id="{{ $potensi->id }}"> 
                        <div class="potensi-card-image-container">
                            @if($potensi->foto && file_exists(public_path('storage/' . $potensi->foto)))
                                <img src="{{ asset('storage/' . $potensi->foto) }}" 
                                     alt="{{ $potensi->judul }}" 
                                     class="potensi-card-image"
                                     loading="lazy"
                                     onerror="this.parentElement.innerHTML='<div class=&quot;potensi-card-placeholder&quot;><i class=&quot;fas fa-image&quot;></i></div>'">
                            @else
                                <div class="potensi-card-placeholder">
                                    <i class="fas fa-image"></i>
                                </div>
                            @endif
                            <div class="potensi-card-overlay">
                                <i class="fas fa-eye potensi-card-overlay-icon"></i>
                            </div>
                        </div>
                        
                        <div class="potensi-card-content">
                            <span class="potensi-card-category">
                                {{ $potensi->kategori ?? 'Umum' }}
                            </span>
                            
                            <h3 class="potensi-card-title">{{ $potensi->judul ?? 'Tanpa Judul' }}</h3>
                            
                                <p class="potensi-card-description" 
                                data-full-description="{!! $potensi->deskripsi ?? 'Tidak ada deskripsi tersedia.' !!}">
                                    {{ Str::limit(strip_tags($potensi->deskripsi ?? 'Tidak ada deskripsi tersedia.'), 120) }}
                                </p>

                            
                            <div class="potensi-card-footer">
                                <div class="potensi-card-meta">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span>{{ optional($potensi->created_at)->format('d M Y') ?? 'Tanggal tidak tersedia' }}</span>
                                </div>
                                
                                <button class="potensi-card-link open-modal" data-potensi-id="{{ $potensi->id }}">
                                    Lihat Selengkapnya
                                    <i class="fas fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            @if(method_exists($semuaPotensi, 'links'))
                <div class="pagination-wrapper">
                    {{ $semuaPotensi->links() }}
                </div>
            @endif
        @endif
    </div>
</div>

<button id="scrollToTopBtn" class="scroll-to-top-btn" onclick="scrollToTop()" title="Kembali ke atas">
    <i class="fas fa-chevron-up"></i>
</button>

<div id="potensiModal" class="modal">
    <div class="modal-content">
        <span class="close-btn">&times;</span>
        <div id="modal-body">
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const potensiGrid = document.getElementById('potensi-grid');
    const scrollToTopBtn = document.getElementById('scrollToTopBtn');
    const modal = document.getElementById('potensiModal');
    const modalBody = document.getElementById('modal-body');
    const closeModalBtn = document.querySelector('.close-btn');
    
    const cards = potensiGrid ? Array.from(potensiGrid.querySelectorAll('.potensi-card')) : [];
    const openModalButtons = document.querySelectorAll('.open-modal');

    // Filter functionality (updated)
    function filterCards() {
        if (!searchInput) return;
        
        const searchTerm = searchInput.value.toLowerCase().trim();
        let visibleCount = 0;

        cards.forEach(card => {
            const titleElement = card.querySelector('.potensi-card-title');
            const descriptionElement = card.querySelector('.potensi-card-description');
            
            const title = titleElement ? titleElement.textContent.toLowerCase() : '';
            const description = descriptionElement ? descriptionElement.textContent.toLowerCase() : '';

            // Check if the title or description includes the search term
            const matchesSearch = !searchTerm || title.includes(searchTerm) || description.includes(searchTerm);
            
            if (matchesSearch) {
                card.style.display = 'block';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        // Show/hide no results message
        if (visibleCount === 0 && searchTerm) {
            showNoResults();
        } else {
            hideNoResults();
        }
    }

    function showNoResults() {
        const existing = document.getElementById('no-results');
        if (existing) return;

        const noResults = document.createElement('div');
        noResults.id = 'no-results';
        noResults.className = 'empty-state fade-in';
        noResults.innerHTML = `
            <div class="empty-state-icon">
                <i class="fas fa-search"></i>
            </div>
            <h3 class="empty-state-title">Tidak Ada Hasil</h3>
            <p class="empty-state-text">
                Maaf, tidak ada potensi desa yang sesuai dengan pencarian Anda. 
                Coba gunakan kata kunci yang berbeda.
            </p>
        `;
        
        if (potensiGrid) {
            potensiGrid.appendChild(noResults);
        }
    }

    function hideNoResults() {
        const noResults = document.getElementById('no-results');
        if (noResults) {
            noResults.remove();
        }
    }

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

    if (searchInput) {
        searchInput.addEventListener('input', debounce(filterCards, 300));
    }
    
    // --- Pop-up Modal Functionality (Perbaikan di sini) ---
    openModalButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const potensiCard = this.closest('.potensi-card');
            const id = potensiCard.dataset.potensiId;
            const title = potensiCard.querySelector('.potensi-card-title').textContent;
            
            // Ambil deskripsi lengkap dari data attribute
            const fullDescription = potensiCard.querySelector('.potensi-card-description').dataset.fullDescription; 
            const image = potensiCard.querySelector('.potensi-card-image') ? potensiCard.querySelector('.potensi-card-image').src : null;

            // Buat elemen sementara untuk menguraikan HTML
            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = fullDescription;

            // Konstruksi konten modal
            let contentHTML = `<h2 class="modal-title">${title}</h2>`;
            if (image) {
                contentHTML += `<img src="${image}" alt="${title}" class="modal-image">`;
            }
            
            // Masukkan HTML yang sudah diuraikan
            contentHTML += `<div class="modal-description">${tempDiv.innerHTML}</div>`;
            
            modalBody.innerHTML = contentHTML;
            modal.classList.add('show');
            document.body.style.overflow = 'hidden'; // Prevent scrolling background
        });
    });

    closeModalBtn.addEventListener('click', function() {
        modal.classList.remove('show');
        document.body.style.overflow = '';
    });

    window.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.classList.remove('show');
            document.body.style.overflow = '';
        }
    });

    // Handle ESC key to close modal
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal.classList.contains('show')) {
            modal.classList.remove('show');
            document.body.style.overflow = '';
        }
    });

    // --- Other existing functionalities (no changes needed) ---
    function scrollToTop() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
    window.scrollToTop = scrollToTop;

    function toggleScrollButton() {
        if (!scrollToTopBtn) return;
        if (window.pageYOffset > 300) {
            scrollToTopBtn.classList.add('visible');
        } else {
            scrollToTopBtn.classList.remove('visible');
        }
    }
    window.addEventListener('scroll', debounce(toggleScrollButton, 100));

    const observerOptions = { threshold: 0.1, rootMargin: '0px 0px -50px 0px' };
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animated');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    const animateElements = document.querySelectorAll('.animate-on-scroll');
    animateElements.forEach(element => { observer.observe(element); });
    
    // Initial card animations
    const cardObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                cardObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1, rootMargin: '50px' });
    
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = `all 0.6s ease-out ${index * 0.1}s`;
        cardObserver.observe(card);
    });
});
</script>
@endpush