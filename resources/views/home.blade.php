<x-layouts.app :settings="$settings">
    {{-- ======================================================== --}}
    {{-- 1. HERO SECTION                                          --}}
    {{-- ======================================================== --}}
    <section id="hero" class="relative min-h-[90vh] lg:min-h-screen flex items-center justify-center pt-24 pb-16 overflow-hidden bg-gradient-to-b from-white via-[#F7F5F8]/40 to-white">
        <!-- Ambient background glows -->
        <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-[#862B7A]/5 rounded-full blur-3xl pointer-events-none" aria-hidden="true"></div>
        <div class="absolute bottom-10 right-10 w-72 h-72 bg-[#FFBC01]/10 rounded-full blur-3xl pointer-events-none" aria-hidden="true"></div>

        <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 text-center">
            <!-- Official Logo -->
            <div class="animate-fade-up inline-block p-3 bg-white rounded-2xl shadow-md border border-gray-100 mb-8">
                <img src="{{ asset('images/logo/gratia.jpg') }}" alt="Logo Gratia Choir" class="h-28 sm:h-36 w-auto object-contain mx-auto">
            </div>

            <!-- Main Heading & Tagline -->
            <div class="animate-fade-up">
                <span class="inline-block px-4 py-1.5 rounded-full bg-[#862B7A]/10 text-[#862B7A] text-xs sm:text-sm font-semibold uppercase tracking-widest mb-4">
                    Unit Kegiatan Mahasiswa Paduan Suara Mahasiswa
                </span>
                <h1 class="font-['Playfair_Display'] text-4xl sm:text-6xl lg:text-7xl font-extrabold text-[#1A1A1A] tracking-tight leading-[1.15] mb-4">
                    Gratia <span class="text-[#862B7A]">Choir</span>
                </h1>
                <p class="font-['Playfair_Display'] italic text-xl sm:text-3xl text-[#FFBC01] font-semibold mb-3 drop-shadow-sm">
                    "{{ $settings['tagline'] ?? 'Singing for His Grace' }}"
                </p>
                <p class="text-sm sm:text-base text-[#6B6B6B] max-w-2xl mx-auto mb-10 leading-relaxed">
                    Universitas Katolik Soegijapranata &bull; Harmoni suara yang memuliakan Tuhan dan mengharumkan almamater di kancah nasional maupun internasional.
                </p>

                <!-- Call to Action Buttons -->
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="#profil" class="btn-primary w-full sm:w-auto text-sm">
                        <span>Kenali Kami</span>
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </a>
                    <a href="#kontak" class="btn-outline w-full sm:w-auto text-sm">
                        <span>Hubungi Kami</span>
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </a>
                </div>
            </div>
        </div>

        <!-- Scroll down indicator -->
        <a href="#sejarah" class="absolute bottom-6 left-1/2 -translate-x-1/2 text-[#862B7A] animate-bounce p-2" aria-label="Gulir ke Sejarah">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
        </a>
    </section>

    {{-- ======================================================== --}}
    {{-- 2. SEJARAH SECTION                                       --}}
    {{-- ======================================================== --}}
    <section id="sejarah" class="section-padding bg-white border-t border-gray-100">
        <div class="max-w-5xl mx-auto">
            <x-section-header
                badge="Perjalanan Sejarah"
                title="{{ $history->title ?? 'Sejarah Kami' }}"
                subtitle="Jejak langkah UKM Gratia Choir dalam mempersembahkan harmoni suara terbaik"
            />

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <!-- Visual / Decorative Block -->
                <div class="lg:col-span-5 animate-fade-up">
                    <div class="relative p-3 bg-[#F7F5F8] rounded-2xl border border-gray-200 shadow-sm">
                        <div class="aspect-[4/3] rounded-xl overflow-hidden bg-white flex items-center justify-center p-6 border border-gray-100">
                            <img src="{{ asset('images/logo/gratia.jpg') }}" alt="Logo Gratia Choir" class="max-h-48 w-auto object-contain">
                        </div>
                        <div class="p-4 text-center">
                            <span class="text-xs font-semibold text-[#862B7A] uppercase tracking-wider">Arsip Resmi</span>
                            <h4 class="font-['Playfair_Display'] font-bold text-[#1A1A1A] text-base mt-1">UKM Gratia Choir SCU</h4>
                        </div>
                    </div>
                </div>

                <!-- Editorial Content -->
                <div class="lg:col-span-7 animate-fade-up">
                    <div class="space-y-4 text-[#6B6B6B] text-base sm:text-lg leading-relaxed text-justify">
                        @if($history && $history->body)
                            @foreach(preg_split('/\r\n\r\n|\n\n/', $history->body) as $index => $paragraph)
                                @if(trim($paragraph))
                                    <p class="{{ $index === 0 ? 'first-letter:font-[\'Playfair_Display\'] first-letter:text-5xl first-letter:font-bold first-letter:text-[#862B7A] first-letter:mr-3 first-letter:float-left' : '' }}">
                                        {!! nl2br(e(trim($paragraph))) !!}
                                    </p>
                                @endif
                            @endforeach
                        @else
                            <p>Konten sejarah sedang dalam proses peninjauan.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ======================================================== --}}
    {{-- 3. PROFIL, VISI, & MISI SECTION                           --}}
    {{-- ======================================================== --}}
    <section id="profil" class="section-padding bg-[#F7F5F8]">
        <div class="max-w-6xl mx-auto">
            <x-section-header
                badge="Visi, Misi & Karakter"
                title="Profil, Visi, dan Misi"
                subtitle="Fondasi nilai dan arah gerak Gratia Choir dalam berkarya"
            />

            <!-- Profil Card -->
            @if($profile && $profile->body)
                <div class="card p-8 md:p-10 mb-10 animate-fade-up bg-white border border-gray-100 shadow-sm">
                    <h3 class="font-['Playfair_Display'] text-2xl font-bold text-[#1A1A1A] mb-6 flex items-center gap-3 pb-3 border-b border-gray-100">
                        <span class="w-3 h-7 bg-[#862B7A] rounded-full"></span>
                        <span>{{ $profile->title ?? 'Profil Organisasi' }}</span>
                    </h3>
                    <div class="space-y-4 text-[#4B4B4B] text-base md:text-lg leading-relaxed">
                        @foreach(preg_split('/\r\n\r\n|\n\n/', $profile->body) as $paragraph)
                            @if(trim($paragraph))
                                <p class="leading-relaxed">
                                    {!! nl2br(e(trim($paragraph))) !!}
                                </p>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Visi & Misi Side-by-Side (Always 100% Solid & Highlighted) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Visi Card -->
                <div class="card p-8 bg-white border-2 border-[#862B7A] flex flex-col justify-between shadow-sm hover:shadow-md transition-all">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-[#862B7A]/10 text-[#862B7A] flex items-center justify-center mb-6">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </div>
                        <h4 class="font-['Playfair_Display'] text-2xl font-bold text-[#1A1A1A] mb-3">Visi</h4>
                        <p class="text-[#2A2A2A] leading-relaxed text-base font-medium">
                            {{ $vision->body ?? 'Menjadi paduan suara unggul yang memancarkan kasih dan keagungan Tuhan melalui seni vokal.' }}
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-gray-100 text-xs font-bold uppercase tracking-wider text-[#862B7A]">
                        Arah Masa Depan
                    </div>
                </div>

                <!-- Misi Card -->
                <div class="card p-8 bg-white border-2 border-[#862B7A] flex flex-col justify-between shadow-sm hover:shadow-md transition-all">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-[#862B7A]/10 text-[#862B7A] flex items-center justify-center mb-6">
                            <svg class="w-6 h-6 text-[#862B7A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h4 class="font-['Playfair_Display'] text-2xl font-bold text-[#1A1A1A] mb-3">Misi</h4>
                        <ul class="space-y-3.5 text-sm sm:text-base text-[#2A2A2A]">
                            @if($missions->isNotEmpty())
                                @foreach($missions as $m)
                                    @foreach(explode("\n", $m->body) as $line)
                                        @if(trim($line))
                                            <li class="flex items-start gap-3">
                                                <span class="w-2 h-2 rounded-full bg-[#862B7A] shrink-0 mt-2"></span>
                                                <span class="leading-relaxed font-medium text-[#2A2A2A]">{{ preg_replace('/^(\d+\.|\•|\-|\*)\s*/u', '', trim($line)) }}</span>
                                            </li>
                                        @endif
                                    @endforeach
                                @endforeach
                            @else
                                <li>Misi organisasi sedang dalam proses pengisian.</li>
                            @endif
                        </ul>
                    </div>
                    <div class="mt-6 pt-4 border-t border-gray-100 text-xs font-bold uppercase tracking-wider text-[#862B7A]">
                        Aksi & Pelayanan
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ======================================================== --}}
    {{-- 4. STRUKTUR ORGANISASI (BAGAN HIERARKI / TREE)             --}}
    {{-- ======================================================== --}}
    <section id="struktur" class="section-padding bg-white border-t border-gray-100 overflow-x-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-header
                badge="Bagan Kepengurusan"
                title="Struktur Organisasi"
                :subtitle="$settings['org_period'] ?? 'Periode 2026/2027'"
            />

            <x-org-chart :settings="$settings" :members="$orgTree" />
        </div>
    </section>

    {{-- ======================================================== --}}
    {{-- 5. ACHIEVEMENTS (PRESTASI)                               --}}
    {{-- ======================================================== --}}
    <section id="prestasi" class="section-padding bg-[#F7F5F8] border-t border-gray-100" x-data="{ currentFilter: 'semua' }">
        <div class="max-w-7xl mx-auto">
            <x-section-header
                badge="Rekam Jejak"
                title="Prestasi & Penghargaan"
                subtitle="Capaian gemilang yang diraih Gratia Choir dalam berbagai kejuaraan"
            />

            <!-- Counter Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 max-w-3xl mx-auto mb-12 animate-fade-up">
                <div class="card p-6 text-center bg-white border-b-4 border-[#862B7A]">
                    <div class="font-['Playfair_Display'] text-4xl sm:text-5xl font-extrabold text-[#862B7A]">
                        <span class="counter" data-target="{{ $achievements->count() }}">0</span>
                    </div>
                    <p class="text-xs uppercase font-bold tracking-wider text-[#6B6B6B] mt-2">Total Prestasi</p>
                </div>
                <div class="card p-6 text-center bg-white border-b-4 border-indigo-600">
                    <div class="font-['Playfair_Display'] text-4xl sm:text-5xl font-extrabold text-indigo-700">
                        <span class="counter" data-target="{{ $achievements->where('level', 'nasional')->count() }}">0</span>
                    </div>
                    <p class="text-xs uppercase font-bold tracking-wider text-[#6B6B6B] mt-2">Tingkat Nasional</p>
                </div>
                <div class="card p-6 text-center bg-white border-b-4 border-[#FFBC01]">
                    <div class="font-['Playfair_Display'] text-4xl sm:text-5xl font-extrabold text-[#1A1A1A]">
                        <span class="counter" data-target="{{ $achievements->where('level', 'internasional')->count() }}">0</span>
                    </div>
                    <p class="text-xs uppercase font-bold tracking-wider text-[#6B6B6B] mt-2">Tingkat Internasional</p>
                </div>
            </div>

            <!-- Filter Buttons (No Reload) -->
            <div class="flex items-center justify-center gap-2 mb-10 animate-fade-up">
                <button
                    @click="currentFilter = 'semua'"
                    type="button"
                    :class="currentFilter === 'semua' ? 'bg-[#862B7A] text-white shadow-sm' : 'bg-white text-[#6B6B6B] hover:text-[#862B7A] border border-gray-200'"
                    class="px-5 py-2 rounded-full text-xs sm:text-sm font-semibold transition-all">
                    Semua ({{ $achievements->count() }})
                </button>
                <button
                    @click="currentFilter = 'nasional'"
                    type="button"
                    :class="currentFilter === 'nasional' ? 'bg-[#862B7A] text-white shadow-sm' : 'bg-white text-[#6B6B6B] hover:text-[#862B7A] border border-gray-200'"
                    class="px-5 py-2 rounded-full text-xs sm:text-sm font-semibold transition-all">
                    Nasional ({{ $achievements->where('level', 'nasional')->count() }})
                </button>
                <button
                    @click="currentFilter = 'internasional'"
                    type="button"
                    :class="currentFilter === 'internasional' ? 'bg-[#862B7A] text-white shadow-sm' : 'bg-white text-[#6B6B6B] hover:text-[#862B7A] border border-gray-200'"
                    class="px-5 py-2 rounded-full text-xs sm:text-sm font-semibold transition-all">
                    Internasional ({{ $achievements->where('level', 'internasional')->count() }})
                </button>
            </div>

            <!-- Achievement Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($achievements as $ach)
                    <div
                        x-show="currentFilter === 'semua' || currentFilter === '{{ $ach->level }}'"
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 transform scale-95"
                        x-transition:enter-end="opacity-100 transform scale-100">
                        <x-achievement-card :achievement="$ach" />
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ======================================================== --}}
    {{-- 6. MILESTONE (PERJALANAN UKM)                             --}}
    {{-- ======================================================== --}}
    <section id="milestone" class="section-padding bg-white border-t border-gray-100">
        <div class="max-w-4xl mx-auto">
            <x-section-header
                badge="Linimasa"
                title="Milestone Perjalanan"
                subtitle="Kilas balik tahun-tahun bersejarah dalam pertumbuhan Gratia Choir"
            />

            <div class="relative mt-12">
                <!-- Vertical Timeline Line -->
                <div class="timeline-line"></div>

                <!-- Items -->
                <div class="space-y-4">
                    @foreach($milestones as $index => $ms)
                        <x-timeline-item :milestone="$ms" :index="$index" />
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ======================================================== --}}
    {{-- 7. GALLERY (FOTO & VIDEO)                                 --}}
    {{-- ======================================================== --}}
    <section id="galeri" class="section-padding bg-[#F7F5F8] border-t border-gray-100" x-data="{ mediaTab: 'video' }">
        <div class="max-w-7xl mx-auto">
            <x-section-header
                badge="Dokumentasi"
                title="Galeri Dokumentasi"
                subtitle="Momen-momen indah saat kami memuliakan Tuhan lewat harmoni nada"
            />

            <!-- Tab Switcher -->
            <div class="flex items-center justify-center gap-3 mb-10 animate-fade-up">
                <button
                    @click="mediaTab = 'video'"
                    type="button"
                    :class="mediaTab === 'video' ? 'bg-[#862B7A] text-white shadow-sm' : 'bg-white text-[#6B6B6B] hover:text-[#862B7A] border border-gray-200'"
                    class="px-6 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    <span>Video Penampilan ({{ $videos->count() }})</span>
                </button>
                <button
                    @click="mediaTab = 'foto'"
                    type="button"
                    :class="mediaTab === 'foto' ? 'bg-[#862B7A] text-white shadow-sm' : 'bg-white text-[#6B6B6B] hover:text-[#862B7A] border border-gray-200'"
                    class="px-6 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Foto Dokumentasi ({{ $photos->count() }})</span>
                </button>
            </div>

            <!-- Videos Tab -->
            <div x-show="mediaTab === 'video'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                @if($videos->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 animate-stagger">
                        @foreach($videos as $video)
                            <x-video-embed :item="$video" />
                        @endforeach
                    </div>
                @else
                    <p class="text-center text-[#6B6B6B] py-12">Belum ada rekaman video penampilan.</p>
                @endif
            </div>

            <!-- Photos Tab -->
            <div x-show="mediaTab === 'foto'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                @if($photos->isNotEmpty())
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 animate-stagger">
                        @foreach($photos as $photo)
                            <div class="card overflow-hidden group aspect-square bg-gray-100 relative">
                                @if($photo->getFirstMediaUrl('photo'))
                                    <img src="{{ $photo->getFirstMediaUrl('photo') }}" alt="{{ $photo->title ?? 'Foto Gratia Choir' }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" loading="lazy">
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center p-4 text-center">
                                        <svg class="w-10 h-10 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span class="text-xs font-semibold text-[#1A1A1A]">{{ $photo->title }}</span>
                                        @if($photo->category)
                                            <span class="text-[10px] text-[#862B7A] mt-1 uppercase">{{ $photo->category }}</span>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-center text-[#6B6B6B] py-12">Belum ada foto dokumentasi.</p>
                @endif
            </div>
        </div>
    </section>

    {{-- ======================================================== --}}
    {{-- 8. CONTACT PERSON SECTION (TANPA FORMULIR)                --}}
    {{-- ======================================================== --}}
    <section id="kontak" class="section-padding bg-gradient-to-b from-[#1A1A1A] via-[#161616] to-[#0D0D0D] text-white border-t border-gray-800 relative overflow-hidden">
        <!-- Background subtle lighting effects -->
        <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-96 h-96 bg-[#862B7A]/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-32 right-10 w-96 h-96 bg-[#FFBC01]/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-6xl mx-auto px-4 relative z-10">
            <div class="text-center mb-12 animate-fade-up">
                <span class="inline-block px-4 py-1.5 bg-[#862B7A] text-white text-xs font-bold rounded-full uppercase tracking-wider mb-3 shadow-sm">
                    Kolaborasi & Undangan Penampilan
                </span>
                <h2 class="font-['Playfair_Display'] text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight text-white">
                    Hubungi Pengurus
                </h2>
                <div class="w-16 h-1 bg-[#FFBC01] rounded-full mx-auto mt-4"></div>
                <p class="text-sm sm:text-base text-gray-300 mt-4 max-w-2xl mx-auto leading-relaxed">
                    Tertarik mengundang penampilan Gratia Choir, kolaborasi konser, pelayanan liturgi, atau kerja sama kemitraan? Hubungi langsung perwakilan kami melalui kontak resmi di bawah ini.
                </p>
            </div>

            <!-- Featured WhatsApp Hero Card (Thea Atra Vania) -->
            <div class="max-w-3xl mx-auto bg-gradient-to-br from-white/10 via-white/5 to-white/0 border border-white/20 rounded-3xl p-6 sm:p-10 shadow-2xl backdrop-blur-md mb-12 relative overflow-hidden text-center hover:border-[#FFBC01]/50 transition-all">
                <!-- Status Badge -->
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 bg-emerald-500/20 border border-emerald-500/40 rounded-full text-emerald-400 text-xs font-semibold mb-6">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Layanan Cepat Tanggap via WhatsApp</span>
                </div>

                <div class="flex flex-col items-center">
                    <!-- Avatar circle with Gratia Choir Logo and golden ring -->
                    <div class="w-20 h-20 rounded-full bg-gradient-to-tr from-[#862B7A] to-[#FFBC01] p-1 shadow-lg shadow-purple-900/50 mb-4">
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

                    <p class="text-sm text-gray-300 max-w-lg mb-8 leading-relaxed">
                        Siap melayani pertanyaan mengenai jadwal pertunjukan, undangan resmi perayaan kampus/liturgi, sponsorship, dan kolaborasi musikal.
                    </p>

                    <!-- SUPER ATTRACTIVE WHATSAPP BUTTON -->
                    <div class="w-full max-w-md">
                        <a
                            href="https://wa.me/6285117300395?text=Halo%20Thea%20Atra%20Vania%2C%20saya%20ingin%20berkonsultasi%20mengenai%20undangan%2Fkolaborasi%20Gratia%20Choir"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="group relative inline-flex items-center justify-center gap-3 w-full px-6 sm:px-8 py-4 sm:py-5 rounded-2xl text-white font-bold text-base sm:text-lg shadow-2xl transition-all duration-300 bg-gradient-to-r from-emerald-500 via-emerald-600 to-teal-600 hover:from-emerald-400 hover:to-teal-500 hover:shadow-emerald-500/40 hover:-translate-y-0.5 active:translate-y-0">
                            <!-- Glowing ring pulse -->
                            <span class="absolute inset-0 rounded-2xl bg-emerald-400/20 animate-ping group-hover:opacity-100 opacity-0 transition-opacity"></span>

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
                    </div>
                </div>
            </div>

            <!-- Supporting Information Grid (Sekretariat, Jadwal Latihan, Media Sosial) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-5xl mx-auto">
                <!-- 1. Alamat Sekretariat -->
                <div class="bg-white/5 border border-white/10 rounded-2xl p-6 text-center md:text-left hover:border-white/20 transition-all">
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
                    <a href="{{ $settings['maps_url'] ?? 'https://maps.app.goo.gl/eqiMsU9sfngkr9ow7' }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs text-[#FFBC01] hover:underline font-semibold">
                        <span>Petunjuk Arah (Google Maps)</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                </div>

                <!-- 2. Layanan Pertunjukan -->
                <div class="bg-white/5 border border-white/10 rounded-2xl p-6 text-center md:text-left hover:border-white/20 transition-all">
                    <div class="w-12 h-12 rounded-xl bg-purple-900/30 text-[#FFBC01] flex items-center justify-center mb-4 mx-auto md:mx-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"/>
                        </svg>
                    </div>
                    <h4 class="font-['Playfair_Display'] text-lg font-bold text-white mb-1.5">Layanan Musik</h4>
                    <p class="text-xs text-gray-400 leading-relaxed">
                        Paduan Suara Konser, Pelayanan Liturgi Misa / Pernikahan, Upacara Wisuda, Festival Budaya, dan Acara Kenegaraan/Institusi.
                    </p>
                </div>

                <!-- 3. Kanal Resmi & Portofolio -->
                <div class="bg-white/5 border border-white/10 rounded-2xl p-6 text-center md:text-left hover:border-white/20 transition-all">
                    <div class="w-12 h-12 rounded-xl bg-amber-500/20 text-[#FFBC01] flex items-center justify-center mb-4 mx-auto md:mx-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                        </svg>
                    </div>
                    <h4 class="font-['Playfair_Display'] text-lg font-bold text-white mb-1.5">Media Sosial</h4>
                    <div class="flex flex-col gap-1.5 text-xs">
                        <a href="{{ $settings['instagram'] ?? 'https://instagram.com/gratiachoir' }}" target="_blank" rel="noopener noreferrer" class="text-gray-300 hover:text-[#FFBC01] transition-colors inline-flex items-center gap-1.5 justify-center md:justify-start">
                            <span>Instagram: @gratiachoir</span>
                        </a>
                        <a href="{{ $settings['youtube'] ?? 'https://www.youtube.com/@gratiachoir1991' }}" target="_blank" rel="noopener noreferrer" class="text-gray-300 hover:text-[#FFBC01] transition-colors inline-flex items-center gap-1.5 justify-center md:justify-start">
                            <span>YouTube: Gratia Choir SCU</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Google Maps Embed -->
            @if(!empty($settings['maps_embed']))
                <div class="mt-12 rounded-3xl overflow-hidden border border-white/10 shadow-2xl max-w-5xl mx-auto bg-[#1A1A1A]">
                    <div class="px-6 py-3.5 bg-white/5 border-b border-white/10 flex flex-wrap items-center justify-between gap-3 text-xs">
                        <div class="flex items-center gap-2 text-gray-300">
                            <span class="w-2 h-2 rounded-full bg-[#FFBC01]"></span>
                            <span class="font-medium text-white">Unika Soegijapranata</span>
                            <span class="text-gray-400">• Kampus Bendan Dhuwur, Semarang</span>
                        </div>
                        <a
                            href="{{ $settings['maps_url'] ?? 'https://maps.app.goo.gl/eqiMsU9sfngkr9ow7' }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5 text-[#FFBC01] hover:text-amber-300 font-semibold transition-colors">
                            <span>Buka di Aplikasi Google Maps</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                        </a>
                    </div>
                    <iframe
                        src="{{ $settings['maps_embed'] }}"
                        width="100%"
                        height="340"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Lokasi Kampus Unika Soegijapranata - Sekretariat Gratia Choir">
                    </iframe>
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>

