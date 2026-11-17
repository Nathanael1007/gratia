@props(['settings' => []])

<header id="navbar" class="fixed top-0 left-0 right-0 z-50 bg-transparent transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <!-- Brand Logo -->
            <a href="#hero" class="flex items-center gap-3 group" aria-label="Beranda Gratia Choir">
                <div class="p-1 bg-white rounded-lg shadow-sm">
                    <img src="{{ asset('images/logo/gratia.jpg') }}" alt="Logo Gratia Choir" class="h-10 w-auto object-contain">
                </div>
                <div class="flex flex-col">
                    <span class="font-['Playfair_Display'] text-xl font-bold tracking-tight text-[#862B7A]">Gratia Choir</span>
                    <span class="text-[10px] text-[#6B6B6B] tracking-wider uppercase -mt-1 hidden sm:block">SCU Semarang</span>
                </div>
            </a>

            <!-- Desktop Nav -->
            <nav class="hidden lg:flex items-center gap-8 text-sm font-medium text-[#1A1A1A]">
                <a href="#sejarah" class="nav-link hover:text-[#862B7A] transition-colors">Sejarah</a>
                <a href="#profil" class="nav-link hover:text-[#862B7A] transition-colors">Profil</a>
                <a href="#struktur" class="nav-link hover:text-[#862B7A] transition-colors">Struktur</a>
                <a href="#prestasi" class="nav-link hover:text-[#862B7A] transition-colors">Prestasi</a>
                <a href="#milestone" class="nav-link hover:text-[#862B7A] transition-colors">Milestone</a>
                <a href="#galeri" class="nav-link hover:text-[#862B7A] transition-colors">Galeri</a>
                <a href="#kontak" class="btn-primary text-xs !py-2.5 !px-5">Hubungi Kami</a>
            </nav>

            <!-- Mobile Menu Toggle Button -->
            <button onclick="toggleMobileMenu()" type="button" class="lg:hidden p-2.5 rounded-lg text-[#1A1A1A] hover:bg-[#F7F5F8] transition-colors focus:outline-none focus:ring-2 focus:ring-[#862B7A]" aria-label="Buka Menu Navigasi">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Fullscreen Overlay -->
    <div id="mobile-menu" class="hidden fixed inset-0 z-50 bg-white flex flex-col justify-between p-6">
        <div class="flex items-center justify-between border-b border-gray-100 pb-4">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo/gratia.jpg') }}" alt="Logo Gratia Choir" class="h-10 w-auto">
                <span class="font-['Playfair_Display'] text-xl font-bold text-[#862B7A]">Gratia Choir</span>
            </div>
            <button onclick="toggleMobileMenu()" type="button" class="p-2 rounded-lg text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-[#862B7A]" aria-label="Tutup Menu Navigasi">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <nav class="flex flex-col items-center justify-center gap-6 my-auto text-xl font-semibold text-[#1A1A1A]">
            <a href="#sejarah" onclick="toggleMobileMenu()" class="hover:text-[#862B7A] transition-colors">Sejarah</a>
            <a href="#profil" onclick="toggleMobileMenu()" class="hover:text-[#862B7A] transition-colors">Profil</a>
            <a href="#struktur" onclick="toggleMobileMenu()" class="hover:text-[#862B7A] transition-colors">Struktur Organisasi</a>
            <a href="#prestasi" onclick="toggleMobileMenu()" class="hover:text-[#862B7A] transition-colors">Prestasi</a>
            <a href="#milestone" onclick="toggleMobileMenu()" class="hover:text-[#862B7A] transition-colors">Milestone</a>
            <a href="#galeri" onclick="toggleMobileMenu()" class="hover:text-[#862B7A] transition-colors">Galeri</a>
            <a href="#kontak" onclick="toggleMobileMenu()" class="btn-primary !px-8 !py-3 text-base mt-2">Hubungi Kami</a>
        </nav>

        <div class="text-center text-xs text-[#6B6B6B] border-t border-gray-100 pt-4">
            <p>{{ $settings['tagline'] ?? 'Singing for His Grace' }}</p>
            <p class="mt-1">Soegijapranata Catholic University</p>
        </div>
    </div>
</header>

