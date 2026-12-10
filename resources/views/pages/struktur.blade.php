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
                <span class="text-[#862B7A] font-semibold">Struktur Organisasi</span>
            </nav>

            <div class="max-w-3xl">
                <span class="inline-block px-3 py-1 bg-[#862B7A]/10 text-[#862B7A] text-xs font-semibold rounded-full uppercase tracking-wider mb-3">
                    Bagan Kepengurusan
                </span>
                <h1 class="font-['Playfair_Display'] text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#1A1A1A] tracking-tight mb-3">
                    Struktur Organisasi
                </h1>
                <div class="w-16 h-1 bg-[#FFBC01] rounded-full mb-4"></div>
                <p class="text-base sm:text-lg text-[#6B6B6B] leading-relaxed">
                    Hierarki kepengurusan aktif UKM Gratia Choir Universitas Katolik Soegijapranata {{ $settings['org_period'] ?? 'Periode 2026/2027' }}.
                </p>
            </div>
        </div>
    </section>

    {{-- ======================================================== --}}
    {{-- STRUKTUR ORGANISASI (BAGAN HIERARKI / TREE)             --}}
    {{-- ======================================================== --}}
    <section id="struktur" class="section-padding bg-white">
        <div class="max-w-[88rem] mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-header
                badge="Bagan Kepengurusan"
                title="Hierarki Pengurus Gratia Choir"
                :subtitle="$settings['org_period'] ?? 'Periode 2026/2027'"
            />

            <x-org-chart :settings="$settings" :members="$orgTree" />
        </div>
    </section>
</x-layouts.app>
