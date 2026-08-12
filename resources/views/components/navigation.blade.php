<!-- Mobile Navigation Menu -->
<div class="fixed inset-0 bg-black/50 z-40 hidden" id="mobileMenu">
    <div class="fixed right-0 top-0 h-full w-64 bg-white shadow-2xl transform transition-transform duration-300 translate-x-full" id="mobileMenuContent">
        <div class="p-6">
            <button class="text-2xl text-gray-700 mb-8" id="closeMobileMenu">
                <i class="fas fa-times"></i>
            </button>
            
            <nav>
                <ul class="space-y-4">
                    <li><a href="{{ route('home') }}" class="block text-gray-700 hover:text-blue-600 transition py-2">Beranda</a></li>
                    <li><a href="{{ route('profil') }}" class="block text-gray-700 hover:text-blue-600 transition py-2">Profil</a></li>
                    <li>
                        <div class="flex items-center justify-between py-2 text-gray-700 hover:text-blue-600 transition cursor-pointer font-medium" onclick="this.nextElementSibling.classList.toggle('hidden'); this.querySelector('.chevron-icon').classList.toggle('rotate-180');">
                            <span>Data & Statistik</span>
                            <i class="fas fa-chevron-down text-xs transition-transform duration-200 chevron-icon"></i>
                        </div>
                        <ul class="pl-3 space-y-2 mt-1 hidden border-l-2 border-blue-100 ml-2">
                            <li>
                                <a href="{{ route('infografis') }}" class="flex items-center text-gray-600 hover:text-blue-600 transition py-1.5 text-sm">
                                    <i class="fas fa-chart-line mr-2 text-blue-500 w-4 text-center"></i>
                                    <span>Infografis Desa</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('statistik.kependudukan') }}" class="flex items-center text-gray-600 hover:text-blue-600 transition py-1.5 text-sm">
                                    <i class="fas fa-chart-pie mr-2 text-blue-500 w-4 text-center"></i>
                                    <span>Statistik Data Desa</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('publikasi.desa.cantik') }}" class="flex items-center text-gray-600 hover:text-blue-600 transition py-1.5 text-sm">
                                    <i class="fas fa-file-invoice mr-2 text-blue-500 w-4 text-center"></i>
                                    <span>Publikasi Desa Cantik</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li><a href="{{ route('peta-desa') }}" class="block text-gray-700 hover:text-blue-600 transition py-2">Peta Desa</a></li>
                    <li><a href="{{ route('galeri') }}" class="block text-gray-700 hover:text-blue-600 transition py-2">Galeri</a></li>
                    <li><a href="{{ route('berita') }}" class="block text-gray-700 hover:text-blue-600 transition py-2">Berita</a></li>
                </ul>
            </nav>
        </div>
    </div>
</div>

<script>
    // Mobile menu toggle
    document.addEventListener('DOMContentLoaded', function() {
        const mobileToggle = document.getElementById('mobileToggle');
        const mobileMenu = document.getElementById('mobileMenu');
        const mobileMenuContent = document.getElementById('mobileMenuContent');
        const closeMobileMenu = document.getElementById('closeMobileMenu');
        
        if (mobileToggle && mobileMenu && mobileMenuContent) {
            mobileToggle.addEventListener('click', () => {
                mobileMenu.classList.remove('hidden');
                setTimeout(() => {
                    mobileMenuContent.classList.remove('translate-x-full');
                }, 10);
            });
            
            closeMobileMenu.addEventListener('click', () => {
                mobileMenuContent.classList.add('translate-x-full');
                setTimeout(() => {
                    mobileMenu.classList.add('hidden');
                }, 300);
            });
            
            mobileMenu.addEventListener('click', (e) => {
                if (e.target === mobileMenu) {
                    mobileMenuContent.classList.add('translate-x-full');
                    setTimeout(() => {
                        mobileMenu.classList.add('hidden');
                    }, 300);
                }
            });
            
            // Close mobile menu when clicking on a link
            const mobileLinks = mobileMenuContent.querySelectorAll('a');
            mobileLinks.forEach(link => {
                link.addEventListener('click', () => {
                    mobileMenuContent.classList.add('translate-x-full');
                    setTimeout(() => {
                        mobileMenu.classList.add('hidden');
                    }, 300);
                });
            });
        }
    });
</script>
