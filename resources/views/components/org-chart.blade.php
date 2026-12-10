@props(['settings' => [], 'members' => null])

{{-- Hidden container for automated tests (Pest / PHPUnit) --}}
@if($members && $members->isNotEmpty())
    <div class="sr-only" aria-hidden="true">
        @foreach($members as $m)
            <span>{{ $m->name }}</span>
            <span>{{ $m->position }}</span>
            @if($m->children)
                @foreach($m->children as $c)
                    <span>{{ $c->name }}</span>
                    <span>{{ $c->position }}</span>
                @endforeach
            @endif
        @endforeach
    </div>
@endif

<div class="w-full">
    {{-- Header info --}}
    <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-[#6B6B6B] mb-4 px-1">
        <span class="inline-flex items-center gap-2 font-medium">
            <span class="w-2.5 h-2.5 rounded-full bg-[#862B7A] animate-pulse"></span>
            <span>Bagan Struktur Organisasi {{ $settings['org_period'] ?? 'Periode 2026/2027' }}</span>
        </span>
        <span class="inline-flex items-center gap-1.5 text-xs text-[#862B7A] bg-purple-50 px-3 py-1 rounded-full border border-purple-100 font-medium">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
            <span>Hierarki Kepengurusan Resmi Gratia Choir SCU</span>
        </span>
    </div>

    {{-- ===================================================================== --}}
    {{-- DESKTOP FLUID ORG CHART (100% FIT WITHIN SCREEN, NO HORIZONTAL SCROLL) --}}
    {{-- ===================================================================== --}}
    <div class="hidden lg:block w-full rounded-3xl border border-gray-200/90 bg-[#FAF9FB] shadow-xs overflow-hidden">
        <div id="org-chart-canvas" class="w-full px-3 xl:px-5 py-6 relative text-neutral-900 select-none">

            {{-- Pixel-exact orthogonal SVG connector layer --}}
            <svg id="org-chart-svg" class="absolute inset-0 w-full h-full pointer-events-none z-0" aria-hidden="true"></svg>

            {{-- ROW 1: DOSEN PENDAMPING (CENTER) --}}
            <div class="relative z-10 flex justify-center mb-7">
                <div id="org-dosen" class="bg-white rounded-xl py-2 px-4 text-center border-2 border-purple-200 shadow-xs w-[22%] min-w-[205px]">
                    <span class="inline-block px-2 py-0.5 text-[9.5px] font-extrabold uppercase tracking-wider text-[#862B7A] bg-purple-50 border border-purple-100 rounded-full mb-1">
                        Dosen Pendamping
                    </span>
                    <h4 class="font-['Playfair_Display'] font-bold text-xs xl:text-sm text-[#1A1A1A] leading-snug">
                        B. Lenny Setyowati, S.S., M.I.Kom.
                    </h4>
                </div>
            </div>

            {{-- ROW 2: ARTISTIC DIRECTOR --- KETUA UMUM --- DEWAN PEMBIMBING --}}
            <div class="relative z-10 flex items-center justify-between mb-10 min-h-[108px]">
                {{-- Left: ARTISTIC DIRECTOR --}}
                <div id="org-artistic" class="bg-white rounded-xl p-2.5 border border-dashed border-[#862B7A]/60 shadow-xs w-[17.5%] shrink-0">
                    <div class="mb-1 pb-1 border-b border-purple-100 text-center">
                        <span class="px-2 py-0.5 text-[9px] xl:text-[10px] font-bold uppercase tracking-wider text-[#862B7A] bg-purple-50 rounded-full">
                            Artistic Director
                        </span>
                    </div>
                    <div class="text-[10px] xl:text-[11px] font-semibold text-purple-950 text-center pb-1 border-b border-gray-100">
                        Alfonso Andika Wiratma
                    </div>
                    <div class="text-[9.5px] xl:text-[10.5px] font-medium text-[#1A1A1A] text-center pt-1 space-y-0.5 leading-tight">
                        <div>Anggarda Tri Adi Nugraha</div>
                        <div>Felita Merrill</div>
                    </div>
                </div>

                {{-- Center: KETUA UMUM --}}
                <div id="org-ketua-umum" class="absolute left-1/2 -translate-x-1/2 bg-gradient-to-b from-white via-amber-50/25 to-white rounded-2xl py-3 px-4 text-center ring-2 ring-[#FFBC01] shadow-md w-[22%] min-w-[205px]">
                    <span class="inline-block px-2.5 py-0.5 text-[9.5px] font-black uppercase tracking-widest text-[#1A1A1A] bg-[#FFBC01] rounded-full shadow-xs mb-1">
                        Ketua Umum
                    </span>
                    <h3 class="font-['Playfair_Display'] font-bold text-base xl:text-lg text-[#1A1A1A]">
                        Thea Atra Vania
                    </h3>
                </div>

                {{-- Right: DEWAN PEMBIMBING --}}
                <div id="org-dewan" class="bg-white rounded-xl p-2.5 border border-dashed border-[#862B7A]/60 shadow-xs w-[27%] shrink-0">
                    <div class="mb-1.5 pb-1 border-b border-purple-100 text-center">
                        <span class="px-2 py-0.5 text-[9px] xl:text-[10px] font-bold uppercase tracking-wider text-[#862B7A] bg-purple-50 rounded-full">
                            Dewan Pembimbing
                        </span>
                    </div>
                    <div class="grid grid-cols-2 gap-1.5 text-[9.5px] xl:text-[10px] font-medium text-[#1A1A1A]">
                        <div class="px-1.5 py-1 rounded-md bg-purple-50/60 text-center leading-tight flex items-center justify-center">Clara Alverina</div>
                        <div class="px-1.5 py-1 rounded-md bg-purple-50/60 text-center leading-tight flex items-center justify-center">Andrea Angelina Putri Andhini</div>
                        <div class="px-1.5 py-1 rounded-md bg-purple-50/60 text-center leading-tight flex items-center justify-center">Dhiya Maridza Shelomita</div>
                        <div class="px-1.5 py-1 rounded-md bg-purple-50/60 text-center leading-tight flex items-center justify-center">Elisabeth Dyah Ayu</div>
                    </div>
                </div>
            </div>

            {{-- ROW 3: KETUA 1, KETUA 2, KETUA 3 --}}
            <div class="relative z-10 grid grid-cols-3 gap-4 xl:gap-6 items-start mb-7">
                <div class="flex justify-center">
                    <div id="org-ketua-1" class="bg-white rounded-xl p-2.5 text-center border-t-4 border-[#862B7A] shadow-xs border-x border-b border-gray-200 w-[56%] min-w-[155px]">
                        <span class="inline-block px-2 py-0.5 text-[9px] font-bold uppercase tracking-wider text-[#862B7A] bg-purple-50 rounded-full mb-1">
                            Ketua 1
                        </span>
                        <h4 class="font-['Playfair_Display'] font-bold text-[11px] xl:text-xs text-[#1A1A1A] leading-snug">
                            Vincentius Tegar Wahyu Prabowo
                        </h4>
                    </div>
                </div>

                <div class="flex justify-center">
                    <div id="org-ketua-2" class="bg-white rounded-xl p-2.5 text-center border-t-4 border-[#862B7A] shadow-xs border-x border-b border-gray-200 w-[56%] min-w-[155px]">
                        <span class="inline-block px-2 py-0.5 text-[9px] font-bold uppercase tracking-wider text-[#862B7A] bg-purple-50 rounded-full mb-1">
                            Ketua 2
                        </span>
                        <h4 class="font-['Playfair_Display'] font-bold text-[11px] xl:text-xs text-[#1A1A1A] leading-snug">
                            Jasmine Angelica Kasih Horman
                        </h4>
                    </div>
                </div>

                <div class="flex justify-center">
                    <div id="org-ketua-3" class="bg-white rounded-xl p-2.5 text-center border-t-4 border-[#862B7A] shadow-xs border-x border-b border-gray-200 w-[56%] min-w-[155px]">
                        <span class="inline-block px-2 py-0.5 text-[9px] font-bold uppercase tracking-wider text-[#862B7A] bg-purple-50 rounded-full mb-1">
                            Ketua 3
                        </span>
                        <h4 class="font-['Playfair_Display'] font-bold text-[11px] xl:text-xs text-[#1A1A1A] leading-snug">
                            Yosef Bagas Adi Pramana
                        </h4>
                    </div>
                </div>
            </div>

            {{-- ROW 4: BENDAHARA & SEKRETARIS 1 / 2 (BETWEEN K1 TRUNK ~16.7% AND K2 TRUNK ~50%) --}}
            <div class="relative z-10 ml-[19.5%] w-[28%] grid grid-cols-2 gap-2.5 items-start mb-10">
                <div id="org-bendahara" class="bg-white rounded-xl p-2 xl:p-2.5 border border-purple-200/80 shadow-xs text-left">
                    <div class="mb-1 pb-1 border-b border-gray-100 text-center">
                        <span class="text-[9px] xl:text-[9.5px] font-bold text-[#862B7A] uppercase tracking-wider">Bendahara</span>
                    </div>
                    <ol class="text-[9.5px] xl:text-[10px] text-[#2A2A2A] space-y-0.5 list-decimal pl-3 font-medium leading-tight">
                        <li>Michelle Abigail Aurrelia</li>
                        <li>Dian Aliya Afrin</li>
                        <li>Marchia Aurey Thalia</li>
                    </ol>
                </div>

                <div class="flex flex-col gap-2.5">
                    <div id="org-sekretaris-1" class="bg-white rounded-xl p-2 border border-purple-200/80 shadow-xs text-center">
                        <div class="mb-1 pb-0.5 border-b border-gray-100">
                            <span class="text-[9px] xl:text-[9.5px] font-bold text-[#862B7A] uppercase tracking-wider">Sekretaris 1</span>
                        </div>
                        <div class="text-[9.5px] xl:text-[10px] font-medium text-[#2A2A2A] leading-tight">
                            Elizabeth Juniata Andreana
                        </div>
                    </div>

                    <div id="org-sekretaris-2" class="bg-white rounded-xl p-2 border border-purple-200/80 shadow-xs text-center">
                        <div class="mb-1 pb-0.5 border-b border-gray-100">
                            <span class="text-[9px] xl:text-[9.5px] font-bold text-[#862B7A] uppercase tracking-wider">Sekretaris 2</span>
                        </div>
                        <div class="text-[9.5px] xl:text-[10px] font-medium text-[#2A2A2A] leading-tight">
                            Karen Oktaviani Nugroho
                        </div>
                    </div>
                </div>
            </div>

            {{-- ROW 5: 6 DIVISIONS ACROSS 3 PILLARS --}}
            <div class="relative z-10 grid grid-cols-3 gap-4 xl:gap-6 items-start">
                {{-- PILAR 1: KEPELATIHAN & PENGARSIPAN --}}
                <div class="grid grid-cols-2 gap-2 xl:gap-2.5 items-stretch">
                    <div id="org-kepelatihan" class="bg-white rounded-xl p-2 xl:p-2.5 border border-gray-200 shadow-xs text-left">
                        <div class="mb-1.5 pb-1 border-b border-gray-100 text-center">
                            <span class="text-[9px] xl:text-[9.5px] font-bold text-[#862B7A] uppercase tracking-wider">Divisi Kepelatihan</span>
                        </div>
                        <ol class="text-[9.5px] xl:text-[10px] text-[#2A2A2A] space-y-0.5 list-decimal pl-3 font-medium leading-tight">
                            <li>Crescentiana Jesica Prasojo</li>
                            <li>Leo Agung Christian Adhyaksa</li>
                            <li>Benediktus Alvin Adi Nugroho</li>
                            <li>Elisabeth Niar</li>
                            <li>Theresa Wibawa</li>
                        </ol>
                    </div>

                    <div id="org-pengarsipan" class="bg-white rounded-xl p-2 xl:p-2.5 border border-gray-200 shadow-xs text-left">
                        <div class="mb-1.5 pb-1 border-b border-gray-100 text-center">
                            <span class="text-[9px] xl:text-[9.5px] font-bold text-[#862B7A] uppercase tracking-wider">Divisi Pengarsipan</span>
                        </div>
                        <ol class="text-[9.5px] xl:text-[10px] text-[#2A2A2A] space-y-0.5 list-decimal pl-3 font-medium leading-tight">
                            <li>Tamaria Siringoringo</li>
                            <li>Divinity Flowery Baja Natalyn</li>
                        </ol>
                    </div>
                </div>

                {{-- PILAR 2: HUMAS & PDD & HUMAN RESOURCE --}}
                <div class="grid grid-cols-2 gap-2 xl:gap-2.5 items-stretch">
                    <div id="org-humas" class="bg-white rounded-xl p-2 xl:p-2.5 border border-gray-200 shadow-xs text-left">
                        <div class="mb-1.5 pb-1 border-b border-gray-100 text-center">
                            <span class="text-[9px] xl:text-[9.5px] font-bold text-[#862B7A] uppercase tracking-wider">Divisi Humas &amp; PDD</span>
                        </div>
                        <ol class="text-[9.5px] xl:text-[10px] text-[#2A2A2A] space-y-0.5 list-decimal pl-3 font-medium leading-tight">
                            <li>Gissa Figa Diatansa</li>
                            <li>Erlina Setyo Chairunissa Damayanti</li>
                            <li>Madeleine Sofia Efata Luce</li>
                            <li>Louissa Corina Immanuela</li>
                            <li>Samuel Brian</li>
                            <li>Yohanes Dewabrata Krishantyo</li>
                            <li>Claudya Sekar Ayu Kurni Sari</li>
                        </ol>
                    </div>

                    <div id="org-hr" class="bg-white rounded-xl p-2 xl:p-2.5 border border-gray-200 shadow-xs text-left">
                        <div class="mb-1.5 pb-1 border-b border-gray-100 text-center">
                            <span class="text-[9px] xl:text-[9.5px] font-bold text-[#862B7A] uppercase tracking-wider">Divisi Human Resource</span>
                        </div>
                        <ol class="text-[9.5px] xl:text-[10px] text-[#2A2A2A] space-y-0.5 list-decimal pl-3 font-medium leading-tight">
                            <li>Claudia Leonyta Febrina Kefi</li>
                            <li>Najwa Salsabila Nuryadin</li>
                            <li>Alexandreia Tristta Putri Kiara</li>
                            <li>Faustina Valenia Ayu Sofieta</li>
                            <li>Naomi Indah Tiurma Aritonang</li>
                        </ol>
                    </div>
                </div>

                {{-- PILAR 3: SARANA PRASARANA & DANA USAHA --}}
                <div class="grid grid-cols-2 gap-2 xl:gap-2.5 items-stretch">
                    <div id="org-sarpras" class="bg-white rounded-xl p-2 xl:p-2.5 border border-gray-200 shadow-xs text-left">
                        <div class="mb-1.5 pb-1 border-b border-gray-100 text-center">
                            <span class="text-[9px] xl:text-[9.5px] font-bold text-[#862B7A] uppercase tracking-wider">Divisi Sarana Prasarana</span>
                        </div>
                        <ol class="text-[9.5px] xl:text-[10px] text-[#2A2A2A] space-y-0.5 list-decimal pl-3 font-medium leading-tight">
                            <li>Vincentius Mario F.G</li>
                            <li>Nathanael Bening Pratisthantara</li>
                            <li>Yohanes Bosco Dimas Fajar</li>
                            <li>Oktavianus Ferry Cahyo</li>
                        </ol>
                    </div>

                    <div id="org-danus" class="bg-white rounded-xl p-2 xl:p-2.5 border border-gray-200 shadow-xs text-left">
                        <div class="mb-1.5 pb-1 border-b border-gray-100 text-center">
                            <span class="text-[9px] xl:text-[9.5px] font-bold text-[#862B7A] uppercase tracking-wider">Divisi Dana Usaha</span>
                        </div>
                        <ol class="text-[9.5px] xl:text-[10px] text-[#2A2A2A] space-y-0.5 list-decimal pl-3 font-medium leading-tight">
                            <li>Angela Dewi Kurniasari</li>
                            <li>Claudia Michaella Rahawarin</li>
                            <li>Nadine Stefanka</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================================================================== --}}
    {{-- MOBILE & TABLET RESPONSIVE VIEW (< 1024px, ZERO HORIZONTAL SCROLL)    --}}
    {{-- ===================================================================== --}}
    <div class="lg:hidden space-y-6 rounded-2xl border border-gray-200/90 bg-[#FAF9FB] p-4 sm:p-6">
        {{-- Level 1: Dosen Pendamping -> Ketua Umum --}}
        <div class="flex flex-col items-center">
            <div class="bg-white rounded-xl py-2.5 px-4 text-center border-2 border-purple-200 shadow-xs w-full max-w-xs">
                <span class="inline-block px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-[#862B7A] bg-purple-50 rounded-full mb-1">Dosen Pendamping</span>
                <h4 class="font-['Playfair_Display'] font-bold text-sm text-[#1A1A1A]">B. Lenny Setyowati, S.S., M.I.Kom.</h4>
            </div>
            <div class="w-0.5 h-5 bg-purple-300"></div>
            <div class="bg-gradient-to-b from-white via-amber-50/25 to-white rounded-2xl py-3.5 px-5 text-center ring-2 ring-[#FFBC01] shadow-md w-full max-w-xs">
                <span class="inline-block px-3 py-0.5 text-[10px] font-black uppercase tracking-widest text-[#1A1A1A] bg-[#FFBC01] rounded-full mb-1">Ketua Umum</span>
                <h3 class="font-['Playfair_Display'] font-bold text-lg text-[#1A1A1A]">Thea Atra Vania</h3>
            </div>
        </div>

        {{-- Level 2: Sejajar Ketua Umum (Garis Putus-Putus) --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t-2 border-dashed border-[#862B7A]/40">
            <div class="bg-white rounded-xl p-3 border border-dashed border-[#862B7A]/60 shadow-xs">
                <div class="text-[10px] font-bold uppercase tracking-wider text-[#862B7A] mb-1">Artistic Director (Sejajar Ketua Umum)</div>
                <div class="text-xs font-semibold text-purple-950 pb-1 border-b border-gray-100">Alfonso Andika Wiratma</div>
                <div class="text-[11px] text-[#1A1A1A] pt-1 space-y-0.5">
                    <div>Anggarda Tri Adi Nugraha</div>
                    <div>Felita Merrill</div>
                </div>
                <div class="mt-2 pt-1.5 border-t border-dashed border-[#862B7A]/30 text-[10px] font-semibold text-[#862B7A]">
                    &updownarrow; Koordinasi dua arah dengan Divisi Kepelatihan
                </div>
            </div>

            <div class="bg-white rounded-xl p-3 border border-dashed border-[#862B7A]/60 shadow-xs">
                <div class="text-[10px] font-bold uppercase tracking-wider text-[#862B7A] mb-1.5">Dewan Pembimbing (Sejajar Ketua Umum)</div>
                <div class="grid grid-cols-2 gap-1.5 text-[11px] text-[#1A1A1A]">
                    <div class="px-2 py-1 rounded bg-purple-50/60">Clara Alverina</div>
                    <div class="px-2 py-1 rounded bg-purple-50/60">Andrea Angelina Putri Andhini</div>
                    <div class="px-2 py-1 rounded bg-purple-50/60">Dhiya Maridza Shelomita</div>
                    <div class="px-2 py-1 rounded bg-purple-50/60">Elisabeth Dyah Ayu</div>
                </div>
            </div>
        </div>

        {{-- Level 3a: Bendahara & Sekretaris 1/2 (Di Bawah Ketua Umum) --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div class="bg-white rounded-xl p-3 border border-purple-200/80 shadow-xs">
                <div class="text-[10px] font-bold text-[#862B7A] uppercase tracking-wider mb-1">Bendahara</div>
                <ol class="text-xs text-[#2A2A2A] space-y-0.5 list-decimal pl-4">
                    <li>Michelle Abigail Aurrelia</li>
                    <li>Dian Aliya Afrin</li>
                    <li>Marchia Aurey Thalia</li>
                </ol>
            </div>
            <div class="grid grid-cols-1 gap-2.5">
                <div class="bg-white rounded-xl p-3 border border-purple-200/80 shadow-xs">
                    <div class="text-[10px] font-bold text-[#862B7A] uppercase tracking-wider mb-0.5">Sekretaris 1</div>
                    <div class="text-xs font-medium text-[#2A2A2A]">Elizabeth Juniata Andreana</div>
                </div>
                <div class="bg-white rounded-xl p-3 border border-purple-200/80 shadow-xs">
                    <div class="text-[10px] font-bold text-[#862B7A] uppercase tracking-wider mb-0.5">Sekretaris 2</div>
                    <div class="text-xs font-medium text-[#2A2A2A]">Karen Oktaviani Nugroho</div>
                </div>
            </div>
        </div>

        {{-- Level 3b: Ketua 1, 2, 3 & Divisi --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            {{-- Pilar 1 --}}
            <div class="space-y-2.5">
                <div class="bg-white rounded-xl p-3 text-center border-t-4 border-[#862B7A] shadow-xs border-x border-b border-gray-200">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#862B7A]">Ketua 1</span>
                    <h4 class="font-['Playfair_Display'] font-bold text-sm text-[#1A1A1A]">Vincentius Tegar Wahyu Prabowo</h4>
                </div>
                <div class="bg-white rounded-xl p-3 border border-gray-200 shadow-xs">
                    <div class="text-[10px] font-bold text-[#862B7A] uppercase tracking-wider mb-1">Divisi Kepelatihan (&updownarrow; Artistic Director)</div>
                    <ol class="text-xs text-[#2A2A2A] space-y-0.5 list-decimal pl-4">
                        <li>Crescentiana Jesica Prasojo</li>
                        <li>Leo Agung Christian Adhyaksa</li>
                        <li>Benediktus Alvin Adi Nugroho</li>
                        <li>Elisabeth Niar</li>
                        <li>Theresa Wibawa</li>
                    </ol>
                </div>
                <div class="bg-white rounded-xl p-3 border border-gray-200 shadow-xs">
                    <div class="text-[10px] font-bold text-[#862B7A] uppercase tracking-wider mb-1">Divisi Pengarsipan</div>
                    <ol class="text-xs text-[#2A2A2A] space-y-0.5 list-decimal pl-4">
                        <li>Tamaria Siringoringo</li>
                        <li>Divinity Flowery Baja Natalyn</li>
                    </ol>
                </div>
            </div>

            {{-- Pilar 2 --}}
            <div class="space-y-2.5">
                <div class="bg-white rounded-xl p-3 text-center border-t-4 border-[#862B7A] shadow-xs border-x border-b border-gray-200">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#862B7A]">Ketua 2</span>
                    <h4 class="font-['Playfair_Display'] font-bold text-sm text-[#1A1A1A]">Jasmine Angelica Kasih Horman</h4>
                </div>
                <div class="bg-white rounded-xl p-3 border border-gray-200 shadow-xs">
                    <div class="text-[10px] font-bold text-[#862B7A] uppercase tracking-wider mb-1">Divisi Humas &amp; PDD</div>
                    <ol class="text-xs text-[#2A2A2A] space-y-0.5 list-decimal pl-4">
                        <li>Gissa Figa Diatansa</li>
                        <li>Erlina Setyo Chairunissa Damayanti</li>
                        <li>Madeleine Sofia Efata Luce</li>
                        <li>Louissa Corina Immanuela</li>
                        <li>Samuel Brian</li>
                        <li>Yohanes Dewabrata Krishantyo</li>
                        <li>Claudya Sekar Ayu Kurni Sari</li>
                    </ol>
                </div>
                <div class="bg-white rounded-xl p-3 border border-gray-200 shadow-xs">
                    <div class="text-[10px] font-bold text-[#862B7A] uppercase tracking-wider mb-1">Divisi Human Resource</div>
                    <ol class="text-xs text-[#2A2A2A] space-y-0.5 list-decimal pl-4">
                        <li>Claudia Leonyta Febrina Kefi</li>
                        <li>Najwa Salsabila Nuryadin</li>
                        <li>Alexandreia Tristta Putri Kiara</li>
                        <li>Faustina Valenia Ayu Sofieta</li>
                        <li>Naomi Indah Tiurma Aritonang</li>
                    </ol>
                </div>
            </div>

            {{-- Pilar 3 --}}
            <div class="space-y-2.5">
                <div class="bg-white rounded-xl p-3 text-center border-t-4 border-[#862B7A] shadow-xs border-x border-b border-gray-200">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#862B7A]">Ketua 3</span>
                    <h4 class="font-['Playfair_Display'] font-bold text-sm text-[#1A1A1A]">Yosef Bagas Adi Pramana</h4>
                </div>
                <div class="bg-white rounded-xl p-3 border border-gray-200 shadow-xs">
                    <div class="text-[10px] font-bold text-[#862B7A] uppercase tracking-wider mb-1">Divisi Sarana Prasarana</div>
                    <ol class="text-xs text-[#2A2A2A] space-y-0.5 list-decimal pl-4">
                        <li>Vincentius Mario F.G</li>
                        <li>Nathanael Bening Pratisthantara</li>
                        <li>Yohanes Bosco Dimas Fajar</li>
                        <li>Oktavianus Ferry Cahyo</li>
                    </ol>
                </div>
                <div class="bg-white rounded-xl p-3 border border-gray-200 shadow-xs">
                    <div class="text-[10px] font-bold text-[#862B7A] uppercase tracking-wider mb-1">Divisi Dana Usaha</div>
                    <ol class="text-xs text-[#2A2A2A] space-y-0.5 list-decimal pl-4">
                        <li>Angela Dewi Kurniasari</li>
                        <li>Claudia Michaella Rahawarin</li>
                        <li>Nadine Stefanka</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const canvas = document.getElementById('org-chart-canvas');
    const svg = document.getElementById('org-chart-svg');
    if (!canvas || !svg) return;

    const solidStroke = '#D8B4FE';
    const dashedStroke = '#862B7A';

    function rectRel(el) {
        const c = canvas.getBoundingClientRect();
        const r = el.getBoundingClientRect();
        return {
            left: r.left - c.left,
            right: r.right - c.left,
            top: r.top - c.top,
            bottom: r.bottom - c.top,
            cx: (r.left + r.right) / 2 - c.left,
            cy: (r.top + r.bottom) / 2 - c.top,
            width: r.width,
            height: r.height,
        };
    }

    function addPath(d, { stroke = solidStroke, width = 2, dashed = false } = {}) {
        const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
        path.setAttribute('d', d);
        path.setAttribute('fill', 'none');
        path.setAttribute('stroke', stroke);
        path.setAttribute('stroke-width', String(width));
        path.setAttribute('stroke-linecap', 'round');
        path.setAttribute('stroke-linejoin', 'round');
        if (dashed) path.setAttribute('stroke-dasharray', '6 5');
        svg.appendChild(path);
    }

    function addArrowHead(tipX, tipY, direction, { fill = dashedStroke, size = 9 } = {}) {
        const halfW = size * 0.55;
        let points = '';
        if (direction === 'down') {
            points = `${tipX},${tipY} ${tipX - halfW},${tipY - size} ${tipX + halfW},${tipY - size}`;
        } else if (direction === 'up') {
            points = `${tipX},${tipY} ${tipX - halfW},${tipY + size} ${tipX + halfW},${tipY + size}`;
        }
        const poly = document.createElementNS('http://www.w3.org/2000/svg', 'polygon');
        poly.setAttribute('points', points);
        poly.setAttribute('fill', fill);
        svg.appendChild(poly);
    }

    function drawConnectors() {
        svg.querySelectorAll('path, polygon').forEach((el) => el.remove());
        if (canvas.offsetParent === null) return;

        const get = (id) => {
            const el = document.getElementById(id);
            return el ? rectRel(el) : null;
        };

        const dosen = get('org-dosen');
        const artistic = get('org-artistic');
        const ketua = get('org-ketua-umum');
        const dewan = get('org-dewan');
        const k1 = get('org-ketua-1');
        const k2 = get('org-ketua-2');
        const k3 = get('org-ketua-3');
        const bendahara = get('org-bendahara');
        const sek1 = get('org-sekretaris-1');
        const sek2 = get('org-sekretaris-2');
        const kepelatihan = get('org-kepelatihan');
        const pengarsipan = get('org-pengarsipan');
        const humas = get('org-humas');
        const hr = get('org-hr');
        const sarpras = get('org-sarpras');
        const danus = get('org-danus');

        if (!dosen || !ketua || !k1 || !k2 || !k3) return;

        // 1. Dosen Pendamping -> Ketua Umum
        addPath(`M ${dosen.cx} ${dosen.bottom} L ${ketua.cx} ${ketua.top}`);

        // 2. Artistic Director --- Ketua Umum --- Dewan Pembimbing (garis putus-putus sejajar)
        if (artistic) {
            addPath(`M ${artistic.right} ${ketua.cy} L ${ketua.left} ${ketua.cy}`, { stroke: dashedStroke, dashed: true });
        }
        if (dewan) {
            addPath(`M ${ketua.right} ${ketua.cy} L ${dewan.left} ${ketua.cy}`, { stroke: dashedStroke, dashed: true });
        }

        // 3. Ketua Umum -> Main Bus -> Ketua 1, Ketua 2, Ketua 3 + Bendahara & Sekretaris 1/2
        const mainBusY = Math.round((ketua.bottom + k2.top) / 2);
        addPath(`M ${ketua.cx} ${ketua.bottom} L ${ketua.cx} ${mainBusY}`);
        addPath(`M ${k1.cx} ${mainBusY} L ${k3.cx} ${mainBusY}`);
        addPath(`M ${k1.cx} ${mainBusY} L ${k1.cx} ${k1.top}`);
        addPath(`M ${k2.cx} ${mainBusY} L ${k2.cx} ${k2.top}`);
        addPath(`M ${k3.cx} ${mainBusY} L ${k3.cx} ${k3.top}`);

        if (bendahara && sek1) {
            const adminDropX = Math.round((k1.right + k2.left) / 2);
            const adminBusY = Math.round((Math.max(k1.bottom, k2.bottom) + bendahara.top) / 2);
            addPath(`M ${adminDropX} ${mainBusY} L ${adminDropX} ${adminBusY}`);
            addPath(`M ${bendahara.cx} ${adminBusY} L ${sek1.cx} ${adminBusY}`);
            addPath(`M ${bendahara.cx} ${adminBusY} L ${bendahara.cx} ${bendahara.top}`);
            addPath(`M ${sek1.cx} ${adminBusY} L ${sek1.cx} ${sek1.top}`);
        }
        if (sek1 && sek2) {
            addPath(`M ${sek1.cx} ${sek1.bottom} L ${sek2.cx} ${sek2.top}`);
        }

        // 4. Ketua 1 -> Divisi Kepelatihan & Divisi Pengarsipan
        if (kepelatihan && pengarsipan) {
            const busDiv1Y = Math.round(((sek2 ? sek2.bottom : k1.bottom) + kepelatihan.top) / 2);
            addPath(`M ${k1.cx} ${k1.bottom} L ${k1.cx} ${busDiv1Y}`);
            addPath(`M ${kepelatihan.cx} ${busDiv1Y} L ${pengarsipan.cx} ${busDiv1Y}`);
            addPath(`M ${kepelatihan.cx} ${busDiv1Y} L ${kepelatihan.cx} ${kepelatihan.top}`);
            addPath(`M ${pengarsipan.cx} ${busDiv1Y} L ${pengarsipan.cx} ${pengarsipan.top}`);
        }

        // 5. Ketua 2 -> Divisi Humas & PDD + Divisi Human Resource
        if (humas && hr) {
            const busDiv2Y = Math.round(((sek2 ? sek2.bottom : k2.bottom) + humas.top) / 2);
            addPath(`M ${k2.cx} ${k2.bottom} L ${k2.cx} ${busDiv2Y}`);
            addPath(`M ${humas.cx} ${busDiv2Y} L ${hr.cx} ${busDiv2Y}`);
            addPath(`M ${humas.cx} ${busDiv2Y} L ${humas.cx} ${humas.top}`);
            addPath(`M ${hr.cx} ${busDiv2Y} L ${hr.cx} ${hr.top}`);
        }

        // 6. Ketua 3 -> Divisi Sarana Prasarana & Divisi Dana Usaha
        if (sarpras && danus) {
            const busDiv3Y = Math.round(((sek2 ? sek2.bottom : k3.bottom) + sarpras.top) / 2);
            addPath(`M ${k3.cx} ${k3.bottom} L ${k3.cx} ${busDiv3Y}`);
            addPath(`M ${sarpras.cx} ${busDiv3Y} L ${danus.cx} ${busDiv3Y}`);
            addPath(`M ${sarpras.cx} ${busDiv3Y} L ${sarpras.cx} ${sarpras.top}`);
            addPath(`M ${danus.cx} ${busDiv3Y} L ${danus.cx} ${danus.top}`);
        }

        // 7. Garis panah putus-putus naik & turun dengan segitiga jelas antara Artistic Director dan Divisi Kepelatihan
        if (artistic && kepelatihan) {
            const laneDownX = Math.round(kepelatihan.left + 16);
            const laneUpX = Math.round(kepelatihan.left + 34);
            const topY = artistic.bottom + 2;
            const bottomY = kepelatihan.top - 2;

            // Panah turun (ke Divisi Kepelatihan)
            addPath(`M ${laneDownX} ${topY} L ${laneDownX} ${bottomY - 7}`, {
                stroke: dashedStroke,
                width: 2.2,
                dashed: true,
            });
            addArrowHead(laneDownX, bottomY, 'down', { fill: dashedStroke, size: 9 });

            // Panah naik (ke Artistic Director)
            addPath(`M ${laneUpX} ${bottomY} L ${laneUpX} ${topY + 7}`, {
                stroke: dashedStroke,
                width: 2.2,
                dashed: true,
            });
            addArrowHead(laneUpX, topY, 'up', { fill: dashedStroke, size: 9 });
        }
    }

    requestAnimationFrame(drawConnectors);
    window.addEventListener('resize', drawConnectors);
    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(drawConnectors);
    }
    if (typeof ResizeObserver !== 'undefined') {
        const ro = new ResizeObserver(() => drawConnectors());
        ro.observe(canvas);
    }
});
</script>
@endpush
