<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Website Profil Desa - Informasi lengkap tentang desa kami">
    <title>Profil Desa - Selamat Datang</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header / Navigation -->
    <header class="fixed w-full top-0 z-50 bg-white/95 backdrop-blur-sm shadow-md transition-all duration-300" id="header">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between h-20">
                <a href="#" class="flex items-center space-x-3 text-2xl font-bold text-blue-600">
                    <i class="fas fa-landmark"></i>
                    <span>Desa Sempan</span>
                </a>
                
                <nav class="hidden md:block">
                    <ul class="flex space-x-8">
                        <li><a href="#beranda" class="text-gray-700 hover:text-blue-600 transition">Beranda</a></li>
                        <li><a href="#profil" class="text-gray-700 hover:text-blue-600 transition">Profil</a></li>
                        <li><a href="#statistik" class="text-gray-700 hover:text-blue-600 transition">Statistik</a></li>
                        <li><a href="#potensi" class="text-gray-700 hover:text-blue-600 transition">Potensi</a></li>
                        <li><a href="#berita" class="text-gray-700 hover:text-blue-600 transition">Berita</a></li>
                        <li><a href="#galeri" class="text-gray-700 hover:text-blue-600 transition">Galeri</a></li>
                        <li><a href="#kontak" class="text-gray-700 hover:text-blue-600 transition">Kontak</a></li>
                    </ul>
                </nav>
                
                <button class="md:hidden text-2xl text-gray-700" id="mobileToggle">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="relative h-screen flex items-center justify-center" id="beranda">
        <div class="absolute inset-0 bg-gradient-to-r from-blue-900/90 to-purple-900/90"></div>
        <img src="https://images.unsplash.com/photo-1593106410768-a5bb8f0e5242?w=1920&q=80" alt="Desa Background" class="absolute inset-0 w-full h-full object-cover">
        <div class="relative z-10 text-center text-white px-4">
            <h1 class="text-5xl md:text-7xl font-bold mb-6 animate-fade-in">Selamat Datang di Desa Sempan</h1>
            <p class="text-xl md:text-2xl mb-8">Desa yang Maju, Mandiri, dan Sejahtera</p>
            <div class="flex flex-wrap gap-4 justify-center">
                <a href="#profil" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-full font-semibold transition transform hover:scale-105">
                    <i class="fas fa-info-circle mr-2"></i>Tentang Kami
                </a>
                <a href="#kontak" class="bg-transparent border-2 border-white hover:bg-white hover:text-blue-900 text-white px-8 py-4 rounded-full font-semibold transition transform hover:scale-105">
                    <i class="fas fa-phone mr-2"></i>Hubungi Kami
                </a>
            </div>
        </div>
    </section>

    <!-- Quick Stats Section -->
    <section class="py-20 bg-white" id="statistik">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-8 text-white text-center transform hover:scale-105 transition shadow-xl">
                    <i class="fas fa-users text-5xl mb-4"></i>
                    <div class="text-4xl font-bold mb-2" data-target="5420">0</div>
                    <div class="text-lg">Jumlah Penduduk</div>
                </div>
                
                <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-2xl p-8 text-white text-center transform hover:scale-105 transition shadow-xl">
                    <i class="fas fa-home text-5xl mb-4"></i>
                    <div class="text-4xl font-bold mb-2" data-target="1250">0</div>
                    <div class="text-lg">Kepala Keluarga</div>
                </div>
                
                <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl p-8 text-white text-center transform hover:scale-105 transition shadow-xl">
                    <i class="fas fa-map-marked-alt text-5xl mb-4"></i>
                    <div class="text-4xl font-bold mb-2" data-target="850">0</div>
                    <div class="text-lg">Luas Wilayah (Ha)</div>
                </div>
                
                <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl p-8 text-white text-center transform hover:scale-105 transition shadow-xl">
                    <i class="fas fa-building text-5xl mb-4"></i>
                    <div class="text-4xl font-bold mb-2" data-target="8">0</div>
                    <div class="text-lg">Jumlah Dusun</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Village Head Profile Section -->
    <section class="py-20 bg-gray-50" id="profil">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <p class="text-blue-600 font-semibold mb-2">Kepala Desa</p>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800">Sambutan Kepala Desa</h2>
            </div>
            
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=600&q=80" alt="Kepala Desa" class="rounded-3xl shadow-2xl w-full">
                    <div class="absolute -bottom-6 -right-6 bg-blue-600 text-white px-6 py-3 rounded-2xl font-semibold shadow-lg">
                        Kepala Desa
                    </div>
                </div>
                
                <div>
                    <h3 class="text-3xl font-bold text-gray-800 mb-4">Bapak H. Ahmad Suryanto, S.Sos</h3>
                    <p class="text-gray-600 mb-4">Assalamu'alaikum Warahmatullahi Wabarakatuh,</p>
                    <p class="text-gray-600 mb-4">Puji syukur kita panjatkan kehadirat Allah SWT atas segala rahmat dan karunia-Nya. Selamat datang di website resmi Desa Sempan.</p>
                    
                    <blockquote class="border-l-4 border-blue-600 pl-6 py-4 my-6 bg-blue-50 rounded-r-xl italic text-gray-700">
                        "Bersama-sama kita membangun desa yang lebih maju, mandiri, dan sejahtera. Mari kita wujudkan visi desa kita melalui gotong royong dan partisipasi aktif seluruh masyarakat."
                    </blockquote>
                    
                    <p class="text-gray-600 mb-4">Website ini kami hadirkan sebagai media informasi dan komunikasi antara pemerintah desa dengan masyarakat.</p>
                    <p class="text-gray-600 font-semibold">Wassalamu'alaikum Warahmatullahi Wabarakatuh</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Village Potential Section -->
    <section class="py-20 bg-white" id="potensi">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <p class="text-blue-600 font-semibold mb-2">Potensi Desa</p>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Produk & Potensi Unggulan</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Berbagai potensi dan produk unggulan yang menjadi kebanggaan Desa Sempan</p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                    <img src="https://images.unsplash.com/photo-1586201375761-83865001e31c?w=400&q=80" alt="Pertanian" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h4 class="text-xl font-bold text-gray-800 mb-3">Pertanian Padi</h4>
                        <p class="text-gray-600 mb-4">Hasil panen padi berkualitas tinggi dengan luas lahan 450 hektar.</p>
                        <div class="flex gap-4 text-sm text-gray-500">
                            <span><i class="fas fa-seedling text-green-500 mr-1"></i>Organik</span>
                            <span><i class="fas fa-star text-yellow-500 mr-1"></i>Unggulan</span>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                    <img src="https://images.unsplash.com/photo-1464226184884-fa280b87c399?w=400&q=80" alt="Peternakan" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h4 class="text-xl font-bold text-gray-800 mb-3">Peternakan Sapi</h4>
                        <p class="text-gray-600 mb-4">Peternakan sapi potong dan sapi perah yang dikelola secara modern.</p>
                        <div class="flex gap-4 text-sm text-gray-500">
                            <span><i class="fas fa-cow text-brown-500 mr-1"></i>250 Ekor</span>
                            <span><i class="fas fa-users text-blue-500 mr-1"></i>45 Peternak</span>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                    <img src="https://images.unsplash.com/photo-1610701596007-11502861dcfa?w=400&q=80" alt="Kerajinan" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h4 class="text-xl font-bold text-gray-800 mb-3">Kerajinan Bambu</h4>
                        <p class="text-gray-600 mb-4">Produk kerajinan tangan dari bambu yang unik dan berkualitas tinggi.</p>
                        <div class="flex gap-4 text-sm text-gray-500">
                            <span><i class="fas fa-hand-holding-heart text-red-500 mr-1"></i>Handmade</span>
                            <span><i class="fas fa-globe text-blue-500 mr-1"></i>Ekspor</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- News Section -->
    <section class="py-20 bg-gray-50" id="berita">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <p class="text-blue-600 font-semibold mb-2">Berita & Kegiatan</p>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Aktivitas Terkini Desa</h2>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition">
                    <img src="https://images.unsplash.com/photo-1559027615-cd4628902d4a?w=400&q=80" alt="Musyawarah" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h4 class="text-xl font-bold text-gray-800 mb-3">Musyawarah Desa 2024</h4>
                        <p class="text-gray-600 mb-4">Pelaksanaan musyawarah desa untuk membahas program pembangunan tahun 2024.</p>
                        <div class="flex gap-4 text-sm text-gray-500">
                            <span><i class="fas fa-calendar mr-1"></i>15 Nov 2024</span>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition">
                    <img src="https://images.unsplash.com/photo-1593113598332-cd288d649433?w=400&q=80" alt="Gotong Royong" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h4 class="text-xl font-bold text-gray-800 mb-3">Gotong Royong Bersih Desa</h4>
                        <p class="text-gray-600 mb-4">Kegiatan gotong royong membersihkan lingkungan desa.</p>
                        <div class="flex gap-4 text-sm text-gray-500">
                            <span><i class="fas fa-calendar mr-1"></i>10 Nov 2024</span>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition">
                    <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?w=400&q=80" alt="Pelatihan" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h4 class="text-xl font-bold text-gray-800 mb-3">Pelatihan Kewirausahaan</h4>
                        <p class="text-gray-600 mb-4">Program pelatihan untuk meningkatkan keterampilan pelaku UMKM.</p>
                        <div class="flex gap-4 text-sm text-gray-500">
                            <span><i class="fas fa-calendar mr-1"></i>5 Nov 2024</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="py-20 bg-white" id="galeri">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <p class="text-blue-600 font-semibold mb-2">Galeri Foto</p>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Dokumentasi Kegiatan Desa</h2>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                <div class="relative overflow-hidden rounded-xl group cursor-pointer">
                    <img src="https://images.unsplash.com/photo-1593106410768-a5bb8f0e5242?w=600&q=80" alt="Gallery" class="w-full h-64 object-cover transform group-hover:scale-110 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition flex items-end p-4">
                        <p class="text-white font-semibold">Pemandangan Sawah</p>
                    </div>
                </div>
                
                <div class="relative overflow-hidden rounded-xl group cursor-pointer">
                    <img src="https://images.unsplash.com/photo-1559027615-cd4628902d4a?w=600&q=80" alt="Gallery" class="w-full h-64 object-cover transform group-hover:scale-110 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition flex items-end p-4">
                        <p class="text-white font-semibold">Musyawarah Desa</p>
                    </div>
                </div>
                
                <div class="relative overflow-hidden rounded-xl group cursor-pointer">
                    <img src="https://images.unsplash.com/photo-1593113598332-cd288d649433?w=600&q=80" alt="Gallery" class="w-full h-64 object-cover transform group-hover:scale-110 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition flex items-end p-4">
                        <p class="text-white font-semibold">Gotong Royong</p>
                    </div>
                </div>
                
                <div class="relative overflow-hidden rounded-xl group cursor-pointer">
                    <img src="https://images.unsplash.com/photo-1586201375761-83865001e31c?w=600&q=80" alt="Gallery" class="w-full h-64 object-cover transform group-hover:scale-110 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition flex items-end p-4">
                        <p class="text-white font-semibold">Panen Padi</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-20 bg-gray-50" id="kontak">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <p class="text-blue-600 font-semibold mb-2">Hubungi Kami</p>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Informasi Kontak</h2>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8 mb-12">
                <div class="bg-white rounded-2xl p-8 text-center shadow-lg">
                    <i class="fas fa-map-marker-alt text-5xl text-blue-600 mb-4"></i>
                    <h4 class="text-xl font-bold text-gray-800 mb-3">Alamat</h4>
                    <p class="text-gray-600">Jl. Raya Desa Sempan No. 123<br>Kecamatan Sempan<br>Kabupaten Sempan, 12345</p>
                </div>
                
                <div class="bg-white rounded-2xl p-8 text-center shadow-lg">
                    <i class="fas fa-phone text-5xl text-green-600 mb-4"></i>
                    <h4 class="text-xl font-bold text-gray-800 mb-3">Telepon</h4>
                    <p class="text-gray-600">Kantor: (0123) 456-7890<br>HP: 0812-3456-7890<br>Fax: (0123) 456-7891</p>
                </div>
                
                <div class="bg-white rounded-2xl p-8 text-center shadow-lg">
                    <i class="fas fa-envelope text-5xl text-purple-600 mb-4"></i>
                    <h4 class="text-xl font-bold text-gray-800 mb-3">Email</h4>
                    <p class="text-gray-600">info@desasempan.id<br>kepala@desasempan.id<br>pengaduan@desasempan.id</p>
                </div>
            </div>
            
            <div class="rounded-2xl overflow-hidden shadow-2xl">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126748.56347862248!2d107.57311709453125!3d-6.903444400000001!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e6398252477f%3A0x146a1f93d3e815b2!2sBandung%2C%20Bandung%20City%2C%20West%20Java!5e0!3m2!1sen!2sid!4v1234567890123!5m2!1sen!2sid" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <div>
                    <h4 class="text-xl font-bold mb-4">Tentang Desa Sempan</h4>
                    <p class="text-gray-400 mb-4">Desa yang berkomitmen untuk terus berkembang dan memberikan pelayanan terbaik kepada masyarakat.</p>
                    <div class="flex gap-3">
                        <a href="#" class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center hover:bg-blue-700 transition">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-pink-600 rounded-full flex items-center justify-center hover:bg-pink-700 transition">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center hover:bg-green-600 transition">
                            <i class="fab fa-whatsapp text-lg"></i>
                        </a>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-xl font-bold mb-4">Link Cepat</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#beranda" class="hover:text-white transition">Beranda</a></li>
                        <li><a href="#profil" class="hover:text-white transition">Profil Desa</a></li>
                        <li><a href="#statistik" class="hover:text-white transition">Statistik</a></li>
                        <li><a href="#potensi" class="hover:text-white transition">Potensi Desa</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-xl font-bold mb-4">Layanan</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white transition">Administrasi Kependudukan</a></li>
                        <li><a href="#" class="hover:text-white transition">Surat Keterangan</a></li>
                        <li><a href="#" class="hover:text-white transition">Pengaduan Masyarakat</a></li>
                        <li><a href="#" class="hover:text-white transition">Informasi Publik</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-xl font-bold mb-4">Jam Pelayanan</h4>
                    <div class="text-gray-400 space-y-2">
                        <p><strong class="text-white">Senin - Kamis</strong><br>08:00 - 15:00 WIB</p>
                        <p><strong class="text-white">Jumat</strong><br>08:00 - 11:00 WIB</p>
                        <p><strong class="text-white">Sabtu - Minggu</strong><br>Tutup</p>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-800 pt-8 text-center text-gray-400">
                <p>&copy; 2024 Desa Sempan. All Rights Reserved. | Designed with <i class="fas fa-heart text-red-500"></i> for our community</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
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

        // Trigger counter animation
        let statsAnimated = false;
        window.addEventListener('scroll', () => {
            if (!statsAnimated) {
                const statsSection = document.getElementById('statistik');
                const rect = statsSection.getBoundingClientRect();
                if (rect.top < window.innerHeight && rect.bottom > 0) {
                    document.querySelectorAll('[data-target]').forEach(animateCounter);
                    statsAnimated = true;
                }
            }
        });

        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    </script>
</body>
</html>
