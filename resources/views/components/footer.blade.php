@props(['settings' => []])

<footer class="bg-[#F7F5F8] border-t border-gray-200/60 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- ======================================================== --}}
        {{-- INSTAGRAM EXACT FEED PREVIEW (@gratiachoir)              --}}
        {{-- Sesuai tampilan persis feed dark mode Instagram resmi   --}}
        {{-- ======================================================== --}}
        <div class="mb-14 bg-[#000000] text-white rounded-3xl border border-white/10 shadow-2xl overflow-hidden">
            <!-- Top Instagram Browser / App Header Bar -->
            <div class="px-5 py-4 border-b border-[#262626] flex items-center justify-between bg-[#000000]">
                <div class="flex items-center gap-3">
                    <!-- Instagram Logo & Verified Handle -->
                    <div class="w-8 h-8 rounded-full p-[2px] bg-gradient-to-tr from-[#FCAF45] via-[#E1306C] to-[#833AB4]">
                        <img src="{{ asset('images/logo/gratia.jpg') }}" alt="Gratia Choir" class="w-full h-full object-contain rounded-full bg-black p-0.5">
                    </div>
                    <div>
                        <div class="flex items-center gap-1.5">
                            <span class="font-bold text-sm text-white tracking-tight">gratiachoir</span>
                            <svg class="w-3.5 h-3.5 text-[#0095F6] fill-current" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                            </svg>
                        </div>
                        <span class="text-[11px] text-gray-400 block -mt-0.5">Gratia Choir SCU &bull; Instagram Feed</span>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ $settings['instagram'] ?? 'https://www.instagram.com/gratiachoir' }}" target="_blank" rel="noopener noreferrer"
                       class="px-4 py-1.5 rounded-lg bg-[#0095F6] hover:bg-[#1877F2] text-white text-xs font-semibold transition-colors flex items-center gap-1.5 shadow-sm">
                        <span>Ikuti</span>
                    </a>
                    <a href="{{ $settings['instagram'] ?? 'https://www.instagram.com/gratiachoir' }}" target="_blank" rel="noopener noreferrer"
                       class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#262626] hover:bg-[#363636] text-xs text-gray-200 transition-colors">
                        <span>Buka Aplikasi</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                </div>
            </div>

            <!-- Story Highlights Row (Persis seperti screenshot sorotan Gratia Choir) -->
            <div class="py-5 px-4 sm:px-8 border-b border-[#262626] bg-[#000000] overflow-x-auto scrollbar-none">
                <div class="flex items-center justify-center min-w-max gap-4 sm:gap-6 mx-auto">
                    <!-- Highlight 1: 4th SICC -->
                    <a href="{{ $settings['instagram'] ?? 'https://www.instagram.com/gratiachoir' }}" target="_blank" rel="noopener noreferrer" class="flex flex-col items-center gap-1.5 group">
                        <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full p-[2px] border border-gray-700 group-hover:border-white transition-all bg-black">
                            <img src="{{ asset('images/instagram/story_sicc.jpg') }}" alt="4th SICC" class="w-full h-full object-cover rounded-full">
                        </div>
                        <span class="text-[11px] text-gray-300 font-medium tracking-tight">4th SICC</span>
                    </a>

                    <!-- Highlight 2: EVERMORE -->
                    <a href="{{ $settings['instagram'] ?? 'https://www.instagram.com/gratiachoir' }}" target="_blank" rel="noopener noreferrer" class="flex flex-col items-center gap-1.5 group">
                        <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full p-[2px] border border-gray-700 group-hover:border-white transition-all bg-black">
                            <img src="{{ asset('images/instagram/story_evermore.jpg') }}" alt="EVERMORE" class="w-full h-full object-cover rounded-full">
                        </div>
                        <span class="text-[11px] text-gray-300 font-medium tracking-tight">EVERMORE</span>
                    </a>

                    <!-- Highlight 3: On Duty! -->
                    <a href="{{ $settings['instagram'] ?? 'https://www.instagram.com/gratiachoir' }}" target="_blank" rel="noopener noreferrer" class="flex flex-col items-center gap-1.5 group">
                        <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full p-[2px] border border-gray-700 group-hover:border-white transition-all bg-black">
                            <img src="{{ asset('images/instagram/story_onduty.jpg') }}" alt="On Duty!" class="w-full h-full object-cover rounded-full">
                        </div>
                        <span class="text-[11px] text-gray-300 font-medium tracking-tight">On Duty!</span>
                    </a>

                    <!-- Highlight 4: EGP Final -->
                    <a href="{{ $settings['instagram'] ?? 'https://www.instagram.com/gratiachoir' }}" target="_blank" rel="noopener noreferrer" class="flex flex-col items-center gap-1.5 group">
                        <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full p-[2px] border border-gray-700 group-hover:border-white transition-all bg-black">
                            <img src="{{ asset('images/instagram/story_egp.jpg') }}" alt="EGP Final" class="w-full h-full object-cover rounded-full">
                        </div>
                        <span class="text-[11px] text-gray-300 font-medium tracking-tight">EGP Final</span>
                    </a>

                    <!-- Highlight 5: ANOH -->
                    <a href="{{ $settings['instagram'] ?? 'https://www.instagram.com/gratiachoir' }}" target="_blank" rel="noopener noreferrer" class="flex flex-col items-center gap-1.5 group">
                        <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full p-[2px] border border-gray-700 group-hover:border-white transition-all bg-black">
                            <img src="{{ asset('images/instagram/story_anoh.jpg') }}" alt="ANOH" class="w-full h-full object-cover rounded-full">
                        </div>
                        <span class="text-[11px] text-gray-300 font-medium tracking-tight">ANOH</span>
                    </a>

                    <!-- Highlight 6: BULGARIA -->
                    <a href="{{ $settings['instagram'] ?? 'https://www.instagram.com/gratiachoir' }}" target="_blank" rel="noopener noreferrer" class="flex flex-col items-center gap-1.5 group">
                        <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full p-[2px] border border-gray-700 group-hover:border-white transition-all bg-black">
                            <img src="{{ asset('images/instagram/story_bulgaria.jpg') }}" alt="BULGARIA" class="w-full h-full object-cover rounded-full">
                        </div>
                        <span class="text-[11px] text-gray-300 font-medium tracking-tight">BULGARIA</span>
                    </a>

                    <!-- Highlight 7: SURAKARTA -->
                    <a href="{{ $settings['instagram'] ?? 'https://www.instagram.com/gratiachoir' }}" target="_blank" rel="noopener noreferrer" class="flex flex-col items-center gap-1.5 group">
                        <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full p-[2px] border border-gray-700 group-hover:border-white transition-all bg-black">
                            <img src="{{ asset('images/instagram/story_surakarta.jpg') }}" alt="SURAKARTA" class="w-full h-full object-cover rounded-full">
                        </div>
                        <span class="text-[11px] text-gray-300 font-medium tracking-tight">SURAKARTA</span>
                    </a>
                </div>
            </div>

            <!-- Feed Tabs (POSTS, REELS, TAGGED persis seperti Instagram) -->
            <div class="flex items-center justify-center gap-12 sm:gap-16 border-b border-[#262626] bg-[#000000]">
                <!-- Tab 1: Posts (Active with top white indicator) -->
                <button type="button" class="flex items-center gap-1.5 py-3 border-t-2 border-white -mt-[1px] text-white text-xs font-semibold tracking-wider">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M3 3h4v4H3zm7 0h4v4h-4zm7 0h4v4h-4zM3 10h4v4H3zm7 0h4v4h-4zm7 0h4v4h-4zM3 17h4v4H3zm7 0h4v4h-4zm7 0h4v4h-4z"/>
                    </svg>
                    <span class="uppercase">POSTS</span>
                </button>

                <!-- Tab 2: Reels -->
                <button type="button" class="flex items-center gap-1.5 py-3 text-gray-500 text-xs font-semibold tracking-wider hover:text-gray-300 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="uppercase">REELS</span>
                </button>

                <!-- Tab 3: Tagged -->
                <button type="button" class="flex items-center gap-1.5 py-3 text-gray-500 text-xs font-semibold tracking-wider hover:text-gray-300 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="uppercase">TAGGED</span>
                </button>
            </div>

            <!-- Feed Grid: 4 Kolom Persis Sesuai Feed Akun @gratiachoir -->
            <div class="p-1 sm:p-2 bg-[#000000]">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-1 sm:gap-1.5">
                    <!-- Row 1 - Post 1: T-Shirt Merch (Pinned Post 📌) -->
                    <a href="{{ $settings['instagram'] ?? 'https://www.instagram.com/gratiachoir' }}" target="_blank" rel="noopener noreferrer"
                       class="group relative aspect-[3/4] overflow-hidden bg-[#121212] block">
                        <img src="{{ asset('images/instagram/post_1_merch.jpg') }}" alt="Merchandise Gratia Choir" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <!-- Pin Icon in Top-Right -->
                        <div class="absolute top-2 right-2 text-white drop-shadow-md">
                            <svg class="w-4 h-4 fill-white" viewBox="0 0 24 24">
                                <path d="M16 12V4h1V2H7v2h1v8l-2 2v2h5.2v6h1.6v-6H18v-2l-2-2z"/>
                            </svg>
                        </div>
                        <!-- Hover Overlay -->
                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-4 text-white font-bold text-xs sm:text-sm">
                            <span class="flex items-center gap-1">🤍 842</span>
                            <span class="flex items-center gap-1">💬 18</span>
                        </div>
                    </a>

                    <!-- Row 1 - Post 2: Hall Session (🤍 624  💬 0 persis screenshot) -->
                    <a href="{{ $settings['instagram'] ?? 'https://www.instagram.com/gratiachoir' }}" target="_blank" rel="noopener noreferrer"
                       class="group relative aspect-[3/4] overflow-hidden bg-[#121212] block">
                        <img src="{{ asset('images/instagram/post_2_session.jpg') }}" alt="Sesi Latihan Gratia Choir" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <!-- Reel badge top-right -->
                        <div class="absolute top-2 right-2 text-white drop-shadow-md">
                            <svg class="w-4 h-4 fill-white" viewBox="0 0 24 24">
                                <path d="M16 16v1a2 2 0 01-2 2H3a2 2 0 01-2-2V7a2 2 0 012-2h11a2 2 0 012 2v1l4-3v14l-4-3z"/>
                            </svg>
                        </div>
                        <!-- Permanent / Hover Stats matching screenshot 🤍 624  💬 0 -->
                        <div class="absolute inset-0 bg-black/40 opacity-90 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-3 text-white font-bold text-xs sm:text-sm">
                            <span class="flex items-center gap-1">🤍 624</span>
                            <span class="flex items-center gap-1">💬 0</span>
                        </div>
                    </a>

                    <!-- Row 1 - Post 3: SEE YOU AT THE 4th SICC! -->
                    <a href="{{ $settings['instagram'] ?? 'https://www.instagram.com/gratiachoir' }}" target="_blank" rel="noopener noreferrer"
                       class="group relative aspect-[3/4] overflow-hidden bg-[#121212] block">
                        <img src="{{ asset('images/instagram/post_3_see_you_sicc.jpg') }}" alt="See You at the 4th SICC" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute top-2 right-2 text-white drop-shadow-md">
                            <svg class="w-4 h-4 fill-white" viewBox="0 0 24 24">
                                <path d="M16 16v1a2 2 0 01-2 2H3a2 2 0 01-2-2V7a2 2 0 012-2h11a2 2 0 012 2v1l4-3v14l-4-3z"/>
                            </svg>
                        </div>
                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-4 text-white font-bold text-xs sm:text-sm">
                            <span class="flex items-center gap-1">🤍 1.2K</span>
                            <span class="flex items-center gap-1">💬 42</span>
                        </div>
                    </a>

                    <!-- Row 1 - Post 4: 4th SICC Emblem & Competition -->
                    <a href="{{ $settings['instagram'] ?? 'https://www.instagram.com/gratiachoir' }}" target="_blank" rel="noopener noreferrer"
                       class="group relative aspect-[3/4] overflow-hidden bg-[#121212] block">
                        <img src="{{ asset('images/instagram/post_4_sicc_competition.jpg') }}" alt="4th SICC Competition" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute top-2 right-2 text-white drop-shadow-md">
                            <svg class="w-4 h-4 fill-white" viewBox="0 0 24 24">
                                <path d="M16 16v1a2 2 0 01-2 2H3a2 2 0 01-2-2V7a2 2 0 012-2h11a2 2 0 012 2v1l4-3v14l-4-3z"/>
                            </svg>
                        </div>
                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-4 text-white font-bold text-xs sm:text-sm">
                            <span class="flex items-center gap-1">🤍 956</span>
                            <span class="flex items-center gap-1">💬 31</span>
                        </div>
                    </a>

                    <!-- Row 2 - Post 5: THE JURY -->
                    <a href="{{ $settings['instagram'] ?? 'https://www.instagram.com/gratiachoir' }}" target="_blank" rel="noopener noreferrer"
                       class="group relative aspect-[16/10] overflow-hidden bg-[#121212] block">
                        <img src="{{ asset('images/instagram/post_5_the_jury.jpg') }}" alt="The Jury of 4th SICC" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-3 text-white font-bold text-xs">
                            <span>🤍 412</span>
                            <span>💬 8</span>
                        </div>
                    </a>

                    <!-- Row 2 - Post 6: Jury Norway 🇳🇴 -->
                    <a href="{{ $settings['instagram'] ?? 'https://www.instagram.com/gratiachoir' }}" target="_blank" rel="noopener noreferrer"
                       class="group relative aspect-[16/10] overflow-hidden bg-[#121212] block">
                        <img src="{{ asset('images/instagram/post_6_jury_norway.jpg') }}" alt="Jury Norway" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-3 text-white font-bold text-xs">
                            <span>🤍 523</span>
                            <span>💬 14</span>
                        </div>
                    </a>

                    <!-- Row 2 - Post 7: Jury Philippines 🇵🇭 -->
                    <a href="{{ $settings['instagram'] ?? 'https://www.instagram.com/gratiachoir' }}" target="_blank" rel="noopener noreferrer"
                       class="group relative aspect-[16/10] overflow-hidden bg-[#121212] block">
                        <img src="{{ asset('images/instagram/post_7_jury_philippines.jpg') }}" alt="Jury Philippines" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-3 text-white font-bold text-xs">
                            <span>🤍 630</span>
                            <span>💬 19</span>
                        </div>
                    </a>

                    <!-- Row 2 - Post 8: Jury Indonesia 🇮🇩 -->
                    <a href="{{ $settings['instagram'] ?? 'https://www.instagram.com/gratiachoir' }}" target="_blank" rel="noopener noreferrer"
                       class="group relative aspect-[16/10] overflow-hidden bg-[#121212] block">
                        <img src="{{ asset('images/instagram/post_8_jury_indonesia.jpg') }}" alt="Jury Indonesia" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-3 text-white font-bold text-xs">
                            <span>🤍 789</span>
                            <span>💬 25</span>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Footer Instagram Link Banner -->
            <div class="p-3.5 bg-[#0a0a0a] border-t border-[#262626] flex items-center justify-between text-xs text-gray-400">
                <span class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Feed resmi @gratiachoir aktif terhubung</span>
                </span>
                <a href="{{ $settings['instagram'] ?? 'https://www.instagram.com/gratiachoir' }}" target="_blank" rel="noopener noreferrer"
                   class="text-[#0095F6] hover:text-[#3897f0] font-semibold flex items-center gap-1 transition-colors">
                    <span>Lihat feed lengkap di Instagram</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>

        {{-- ======================================================== --}}
        {{-- FOOTER MAIN COLUMNS                                      --}}
        {{-- ======================================================== --}}
        <div class="grid grid-cols-1 md:grid-cols-12 gap-12 lg:gap-16">
            <!-- Brand & Logos -->
            <div class="md:col-span-5 flex flex-col items-start">
                <div class="flex items-center gap-6 p-3 bg-white rounded-xl shadow-sm border border-gray-100">
                    <img src="{{ asset('images/logo/gratia.jpg') }}" alt="Logo Gratia Choir" class="h-16 w-auto object-contain">
                    <div class="h-10 w-px bg-gray-200"></div>
                    <img src="{{ asset('images/logo/scu.png') }}" alt="Logo Soegijapranata Catholic University" class="h-16 w-auto object-contain">
                </div>
                <h3 class="font-['Playfair_Display'] text-2xl font-bold text-[#1A1A1A] mt-6">Gratia Choir</h3>
                <p class="text-sm text-[#862B7A] font-medium italic mt-1">"{{ $settings['tagline'] ?? 'Singing for His Grace' }}"</p>
                <p class="text-sm text-[#6B6B6B] mt-3 leading-relaxed">
                    Unit Kegiatan Mahasiswa Paduan Suara Mahasiswa Universitas Katolik Soegijapranata (SCU), Semarang. Wadah pengembangan talenta vokal dan musikalitas berkarakter.
                </p>
            </div>

            <!-- Quick Navigation -->
            <div class="md:col-span-3">
                <h4 class="font-['Playfair_Display'] text-lg font-bold text-[#1A1A1A] mb-4">Navigasi Halaman</h4>
                <ul class="space-y-2.5 text-sm text-[#6B6B6B]">
                    <li><a href="{{ route('home') }}" class="hover:text-[#862B7A] transition-colors">Beranda</a></li>
                    <li><a href="{{ route('tentang') }}" class="hover:text-[#862B7A] transition-colors">Sejarah, Profil, Visi & Misi</a></li>
                    <li><a href="{{ route('struktur') }}" class="hover:text-[#862B7A] transition-colors">Struktur Organisasi</a></li>
                    <li><a href="{{ route('prestasi') }}" class="hover:text-[#862B7A] transition-colors">Prestasi & Milestone</a></li>
                    <li><a href="{{ route('dokumentasi') }}" class="hover:text-[#862B7A] transition-colors">Galeri Dokumentasi</a></li>
                    <li><a href="{{ route('home') }}#kontak" class="hover:text-[#862B7A] transition-colors">Contact Person</a></li>
                    <li>
                        <a href="{{ $settings['instagram'] ?? 'https://www.instagram.com/gratiachoir' }}" target="_blank" rel="noopener noreferrer" class="hover:text-[#862B7A] transition-colors inline-flex items-center gap-1.5 text-[#862B7A] font-semibold">
                            <span>Instagram @gratiachoir</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Address & Socials -->
            <div class="md:col-span-4">
                <h4 class="font-['Playfair_Display'] text-lg font-bold text-[#1A1A1A] mb-4">Sekretariat & Jejaring</h4>
                @if(!empty($settings['address']))
                    <a href="{{ $settings['maps_url'] ?? 'https://maps.app.goo.gl/eqiMsU9sfngkr9ow7' }}" target="_blank" rel="noopener noreferrer" class="text-sm text-[#6B6B6B] hover:text-[#862B7A] transition-colors leading-relaxed mb-4 flex items-start gap-2 group">
                        <svg class="w-5 h-5 text-[#862B7A] shrink-0 mt-0.5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>{{ $settings['address'] }}</span>
                    </a>
                @endif

                <div class="flex items-center gap-3 mt-4">
                    <a href="{{ $settings['instagram'] ?? 'https://www.instagram.com/gratiachoir' }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-full bg-white border border-gray-200 text-[#E1306C] flex items-center justify-center hover:bg-[#E1306C] hover:text-white hover:border-[#E1306C] transition-all shadow-sm" aria-label="Instagram Gratia Choir">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                    </a>
                    @if(!empty($settings['youtube']))
                        <a href="{{ $settings['youtube'] }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-full bg-white border border-gray-200 text-[#FF0000] flex items-center justify-center hover:bg-[#FF0000] hover:text-white hover:border-[#FF0000] transition-all shadow-sm" aria-label="YouTube Gratia Choir">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="mt-12 pt-8 border-t border-gray-200/80 flex flex-col sm:flex-row items-center justify-between text-xs text-[#6B6B6B] gap-4">
            <p>&copy; {{ date('Y') }} UKM Gratia Choir &bull; Universitas Katolik Soegijapranata. Hak Cipta Dilindungi.</p>
            <p>Dibangun dengan Laravel Framework & Tailwind CSS</p>
        </div>
    </div>
</footer>
