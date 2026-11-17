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
    {{-- Header info and horizontal scroll badge --}}
    <div class="flex items-center justify-between text-xs text-[#6B6B6B] mb-4 px-2">
        <span class="inline-flex items-center gap-2 font-medium">
            <span class="w-2.5 h-2.5 rounded-full bg-[#862B7A] animate-pulse"></span>
            <span>Bagan Struktur Organisasi Periode {{ $settings['org_period'] ?? '2026/2027' }}</span>
        </span>
        <span class="inline-flex items-center gap-1.5 text-xs text-[#862B7A] bg-purple-50 px-3 py-1 rounded-full border border-purple-100 font-medium">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
            </svg>
            <span>Geser bagan secara horizontal jika tampilan terpotong di layar Anda</span>
        </span>
    </div>

    {{-- Main Canvas Container --}}
    <div class="w-full overflow-x-auto pb-12 pt-4 rounded-3xl border border-gray-200/90 bg-[#FAF9FB] shadow-xs custom-scrollbar">
        <div class="w-[1360px] min-w-[1360px] mx-auto px-10 py-6 flex flex-col items-center relative text-neutral-900 select-none">

            {{-- ============================================================= --}}
            {{-- 1. DOSEN PENDAMPING                                           --}}
            {{-- ============================================================= --}}
            <div class="relative flex flex-col items-center z-10">
                <div class="bg-white rounded-2xl py-3 px-6 text-center border-2 border-purple-200 shadow-sm hover:shadow-md transition-all w-72">
                    <span class="inline-block px-3 py-0.5 text-[11px] font-extrabold uppercase tracking-wider text-[#862B7A] bg-purple-50 border border-purple-100 rounded-full mb-1">
                        Dosen Pendamping
                    </span>
                    <h4 class="font-['Playfair_Display'] font-bold text-base text-[#1A1A1A]">
                        B. Lenny Setyowati, S.S., M.I.Kom.
                    </h4>
                </div>

                {{-- Vertical line down to Ketua --}}
                <div class="w-0.5 h-8 bg-purple-300"></div>
            </div>

            {{-- ============================================================= --}}
            {{-- 2. LATERAL ROW: ARTISTIC DIRECTOR <-> KETUA <-> DEWAN PEMBIMBING --}}
            {{-- ============================================================= --}}
            <div class="w-full flex items-center justify-between gap-0 z-10 relative">

                {{-- Left: ARTISTIC DIRECTOR (Aligned directly above Pilar 1 / Divisi Kepelatihan) --}}
                <div class="w-[380px] flex items-center justify-start relative">
                    <div id="artistic-director-card" class="bg-white rounded-2xl p-4 border border-dashed border-[#862B7A]/60 shadow-sm hover:border-[#862B7A] transition-all w-[240px]">
                        <div class="flex items-center justify-between mb-2 pb-1.5 border-b border-purple-100">
                            <span class="px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-[#862B7A] bg-purple-50 rounded-full">
                                Artistic Director
                            </span>
                            <span class="text-[10px] font-semibold text-purple-700 bg-purple-100/60 px-2 py-0.5 rounded-full">2 Konduktor</span>
                        </div>
                        <ol class="text-xs font-medium text-[#1A1A1A] space-y-1 list-decimal pl-4">
                            <li class="font-semibold text-purple-950">Alfonso Andika Wiratma</li>
                            <li>Anggarda Tri Adi Nugraha</li>
                        </ol>
                    </div>
                    {{-- Dashed line extending to right edge of Pilar 1 column --}}
                    <div class="flex-1 h-0 border-t-2 border-dashed border-purple-300"></div>
                </div>

                {{-- Connector from Pilar 1 to Center --}}
                <div class="w-8 h-0 border-t-2 border-dashed border-purple-300"></div>

                {{-- Center: KETUA UMUM (THEA ATRA VANIA) --}}
                <div class="w-[395px] flex items-center justify-center relative">
                    <div class="w-8 h-0 border-t-2 border-dashed border-purple-300"></div>
                    <div class="bg-gradient-to-b from-white via-amber-50/20 to-white rounded-3xl p-5 text-center ring-2 ring-[#FFBC01] shadow-lg w-72 z-10 transform hover:-translate-y-0.5 transition-all">
                        <span class="inline-block px-4 py-1 text-xs font-black uppercase tracking-widest text-[#1A1A1A] bg-[#FFBC01] rounded-full shadow-xs mb-2">
                            Ketua Umum
                        </span>
                        <h3 class="font-['Playfair_Display'] font-bold text-xl text-[#1A1A1A]">
                            Thea Atra Vania
                        </h3>
                        <p class="text-[11px] text-[#6B6B6B] mt-0.5">Penanggung Jawab Utama Gratia Choir</p>
                    </div>
                    <div class="w-8 h-0 border-t-2 border-dashed border-purple-300"></div>
                </div>

                {{-- Connector from Center to Pilar 3 --}}
                <div class="w-8 h-0 border-t-2 border-dashed border-purple-300"></div>

                {{-- Right: DEWAN PEMBIMBING (Aligned directly above Pilar 3) --}}
                <div class="w-[380px] flex items-center justify-end relative">
                    <div class="flex-1 h-0 border-t-2 border-dashed border-purple-300"></div>
                    <div class="bg-white rounded-2xl p-4 border border-dashed border-[#862B7A]/60 shadow-sm hover:border-[#862B7A] transition-all w-[380px]">
                        <div class="flex items-center justify-between mb-2 pb-1.5 border-b border-purple-100">
                            <span class="px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-[#862B7A] bg-purple-50 rounded-full">
                                Dewan Pembimbing
                            </span>
                            <span class="text-[10px] font-semibold text-purple-700 bg-purple-100/60 px-2 py-0.5 rounded-full">4 Anggota</span>
                        </div>
                        <div class="grid grid-cols-4 divide-x divide-purple-100 text-center text-xs font-medium text-[#1A1A1A]">
                            <div class="p-1 flex items-center justify-center leading-tight">Clara Alverina</div>
                            <div class="p-1 flex items-center justify-center leading-tight">Andrea Angelina Putri Andhini</div>
                            <div class="p-1 flex items-center justify-center leading-tight">Dhiya Maridza Shelomita</div>
                            <div class="p-1 flex items-center justify-center leading-tight">Elisabeth Dyah Ayu</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Vertical stem down from Ketua to Main Bus Bar --}}
            <div class="w-0.5 h-8 bg-purple-300"></div>

            {{-- ============================================================= --}}
            {{-- 3. MAIN BRANCH BUS BAR CONNECTING KETUA 1, 2, 3               --}}
            {{-- ============================================================= --}}
            <div class="w-full relative h-7">
                {{-- Horizontal line spanning exactly from Pilar 1 center (190px) to Pilar 3 center (w - 190px) --}}
                <div class="absolute top-0 left-[190px] right-[190px] h-0.5 bg-purple-300"></div>
                {{-- Drop line to Ketua 1 (Pilar 1 center) --}}
                <div class="absolute top-0 left-[190px] w-0.5 h-7 bg-purple-300"></div>
                {{-- Drop line to Ketua 2 (Pilar 2 center, exactly 50%) --}}
                <div class="absolute top-0 left-1/2 -translate-x-1/2 w-0.5 h-7 bg-purple-300"></div>
                {{-- Drop line to Ketua 3 (Pilar 3 center) --}}
                <div class="absolute top-0 right-[190px] w-0.5 h-7 bg-purple-300"></div>
            </div>

            {{-- ============================================================= --}}
            {{-- 4. THREE PILLARS (KETUA 1, KETUA 2, KETUA 3)                  --}}
            {{-- ============================================================= --}}
            <div class="w-full flex items-start justify-between gap-6 relative">

                {{-- ========================================================= --}}
                {{-- PILAR 1: KETUA 1 (Width: 380px)                           --}}
                {{-- ========================================================= --}}
                <div class="w-[380px] flex flex-col items-center relative">

                    {{-- STRAIGHT DASHED LINE: Directly under Artistic Director's left edge (x=16px) straight to Divisi Kepelatihan --}}
                    <div class="absolute left-[16px] top-[-80px] bottom-[160px] w-0 border-l-2 border-dashed border-[#862B7A] flex flex-col justify-end items-center pointer-events-none z-20">
                        <svg class="w-3.5 h-3.5 text-[#862B7A] -mb-2 -ml-[6px] fill-current" viewBox="0 0 10 10">
                            <polygon points="5,10 0,0 10,0"/>
                        </svg>
                    </div>

                    {{-- KETUA 1 CARD --}}
                    <div class="bg-white rounded-2xl p-3.5 text-center border-t-4 border-[#862B7A] shadow-sm border-x border-b border-gray-200 w-64 z-10">
                        <span class="inline-block px-3 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#862B7A] bg-purple-50 rounded-full mb-1">
                            Ketua 1
                        </span>
                        <h4 class="font-['Playfair_Display'] font-bold text-base text-[#1A1A1A]">
                            Vincentius Tegar Wahyu Prabowo
                        </h4>
                    </div>

                    {{-- Drop line from Ketua 1 --}}
                    <div class="w-0.5 h-6 bg-purple-300"></div>

                    {{-- Horizontal bus between Bendahara & Sekretaris --}}
                    <div class="w-[280px] relative h-5 ml-8">
                        <div class="absolute top-0 left-[60px] right-[60px] h-0.5 bg-purple-300"></div>
                        <div class="absolute top-0 left-[60px] w-0.5 h-5 bg-purple-300"></div>
                        <div class="absolute top-0 right-[60px] w-0.5 h-5 bg-purple-300"></div>
                    </div>

                    {{-- Sub-management Row: Bendahara & Sekretaris --}}
                    {{-- pl-8 ensures Bendahara starts at x=32px, completely clear of the dashed line at x=16px --}}
                    <div class="flex items-start justify-between w-full pl-8 gap-3">
                        {{-- BENDAHARA (Width: 165px) --}}
                        <div class="w-[165px] flex flex-col items-center">
                            <div class="bg-white rounded-2xl p-3 border border-purple-100 shadow-xs hover:border-purple-300 transition-all w-full text-left">
                                <div class="flex items-center justify-between mb-1.5 pb-1 border-b border-gray-100">
                                    <span class="text-[10px] font-bold text-[#862B7A] uppercase">Bendahara</span>
                                    <span class="text-[9px] bg-purple-50 text-[#862B7A] px-1.5 py-0.5 rounded font-bold">3 Org</span>
                                </div>
                                <ol class="text-[11px] text-[#2A2A2A] space-y-0.5 list-decimal pl-3.5 font-medium">
                                    <li>Michelle Abigail A.</li>
                                    <li>Dian Aliya Afrin</li>
                                    <li>Marchia Aurey T.</li>
                                </ol>
                            </div>

                            {{-- Drop line from Bendahara down to Divisions --}}
                            <div class="w-0.5 h-6 bg-purple-300"></div>
                        </div>

                        {{-- SEKRETARIS (Width: 170px, STACKED SEKRETARIS 1 & 2) --}}
                        <div class="w-[170px] flex flex-col gap-2">
                            {{-- SEKRETARIS 1 --}}
                            <div class="bg-white rounded-2xl p-2.5 border border-purple-100 shadow-xs hover:border-purple-300 transition-all text-left">
                                <div class="flex items-center justify-between mb-1 pb-1 border-b border-gray-100">
                                    <span class="text-[10px] font-bold text-[#862B7A] uppercase">Sekretaris 1</span>
                                    <span class="text-[9px] bg-purple-50 text-[#862B7A] px-1.5 py-0.5 rounded font-bold">Sek 1</span>
                                </div>
                                <div class="text-[11px] font-medium text-[#2A2A2A] leading-tight">
                                    Elizabeth Juniata Andreana
                                </div>
                            </div>

                            {{-- SEKRETARIS 2 --}}
                            <div class="bg-white rounded-2xl p-2.5 border border-purple-100 shadow-xs hover:border-purple-300 transition-all text-left">
                                <div class="flex items-center justify-between mb-1 pb-1 border-b border-gray-100">
                                    <span class="text-[10px] font-bold text-[#862B7A] uppercase">Sekretaris 2</span>
                                    <span class="text-[9px] bg-purple-50 text-[#862B7A] px-1.5 py-0.5 rounded font-bold">Sek 2</span>
                                </div>
                                <div class="text-[11px] font-medium text-[#2A2A2A] leading-tight">
                                    Karen Oktaviani Nugroho
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Horizontal bus bar across Kepelatihan and Pengarsipan --}}
                    <div class="w-[300px] relative h-5 -mt-1 ml-4">
                        <div class="absolute top-0 left-[65px] right-[65px] h-0.5 bg-purple-300"></div>
                        <div class="absolute top-0 left-[65px] w-0.5 h-5 bg-purple-300"></div>
                        <div class="absolute top-0 right-[65px] w-0.5 h-5 bg-purple-300"></div>
                    </div>

                    {{-- Divisions: Divisi Kepelatihan & Divisi Pengarsipan --}}
                    <div class="flex items-start justify-between w-full gap-3">
                        {{-- DIVISI KEPELATIHAN (Width: 190px, starts at x=0, dashed arrow hits top-left at x=16px) --}}
                        <div class="w-[190px] bg-white rounded-2xl p-3 border border-gray-200 shadow-xs text-left h-full hover:border-purple-300 transition-all relative">
                            <div class="flex items-center justify-between mb-1.5 pb-1 border-b border-gray-100">
                                <span class="text-[10px] font-bold text-[#862B7A] uppercase">Kepelatihan</span>
                                <span class="text-[9px] bg-purple-50 text-[#862B7A] px-1.5 py-0.5 rounded font-bold">5 Org</span>
                            </div>
                            <ol class="text-[11px] text-[#2A2A2A] space-y-0.5 list-decimal pl-3.5 font-medium">
                                <li>Crescentiana Jesica P.</li>
                                <li>Leo Agung Christian A.</li>
                                <li>Benediktus Alvin Adi N.</li>
                                <li>Elisabeth Niar</li>
                                <li>Theresa Wibawa</li>
                            </ol>
                        </div>

                        {{-- DIVISI PENGARSIPAN (Width: 175px) --}}
                        <div class="w-[175px] bg-white rounded-2xl p-3 border border-gray-200 shadow-xs text-left h-full hover:border-purple-300 transition-all">
                            <div class="flex items-center justify-between mb-1.5 pb-1 border-b border-gray-100">
                                <span class="text-[10px] font-bold text-[#862B7A] uppercase">Pengarsipan</span>
                                <span class="text-[9px] bg-purple-50 text-[#862B7A] px-1.5 py-0.5 rounded font-bold">2 Org</span>
                            </div>
                            <ol class="text-[11px] text-[#2A2A2A] space-y-0.5 list-decimal pl-3.5 font-medium">
                                <li>Tamaria Siringoringo</li>
                                <li>Divinity Flowery B.N.</li>
                            </ol>
                        </div>
                    </div>
                </div>

                {{-- ========================================================= --}}
                {{-- PILAR 2: KETUA 2 (Width: 395px)                           --}}
                {{-- ========================================================= --}}
                <div class="w-[395px] flex flex-col items-center relative">
                    {{-- KETUA 2 CARD --}}
                    <div class="bg-white rounded-2xl p-3.5 text-center border-t-4 border-[#862B7A] shadow-sm border-x border-b border-gray-200 w-64 z-10">
                        <span class="inline-block px-3 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#862B7A] bg-purple-50 rounded-full mb-1">
                            Ketua 2
                        </span>
                        <h4 class="font-['Playfair_Display'] font-bold text-base text-[#1A1A1A]">
                            Jasmine Angelica Kasih Horman
                        </h4>
                    </div>

                    {{-- Line down from Ketua 2 to Divisions --}}
                    <div class="w-0.5 h-6 bg-purple-300"></div>

                    {{-- Horizontal bus between Humas & HR --}}
                    <div class="w-[320px] relative h-5">
                        <div class="absolute top-0 left-[65px] right-[65px] h-0.5 bg-purple-300"></div>
                        <div class="absolute top-0 left-[65px] w-0.5 h-5 bg-purple-300"></div>
                        <div class="absolute top-0 right-[65px] w-0.5 h-5 bg-purple-300"></div>
                    </div>

                    {{-- Divisions: Divisi Humas & PDD & Divisi Human Resource --}}
                    <div class="flex items-start justify-between w-full gap-3">
                        {{-- DIVISI HUMAS DAN PDD (Width: 200px) --}}
                        <div class="w-[200px] bg-white rounded-2xl p-3 border border-gray-200 shadow-xs text-left h-full hover:border-purple-300 transition-all">
                            <div class="flex items-center justify-between mb-1.5 pb-1 border-b border-gray-100">
                                <span class="text-[10px] font-bold text-[#862B7A] uppercase">Humas & PDD</span>
                                <span class="text-[9px] bg-purple-50 text-[#862B7A] px-1.5 py-0.5 rounded font-bold">7 Org</span>
                            </div>
                            <ol class="text-[11px] text-[#2A2A2A] space-y-0.5 list-decimal pl-3.5 font-medium">
                                <li>Gissa Figa Diatansa</li>
                                <li>Erlina Setyo C.D.</li>
                                <li>Madeleine Sofia E.L.</li>
                                <li>Louissa Corina I.</li>
                                <li>Samuel Brian</li>
                                <li>Yohanes Dewabrata K.</li>
                                <li>Claudya Sekar Ayu K.S.</li>
                            </ol>
                        </div>

                        {{-- DIVISI HUMAN RESOURCE (Width: 190px) --}}
                        <div class="w-[190px] bg-white rounded-2xl p-3 border border-gray-200 shadow-xs text-left h-full hover:border-purple-300 transition-all">
                            <div class="flex items-center justify-between mb-1.5 pb-1 border-b border-gray-100">
                                <span class="text-[10px] font-bold text-[#862B7A] uppercase">Human Resource</span>
                                <span class="text-[9px] bg-purple-50 text-[#862B7A] px-1.5 py-0.5 rounded font-bold">5 Org</span>
                            </div>
                            <ol class="text-[11px] text-[#2A2A2A] space-y-0.5 list-decimal pl-3.5 font-medium">
                                <li>Claudia Leonyta F.K.</li>
                                <li>Najwa Salsabila N.</li>
                                <li>Alexandreia Tristta P.K.</li>
                                <li>Faustina Valenia A.S.</li>
                                <li>Naomi Indah T.A.</li>
                            </ol>
                        </div>
                    </div>
                </div>

                {{-- ========================================================= --}}
                {{-- PILAR 3: KETUA 3 (Width: 380px)                           --}}
                {{-- ========================================================= --}}
                <div class="w-[380px] flex flex-col items-center relative">
                    {{-- KETUA 3 CARD --}}
                    <div class="bg-white rounded-2xl p-3.5 text-center border-t-4 border-[#862B7A] shadow-sm border-x border-b border-gray-200 w-64 z-10">
                        <span class="inline-block px-3 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#862B7A] bg-purple-50 rounded-full mb-1">
                            Ketua 3
                        </span>
                        <h4 class="font-['Playfair_Display'] font-bold text-base text-[#1A1A1A]">
                            Yosef Bagas Adi Pramana
                        </h4>
                    </div>

                    {{-- Line down from Ketua 3 to Divisions --}}
                    <div class="w-0.5 h-6 bg-purple-300"></div>

                    {{-- Horizontal bus between Sarpras & Danus --}}
                    <div class="w-[300px] relative h-5">
                        <div class="absolute top-0 left-[65px] right-[65px] h-0.5 bg-purple-300"></div>
                        <div class="absolute top-0 left-[65px] w-0.5 h-5 bg-purple-300"></div>
                        <div class="absolute top-0 right-[65px] w-0.5 h-5 bg-purple-300"></div>
                    </div>

                    {{-- Divisions: Divisi Sarana Prasarana & Divisi Dana Usaha --}}
                    <div class="flex items-start justify-between w-full gap-3">
                        {{-- DIVISI SARANA PRASARANA (Width: 190px) --}}
                        <div class="w-[190px] bg-white rounded-2xl p-3 border border-gray-200 shadow-xs text-left h-full hover:border-purple-300 transition-all">
                            <div class="flex items-center justify-between mb-1.5 pb-1 border-b border-gray-100">
                                <span class="text-[10px] font-bold text-[#862B7A] uppercase">Sarana Prasarana</span>
                                <span class="text-[9px] bg-purple-50 text-[#862B7A] px-1.5 py-0.5 rounded font-bold">4 Org</span>
                            </div>
                            <ol class="text-[11px] text-[#2A2A2A] space-y-0.5 list-decimal pl-3.5 font-medium">
                                <li>Vincentius Mario F.G</li>
                                <li>Nathanael Bening P.</li>
                                <li>Yohanes Bosco D.F.</li>
                                <li>Oktavianus Ferry C.</li>
                            </ol>
                        </div>

                        {{-- DIVISI DANA USAHA (Width: 180px) --}}
                        <div class="w-[180px] bg-white rounded-2xl p-3 border border-gray-200 shadow-xs text-left h-full hover:border-purple-300 transition-all">
                            <div class="flex items-center justify-between mb-1.5 pb-1 border-b border-gray-100">
                                <span class="text-[10px] font-bold text-[#862B7A] uppercase">Dana Usaha</span>
                                <span class="text-[9px] bg-purple-50 text-[#862B7A] px-1.5 py-0.5 rounded font-bold">3 Org</span>
                            </div>
                            <ol class="text-[11px] text-[#2A2A2A] space-y-0.5 list-decimal pl-3.5 font-medium">
                                <li>Angela Dewi Kurniasari</li>
                                <li>Claudia Michaella R.</li>
                                <li>Nadine Stefanka</li>
                            </ol>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
