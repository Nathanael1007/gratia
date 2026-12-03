<x-layouts.app :settings="$settings">
    {{-- ======================================================== --}}
    {{-- PAGE HEADER (INSPIRASI TI.UNIKA.AC.ID)                   --}}
    {{-- ======================================================== --}}
    <section class="pt-28 pb-12 bg-gradient-to-b from-[#862B7A]/10 via-[#F7F5F8] to-white border-b border-gray-100">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumb -->
            <nav class="flex items-center gap-2 text-xs text-[#6B6B6B] mb-4" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-[#862B7A] transition-colors">Beranda</a>
                <span>/</span>
                <span class="text-[#862B7A] font-semibold">Tentang Kami</span>
            </nav>

            <div class="max-w-3xl">
                <span class="inline-block px-3 py-1 bg-[#862B7A]/10 text-[#862B7A] text-xs font-semibold rounded-full uppercase tracking-wider mb-3">
                    Mengenal Gratia Choir
                </span>
                <h1 class="font-['Playfair_Display'] text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#1A1A1A] tracking-tight mb-3">
                    Sejarah, Profil, Visi & Misi
                </h1>
                <div class="w-16 h-1 bg-[#FFBC01] rounded-full mb-4"></div>
                <p class="text-base sm:text-lg text-[#6B6B6B] leading-relaxed">
                    Perjalanan dedikasi, pembentukan karakter, dan nilai-nilai luhur yang menuntun langkah Gratia Choir sejak berdiri tahun 1991.
                </p>
            </div>
        </div>
    </section>

    {{-- ======================================================== --}}
    {{-- 1. SEJARAH SECTION                                       --}}
    {{-- ======================================================== --}}
    <section id="sejarah" class="section-padding bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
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
    {{-- 2. PROFIL, VISI & MISI SECTION                           --}}
    {{-- ======================================================== --}}
    <section id="profil" class="section-padding bg-[#F7F5F8] border-t border-gray-100">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-header
                badge="Visi, Misi & Karakter"
                title="Profil, Visi, dan Misi"
                subtitle="Fondasi nilai dan arah gerak Gratia Choir dalam berkarya"
            />

            <!-- Profil Card -->
            @if($profile && $profile->body)
                <div class="card interactive-card p-8 md:p-10 mb-10 animate-fade-up bg-white border border-gray-100 hover:border-[#862B7A]/40 shadow-sm">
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
                <div class="card interactive-card p-8 bg-white border-2 border-[#862B7A] flex flex-col justify-between shadow-sm">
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
                <div class="card interactive-card p-8 bg-white border-2 border-[#862B7A] flex flex-col justify-between shadow-sm">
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
</x-layouts.app>
