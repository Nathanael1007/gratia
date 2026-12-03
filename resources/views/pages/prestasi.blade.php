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
                <span class="text-[#862B7A] font-semibold">Prestasi & Milestone</span>
            </nav>

            <div class="max-w-3xl">
                <span class="inline-block px-3 py-1 bg-[#862B7A]/10 text-[#862B7A] text-xs font-semibold rounded-full uppercase tracking-wider mb-3">
                    Rekam Jejak Kejuaraan & Linimasa
                </span>
                <h1 class="font-['Playfair_Display'] text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#1A1A1A] tracking-tight mb-3">
                    Prestasi, Penghargaan & Milestone
                </h1>
                <div class="w-16 h-1 bg-[#FFBC01] rounded-full mb-4"></div>
                <p class="text-base sm:text-lg text-[#6B6B6B] leading-relaxed">
                    Koleksi gelar kejuaraan nasional maupun internasional yang dipersembahkan Gratia Choir untuk almamater, serta kilas balik tahun-tahun bersejarah dalam perjalanan kami.
                </p>
            </div>
        </div>
    </section>

    {{-- ======================================================== --}}
    {{-- 1. ACHIEVEMENTS (PRESTASI) SECTION                        --}}
    {{-- ======================================================== --}}
    <section id="prestasi" class="section-padding bg-white" x-data="{ currentFilter: 'semua' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-header
                badge="Rekam Jejak"
                title="Prestasi & Penghargaan"
                subtitle="Capaian gemilang yang diraih Gratia Choir dalam berbagai kejuaraan paduan suara"
            />

            <!-- Interactive Counter Cards (Click to Filter) -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 max-w-3xl mx-auto mb-12 animate-fade-up">
                <button type="button" @click="currentFilter = 'semua'" class="card interactive-card p-6 text-center bg-[#F7F5F8] border-b-4 border-[#862B7A]" :class="currentFilter === 'semua' ? 'ring-2 ring-[#862B7A]/30' : ''">
                    <div class="font-['Playfair_Display'] text-4xl sm:text-5xl font-extrabold text-[#862B7A]">
                        <span class="counter" data-target="{{ $achievements->count() }}">0</span>
                    </div>
                    <p class="text-xs uppercase font-bold tracking-wider text-[#6B6B6B] mt-2">Total Prestasi</p>
                </button>
                <button type="button" @click="currentFilter = 'nasional'" class="card interactive-card p-6 text-center bg-[#F7F5F8] border-b-4 border-indigo-600" :class="currentFilter === 'nasional' ? 'ring-2 ring-indigo-500/30' : ''">
                    <div class="font-['Playfair_Display'] text-4xl sm:text-5xl font-extrabold text-indigo-700">
                        <span class="counter" data-target="{{ $achievements->where('level', 'nasional')->count() }}">0</span>
                    </div>
                    <p class="text-xs uppercase font-bold tracking-wider text-[#6B6B6B] mt-2">Tingkat Nasional</p>
                </button>
                <button type="button" @click="currentFilter = 'internasional'" class="card interactive-card p-6 text-center bg-[#F7F5F8] border-b-4 border-[#FFBC01]" :class="currentFilter === 'internasional' ? 'ring-2 ring-[#FFBC01]/50' : ''">
                    <div class="font-['Playfair_Display'] text-4xl sm:text-5xl font-extrabold text-[#1A1A1A]">
                        <span class="counter" data-target="{{ $achievements->where('level', 'internasional')->count() }}">0</span>
                    </div>
                    <p class="text-xs uppercase font-bold tracking-wider text-[#6B6B6B] mt-2">Tingkat Internasional</p>
                </button>
            </div>

            <!-- Filter Buttons (No Reload) -->
            <div class="flex flex-wrap items-center justify-center gap-2 mb-10 animate-fade-up">
                <button
                    @click="currentFilter = 'semua'"
                    type="button"
                    :class="currentFilter === 'semua' ? 'bg-[#862B7A] text-white shadow-sm' : 'bg-white text-[#6B6B6B] hover:text-[#862B7A] border border-gray-200'"
                    class="interactive-pill px-5 py-2 rounded-full text-xs sm:text-sm font-semibold">
                    Semua ({{ $achievements->count() }})
                </button>
                <button
                    @click="currentFilter = 'nasional'"
                    type="button"
                    :class="currentFilter === 'nasional' ? 'bg-[#862B7A] text-white shadow-sm' : 'bg-white text-[#6B6B6B] hover:text-[#862B7A] border border-gray-200'"
                    class="interactive-pill px-5 py-2 rounded-full text-xs sm:text-sm font-semibold">
                    Nasional ({{ $achievements->where('level', 'nasional')->count() }})
                </button>
                <button
                    @click="currentFilter = 'internasional'"
                    type="button"
                    :class="currentFilter === 'internasional' ? 'bg-[#862B7A] text-white shadow-sm' : 'bg-white text-[#6B6B6B] hover:text-[#862B7A] border border-gray-200'"
                    class="interactive-pill px-5 py-2 rounded-full text-xs sm:text-sm font-semibold">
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
    {{-- 2. MILESTONE (LINIMASA PERJALANAN)                        --}}
    {{-- ======================================================== --}}
    <section id="milestone" class="section-padding bg-[#F7F5F8] border-t border-gray-100">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-header
                badge="Linimasa Perjalanan"
                title="Milestone Bersejarah"
                subtitle="Kilas balik tahun-tahun tonggak penting dalam pertumbuhan dan regenerasi Gratia Choir"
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
</x-layouts.app>
