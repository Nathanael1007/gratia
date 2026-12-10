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
                <span class="text-[#862B7A] font-semibold">Prestasi</span>
            </nav>

            <div class="max-w-3xl">
                <span class="inline-block px-3 py-1 bg-[#862B7A]/10 text-[#862B7A] text-xs font-semibold rounded-full uppercase tracking-wider mb-3">
                    Rekam Jejak Kejuaraan
                </span>
                <h1 class="font-['Playfair_Display'] text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#1A1A1A] tracking-tight mb-3">
                    Prestasi & Penghargaan
                </h1>
                <div class="w-16 h-1 bg-[#FFBC01] rounded-full mb-4"></div>
                <p class="text-base sm:text-lg text-[#6B6B6B] leading-relaxed">
                    Koleksi gelar kejuaraan nasional maupun internasional yang dipersembahkan Gratia Choir untuk almamater.
                </p>
            </div>
        </div>
    </section>

    {{-- ======================================================== --}}
    {{-- 1. ACHIEVEMENTS (PRESTASI) SECTION                        --}}
    {{-- ======================================================== --}}
    <section id="prestasi" class="section-padding bg-white" data-prestasi-filter>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-header
                badge="Rekam Jejak"
                title="Prestasi & Penghargaan"
                subtitle="Capaian gemilang yang diraih Gratia Choir dalam berbagai kejuaraan paduan suara"
            />

            <!-- Interactive Counter Cards (Click to Filter) -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 max-w-3xl mx-auto mb-12 animate-fade-up">
                <button type="button" data-achievement-filter-btn="semua" class="card interactive-card p-6 text-center bg-[#F7F5F8] border-b-4 border-[#862B7A] ring-2 ring-[#862B7A]/30">
                    <div class="font-['Playfair_Display'] text-4xl sm:text-5xl font-extrabold text-[#862B7A]">
                        <span class="counter" data-target="{{ $achievements->count() }}">0</span>
                    </div>
                    <p class="text-xs uppercase font-bold tracking-wider text-[#6B6B6B] mt-2">Total Prestasi</p>
                </button>
                <button type="button" data-achievement-filter-btn="nasional" class="card interactive-card p-6 text-center bg-[#F7F5F8] border-b-4 border-indigo-600">
                    <div class="font-['Playfair_Display'] text-4xl sm:text-5xl font-extrabold text-indigo-700">
                        <span class="counter" data-target="{{ $achievements->where('level', 'nasional')->count() }}">0</span>
                    </div>
                    <p class="text-xs uppercase font-bold tracking-wider text-[#6B6B6B] mt-2">Tingkat Nasional</p>
                </button>
                <button type="button" data-achievement-filter-btn="internasional" class="card interactive-card p-6 text-center bg-[#F7F5F8] border-b-4 border-[#FFBC01]">
                    <div class="font-['Playfair_Display'] text-4xl sm:text-5xl font-extrabold text-[#1A1A1A]">
                        <span class="counter" data-target="{{ $achievements->where('level', 'internasional')->count() }}">0</span>
                    </div>
                    <p class="text-xs uppercase font-bold tracking-wider text-[#6B6B6B] mt-2">Tingkat Internasional</p>
                </button>
            </div>

            <!-- Filter Buttons (No Reload) -->
            <div class="flex flex-wrap items-center justify-center gap-2 mb-10 animate-fade-up">
                <button
                    type="button"
                    data-achievement-pill="semua"
                    class="interactive-pill px-5 py-2 rounded-full text-xs sm:text-sm font-semibold bg-[#862B7A] text-white shadow-sm">
                    Semua ({{ $achievements->count() }})
                </button>
                <button
                    type="button"
                    data-achievement-pill="nasional"
                    class="interactive-pill px-5 py-2 rounded-full text-xs sm:text-sm font-semibold bg-white text-[#6B6B6B] hover:text-[#862B7A] border border-gray-200">
                    Nasional ({{ $achievements->where('level', 'nasional')->count() }})
                </button>
                <button
                    type="button"
                    data-achievement-pill="internasional"
                    class="interactive-pill px-5 py-2 rounded-full text-xs sm:text-sm font-semibold bg-white text-[#6B6B6B] hover:text-[#862B7A] border border-gray-200">
                    Internasional ({{ $achievements->where('level', 'internasional')->count() }})
                </button>
            </div>

            <!-- Achievement Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($achievements as $ach)
                    <div data-achievement-level="{{ $ach->level }}">
                        <x-achievement-card :achievement="$ach" />
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.app>
