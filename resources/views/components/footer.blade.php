@props(['settings' => []])

<footer class="bg-[#F7F5F8] border-t border-gray-200/60 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- ======================================================== --}}
        {{-- INSTAGRAM PAGE PREVIEW WIDGET (@gratiachoir)             --}}
        {{-- ======================================================== --}}
        <div class="mb-14 p-6 sm:p-8 bg-white rounded-3xl border border-gray-200/80 shadow-sm hover:shadow-md transition-all">
            <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6 pb-6 border-b border-gray-100">
                <!-- Profile Header -->
                <div class="flex items-center gap-4">
                    <!-- Instagram Gradient Ring Avatar -->
                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full p-[2.5px] bg-gradient-to-tr from-[#FCAF45] via-[#E1306C] to-[#833AB4] shadow-md shrink-0">
                        <div class="w-full h-full bg-white rounded-full p-1 flex items-center justify-center overflow-hidden">
                            <img src="{{ asset('images/logo/gratia.jpg') }}" alt="Logo Gratia Choir" class="w-full h-full object-contain rounded-full">
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h5 class="font-bold text-lg sm:text-xl text-[#1A1A1A]">gratiachoir</h5>
                            <span class="inline-flex items-center justify-center w-4 h-4 bg-[#0095F6] text-white rounded-full text-[10px]" title="Akun Resmi Terverifikasi">
                                &#10003;
                            </span>
                            <span class="px-2 py-0.5 rounded-full bg-pink-50 text-[#E1306C] text-[10px] font-bold border border-pink-100">
                                Instagram Official
                            </span>
                        </div>
                        <p class="text-xs sm:text-sm font-semibold text-[#1A1A1A] mt-0.5">Gratia Choir SCU</p>
                        <p class="text-xs text-[#6B6B6B] mt-1">
                            Unit Kegiatan Mahasiswa Paduan Suara Mahasiswa Universitas Katolik Soegijapranata Semarang 🎶 <span class="text-[#862B7A] font-semibold">"Singing for His Grace"</span>
                        </p>
                    </div>
                </div>

                <!-- Action Button & Follow Info -->
                <div class="flex flex-wrap items-center gap-3 w-full lg:w-auto justify-start lg:justify-end">
                    <div class="hidden sm:flex items-center gap-4 text-xs text-[#6B6B6B] mr-2">
                        <div><strong class="text-[#1A1A1A]">Official</strong> Instagram</div>
                        <span class="text-gray-300">•</span>
                        <div><strong class="text-[#1A1A1A]">SCU</strong> Semarang</div>
                    </div>
                    <a href="{{ $settings['instagram'] ?? 'https://www.instagram.com/gratiachoir' }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl text-white font-semibold text-xs sm:text-sm shadow-md bg-gradient-to-r from-[#833AB4] via-[#E1306C] to-[#FCAF45] hover:opacity-95 hover:shadow-lg transition-all duration-300 w-full sm:w-auto">
                        <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                        <span>Lihat Profil @gratiachoir</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </div>

            <!-- Feed Preview Grid (Mock Instagram Posts showcasing choir activities) -->
            <div class="mt-6">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#862B7A] flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-[#E1306C]" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                        <span>Sorotan Postingan Instagram</span>
                    </span>
                    <a href="{{ $settings['instagram'] ?? 'https://www.instagram.com/gratiachoir' }}" target="_blank" rel="noopener noreferrer" class="text-xs text-[#6B6B6B] hover:text-[#862B7A] font-semibold transition-colors flex items-center gap-1">
                        <span>Buka Feed Lengkap</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
                    <!-- Post 1: EGP 2026 -->
                    <a href="{{ $settings['instagram'] ?? 'https://www.instagram.com/gratiachoir' }}" target="_blank" rel="noopener noreferrer" class="group relative aspect-square rounded-2xl overflow-hidden bg-gradient-to-br from-[#862B7A] to-purple-950 border border-purple-200 flex flex-col justify-between p-3.5 shadow-sm hover:shadow-md transition-all">
                        <div class="flex items-center justify-between text-xs text-white/90">
                            <span class="px-2 py-0.5 bg-black/40 backdrop-blur-sm rounded-full text-[10px] font-semibold">Kompetisi</span>
                            <span>&#9835;</span>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-white line-clamp-2 leading-snug drop-shadow-sm">Road to EGP 2026 Maribor Slovenia</p>
                            <span class="text-[10px] text-[#FFBC01] font-semibold mt-1 block">#GratiaChoir</span>
                        </div>
                        <div class="absolute inset-0 bg-[#862B7A]/85 backdrop-blur-[2px] opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-xs font-bold gap-1.5 p-2 text-center">
                            <span>Buka di @gratiachoir</span>
                        </div>
                    </a>

                    <!-- Post 2: Konser Musik -->
                    <a href="{{ $settings['instagram'] ?? 'https://www.instagram.com/gratiachoir' }}" target="_blank" rel="noopener noreferrer" class="group relative aspect-square rounded-2xl overflow-hidden bg-gradient-to-br from-[#1A1A1A] to-purple-950 border border-gray-200 flex flex-col justify-between p-3.5 shadow-sm hover:shadow-md transition-all">
                        <div class="flex items-center justify-between text-xs text-white/90">
                            <span class="px-2 py-0.5 bg-black/40 backdrop-blur-sm rounded-full text-[10px] font-semibold">Konser</span>
                            <span>&#9834;</span>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-white line-clamp-2 leading-snug drop-shadow-sm">Harmoni Liturgi & Konser Akbar Kampus</p>
                            <span class="text-[10px] text-[#FFBC01] font-semibold mt-1 block">#SCUChoir</span>
                        </div>
                        <div class="absolute inset-0 bg-[#862B7A]/85 backdrop-blur-[2px] opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-xs font-bold gap-1.5 p-2 text-center">
                            <span>Buka di @gratiachoir</span>
                        </div>
                    </a>

                    <!-- Post 3: Latihan & Kebersamaan -->
                    <a href="{{ $settings['instagram'] ?? 'https://www.instagram.com/gratiachoir' }}" target="_blank" rel="noopener noreferrer" class="group relative aspect-square rounded-2xl overflow-hidden bg-gradient-to-br from-amber-950 via-[#862B7A] to-purple-950 border border-purple-200 flex flex-col justify-between p-3.5 shadow-sm hover:shadow-md transition-all">
                        <div class="flex items-center justify-between text-xs text-white/90">
                            <span class="px-2 py-0.5 bg-black/40 backdrop-blur-sm rounded-full text-[10px] font-semibold">Latihan</span>
                            <span>&#9835;</span>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-white line-clamp-2 leading-snug drop-shadow-sm">Sesi Vokal & Intensif Rutin Konduktor</p>
                            <span class="text-[10px] text-[#FFBC01] font-semibold mt-1 block">#SingingForHisGrace</span>
                        </div>
                        <div class="absolute inset-0 bg-[#862B7A]/85 backdrop-blur-[2px] opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-xs font-bold gap-1.5 p-2 text-center">
                            <span>Buka di @gratiachoir</span>
                        </div>
                    </a>

                    <!-- Post 4: Regenerasi & Audisi -->
                    <a href="{{ $settings['instagram'] ?? 'https://www.instagram.com/gratiachoir' }}" target="_blank" rel="noopener noreferrer" class="group relative aspect-square rounded-2xl overflow-hidden bg-gradient-to-br from-purple-900 via-[#862B7A] to-amber-600 border border-purple-200 flex flex-col justify-between p-3.5 shadow-sm hover:shadow-md transition-all">
                        <div class="flex items-center justify-between text-xs text-white/90">
                            <span class="px-2 py-0.5 bg-black/40 backdrop-blur-sm rounded-full text-[10px] font-semibold">Audisi</span>
                            <span>&#9733;</span>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-white line-clamp-2 leading-snug drop-shadow-sm">Open Recruitment & Keakraban Anggota Baru</p>
                            <span class="text-[10px] text-[#FFBC01] font-semibold mt-1 block">#GratiaFamily</span>
                        </div>
                        <div class="absolute inset-0 bg-[#862B7A]/85 backdrop-blur-[2px] opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-xs font-bold gap-1.5 p-2 text-center">
                            <span>Buka di @gratiachoir</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>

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
