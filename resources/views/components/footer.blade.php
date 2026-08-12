<!-- Footer -->
<footer class="bg-gray-900 text-white py-12">
    <div class="container mx-auto px-4">
        <div class="grid md:grid-cols-4 gap-8 mb-8">
            <div>
                <h4 class="text-xl font-bold mb-4">Tentang {{ $siteSetting->site_name ?? 'Desa Sempan' }}</h4>
                <p class="text-gray-400 mb-4">{{ $siteSetting->site_description ?? 'Desa yang berkomitmen untuk terus berkembang dan memberikan pelayanan terbaik kepada masyarakat.' }}</p>
                <div class="flex gap-3">
                    @php
                        $fbVal = !empty($siteSetting->facebook_url) ? $siteSetting->facebook_url : 'https://facebook.com';
                        $fbUrl = str_starts_with($fbVal, 'http') ? $fbVal : 'https://' . $fbVal;

                        $igVal = !empty($siteSetting->instagram_url) ? $siteSetting->instagram_url : 'https://instagram.com';
                        $igUrl = str_starts_with($igVal, 'http') ? $igVal : 'https://' . $igVal;

                        $waVal = !empty($siteSetting->whatsapp_url)
                            ? $siteSetting->whatsapp_url
                            : (!empty($siteSetting->phone) ? 'https://wa.me/' . preg_replace('/[^0-9]/', '', $siteSetting->phone) : 'https://wa.me/6281234567890');
                        $waLink = str_starts_with($waVal, 'http') ? $waVal : 'https://' . $waVal;
                    @endphp

                    <!-- Facebook -->
                    <a href="{{ $fbUrl }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center hover:bg-blue-700 transition" title="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>

                    <!-- Instagram -->
                    <a href="{{ $igUrl }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 bg-gradient-to-tr from-yellow-500 via-pink-600 to-purple-600 rounded-full flex items-center justify-center hover:opacity-90 transition" title="Instagram">
                        <i class="fab fa-instagram text-lg"></i>
                    </a>

                    <!-- WhatsApp -->
                    <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center hover:bg-green-600 transition" title="WhatsApp">
                        <i class="fab fa-whatsapp text-xl"></i>
                    </a>

                    @if(!empty($siteSetting->youtube_url))
                    @php
                        $ytUrl = str_starts_with($siteSetting->youtube_url, 'http') ? $siteSetting->youtube_url : 'https://' . $siteSetting->youtube_url;
                    @endphp
                    <a href="{{ $ytUrl }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 bg-red-600 rounded-full flex items-center justify-center hover:bg-red-700 transition" title="YouTube">
                        <i class="fab fa-youtube"></i>
                    </a>
                    @endif
                </div>
            </div>
            
            <div>
                <h4 class="text-xl font-bold mb-4">Link Cepat</h4>
                <ul class="space-y-2 text-gray-400">
                    <li><a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a></li>
                    <li><a href="{{ route('profil') }}" class="hover:text-white transition">Profil Desa</a></li>
                    <li><a href="{{ route('infografis') }}" class="hover:text-white transition">Statistik</a></li>
                    <li><a href="{{ route('peta-desa') }}" class="hover:text-white transition">Peta</a></li>
                </ul>
            </div>
            
            <div>
                <h4 class="text-xl font-bold mb-4">Kontak Kami</h4>
                <ul class="space-y-3 text-gray-400">
                    @if($siteSetting->address)
                    <li class="flex items-start">
                        <i class="fas fa-map-marker-alt mt-1.5 mr-3 text-blue-500"></i>
                        <span>{{ $siteSetting->address }}</span>
                    </li>
                    @endif
                    @if($siteSetting->phone)
                    <li class="flex items-center">
                        <i class="fas fa-phone-alt mr-3 text-green-500"></i>
                        <span>{{ $siteSetting->phone }}</span>
                    </li>
                    @endif
                    @if($siteSetting->email)
                    <li class="flex items-center">
                        <i class="fas fa-envelope mr-3 text-yellow-500"></i>
                        <span>{{ $siteSetting->email }}</span>
                    </li>
                    @endif
                </ul>
            </div>
            
            <div>
                <h4 class="text-xl font-bold mb-4">Jam Pelayanan</h4>
                <div class="text-gray-400 space-y-2">
                    <p><strong class="text-white">Senin - Kamis</strong><br>{{ $siteSetting->working_hours_monday_thursday ?? '08:00 - 15:00 WIB' }}</p>
                    <p><strong class="text-white">Jumat</strong><br>{{ $siteSetting->working_hours_friday ?? '08:00 - 11:00 WIB' }}</p>
                    <p><strong class="text-white">Sabtu - Minggu</strong><br>{{ $siteSetting->working_hours_saturday_sunday ?? 'Tutup' }}</p>
                </div>
            </div>
        </div>
        
        <div class="border-t border-gray-800 pt-8 text-center text-gray-400">
            <p>&copy; {{ $siteSetting->copyright_year ?? date('Y') }} {{ $siteSetting->copyright_text ?? 'Desa Sempan. All Rights Reserved.' }}</p>
        </div>
    </div>
</footer>
