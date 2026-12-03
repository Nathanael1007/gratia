<x-layouts.app :settings="$settings">
    {{-- ======================================================== --}}
    {{-- 1. HERO SECTION (HOOK)                                    --}}
    {{-- ======================================================== --}}
    <section id="hero" class="relative min-h-[85vh] lg:min-h-[90vh] flex items-center pt-24 pb-16 overflow-hidden bg-gradient-to-b from-white via-[#F7F5F8]/50 to-white">
        <!-- Ambient background glows -->
        <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[32rem] h-[32rem] bg-[#862B7A]/5 rounded-full blur-3xl pointer-events-none" aria-hidden="true"></div>
        <div class="absolute bottom-10 right-10 w-80 h-80 bg-[#FFBC01]/10 rounded-full blur-3xl pointer-events-none" aria-hidden="true"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <!-- Center Hook Badge with Gratia Choir Logo -->
            <div class="flex justify-center mb-8 sm:mb-10 animate-fade-up">
                <a href="#instagram" class="interactive-pill inline-flex items-center gap-3.5 px-5 py-2.5 bg-white/95 backdrop-blur-md rounded-full shadow-md border border-purple-100 hover:border-[#862B7A]/40">
                    <img src="{{ asset('images/logo/gratia.jpg') }}" alt="Logo Gratia Choir" class="h-9 w-auto object-contain rounded-full shadow-sm">
                    <div class="flex items-center gap-2 text-xs">
                        <span class="font-bold text-[#862B7A] tracking-wider uppercase">UKM Gratia Choir</span>
                        <span class="text-gray-300">•</span>
                        <span class="text-gray-600 font-medium hidden sm:inline">Universitas Katolik Soegijapranata Semarang</span>
                        <span class="text-gray-600 font-medium sm:hidden">SCU Semarang</span>
                    </div>
                </a>
            </div>

            <!-- Two-Column Hero Grid: Left Text, Right Activity Photo Placeholder -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
                <!-- Left Column: Left-aligned Text Content -->
                <div class="lg:col-span-7 text-left animate-fade-up">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#862B7A]/10 text-[#862B7A] text-xs font-semibold uppercase tracking-wider mb-4">
                        <span class="w-2 h-2 rounded-full bg-[#862B7A] animate-pulse"></span>
                        <span>Paduan Suara Mahasiswa Berprestasi</span>
                    </div>

                    <h1 class="font-['Playfair_Display'] text-4xl sm:text-5xl lg:text-6xl font-extrabold text-[#1A1A1A] tracking-tight leading-[1.15] mb-4">
                        Gratia <span class="text-[#862B7A]">Choir</span>
                    </h1>

                    <p class="font-['Playfair_Display'] italic text-2xl sm:text-3xl lg:text-4xl text-[#FFBC01] font-semibold mb-5 drop-shadow-sm">
                        "{{ $settings['tagline'] ?? 'Singing for His Grace' }}"
                    </p>

                    <p class="text-base sm:text-lg text-[#6B6B6B] leading-relaxed mb-8 max-w-2xl">
                        Selamat datang di laman resmi Unit Kegiatan Mahasiswa Paduan Suara Mahasiswa Gratia Choir Universitas Katolik Soegijapranata (SCU). Harmoni suara yang memuliakan Tuhan dan mengharumkan nama almamater di panggung nasional serta dunia.
                    </p>

                    <!-- Key highlights (Interactable Minimalist Pills) -->
                    <div class="flex flex-wrap gap-3 mb-8">
                        <a href="{{ route('prestasi') }}" class="interactive-pill inline-flex items-center gap-2 px-3.5 py-2 bg-white rounded-xl border border-gray-200/80 hover:border-[#FFBC01] shadow-sm text-xs text-[#1A1A1A] font-semibold">
                            <span class="w-2 h-2 rounded-full bg-[#FFBC01]"></span>
                            <span>Finalis EGP 2026 Maribor, Slovenia</span>
                        </a>
                        <a href="{{ route('tentang') }}" class="interactive-pill inline-flex items-center gap-2 px-3.5 py-2 bg-white rounded-xl border border-gray-200/80 hover:border-[#862B7A] shadow-sm text-xs text-[#1A1A1A] font-semibold">
                            <span class="w-2 h-2 rounded-full bg-[#862B7A]"></span>
                            <span>Eksis Sejak 1991</span>
                        </a>
                        <a href="#lokasi" class="interactive-pill inline-flex items-center gap-2 px-3.5 py-2 bg-white rounded-xl border border-gray-200/80 hover:border-emerald-500 shadow-sm text-xs text-[#1A1A1A] font-semibold">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span>SCU Semarang</span>
                        </a>
                    </div>

                    <!-- Call to Action Buttons -->
                    <div class="flex flex-wrap items-center gap-4">
                        <a href="{{ route('tentang') }}" class="btn-primary text-sm !px-6 !py-3">
                            <span>Kenali Profil & Sejarah</span>
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                        <a href="{{ route('prestasi') }}" class="btn-outline text-sm !px-6 !py-3">
                            <span>Prestasi & Linimasa</span>
                        </a>
                        <a href="#instagram" class="interactive-pill inline-flex items-center gap-1 text-sm font-semibold text-[#862B7A] hover:text-[#6a2260] underline underline-offset-4 ml-1">
                            <span>Instagram & Kontak &darr;</span>
                        </a>
                    </div>
                </div>

                <!-- Right Column: Interactable Activity Showcase Card -->
                <div class="lg:col-span-5 animate-fade-up">
                    <a href="{{ route('dokumentasi') }}" class="block relative group focus:outline-none">
                        <!-- Decorative glow -->
                        <div class="absolute -inset-2 bg-gradient-to-r from-[#862B7A]/20 via-[#FFBC01]/20 to-[#862B7A]/10 rounded-3xl blur-xl opacity-60 group-hover:opacity-100 transition duration-500"></div>

                        <!-- Card Container -->
                        <div class="interactive-card relative aspect-[4/3] sm:aspect-[16/11] rounded-3xl border-2 border-dashed border-[#862B7A]/30 group-hover:border-[#862B7A] bg-gradient-to-br from-purple-50/60 via-white to-amber-50/40 p-6 sm:p-8 flex flex-col items-center justify-center text-center shadow-lg backdrop-blur-sm overflow-hidden">
                            <!-- Subtle musical notes decorative background -->
                            <div class="absolute top-4 right-4 text-[#862B7A]/10 text-6xl font-serif select-none pointer-events-none group-hover:scale-110 transition-transform duration-500">&#9835;</div>
                            <div class="absolute bottom-4 left-4 text-[#FFBC01]/20 text-5xl font-serif select-none pointer-events-none group-hover:scale-110 transition-transform duration-500">&#9834;</div>

                            <!-- Icon & Info -->
                            <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-white shadow-md border border-purple-100 flex items-center justify-center text-[#862B7A] mb-4 group-hover:scale-110 group-hover:bg-[#862B7A] group-hover:text-white transition-all duration-300">
                                <svg class="w-8 h-8 sm:w-10 sm:h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                </svg>
                            </div>

                            <span class="inline-block px-3 py-1 bg-[#862B7A]/10 text-[#862B7A] text-[11px] font-bold uppercase tracking-wider rounded-full mb-2">
                                Galeri Gratia Choir
                            </span>
                            <h3 class="font-['Playfair_Display'] text-lg sm:text-xl font-bold text-[#1A1A1A] group-hover:text-[#862B7A] transition-colors mb-2">
                                Dokumentasi Penampilan & Kegiatan
                            </h3>
                            <p class="text-xs sm:text-sm text-[#6B6B6B] max-w-xs leading-relaxed mb-3">
                                Saksikan rekaman penampilan konser, latihan, dan kebersamaan Gratia Choir.
                            </p>
                            <span class="inline-flex items-center gap-1.5 text-xs font-bold text-[#862B7A] group-hover:gap-2.5 transition-all">
                                <span>Buka Dokumentasi</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- ======================================================== --}}
    {{-- 2. QUICK NAVIGATION CARDS (INSPIRASI TI.UNIKA.AC.ID)      --}}
    {{-- ======================================================== --}}
    <section class="py-16 bg-[#F7F5F8] border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12 animate-fade-up">
                <span class="inline-block px-3 py-1 bg-[#862B7A]/10 text-[#862B7A] text-xs font-semibold rounded-full uppercase tracking-wider mb-3">
                    Jelajahi Portal
                </span>
                <h2 class="font-['Playfair_Display'] text-3xl sm:text-4xl font-bold text-[#1A1A1A] tracking-tight">
                    Informasi & Aktivitas Gratia Choir
                </h2>
                <div class="w-16 h-1 bg-[#FFBC01] rounded-full mx-auto mt-4"></div>
                <p class="text-sm sm:text-base text-[#6B6B6B] mt-3 max-w-xl mx-auto leading-relaxed">
                    Akses informasi lengkap tentang sejarah, kepengurusan, prestasi, dan galeri pertunjukan kami melalui menu di bawah.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 animate-fade-up">
                <!-- 1. Tentang Kami -->
                <a href="{{ route('tentang') }}" class="group card interactive-card p-6 bg-white hover:border-[#862B7A] flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-[#862B7A]/10 text-[#862B7A] flex items-center justify-center mb-4 group-hover:bg-[#862B7A] group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        </div>
                        <h3 class="font-['Playfair_Display'] text-xl font-bold text-[#1A1A1A] group-hover:text-[#862B7A] transition-colors mb-2">
                            Tentang Kami
                        </h3>
                        <p class="text-xs sm:text-sm text-[#6B6B6B] leading-relaxed">
                            Sejarah perjalanan berdirinya Gratia Choir sejak 1991, profil organisasi, serta visi dan misi utama.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-between text-xs font-semibold text-[#862B7A]">
                        <span>Buka Halaman</span>
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </div>
                </a>

                <!-- 2. Struktur Organisasi -->
                <a href="{{ route('struktur') }}" class="group card interactive-card p-6 bg-white hover:border-[#862B7A] flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-purple-100 text-[#862B7A] flex items-center justify-center mb-4 group-hover:bg-[#862B7A] group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <h3 class="font-['Playfair_Display'] text-xl font-bold text-[#1A1A1A] group-hover:text-[#862B7A] transition-colors mb-2">
                            Struktur Organisasi
                        </h3>
                        <p class="text-xs sm:text-sm text-[#6B6B6B] leading-relaxed">
                            Bagan hierarki kepengurusan UKM Gratia Choir dari pembina, konduktor, hingga bidang kerja.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-between text-xs font-semibold text-[#862B7A]">
                        <span>Buka Halaman</span>
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </div>
                </a>

                <!-- 3. Prestasi & Milestone -->
                <a href="{{ route('prestasi') }}" class="group card interactive-card p-6 bg-white hover:border-[#862B7A] flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-amber-100 text-[#FFBC01] flex items-center justify-center mb-4 group-hover:bg-[#FFBC01] group-hover:text-[#1A1A1A] transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                        </div>
                        <h3 class="font-['Playfair_Display'] text-xl font-bold text-[#1A1A1A] group-hover:text-[#862B7A] transition-colors mb-2">
                            Prestasi & Linimasa
                        </h3>
                        <p class="text-xs sm:text-sm text-[#6B6B6B] leading-relaxed">
                            Deretan trofi, penghargaan nasional & internasional, serta milestone perjalanan bersejarah.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-between text-xs font-semibold text-[#862B7A]">
                        <span>Buka Halaman</span>
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </div>
                </a>

                <!-- 4. Dokumentasi -->
                <a href="{{ route('dokumentasi') }}" class="group card interactive-card p-6 bg-white hover:border-[#862B7A] flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-teal-100 text-teal-700 flex items-center justify-center mb-4 group-hover:bg-teal-600 group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        </div>
                        <h3 class="font-['Playfair_Display'] text-xl font-bold text-[#1A1A1A] group-hover:text-[#862B7A] transition-colors mb-2">
                            Dokumentasi Galeri
                        </h3>
                        <p class="text-xs sm:text-sm text-[#6B6B6B] leading-relaxed">
                            Koleksi rekaman video penampilan konser dan foto-foto dokumentasi kegiatan Gratia Choir.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-between text-xs font-semibold text-[#862B7A]">
                        <span>Buka Halaman</span>
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </div>
                </a>
            </div>
        </div>
    </section>

    {{-- ======================================================== --}}
    {{-- 3. INSTAGRAM LIVE SCROLLABLE SECTION (@gratiachoir)      --}}
    {{-- ======================================================== --}}
    <section id="instagram" class="section-padding bg-white border-t border-gray-100">
        <div class="max-w-5xl mx-auto px-4">
            <div class="text-center mb-10 animate-fade-up">
                <span class="interactive-pill inline-flex items-center gap-2 px-3.5 py-1.5 bg-gradient-to-r from-[#833AB4]/10 via-[#E1306C]/10 to-[#FCAF45]/10 text-[#E1306C] text-xs font-bold rounded-full uppercase tracking-wider mb-3">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                    <span>Instagram Resmi</span>
                </span>
                <h2 class="font-['Playfair_Display'] text-3xl sm:text-4xl font-bold text-[#1A1A1A] tracking-tight">
                    Preview Live @gratiachoir
                </h2>
                <div class="w-16 h-1 bg-[#FFBC01] rounded-full mx-auto mt-4"></div>
                <p class="text-sm sm:text-base text-[#6B6B6B] mt-3 max-w-xl mx-auto leading-relaxed">
                    Gulir langsung pratinjau Instagram resmi kami di bawah ini untuk melihat postingan dan aktivitas terbaru Gratia Choir.
                </p>
            </div>

            <!-- Minimalist Scrollable Official Instagram Container -->
            <div class="flex justify-center animate-fade-up">
                <div class="w-full max-w-[680px] rounded-2xl overflow-hidden shadow-lg border border-gray-200/90 bg-white transition-shadow duration-300 hover:shadow-xl">
                    <!-- Minimalist Interactive Header Bar -->
                    <div class="px-4 sm:px-5 py-3 bg-[#FAFAFA] border-b border-gray-200/80 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse shrink-0"></span>
                            <span class="text-xs sm:text-sm font-semibold text-[#1A1A1A] truncate">@gratiachoir</span>
                            <span class="hidden sm:inline-block text-[11px] text-[#6B6B6B] px-2 py-0.5 bg-white border border-gray-200 rounded-full">Scrollable</span>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <button
                                type="button"
                                onclick="toggleInstagramExpand(this)"
                                class="interactive-pill inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white hover:bg-gray-100 border border-gray-200 text-xs font-medium text-[#1A1A1A]">
                                <svg class="w-3.5 h-3.5 text-[#862B7A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
                                </svg>
                                <span data-expand-label>Perluas</span>
                            </button>
                            <a
                                href="{{ $settings['instagram'] ?? 'https://www.instagram.com/gratiachoir' }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="interactive-pill inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#862B7A] hover:bg-[#6a2260] text-white text-xs font-semibold">
                                <span>Buka IG</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Scrollable Live Instagram Embed Viewport -->
                    <div
                        id="instagram-scroll-viewport"
                        data-lenis-prevent
                        data-expanded="false"
                        class="max-h-[540px] sm:max-h-[600px] overflow-y-auto overscroll-contain minimal-scrollbar bg-white transition-[max-height] duration-300 ease-out">
                        <blockquote
                            class="instagram-media"
                            data-instgrm-permalink="https://www.instagram.com/gratiachoir/?utm_source=ig_embed&amp;utm_campaign=loading"
                            data-instgrm-version="14"
                            style="background:#FFF; border:0; border-radius:0; box-shadow:none; margin:0 auto; max-width:680px; min-width:280px; padding:0; width:100%;">
                            <div class="p-10 text-center">
                                <div class="w-14 h-14 rounded-full bg-gradient-to-tr from-[#FCAF45] via-[#E1306C] to-[#833AB4] p-0.5 mx-auto mb-3">
                                    <img src="{{ asset('images/logo/gratia.jpg') }}" alt="Gratia Choir" class="w-full h-full object-contain rounded-full bg-white p-1">
                                </div>
                                <p class="text-sm font-semibold text-[#1A1A1A] mb-1">@gratiachoir</p>
                                <p class="text-xs text-[#6B6B6B] mb-4">Memuat pratinjau langsung dari Instagram...</p>
                                <a href="{{ $settings['instagram'] ?? 'https://www.instagram.com/gratiachoir' }}" target="_blank" rel="noopener noreferrer"
                                   class="btn-primary text-xs !px-5 !py-2.5">
                                    <span>Buka @gratiachoir di Instagram</span>
                                </a>
                            </div>
                        </blockquote>
                    </div>

                    <!-- Minimalist Scroll Controls Footer -->
                    <div class="px-4 sm:px-5 py-2.5 bg-[#FAFAFA] border-t border-gray-200/80 flex items-center justify-between text-[11px] text-[#6B6B6B]">
                        <span>Scroll di dalam area ini untuk menjelajahi postingan</span>
                        <button
                            type="button"
                            onclick="document.getElementById('instagram-scroll-viewport')?.scrollTo({ top: 0, behavior: 'smooth' })"
                            class="interactive-pill px-2.5 py-1 rounded-md bg-white border border-gray-200 hover:border-[#862B7A] hover:text-[#862B7A] font-medium">
                            Ke Atas &uarr;
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ======================================================== --}}
    {{-- 4. CONTACT PERSON SECTION (TANPA FORMULIR)                --}}
    {{-- ======================================================== --}}
    <section id="kontak" class="section-padding bg-gradient-to-b from-[#1A1A1A] via-[#161616] to-[#0D0D0D] text-white border-t border-gray-800 relative overflow-hidden">
        <!-- Background subtle lighting effects -->
        <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-96 h-96 bg-[#862B7A]/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-32 right-10 w-96 h-96 bg-[#FFBC01]/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-6xl mx-auto px-4 relative z-10">
            <div class="text-center mb-12 animate-fade-up">
                <span class="interactive-pill inline-block px-4 py-1.5 bg-[#862B7A] text-white text-xs font-bold rounded-full uppercase tracking-wider mb-3 shadow-sm">
                    Kolaborasi & Undangan Penampilan
                </span>
                <h2 class="font-['Playfair_Display'] text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight text-white">
                    Hubungi Pengurus
                </h2>
                <div class="w-16 h-1 bg-[#FFBC01] rounded-full mx-auto mt-4"></div>
                <p class="text-sm sm:text-base text-gray-300 mt-4 max-w-2xl mx-auto leading-relaxed">
                    Tertarik mengundang penampilan Gratia Choir, kolaborasi konser, pelayanan liturgi, atau kerja sama kemitraan? Pilih topik atau hubungi langsung perwakilan kami.
                </p>
            </div>

            <!-- Featured WhatsApp Hero Card (Thea Atra Vania) -->
            <div class="max-w-3xl mx-auto bg-gradient-to-br from-white/10 via-white/5 to-white/0 border border-white/20 rounded-3xl p-6 sm:p-10 shadow-2xl backdrop-blur-md mb-12 relative overflow-hidden text-center hover:border-[#FFBC01]/50 transition-all duration-300">
                <!-- Status Badge -->
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 bg-emerald-500/20 border border-emerald-500/40 rounded-full text-emerald-400 text-xs font-semibold mb-6">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Layanan Cepat Tanggap via WhatsApp</span>
                </div>

                <div class="flex flex-col items-center">
                    <!-- Avatar circle with Gratia Choir Logo and golden ring -->
                    <div class="w-20 h-20 rounded-full bg-gradient-to-tr from-[#862B7A] to-[#FFBC01] p-1 shadow-lg shadow-purple-900/50 mb-4 transition-transform duration-300 hover:scale-105">
                        <div class="w-full h-full bg-white rounded-full flex items-center justify-center overflow-hidden p-1 shadow-inner">
                            <img src="{{ asset('images/logo/gratia.jpg') }}" alt="Logo Gratia Choir" class="w-full h-full object-contain rounded-full">
                        </div>
                    </div>

                    <span class="px-3 py-1 bg-[#FFBC01] text-[#1A1A1A] text-xs font-black rounded-full uppercase tracking-widest mb-2 shadow-sm">
                        Ketua Umum Gratia Choir
                    </span>

                    <h3 class="font-['Playfair_Display'] text-2xl sm:text-3xl font-bold text-white mb-2">
                        Thea Atra Vania
                    </h3>

                    <p class="text-sm text-gray-300 max-w-lg mb-5 leading-relaxed">
                        Siap melayani pertanyaan mengenai jadwal pertunjukan, undangan resmi perayaan kampus/liturgi, sponsorship, dan kolaborasi musikal.
                    </p>

                    <!-- Interactive Minimalist Service Topic Pills -->
                    <div class="flex flex-wrap items-center justify-center gap-2 mb-3" data-service-tags>
                        @foreach(['Konser & Pertunjukan', 'Liturgi / Misa', 'Pernikahan', 'Wisuda & Acara Kampus', 'Sponsorship'] as $service)
                            <button
                                type="button"
                                data-service-btn
                                onclick="selectServiceTag(this, '{{ $service }}')"
                                class="interactive-pill px-3 py-1.5 rounded-full text-xs border bg-white/5 text-gray-300 border-white/15 hover:border-[#FFBC01]/60 hover:text-white">
                                {{ $service }}
                            </button>
                        @endforeach
                    </div>
                    <p id="selected-service-hint" class="text-[11px] text-[#FFBC01] font-medium mb-5 opacity-0 transition-opacity duration-200 h-4"></p>

                    <!-- WHATSAPP CTA + QUICK COPY -->
                    <div class="w-full max-w-md space-y-3">
                        <a
                            id="whatsapp-cta-link"
                            href="https://wa.me/6285117300395?text=Halo%20Thea%20Atra%20Vania%2C%20saya%20ingin%20berkonsultasi%20mengenai%20undangan%2Fkolaborasi%20Gratia%20Choir"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="ui-ripple-host group relative inline-flex items-center justify-center gap-3 w-full px-6 sm:px-8 py-4 sm:py-5 rounded-2xl text-white font-bold text-base sm:text-lg shadow-2xl transition-all duration-200 bg-gradient-to-r from-emerald-500 via-emerald-600 to-teal-600 hover:from-emerald-400 hover:to-teal-500 hover:shadow-emerald-500/40 hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.98]">
                            <!-- WhatsApp Icon -->
                            <svg class="w-7 h-7 shrink-0 text-white fill-current transition-transform duration-300 group-hover:scale-110" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>

                            <div class="text-left">
                                <span class="block text-xs uppercase tracking-wider font-semibold opacity-90">Kirim Pesan WhatsApp</span>
                                <span class="block text-sm sm:text-base font-extrabold tracking-wide">+62 851-1730-0395</span>
                            </div>

                            <svg class="w-5 h-5 ml-auto text-white/80 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>

                        <button
                            type="button"
                            onclick="copyTextWithFeedback(this, '+6285117300395')"
                            class="interactive-pill inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl bg-white/5 hover:bg-white/10 border border-white/15 text-xs text-gray-300 hover:text-white">
                            <svg class="w-3.5 h-3.5 text-[#FFBC01]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                            <span data-copy-label>Salin Nomor WhatsApp</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Supporting Information Grid (Sekretariat, Layanan Musik, Media Sosial) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-5xl mx-auto">
                <!-- 1. Alamat Sekretariat -->
                <div class="interactive-card bg-white/5 border border-white/10 hover:border-[#FFBC01]/40 rounded-2xl p-6 text-center md:text-left">
                    <div class="w-12 h-12 rounded-xl bg-[#862B7A]/30 text-[#FFBC01] flex items-center justify-center mb-4 mx-auto md:mx-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <h4 class="font-['Playfair_Display'] text-lg font-bold text-white mb-1.5">Sekretariat</h4>
                    <p class="text-xs text-gray-400 leading-relaxed mb-3">
                        Gedung Thomas Aquinas, Kampus Soegijapranata Catholic University (SCU), Jl. Pawiyatan Luhur IV/1, Bendan Dhuwur, Semarang
                    </p>
                    <a href="#lokasi" class="interactive-pill inline-flex items-center gap-1.5 text-xs text-[#FFBC01] hover:underline font-semibold">
                        <span>Lihat Peta Lokasi SCU &darr;</span>
                    </a>
                </div>

                <!-- 2. Layanan Pertunjukan -->
                <a href="#whatsapp-cta-link" class="interactive-card block bg-white/5 border border-white/10 hover:border-[#FFBC01]/40 rounded-2xl p-6 text-center md:text-left">
                    <div class="w-12 h-12 rounded-xl bg-purple-900/30 text-[#FFBC01] flex items-center justify-center mb-4 mx-auto md:mx-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"/>
                        </svg>
                    </div>
                    <h4 class="font-['Playfair_Display'] text-lg font-bold text-white mb-1.5">Layanan Musik</h4>
                    <p class="text-xs text-gray-400 leading-relaxed mb-3">
                        Paduan Suara Konser, Pelayanan Liturgi Misa / Pernikahan, Upacara Wisuda, Festival Budaya, dan Acara Kenegaraan/Institusi.
                    </p>
                    <span class="inline-flex items-center gap-1.5 text-xs text-[#FFBC01] font-semibold">
                        <span>Konsultasi Jadwal &uarr;</span>
                    </span>
                </a>

                <!-- 3. Kanal Resmi & Portofolio -->
                <div class="interactive-card bg-white/5 border border-white/10 hover:border-[#FFBC01]/40 rounded-2xl p-6 text-center md:text-left">
                    <div class="w-12 h-12 rounded-xl bg-amber-500/20 text-[#FFBC01] flex items-center justify-center mb-4 mx-auto md:mx-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                        </svg>
                    </div>
                    <h4 class="font-['Playfair_Display'] text-lg font-bold text-white mb-2">Media Sosial</h4>
                    <div class="flex flex-col gap-2 text-xs">
                        <a href="{{ $settings['instagram'] ?? 'https://instagram.com/gratiachoir' }}" target="_blank" rel="noopener noreferrer" class="interactive-pill px-3 py-1.5 rounded-lg bg-white/5 hover:bg-white/10 text-gray-200 hover:text-[#FFBC01] inline-flex items-center justify-between gap-2">
                            <span>Instagram: @gratiachoir</span>
                            <span>&nearr;</span>
                        </a>
                        <a href="{{ $settings['youtube'] ?? 'https://www.youtube.com/@gratiachoir1991' }}" target="_blank" rel="noopener noreferrer" class="interactive-pill px-3 py-1.5 rounded-lg bg-white/5 hover:bg-white/10 text-gray-200 hover:text-[#FFBC01] inline-flex items-center justify-between gap-2">
                            <span>YouTube: Gratia Choir SCU</span>
                            <span>&nearr;</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ======================================================== --}}
    {{-- 5. LOKASI SCU (GOOGLE MAPS EMBED)                        --}}
    {{-- ======================================================== --}}
    @if(!empty($settings['maps_embed']))
        <section id="lokasi" class="section-padding bg-[#0D0D0D] text-white border-t border-white/10">
            <div class="max-w-5xl mx-auto px-4">
                <div class="text-center mb-10 animate-fade-up">
                    <span class="interactive-pill inline-block px-3.5 py-1.5 bg-[#FFBC01]/15 text-[#FFBC01] text-xs font-bold rounded-full uppercase tracking-wider mb-3">
                        Lokasi Sekretariat & Kampus
                    </span>
                    <h2 class="font-['Playfair_Display'] text-3xl sm:text-4xl font-bold text-white tracking-tight">
                        Lokasi SCU Semarang
                    </h2>
                    <div class="w-16 h-1 bg-[#FFBC01] rounded-full mx-auto mt-4"></div>
                    <p class="text-sm sm:text-base text-gray-300 mt-3 max-w-xl mx-auto leading-relaxed">
                        Gedung Thomas Aquinas, Universitas Katolik Soegijapranata (SCU), Jl. Pawiyatan Luhur IV/1, Bendan Dhuwur, Semarang.
                    </p>
                </div>

                <div class="rounded-3xl overflow-hidden border border-white/10 hover:border-[#FFBC01]/35 transition-colors duration-300 shadow-2xl bg-[#1A1A1A] animate-fade-up">
                    <div class="px-4 sm:px-6 py-3.5 bg-white/5 border-b border-white/10 flex flex-wrap items-center justify-between gap-3 text-xs">
                        <div class="flex items-center gap-2 text-gray-300">
                            <span class="w-2 h-2 rounded-full bg-[#FFBC01] animate-pulse"></span>
                            <span class="font-medium text-white">Unika Soegijapranata</span>
                            <span class="text-gray-400">• Kampus Bendan Dhuwur, Semarang</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <button
                                type="button"
                                onclick="copyTextWithFeedback(this, 'Gedung Thomas Aquinas, Kampus Unika Soegijapranata (SCU), Jl. Pawiyatan Luhur IV/1, Bendan Dhuwur, Semarang')"
                                class="interactive-pill inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/5 hover:bg-white/10 border border-white/15 text-gray-200 hover:text-white font-medium">
                                <span data-copy-label>Salin Alamat</span>
                            </button>
                            <a
                                href="{{ $settings['maps_url'] ?? 'https://maps.app.goo.gl/eqiMsU9sfngkr9ow7' }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="interactive-pill inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#FFBC01] hover:bg-amber-300 text-[#1A1A1A] font-bold">
                                <span>Buka Google Maps</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                    <iframe
                        src="{{ $settings['maps_embed'] }}"
                        width="100%"
                        height="380"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Lokasi Kampus Unika Soegijapranata - Sekretariat Gratia Choir">
                    </iframe>
                </div>
            </div>
        </section>
    @endif

    @push('scripts')
        <script async src="https://www.instagram.com/embed.js"></script>
    @endpush
</x-layouts.app>
