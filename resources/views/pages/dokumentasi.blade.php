<x-layouts.app :settings="$settings">
    {{-- ======================================================== --}}
    {{-- PAGE HEADER (INSPIRASI TI.UNIKA.AC.ID)                   --}}
    {{-- ======================================================== --}}
    <section class="pt-28 pb-12 bg-gradient-to-b from-[#862B7A]/10 via-[#F7F5F8] to-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumb -->
            <nav class="flex items-center gap-2 text-xs text-[#6B6B6B] mb-4" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-[#862B7A] transition-colors">Beranda</a>
                <span>/</span>
                <span class="text-[#862B7A] font-semibold">Dokumentasi</span>
            </nav>

            <div class="max-w-3xl">
                <span class="inline-block px-3 py-1 bg-[#862B7A]/10 text-[#862B7A] text-xs font-semibold rounded-full uppercase tracking-wider mb-3">
                    Galeri Multimedia
                </span>
                <h1 class="font-['Playfair_Display'] text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#1A1A1A] tracking-tight mb-3">
                    Dokumentasi Foto & Video
                </h1>
                <div class="w-16 h-1 bg-[#FFBC01] rounded-full mb-4"></div>
                <p class="text-base sm:text-lg text-[#6B6B6B] leading-relaxed">
                    Koleksi dokumentasi rekaman penampilan panggung konser dan foto-foto kebersamaan Gratia Choir dalam berbagai agenda resmi.
                </p>
            </div>
        </div>
    </section>

    {{-- ======================================================== --}}
    {{-- GALLERY (FOTO & VIDEO) SECTION                           --}}
    {{-- ======================================================== --}}
    <section id="galeri" class="section-padding bg-white" x-data="{ mediaTab: 'video', selectedYear: 'all', sortAsc: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-header
                badge="Dokumentasi Acara"
                title="Galeri Pertunjukan & Kebersamaan"
                subtitle="Momen-momen indah saat kami memuliakan Tuhan lewat harmoni nada"
            />

            <!-- Tab Switcher -->
            <div class="flex flex-wrap items-center justify-center gap-3 mb-8 animate-fade-up">
                <button
                    @click="mediaTab = 'video'"
                    type="button"
                    :class="mediaTab === 'video' ? 'bg-[#862B7A] text-white shadow-md' : 'bg-[#F7F5F8] text-[#6B6B6B] hover:text-[#862B7A] border border-gray-200'"
                    class="interactive-pill px-6 py-2.5 rounded-full text-xs sm:text-sm font-semibold flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    <span>Video Penampilan ({{ $videos->count() }})</span>
                </button>
                <button
                    @click="mediaTab = 'foto'"
                    type="button"
                    :class="mediaTab === 'foto' ? 'bg-[#862B7A] text-white shadow-md' : 'bg-[#F7F5F8] text-[#6B6B6B] hover:text-[#862B7A] border border-gray-200'"
                    class="interactive-pill px-6 py-2.5 rounded-full text-xs sm:text-sm font-semibold flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Foto Dokumentasi ({{ $photos->count() }})</span>
                </button>
            </div>

            <!-- Videos Tab -->
            <div x-show="mediaTab === 'video'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                @if($videos->isNotEmpty())
                    @php
                        $videoYears = $videos->pluck('performance_year')->filter()->unique()->values();
                    @endphp
                    @if($videoYears->isNotEmpty())
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-8 pb-5 border-b border-gray-100">
                            <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                                <button
                                    type="button"
                                    @click="selectedYear = 'all'"
                                    :class="selectedYear === 'all' ? 'bg-[#1A1A1A] text-white shadow-sm' : 'bg-[#F7F5F8] text-[#6B6B6B] hover:text-[#862B7A] border border-gray-200'"
                                    class="interactive-pill px-3.5 py-1.5 rounded-full text-xs font-semibold">
                                    Semua ({{ $videos->count() }})
                                </button>
                                @foreach($videoYears as $year)
                                    <button
                                        type="button"
                                        @click="selectedYear = '{{ $year }}'"
                                        :class="selectedYear === '{{ $year }}' ? 'bg-[#862B7A] text-white shadow-sm' : 'bg-[#F7F5F8] text-[#6B6B6B] hover:text-[#862B7A] border border-gray-200'"
                                        class="interactive-pill px-3.5 py-1.5 rounded-full text-xs font-semibold">
                                        {{ $year }}
                                    </button>
                                @endforeach
                            </div>

                            <div class="flex justify-center sm:justify-end">
                                <button
                                    type="button"
                                    @click="sortAsc = !sortAsc"
                                    class="interactive-pill inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white text-[#1A1A1A] border border-gray-200 hover:border-[#862B7A]/40 hover:text-[#862B7A]">
                                    <svg class="w-3.5 h-3.5 transition-transform duration-300" :class="sortAsc ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"/>
                                    </svg>
                                    <span x-text="sortAsc ? 'Tahun: Terlama → Terbaru' : 'Tahun: Terbaru → Terlama'">Tahun: Terbaru → Terlama</span>
                                </button>
                            </div>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 animate-stagger">
                        @foreach($videos as $video)
                            <div
                                x-show="selectedYear === 'all' || selectedYear === '{{ $video->performance_year }}'"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                :style="{ order: sortAsc ? ({{ $videos->count() }} - {{ $loop->index }}) : {{ $loop->index }} }"
                                class="flex">
                                <div class="w-full h-full">
                                    <x-video-embed :item="$video" />
                                </div>
                            </div>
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
                            <div class="card interactive-card overflow-hidden group aspect-square bg-gray-100 relative">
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
</x-layouts.app>
