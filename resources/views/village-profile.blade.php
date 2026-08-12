<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Website Profil Desa - Informasi lengkap tentang desa kami">
    <title>Profil Desa - Selamat Datang</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/village-profile.css') }}">
    
    @vite(['resources/css/village-profile.css'])
</head>
<body>
    <!-- Header / Navigation -->
    <header class="village-header" id="header">
        <div class="container">
            <div class="header-content">
                <a href="#" class="village-logo">
                    <i class="fas fa-landmark"></i>
                    <span>Desa Sempan</span>
                </a>
                
                <nav>
                    <ul class="nav-menu" id="navMenu">
                        <li><a href="#beranda">Beranda</a></li>
                        <li><a href="#profil">Profil</a></li>
                        <li><a href="#statistik">Statistik</a></li>
                        <li><a href="#potensi">Potensi</a></li>
                        <li><a href="#berita">Berita</a></li>
                        <li><a href="#galeri">Galeri</a></li>
                        <li><a href="#kontak">Kontak</a></li>
                    </ul>
                </nav>
                
                <button class="mobile-menu-toggle" id="mobileToggle">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero-section" id="beranda">
        <img src="https://images.unsplash.com/photo-1593106410768-a5bb8f0e5242?w=1920&q=80" alt="Desa Background" class="hero-background">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1 class="hero-title">Selamat Datang di Desa Sempan</h1>
            <p class="hero-subtitle">Desa yang Maju, Mandiri, dan Sejahtera</p>
            <div class="hero-cta">
                <a href="#profil" class="btn btn-primary">
                    <i class="fas fa-info-circle"></i>
                    Tentang Kami
                </a>
                <a href="#kontak" class="btn btn-outline">
                    <i class="fas fa-phone"></i>
                    Hubungi Kami
                </a>
            </div>
        </div>
    </section>

    <!-- Quick Stats Section -->
    <section class="section bg-gray" id="statistik">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card scroll-reveal">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-number" data-target="5420">0</div>
                    <div class="stat-label">Jumlah Penduduk</div>
                </div>
                
                <div class="stat-card scroll-reveal">
                    <div class="stat-icon">
                        <i class="fas fa-home"></i>
                    </div>
                    <div class="stat-number" data-target="1250">0</div>
                    <div class="stat-label">Kepala Keluarga</div>
                </div>
                
                <div class="stat-card scroll-reveal">
                    <div class="stat-icon">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>
                    <div class="stat-number" data-target="850">0</div>
                    <div class="stat-label">Luas Wilayah (Ha)</div>
                </div>
                
                <div class="stat-card scroll-reveal">
                    <div class="stat-icon">
                        <i class="fas fa-building"></i>
                    </div>
                    <div class="stat-number" data-target="8">0</div>
                    <div class="stat-label">Jumlah Dusun</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Village Head Profile Section -->
    <section class="section profile-section" id="profil">
        <div class="container">
            <div class="section-header">
                <div class="section-subtitle">Kepala Desa</div>
                <h2 class="section-title">Sambutan Kepala Desa</h2>
            </div>
            
            <div class="profile-container">
                <div class="profile-image-wrapper scroll-reveal">
                    <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&q=80" alt="Kepala Desa" class="profile-image">
                    <div class="profile-badge">Kepala Desa</div>
                </div>
                
                <div class="profile-content scroll-reveal">
                    <h3>Bapak H. Ahmad Suryanto, S.Sos</h3>
                    <h2>Kepala Desa Sempan</h2>
                    <p>Assalamu'alaikum Warahmatullahi Wabarakatuh,</p>
                    <p>Puji syukur kita panjatkan kehadirat Allah SWT atas segala rahmat dan karunia-Nya. Selamat datang di website resmi Desa Sempan.</p>
                    
                    <blockquote class="profile-quote">
                        "Bersama-sama kita membangun desa yang lebih maju, mandiri, dan sejahtera. Mari kita wujudkan visi desa kita melalui gotong royong dan partisipasi aktif seluruh masyarakat."
                    </blockquote>
                    
                    <p>Website ini kami hadirkan sebagai media informasi dan komunikasi antara pemerintah desa dengan masyarakat. Semoga website ini dapat memberikan manfaat dan kemudahan bagi kita semua.</p>
                    
                    <p><strong>Wassalamu'alaikum Warahmatullahi Wabarakatuh</strong></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Village Structure Section -->
    <section class="section bg-white">
        <div class="container">
            <div class="section-header">
                <div class="section-subtitle">Organisasi</div>
                <h2 class="section-title">Struktur Pemerintahan Desa</h2>
                <p class="section-description">Struktur organisasi pemerintahan Desa Sempan periode 2021-2027</p>
            </div>
            
            <div class="grid-3">
                <div class="card scroll-reveal">
                    <div class="card-content">
                        <div class="stat-icon" style="margin-bottom: 1rem;">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <h4 class="card-title">Kepala Desa</h4>
                        <p class="card-description">H. Ahmad Suryanto, S.Sos</p>
                    </div>
                </div>
                
                <div class="card scroll-reveal">
                    <div class="card-content">
                        <div class="stat-icon" style="margin-bottom: 1rem;">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <h4 class="card-title">Sekretaris Desa</h4>
                        <p class="card-description">Siti Aminah, S.AP</p>
                    </div>
                </div>
                
                <div class="card scroll-reveal">
                    <div class="card-content">
                        <div class="stat-icon" style="margin-bottom: 1rem;">
                            <i class="fas fa-wallet"></i>
                        </div>
                        <h4 class="card-title">Kaur Keuangan</h4>
                        <p class="card-description">Budi Santoso, S.E</p>
                    </div>
                </div>
                
                <div class="card scroll-reveal">
                    <div class="card-content">
                        <div class="stat-icon" style="margin-bottom: 1rem;">
                            <i class="fas fa-users-cog"></i>
                        </div>
                        <h4 class="card-title">Kaur Umum</h4>
                        <p class="card-description">Rina Wati, S.Sos</p>
                    </div>
                </div>
                
                <div class="card scroll-reveal">
                    <div class="card-content">
                        <div class="stat-icon" style="margin-bottom: 1rem;">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h4 class="card-title">Kaur Perencanaan</h4>
                        <p class="card-description">Agus Priyanto, S.T</p>
                    </div>
                </div>
                
                <div class="card scroll-reveal">
                    <div class="card-content">
                        <div class="stat-icon" style="margin-bottom: 1rem;">
                            <i class="fas fa-map-signs"></i>
                        </div>
                        <h4 class="card-title">Kepala Dusun</h4>
                        <p class="card-description">8 Kepala Dusun</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Village Potential Section -->
    <section class="section bg-gray" id="potensi">
        <div class="container">
            <div class="section-header">
                <div class="section-subtitle">Potensi Desa</div>
                <h2 class="section-title">Produk & Potensi Unggulan</h2>
                <p class="section-description">Berbagai potensi dan produk unggulan yang menjadi kebanggaan Desa Sempan</p>
            </div>
            
            <div class="grid-3">
                <div class="card scroll-reveal">
                    <img src="https://images.unsplash.com/photo-1586201375761-83865001e31c?w=400&q=80" alt="Pertanian" class="card-image">
                    <div class="card-content">
                        <h4 class="card-title">Pertanian Padi</h4>
                        <p class="card-description">Hasil panen padi berkualitas tinggi dengan luas lahan 450 hektar. Produksi mencapai 3 ton per hektar.</p>
                        <div class="card-meta">
                            <span><i class="fas fa-seedling"></i> Organik</span>
                            <span><i class="fas fa-star"></i> Unggulan</span>
                        </div>
                    </div>
                </div>
                
                <div class="card scroll-reveal">
                    <img src="https://images.unsplash.com/photo-1464226184884-fa280b87c399?w=400&q=80" alt="Peternakan" class="card-image">
                    <div class="card-content">
                        <h4 class="card-title">Peternakan Sapi</h4>
                        <p class="card-description">Peternakan sapi potong dan sapi perah yang dikelola secara modern dan berkelanjutan.</p>
                        <div class="card-meta">
                            <span><i class="fas fa-cow"></i> 250 Ekor</span>
                            <span><i class="fas fa-users"></i> 45 Peternak</span>
                        </div>
                    </div>
                </div>
                
                <div class="card scroll-reveal">
                    <img src="https://images.unsplash.com/photo-1610701596007-11502861dcfa?w=400&q=80" alt="Kerajinan" class="card-image">
                    <div class="card-content">
                        <h4 class="card-title">Kerajinan Bambu</h4>
                        <p class="card-description">Produk kerajinan tangan dari bambu yang unik dan berkualitas tinggi untuk pasar lokal dan ekspor.</p>
                        <div class="card-meta">
                            <span><i class="fas fa-hand-holding-heart"></i> Handmade</span>
                            <span><i class="fas fa-globe"></i> Ekspor</span>
                        </div>
                    </div>
                </div>
                
                <div class="card scroll-reveal">
                    <img src="https://images.unsplash.com/photo-1560493676-04071c5f467b?w=400&q=80" alt="Wisata" class="card-image">
                    <div class="card-content">
                        <h4 class="card-title">Wisata Alam</h4>
                        <p class="card-description">Destinasi wisata alam dengan pemandangan indah, air terjun, dan trekking yang menarik.</p>
                        <div class="card-meta">
                            <span><i class="fas fa-mountain"></i> Alam</span>
                            <span><i class="fas fa-camera"></i> Fotografi</span>
                        </div>
                    </div>
                </div>
                
                <div class="card scroll-reveal">
                    <img src="https://images.unsplash.com/photo-1587049352846-4a222e784422?w=400&q=80" alt="Kuliner" class="card-image">
                    <div class="card-content">
                        <h4 class="card-title">Kuliner Tradisional</h4>
                        <p class="card-description">Makanan khas desa dengan cita rasa autentik yang diwariskan turun temurun.</p>
                        <div class="card-meta">
                            <span><i class="fas fa-utensils"></i> Tradisional</span>
                            <span><i class="fas fa-heart"></i> Favorit</span>
                        </div>
                    </div>
                </div>
                
                <div class="card scroll-reveal">
                    <img src="https://images.unsplash.com/photo-1530836369250-ef72a3f5cda8?w=400&q=80" alt="UMKM" class="card-image">
                    <div class="card-content">
                        <h4 class="card-title">UMKM Desa</h4>
                        <p class="card-description">Berbagai usaha mikro kecil menengah yang berkembang dan memberdayakan masyarakat.</p>
                        <div class="card-meta">
                            <span><i class="fas fa-store"></i> 35 UMKM</span>
                            <span><i class="fas fa-chart-line"></i> Berkembang</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- News & Activities Section -->
    <section class="section bg-white" id="berita">
        <div class="container">
            <div class="section-header">
                <div class="section-subtitle">Berita & Kegiatan</div>
                <h2 class="section-title">Aktivitas Terkini Desa</h2>
                <p class="section-description">Update terbaru tentang kegiatan dan program yang sedang berjalan di desa</p>
            </div>
            
            <div class="grid-3">
                <div class="card scroll-reveal">
                    <img src="https://images.unsplash.com/photo-1559027615-cd4628902d4a?w=400&q=80" alt="Musyawarah Desa" class="card-image">
                    <div class="card-content">
                        <h4 class="card-title">Musyawarah Desa Tahun 2024</h4>
                        <p class="card-description">Pelaksanaan musyawarah desa untuk membahas program pembangunan tahun 2024 dengan partisipasi aktif masyarakat.</p>
                        <div class="card-meta">
                            <span><i class="fas fa-calendar"></i> 15 Nov 2024</span>
                            <span><i class="fas fa-map-marker-alt"></i> Balai Desa</span>
                        </div>
                    </div>
                </div>
                
                <div class="card scroll-reveal">
                    <img src="https://images.unsplash.com/photo-1593113598332-cd288d649433?w=400&q=80" alt="Gotong Royong" class="card-image">
                    <div class="card-content">
                        <h4 class="card-title">Gotong Royong Bersih Desa</h4>
                        <p class="card-description">Kegiatan gotong royong membersihkan lingkungan desa yang diikuti oleh seluruh warga dengan penuh semangat.</p>
                        <div class="card-meta">
                            <span><i class="fas fa-calendar"></i> 10 Nov 2024</span>
                            <span><i class="fas fa-users"></i> 200+ Peserta</span>
                        </div>
                    </div>
                </div>
                
                <div class="card scroll-reveal">
                    <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?w=400&q=80" alt="Pelatihan" class="card-image">
                    <div class="card-content">
                        <h4 class="card-title">Pelatihan Kewirausahaan</h4>
                        <p class="card-description">Program pelatihan kewirausahaan untuk meningkatkan keterampilan dan kreativitas pelaku UMKM desa.</p>
                        <div class="card-meta">
                            <span><i class="fas fa-calendar"></i> 5 Nov 2024</span>
                            <span><i class="fas fa-graduation-cap"></i> Pelatihan</span>
                        </div>
                    </div>
                </div>
                
                <div class="card scroll-reveal">
                    <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=400&q=80" alt="Posyandu" class="card-image">
                    <div class="card-content">
                        <h4 class="card-title">Posyandu Balita & Lansia</h4>
                        <p class="card-description">Pelayanan kesehatan rutin untuk balita dan lansia di 8 posyandu yang tersebar di seluruh dusun.</p>
                        <div class="card-meta">
                            <span><i class="fas fa-calendar"></i> Setiap Minggu</span>
                            <span><i class="fas fa-heartbeat"></i> Kesehatan</span>
                        </div>
                    </div>
                </div>
                
                <div class="card scroll-reveal">
                    <img src="https://images.unsplash.com/photo-1497633762265-9d179a990aa6?w=400&q=80" alt="Perpustakaan" class="card-image">
                    <div class="card-content">
                        <h4 class="card-title">Perpustakaan Desa Dibuka</h4>
                        <p class="card-description">Peresmian perpustakaan desa dengan koleksi 2000+ buku untuk meningkatkan minat baca masyarakat.</p>
                        <div class="card-meta">
                            <span><i class="fas fa-calendar"></i> 1 Nov 2024</span>
                            <span><i class="fas fa-book"></i> Pendidikan</span>
                        </div>
                    </div>
                </div>
                
                <div class="card scroll-reveal">
                    <img src="https://images.unsplash.com/photo-1542810634-71277d95dcbb?w=400&q=80" alt="Festival" class="card-image">
                    <div class="card-content">
                        <h4 class="card-title">Festival Budaya Desa</h4>
                        <p class="card-description">Perayaan festival budaya tahunan menampilkan seni tradisional, kuliner, dan kerajinan lokal.</p>
                        <div class="card-meta">
                            <span><i class="fas fa-calendar"></i> 25 Okt 2024</span>
                            <span><i class="fas fa-music"></i> Budaya</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <a href="#" class="btn btn-primary">
                    <i class="fas fa-newspaper"></i>
                    Lihat Semua Berita
                </a>
            </div>
        </div>
    </section>

    <!-- Photo Gallery Section -->
    <section class="section bg-gray" id="galeri">
        <div class="container">
            <div class="section-header">
                <div class="section-subtitle">Galeri Foto</div>
                <h2 class="section-title">Dokumentasi Kegiatan Desa</h2>
                <p class="section-description">Kumpulan foto-foto kegiatan dan keindahan Desa Sempan</p>
            </div>
            
            <div class="gallery-grid">
                <div class="gallery-item scroll-reveal">
                    <img src="https://images.unsplash.com/photo-1593106410768-a5bb8f0e5242?w=600&q=80" alt="Pemandangan Desa">
                    <div class="gallery-overlay">
                        <p>Pemandangan Sawah Desa</p>
                    </div>
                </div>
                
                <div class="gallery-item scroll-reveal">
                    <img src="https://images.unsplash.com/photo-1559027615-cd4628902d4a?w=600&q=80" alt="Kegiatan Masyarakat">
                    <div class="gallery-overlay">
                        <p>Musyawarah Desa</p>
                    </div>
                </div>
                
                <div class="gallery-item scroll-reveal">
                    <img src="https://images.unsplash.com/photo-1593113598332-cd288d649433?w=600&q=80" alt="Gotong Royong">
                    <div class="gallery-overlay">
                        <p>Gotong Royong Warga</p>
                    </div>
                </div>
                
                <div class="gallery-item scroll-reveal">
                    <img src="https://images.unsplash.com/photo-1586201375761-83865001e31c?w=600&q=80" alt="Pertanian">
                    <div class="gallery-overlay">
                        <p>Panen Raya Padi</p>
                    </div>
                </div>
                
                <div class="gallery-item scroll-reveal">
                    <img src="https://images.unsplash.com/photo-1542810634-71277d95dcbb?w=600&q=80" alt="Festival">
                    <div class="gallery-overlay">
                        <p>Festival Budaya Desa</p>
                    </div>
                </div>
                
                <div class="gallery-item scroll-reveal">
                    <img src="https://images.unsplash.com/photo-1560493676-04071c5f467b?w=600&q=80" alt="Wisata">
                    <div class="gallery-overlay">
                        <p>Wisata Alam Desa</p>
                    </div>
                </div>
                
                <div class="gallery-item scroll-reveal">
                    <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=600&q=80" alt="Posyandu">
                    <div class="gallery-overlay">
                        <p>Kegiatan Posyandu</p>
                    </div>
                </div>
                
                <div class="gallery-item scroll-reveal">
                    <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?w=600&q=80" alt="Pelatihan">
                    <div class="gallery-overlay">
                        <p>Pelatihan UMKM</p>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <a href="#" class="btn btn-primary">
                    <i class="fas fa-images"></i>
                    Lihat Semua Foto
                </a>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="section bg-white" id="kontak">
        <div class="container">
            <div class="section-header">
                <div class="section-subtitle">Hubungi Kami</div>
                <h2 class="section-title">Informasi Kontak</h2>
                <p class="section-description">Jangan ragu untuk menghubungi kami jika ada pertanyaan atau keperluan</p>
            </div>
            
            <div class="grid-3">
                <div class="card scroll-reveal">
                    <div class="card-content text-center">
                        <div class="stat-icon" style="margin-bottom: 1rem;">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <h4 class="card-title">Alamat</h4>
                        <p class="card-description">Jl. Raya Desa Sempan No. 123<br>Kecamatan Sempan<br>Kabupaten Sempan, 12345</p>
                    </div>
                </div>
                
                <div class="card scroll-reveal">
                    <div class="card-content text-center">
                        <div class="stat-icon" style="margin-bottom: 1rem;">
                            <i class="fas fa-phone"></i>
                        </div>
                        <h4 class="card-title">Telepon</h4>
                        <p class="card-description">
                            Kantor: (0123) 456-7890<br>
                            HP: 0812-3456-7890<br>
                            Fax: (0123) 456-7891
                        </p>
                    </div>
                </div>
                
                <div class="card scroll-reveal">
                    <div class="card-content text-center">
                        <div class="stat-icon" style="margin-bottom: 1rem;">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h4 class="card-title">Email</h4>
                        <p class="card-description">
                            info@desasempan.id<br>
                            kepala@desasempan.id<br>
                            pengaduan@desasempan.id
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Map -->
            <div class="mt-4 scroll-reveal">
                <div style="border-radius: var(--radius-xl); overflow: hidden; box-shadow: var(--shadow-lg);">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126748.56347862248!2d107.57311709453125!3d-6.903444400000001!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e6398252477f%3A0x146a1f93d3e815b2!2sBandung%2C%20Bandung%20City%2C%20West%20Java!5e0!3m2!1sen!2sid!4v1234567890123!5m2!1sen!2sid" 
                        width="100%" 
                        height="400" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="village-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4>Tentang Desa Sempan</h4>
                    <p>Desa Sempan adalah desa yang terletak di wilayah yang strategis dengan potensi alam dan sumber daya manusia yang melimpah. Kami berkomitmen untuk terus berkembang dan memberikan pelayanan terbaik kepada masyarakat.</p>
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-whatsapp"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h4>Link Cepat</h4>
                    <a href="#beranda">Beranda</a>
                    <a href="#profil">Profil Desa</a>
                    <a href="#statistik">Statistik</a>
                    <a href="#potensi">Potensi Desa</a>
                    <a href="#berita">Berita</a>
                    <a href="#galeri">Galeri</a>
                </div>
                
                <div class="footer-section">
                    <h4>Layanan</h4>
                    <a href="#">Administrasi Kependudukan</a>
                    <a href="#">Surat Keterangan</a>
                    <a href="#">Pengaduan Masyarakat</a>
                    <a href="#">Informasi Publik</a>
                    <a href="#">Peraturan Desa</a>
                </div>
                
                <div class="footer-section">
                    <h4>Jam Pelayanan</h4>
                    <p><strong>Senin - Kamis</strong><br>08:00 - 15:00 WIB</p>
                    <p><strong>Jumat</strong><br>08:00 - 11:00 WIB</p>
                    <p><strong>Sabtu - Minggu</strong><br>Tutup</p>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2024 Desa Sempan. All Rights Reserved. | Designed with <i class="fas fa-heart text-red"></i> for our community</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        // Header scroll effect
        const header = document.getElementById('header');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 100) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // Mobile menu toggle
        const mobileToggle = document.getElementById('mobileToggle');
        const navMenu = document.getElementById('navMenu');
        mobileToggle.addEventListener('click', () => {
            navMenu.classList.toggle('active');
        });

        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                    navMenu.classList.remove('active');
                }
            });
        });

        // Counter animation
        const animateCounter = (element) => {
            const target = parseInt(element.getAttribute('data-target'));
            const duration = 2000;
            const increment = target / (duration / 16);
            let current = 0;

            const updateCounter = () => {
                current += increment;
                if (current < target) {
                    element.textContent = Math.floor(current);
                    requestAnimationFrame(updateCounter);
                } else {
                    element.textContent = target;
                }
            };

            updateCounter();
        };

        // Scroll reveal animation
        const revealElements = document.querySelectorAll('.scroll-reveal');
        const revealOnScroll = () => {
            revealElements.forEach(element => {
                const elementTop = element.getBoundingClientRect().top;
                const windowHeight = window.innerHeight;
                
                if (elementTop < windowHeight - 100) {
                    element.classList.add('revealed');
                }
            });
        };

        // Trigger counter animation when stats section is visible
        let statsAnimated = false;
        const statsSection = document.getElementById('statistik');
        const checkStatsVisibility = () => {
            if (!statsAnimated) {
                const rect = statsSection.getBoundingClientRect();
                if (rect.top < window.innerHeight && rect.bottom > 0) {
                    document.querySelectorAll('.stat-number').forEach(animateCounter);
                    statsAnimated = true;
                }
            }
        };

        window.addEventListener('scroll', () => {
            revealOnScroll();
            checkStatsVisibility();
        });

        // Initial check
        revealOnScroll();
        checkStatsVisibility();
    </script>
</body>
</html>
