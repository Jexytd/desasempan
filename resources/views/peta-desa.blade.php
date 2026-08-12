<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Peta Lokasi Desa Sempan - Temukan lokasi dan informasi geografis Desa Sempan">
    <title>Peta Desa Sempan</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .fade-in {
            animation: fadeIn 0.6s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .map-container {
            position: relative;
            overflow: hidden;
            border-radius: 1.5rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        }
        .map-container iframe {
            display: block;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header / Navigation -->
    @include('components.header')
    
    <!-- Mobile Navigation -->
    @include('components.navigation')

    <!-- Hero Section -->
    <section class="relative h-96 flex items-center justify-center mt-20">
        <div class="absolute inset-0 bg-gradient-to-r from-green-900/90 to-blue-900/90"></div>
        <img src="https://images.unsplash.com/photo-1524661135-423995f22d0b?w=1920&q=80" alt="Peta Desa" class="absolute inset-0 w-full h-full object-cover">
        <div class="relative z-10 text-center text-white px-4">
            <h1 class="text-5xl md:text-6xl font-bold mb-4 fade-in">Peta Desa Sempan</h1>
            <p class="text-xl md:text-2xl fade-in">Lokasi dan Informasi Geografis</p>
        </div>
    </section>

    <!-- Breadcrumb -->
    <section class="bg-white py-4 shadow-sm">
        <div class="container mx-auto px-4">
            <nav class="flex items-center text-gray-600 text-sm">
                <a href="{{ route('home') }}" class="hover:text-blue-600 transition">
                    <i class="fas fa-home mr-2"></i>Beranda
                </a>
                <i class="fas fa-chevron-right mx-3 text-xs"></i>
                <span class="text-blue-600 font-semibold">Peta Desa</span>
            </nav>
        </div>
    </section>

    <!-- Informasi Lokasi Section -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <p class="text-blue-600 font-semibold mb-2">Lokasi</p>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Informasi Geografis</h2>
                <div class="w-24 h-1 bg-blue-600 mx-auto"></div>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto mb-16">
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-8 text-center shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                    <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-map-marker-alt text-3xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Alamat</h3>
                    <p class="text-gray-600">Desa Sempan, Kec. Pemali</p>
                    <p class="text-gray-600">Kabupaten Bangka</p>
                    <p class="text-gray-600">Kepulauan Bangka Belitung</p>
                </div>
                
                <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-2xl p-8 text-center shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                    <div class="w-20 h-20 bg-gradient-to-br from-green-500 to-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-globe text-3xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Koordinat</h3>
                    <p class="text-gray-600 font-mono text-sm">Latitude: -1.9549640</p>
                    <p class="text-gray-600 font-mono text-sm">Longitude: 105.9698886</p>
                </div>
                
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-2xl p-8 text-center shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                    <div class="w-20 h-20 bg-gradient-to-br from-purple-500 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-mountain text-3xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Ketinggian</h3>
                    <p class="text-gray-600 text-2xl font-bold">~50 mdpl</p>
                    <p class="text-gray-500 text-sm">Meter di atas permukaan laut</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Peta Google Maps Section -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <p class="text-blue-600 font-semibold mb-2">Peta Interaktif</p>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Lokasi Desa Sempan</h2>
                <div class="w-24 h-1 bg-blue-600 mx-auto mb-6"></div>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    Gunakan peta interaktif di bawah ini untuk melihat lokasi Desa Sempan secara detail. 
                    Anda dapat memperbesar, memperkecil, dan menjelajahi area sekitar desa.
                </p>
            </div>
            
            <div class="max-w-6xl mx-auto">
                <div class="map-container bg-white p-4">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63799.936759306336!2d105.96988964523447!3d-1.9549639949692261!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e22ef04761ba701%3A0x3a94d9da0a58519e!2sSempan%2C%20Kec.%20Pemali%2C%20Kabupaten%20Bangka%2C%20Kepulauan%20Bangka%20Belitung!5e0!3m2!1sid!2sid!4v1764730462236!5m2!1sid!2sid" 
                        width="100%" 
                        height="600" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade"
                        class="rounded-xl">
                    </iframe>
                </div>
                
                <!-- Petunjuk Penggunaan -->
                <div class="mt-8 bg-blue-50 border-l-4 border-blue-600 p-6 rounded-r-xl">
                    <h4 class="font-bold text-gray-800 mb-3 flex items-center">
                        <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                        Petunjuk Penggunaan Peta
                    </h4>
                    <ul class="space-y-2 text-gray-700">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-blue-600 mt-1 mr-3"></i>
                            <span>Klik dan seret untuk menggeser peta</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-blue-600 mt-1 mr-3"></i>
                            <span>Gunakan tombol + dan - untuk memperbesar atau memperkecil tampilan</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-blue-600 mt-1 mr-3"></i>
                            <span>Klik "View larger map" untuk membuka di Google Maps</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-blue-600 mt-1 mr-3"></i>
                            <span>Gunakan Street View untuk melihat kondisi jalan secara langsung</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Akses dan Transportasi Section -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <p class="text-blue-600 font-semibold mb-2">Transportasi</p>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Akses Menuju Desa</h2>
                <div class="w-24 h-1 bg-blue-600 mx-auto"></div>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 max-w-6xl mx-auto">
                <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl p-6 text-center shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-car text-2xl text-white"></i>
                    </div>
                    <h4 class="text-lg font-bold text-gray-800 mb-2">Kendaraan Pribadi</h4>
                    <p class="text-gray-600 text-sm">Akses jalan beraspal yang baik dari pusat kota</p>
                </div>
                
                <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl p-6 text-center shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-bus text-2xl text-white"></i>
                    </div>
                    <h4 class="text-lg font-bold text-gray-800 mb-2">Angkutan Umum</h4>
                    <p class="text-gray-600 text-sm">Tersedia angkutan umum dari terminal kota</p>
                </div>
                
                <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl p-6 text-center shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                    <div class="w-16 h-16 bg-gradient-to-br from-orange-500 to-orange-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-motorcycle text-2xl text-white"></i>
                    </div>
                    <h4 class="text-lg font-bold text-gray-800 mb-2">Ojek Online</h4>
                    <p class="text-gray-600 text-sm">Layanan ojek online tersedia hingga ke desa</p>
                </div>
                
                <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl p-6 text-center shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-clock text-2xl text-white"></i>
                    </div>
                    <h4 class="text-lg font-bold text-gray-800 mb-2">Waktu Tempuh</h4>
                    <p class="text-gray-600 text-sm">±30 menit dari pusat Kabupaten Bangka</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    @include('components.footer')

    <!-- JavaScript -->
    <script>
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

        // Scroll to top on page load
        window.scrollTo(0, 0);
    </script>
</body>
</html>
