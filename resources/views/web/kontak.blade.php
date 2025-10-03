@extends('web.layouts.app')

@section('content')
<style>
    /* Contact Page Specific Styles */
    .contact-hero {
        text-align: center;
        margin-bottom: 3rem;
        padding: 2rem 0;
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.05), rgba(59, 130, 246, 0.05));
        border-radius: var(--border-radius-lg);
        position: relative;
        overflow: hidden;
    }

    .contact-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(37, 99, 235, 0.1) 0%, transparent 70%);
        animation: float 6s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translate(0, 0) rotate(0deg); }
        33% { transform: translate(30px, -30px) rotate(120deg); }
        66% { transform: translate(-20px, 20px) rotate(240deg); }
    }

    .contact-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--primary-blue);
        margin-bottom: 1rem;
        position: relative;
        z-index: 2;
    }

    .contact-subtitle {
        font-size: 1.2rem;
        color: var(--secondary-gray);
        position: relative;
        z-index: 2;
        max-width: 600px;
        margin: 0 auto;
        line-height: 1.6;
    }

    .contact-main {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 3rem;
        margin-bottom: 3rem;
    }

    /* Contact Info Section */
    .contact-info {
        background: var(--white);
        padding: 2.5rem;
        border-radius: var(--border-radius-lg);
        box-shadow: var(--shadow-lg);
        border: 1px solid #e2e8f0;
        transition: var(--transition);
    }

    .contact-info:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-xl);
    }

    .info-header {
        text-align: center;
        margin-bottom: 2rem;
    }

    .info-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, var(--primary-blue), var(--primary-blue-light));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 1.5rem;
        color: white;
        box-shadow: var(--shadow-md);
    }

    .info-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--dark-gray);
        margin-bottom: 0.5rem;
    }

    .info-description {
        color: var(--secondary-gray);
        font-size: 0.95rem;
    }

    .contact-list {
        list-style: none;
        padding: 0;
    }

    .contact-item {
        display: flex;
        align-items: center;
        padding: 1rem 0;
        border-bottom: 1px solid #f1f5f9;
        transition: var(--transition);
    }

    .contact-item:last-child {
        border-bottom: none;
    }

    .contact-item:hover {
        background: var(--light-gray);
        border-radius: var(--border-radius);
        padding-left: 1rem;
    }

    .contact-item-icon {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.1), rgba(59, 130, 246, 0.1));
        border-radius: var(--border-radius);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1rem;
        color: var(--primary-blue);
        font-size: 1.1rem;
    }

    .contact-item-content {
        flex: 1;
    }

    .contact-item-label {
        font-weight: 600;
        color: var(--dark-gray);
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.2rem;
    }

    .contact-item-value {
        color: var(--secondary-gray);
        font-size: 1rem;
    }

    .contact-item-value a {
        color: var(--primary-blue);
        text-decoration: none;
        transition: var(--transition);
    }

    .contact-item-value a:hover {
        color: var(--primary-blue-dark);
        text-decoration: underline;
    }

    /* Contact Form Section */
    .contact-form-section {
        background: var(--white);
        padding: 2.5rem;
        border-radius: var(--border-radius-lg);
        box-shadow: var(--shadow-lg);
        border: 1px solid #e2e8f0;
    }

    .form-header {
        text-align: center;
        margin-bottom: 2rem;
    }

    .form-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--dark-gray);
        margin-bottom: 0.5rem;
    }

    .form-description {
        color: var(--secondary-gray);
        font-size: 0.95rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        display: block;
        font-weight: 500;
        color: var(--dark-gray);
        margin-bottom: 0.5rem;
        font-size: 0.95rem;
    }

    .form-input,
    .form-textarea {
        width: 100%;
        padding: 0.875rem 1rem;
        border: 2px solid #e2e8f0;
        border-radius: var(--border-radius);
        font-size: 1rem;
        transition: var(--transition);
        background: white;
        font-family: inherit;
    }

    .form-input:focus,
    .form-textarea:focus {
        outline: none;
        border-color: var(--primary-blue);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        transform: translateY(-1px);
    }

    .form-textarea {
        resize: vertical;
        min-height: 120px;
    }

    .submit-btn {
        width: 100%;
        background: linear-gradient(135deg, var(--primary-blue), var(--primary-blue-light));
        color: white;
        border: none;
        padding: 1rem 2rem;
        font-size: 1rem;
        font-weight: 600;
        border-radius: var(--border-radius);
        cursor: pointer;
        transition: var(--transition);
        box-shadow: var(--shadow-md);
    }

    .submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-xl);
        background: linear-gradient(135deg, var(--primary-blue-dark), var(--primary-blue));
    }

    .submit-btn:active {
        transform: translateY(0);
    }

    /* Maps Section */
    .maps-section {
        margin: 4rem auto;
        text-align: center;
        max-width: 1200px; /* biar ga kepanjangan di layar besar */
        padding: 0 1rem;
    }

    .maps-header {
        margin-bottom: 1.5rem;
    }

    .maps-wrapper {
        position: relative;
        width: 100%;
        padding-bottom: 56.25%; /* rasio 16:9 untuk responsif */
        border-radius: var(--border-radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow-lg);
        transition: var(--transition);
    }

    .maps-wrapper:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-xl);
    }

    .maps-frame {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border: none;
    }


    /* CTA Section */
    .contact-cta {
        text-align: center;
        background: linear-gradient(135deg, var(--primary-blue), var(--primary-blue-light));
        color: white;
        padding: 3rem 2rem;
        border-radius: var(--border-radius-lg);
        margin-top: 3rem;
        position: relative;
        overflow: hidden;
    }

    .contact-cta::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
        animation: shine 3s infinite;
    }

    @keyframes shine {
        0% { left: -100%; }
        100% { left: 100%; }
    }

    .cta-title {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 1rem;
        position: relative;
        z-index: 2;
    }

    .cta-text {
        font-size: 1.1rem;
        opacity: 0.9;
        position: relative;
        z-index: 2;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .contact-main {
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        .contact-title {
            font-size: 2rem;
        }

        .contact-subtitle {
            font-size: 1.1rem;
        }

        .contact-info,
        .contact-form-section {
            padding: 1.5rem;
        }

        .maps-frame {
            height: 300px;
        }

        .contact-item:hover {
            padding-left: 0.5rem;
        }
    }

    @media (max-width: 480px) {
        .contact-hero {
            padding: 1.5rem 0;
        }

        .contact-title {
            font-size: 1.8rem;
        }

        .info-icon {
            width: 50px;
            height: 50px;
            font-size: 1.2rem;
        }

        .contact-item-icon {
            width: 35px;
            height: 35px;
        }
    }
</style>

<!-- Contact Hero Section -->
<div class="contact-hero">
    <h2 class="contact-title">🏔️ Kontak Kami</h2>
    <p class="contact-subtitle">
        Hubungi kami untuk informasi lebih lanjut tentang Gunung Tambalan. 
        Tim kami siap membantu Anda dengan pertanyaan dan kebutuhan informasi.
    </p>
</div>

<!-- Main Contact Content -->
<div class="contact-main">
    <!-- Contact Information -->
    <div class="contact-info">
        <div class="info-header">
            <div class="info-icon">📞</div>
            <h3 class="info-title">Informasi Kontak</h3>
            <p class="info-description">Berbagai cara untuk menghubungi perangkat desa</p>
        </div>
        
        <ul class="contact-list">
            <li class="contact-item">
                <div class="contact-item-icon">✉️</div>
                <div class="contact-item-content">
                    <div class="contact-item-label">Email</div>
                    <div class="contact-item-value">
                        <a href="mailto:info@gunungtambalan.com">wisatagunungtambalan@gmail.com</a>
                    </div>
                </div>
            </li>
            
            <li class="contact-item">
                <div class="contact-item-icon">📱</div>
                <div class="contact-item-content">
                    <div class="contact-item-label">Telepon</div>
                    <div class="contact-item-value">
                        <a href="tel:+6281234567890">+62 812-2105-430</a>
                    </div>
                </div>
            </li>
            
            <li class="contact-item">
                <div class="contact-item-icon">📍</div>
                <div class="contact-item-content">
                    <div class="contact-item-label">Alamat</div>
                    <div class="contact-item-value">
                        Desa Gunung Tambalan<br>
                        Kecamatan [Pandak]<br>
                        Kabupaten [Bantul], Yogyakarta<br>
                    </div>
                </div>
            </li>

        </ul>
    </div>

    <!-- Contact Form -->
<div class="contact-form-section">
    <div class="form-header">
        <h3 class="form-title">💬 Kirim Pesan</h3>
        <p class="form-description">Isi form di bawah untuk mengirim pesan kepada kami</p>
    </div>

    {{-- Alert success/error --}}
    @if(session('success'))
        <div style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
            <ul style="margin: 0; padding-left: 1.2rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
   <form action="{{ route('messages.store') }}" method="POST" class="contact-form">
    @csrf
            <div class="form-group">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input type="text" id="name" name="name" class="form-input" required>
            </div>
            
            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" class="form-input" required>
            </div>
            
            <div class="form-group">
                <label for="phone" class="form-label">Nomor Telepon</label>
                <input type="tel" id="phone" name="phone" class="form-input">
            </div>
            
            <div class="form-group">
                <label for="subject" class="form-label">Subjek</label>
                <input type="text" id="subject" name="subject" class="form-input" required>
            </div>
            
            <div class="form-group">
                <label for="message" class="form-label">Pesan</label>
                <textarea id="message" name="message" class="form-textarea" required placeholder="Tuliskan pesan Anda di sini..."></textarea>
            </div>
            
            <button type="submit" class="submit-btn">
                Kirim Pesan 🚀
            </button>
        </form>
    </div>
</div>

<!-- Maps Section -->
<div class="maps-section">
    <div class="maps-header">
        <h3 class="maps-title">🗺️ Lokasi Gunung Tambalan</h3>
        <p class="maps-description">Temukan lokasi kami di peta interaktif di bawah ini</p>
    </div>
    
    <div class="maps-wrapper">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63343.91317441413!2d110.3664!3d-7.8906!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a57b1f0569dbb%3A0x5027a76e356bb50!2sGunung%20Tambalan!5e0!3m2!1sid!2sid!4v1234567890" 
            class="maps-frame"
            allowfullscreen 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
</div>


<!-- CTA Section -->
<div class="contact-cta">
    <h3 class="cta-title">Siap Membantu Anda!</h3>
    <p class="cta-text">
        Tim kami dengan senang hati akan menjawab pertanyaan Anda dan memberikan informasi terbaik tentang Gunung Tambalan.
    </p>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Form submission handler
    const contactForm = document.querySelector('.contact-form');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            // Simple form validation and submission simulation
            const submitBtn = this.querySelector('.submit-btn');
            const originalText = submitBtn.textContent;
            
            submitBtn.textContent = 'Mengirim... ⏳';
            submitBtn.disabled = true;
            
            // Simulate submission
            setTimeout(() => {
                submitBtn.textContent = 'Terkirim! ✅';
                setTimeout(() => {
                    submitBtn.textContent = originalText;
                    submitBtn.disabled = false;
                    contactForm.reset();
                }, 2000);
            }, 1500);
        });
    }
    
    // Smooth animations for contact items
    const contactItems = document.querySelectorAll('.contact-item');
    contactItems.forEach((item, index) => {
        item.style.opacity = '0';
        item.style.transform = 'translateX(-20px)';
        
        setTimeout(() => {
            item.style.transition = 'all 0.6s ease';
            item.style.opacity = '1';
            item.style.transform = 'translateX(0)';
        }, index * 200);
    });
});
</script>

@endsection