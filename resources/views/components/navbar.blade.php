@props(['settings' => []])

<header id="navbar" class="fixed top-0 left-0 right-0 z-50 bg-white/90 backdrop-blur-md border-b border-gray-100/80 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3.5 group active:scale-[0.98] transition-transform" aria-label="Beranda Gratia Choir">
                <div class="p-1 bg-white rounded-xl shadow-sm border border-gray-100 group-hover:border-[#862B7A]/30 group-hover:shadow transition-all">
                    <img src="{{ asset('images/logo/gratia.jpg') }}" alt="Logo Gratia Choir" class="h-10 w-auto object-contain rounded-lg">
                </div>
                <div class="flex flex-col">
                    <span class="font-['Playfair_Display'] text-xl font-bold tracking-tight text-[#862B7A] group-hover:text-[#6a2260] transition-colors">Gratia Choir</span>
                    <span class="text-[10px] text-[#6B6B6B] tracking-wider uppercase -mt-0.5 font-medium hidden sm:block">SCU Semarang</span>
                </div>
            </a>

            <!-- Desktop Nav (Multi-page Navigation dengan Active Highlight) -->
            <nav class="hidden lg:flex items-center gap-7 text-sm font-medium">
                <a href="{{ route('home') }}"
                   class="nav-link py-1 relative transition-all active:scale-95 {{ request()->routeIs('home') ? 'text-[#862B7A] font-bold after:content-[\'\'] after:absolute after:bottom-0 after:left-0 after:right-0 after:h-0.5 after:bg-[#862B7A]' : 'text-[#1A1A1A] hover:text-[#862B7A] hover:-translate-y-0.5' }}">
                    Beranda
                </a>
                <a href="{{ route('tentang') }}"
                   class="nav-link py-1 relative transition-all active:scale-95 {{ request()->routeIs('tentang') ? 'text-[#862B7A] font-bold after:content-[\'\'] after:absolute after:bottom-0 after:left-0 after:right-0 after:h-0.5 after:bg-[#862B7A]' : 'text-[#1A1A1A] hover:text-[#862B7A] hover:-translate-y-0.5' }}">
                    Tentang Kami
                </a>
                <a href="{{ route('struktur') }}"
                   class="nav-link py-1 relative transition-all active:scale-95 {{ request()->routeIs('struktur') ? 'text-[#862B7A] font-bold after:content-[\'\'] after:absolute after:bottom-0 after:left-0 after:right-0 after:h-0.5 after:bg-[#862B7A]' : 'text-[#1A1A1A] hover:text-[#862B7A] hover:-translate-y-0.5' }}">
                    Struktur Organisasi
                </a>
                <a href="{{ route('prestasi') }}"
                   class="nav-link py-1 relative transition-all active:scale-95 {{ request()->routeIs('prestasi') ? 'text-[#862B7A] font-bold after:content-[\'\'] after:absolute after:bottom-0 after:left-0 after:right-0 after:h-0.5 after:bg-[#862B7A]' : 'text-[#1A1A1A] hover:text-[#862B7A] hover:-translate-y-0.5' }}">
                    Prestasi & Milestone
                </a>
                <a href="{{ route('dokumentasi') }}"
                   class="nav-link py-1 relative transition-all active:scale-95 {{ request()->routeIs('dokumentasi') ? 'text-[#862B7A] font-bold after:content-[\'\'] after:absolute after:bottom-0 after:left-0 after:right-0 after:h-0.5 after:bg-[#862B7A]' : 'text-[#1A1A1A] hover:text-[#862B7A] hover:-translate-y-0.5' }}">
                    Dokumentasi
                </a>
                <a href="{{ route('home') }}#kontak" class="btn-primary text-xs !py-2.5 !px-5 shadow-sm">
                    Hubungi Kami
                </a>
            </nav>

            <!-- Mobile Menu Toggle Button -->
            <button onclick="toggleMobileMenu()" type="button" class="lg:hidden interactive-pill p-2.5 rounded-lg text-[#1A1A1A] hover:bg-[#F7F5F8] focus:outline-none focus:ring-2 focus:ring-[#862B7A]" aria-label="Buka Menu Navigasi">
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
                <img src="{{ asset('images/logo/gratia.jpg') }}" alt="Logo Gratia Choir" class="h-10 w-auto rounded-lg">
                <span class="font-['Playfair_Display'] text-xl font-bold text-[#862B7A]">Gratia Choir</span>
            </div>
            <button onclick="toggleMobileMenu()" type="button" class="p-2 rounded-lg text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-[#862B7A]" aria-label="Tutup Menu Navigasi">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <nav class="flex flex-col items-center justify-center gap-6 my-auto text-xl font-semibold text-[#1A1A1A]">
            <a href="{{ route('home') }}" onclick="toggleMobileMenu()" class="{{ request()->routeIs('home') ? 'text-[#862B7A]' : 'hover:text-[#862B7A]' }} transition-colors">Beranda</a>
            <a href="{{ route('tentang') }}" onclick="toggleMobileMenu()" class="{{ request()->routeIs('tentang') ? 'text-[#862B7A]' : 'hover:text-[#862B7A]' }} transition-colors">Tentang Kami</a>
            <a href="{{ route('struktur') }}" onclick="toggleMobileMenu()" class="{{ request()->routeIs('struktur') ? 'text-[#862B7A]' : 'hover:text-[#862B7A]' }} transition-colors">Struktur Organisasi</a>
            <a href="{{ route('prestasi') }}" onclick="toggleMobileMenu()" class="{{ request()->routeIs('prestasi') ? 'text-[#862B7A]' : 'hover:text-[#862B7A]' }} transition-colors">Prestasi & Milestone</a>
            <a href="{{ route('dokumentasi') }}" onclick="toggleMobileMenu()" class="{{ request()->routeIs('dokumentasi') ? 'text-[#862B7A]' : 'hover:text-[#862B7A]' }} transition-colors">Dokumentasi</a>
            <a href="{{ route('home') }}#kontak" onclick="toggleMobileMenu()" class="btn-primary !px-8 !py-3 text-base mt-2">Hubungi Kami</a>
        </nav>

        <div class="text-center text-xs text-[#6B6B6B] border-t border-gray-100 pt-4">
            <p>{{ $settings['tagline'] ?? 'Singing for His Grace' }}</p>
            <p class="mt-1">Soegijapranata Catholic University</p>
        </div>
    </div>
</header>
