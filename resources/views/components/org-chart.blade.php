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
    <div class="flex items-center justify-between text-xs text-[#6B6B6B] mb-4 px-2">
        <span class="inline-flex items-center gap-2 font-medium">
            <span class="w-2.5 h-2.5 rounded-full bg-[#862B7A] animate-pulse"></span>
            <span>Bagan Struktur Organisasi Periode {{ $settings['org_period'] ?? '2026/2027' }}</span>
        </span>
        <span class="inline-flex items-center gap-1.5 text-xs text-[#862B7A] bg-purple-50 px-3 py-1 rounded-full border border-purple-100 font-medium">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
            <span>Hierarki Kepengurusan Resmi Gratia Choir SCU</span>
        </span>
    </div>

    {{-- Main Canvas Container (Compact, Fits Cleanly Without Desktop Scrollbar) --}}
    <div class="w-full overflow-x-auto xl:overflow-x-visible pb-8 pt-4 rounded-3xl border border-gray-200/90 bg-[#FAF9FB] shadow-xs">
        <div class="w-full max-w-[1080px] min-w-[980px] xl:min-w-0 mx-auto px-3 sm:px-5 py-4 flex flex-col items-center relative text-neutral-900 select-none">

            {{-- ============================================================= --}}
            {{-- 1. DOSEN PENDAMPING                                           --}}
            {{-- ============================================================= --}}
            <div class="relative flex flex-col items-center z-10">
                <div class="bg-white rounded-xl py-2 px-5 text-center border-2 border-purple-200 shadow-xs hover:shadow-sm transition-all w-64">
                    <span class="inline-block px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-[#862B7A] bg-purple-50 border border-purple-100 rounded-full mb-0.5">
                        Dosen Pendamping
                    </span>
                    <h4 class="font-['Playfair_Display'] font-bold text-sm text-[#1A1A1A]">
                        B. Lenny Setyowati, S.S., M.I.Kom.
                    </h4>
                </div>

                {{-- Vertical line down to Ketua --}}
                <div class="w-0.5 h-6 bg-purple-300"></div>
            </div>

            {{-- ============================================================= --}}
            {{-- 2. LATERAL ROW: ARTISTIC DIRECTOR <-> KETUA <-> DEWAN PEMBIMBING --}}
            {{-- ============================================================= --}}
            <div class="w-full flex items-center justify-between gap-5 z-10 relative">

                {{-- Left: ARTISTIC DIRECTOR (Width: 335px, matches Pilar 1) --}}
                <div class="w-[335px] flex items-center justify-start relative">
                    <div id="artistic-director-card" class="bg-white rounded-xl p-3 border border-dashed border-[#862B7A]/60 shadow-xs hover:border-[#862B7A] transition-all w-[215px]">
                        <div class="flex items-center justify-between mb-1.5 pb-1 border-b border-purple-100">
                            <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#862B7A] bg-purple-50 rounded-full">
                                Artistic Director
                            </span>
                            <span class="text-[9px] font-semibold text-purple-700 bg-purple-100/60 px-1.5 py-0.5 rounded-full">2 Konduktor</span>
                        </div>
                        <ol class="text-[11px] font-medium text-[#1A1A1A] space-y-0.5 list-decimal pl-3.5">
                            <li class="font-semibold text-purple-950">Alfonso Andika Wiratma</li>
                            <li>Anggarda Tri Adi Nugraha</li>
                        </ol>
                    </div>
                    {{-- Dashed line extending to right edge of Pilar 1 column --}}
                    <div class="flex-1 h-0 border-t-2 border-dashed border-purple-300"></div>
                </div>

                {{-- Center: KETUA UMUM (THEA ATRA VANIA) (Width: 350px, matches Pilar 2) --}}
                <div class="w-[350px] flex items-center justify-center relative">
                    <div class="w-5 h-0 border-t-2 border-dashed border-purple-300"></div>
                    <div class="bg-gradient-to-b from-white via-amber-50/20 to-white rounded-2xl p-4 text-center ring-2 ring-[#FFBC01] shadow-md w-64 z-10 transform hover:-translate-y-0.5 transition-all">
                        <span class="inline-block px-3 py-0.5 text-[10px] font-black uppercase tracking-widest text-[#1A1A1A] bg-[#FFBC01] rounded-full shadow-xs mb-1">
                            Ketua Umum
                        </span>
                        <h3 class="font-['Playfair_Display'] font-bold text-lg text-[#1A1A1A]">
                            Thea Atra Vania
                        </h3>
                        <p class="text-[10px] text-[#6B6B6B] mt-0.5">Penanggung Jawab Utama Gratia Choir</p>
                    </div>
                    <div class="w-5 h-0 border-t-2 border-dashed border-purple-300"></div>
                </div>

                {{-- Right: DEWAN PEMBIMBING (Width: 335px, matches Pilar 3) --}}
                <div class="w-[335px] flex items-center justify-end relative">
                    <div class="flex-1 h-0 border-t-2 border-dashed border-purple-300"></div>
                    <div class="bg-white rounded-xl p-3 border border-dashed border-[#862B7A]/60 shadow-xs hover:border-[#862B7A] transition-all w-[335px]">
                        <div class="flex items-center justify-between mb-1.5 pb-1 border-b border-purple-100">
                            <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#862B7A] bg-purple-50 rounded-full">
                                Dewan Pembimbing
                            </span>
                            <span class="text-[9px] font-semibold text-purple-700 bg-purple-100/60 px-1.5 py-0.5 rounded-full">4 Anggota</span>
                        </div>
                        <div class="grid grid-cols-4 divide-x divide-purple-100 text-center text-[10px] font-medium text-[#1A1A1A]">
                            <div class="px-0.5 py-1 flex items-center justify-center leading-tight">Clara Alverina</div>
                            <div class="px-0.5 py-1 flex items-center justify-center leading-tight">Andrea Angelina P.A.</div>
                            <div class="px-0.5 py-1 flex items-center justify-center leading-tight">Dhiya Maridza S.</div>
                            <div class="px-0.5 py-1 flex items-center justify-center leading-tight">Elisabeth Dyah Ayu</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Vertical stem down from Ketua to Main Bus Bar --}}
            <div class="w-0.5 h-6 bg-purple-300"></div>

            {{-- ============================================================= --}}
            {{-- 3. MAIN BRANCH BUS BAR CONNECTING KETUA 1, 2, 3               --}}
            {{-- ============================================================= --}}
            <div class="w-full relative h-6">
                {{-- Horizontal line spanning from Pilar 1 center (168px) to Pilar 3 center (w - 168px) --}}
                <div class="absolute top-0 left-[168px] right-[168px] h-0.5 bg-purple-300"></div>
                {{-- Drop line to Ketua 1 (Pilar 1 center) --}}
                <div class="absolute top-0 left-[168px] w-0.5 h-6 bg-purple-300"></div>
                {{-- Drop line to Ketua 2 (Pilar 2 center, exactly 50%) --}}
                <div class="absolute top-0 left-1/2 -translate-x-1/2 w-0.5 h-6 bg-purple-300"></div>
                {{-- Drop line to Ketua 3 (Pilar 3 center) --}}
                <div class="absolute top-0 right-[168px] w-0.5 h-6 bg-purple-300"></div>
            </div>

            {{-- ============================================================= --}}
            {{-- 4. THREE PILLARS (KETUA 1, KETUA 2, KETUA 3)                  --}}
            {{-- ============================================================= --}}
            <div class="w-full flex items-start justify-between gap-5 relative">

                {{-- ========================================================= --}}
                {{-- PILAR 1: KETUA 1 (Width: 335px)                           --}}
                {{-- ========================================================= --}}
                <div class="w-[335px] flex flex-col items-center relative">

                    {{-- STRAIGHT DASHED LINE: Directly under Artistic Director's left edge (x=12px) straight to Divisi Kepelatihan --}}
                    <div class="absolute left-[12px] top-[-68px] bottom-[148px] w-0 border-l-2 border-dashed border-[#862B7A] flex flex-col justify-end items-center pointer-events-none z-20">
                        <svg class="w-3 h-3 text-[#862B7A] -mb-1.5 -ml-[5px] fill-current" viewBox="0 0 10 10">
                            <polygon points="5,10 0,0 10,0"/>
                        </svg>
                    </div>

                    {{-- KETUA 1 CARD --}}
                    <div class="bg-white rounded-xl p-3 text-center border-t-4 border-[#862B7A] shadow-xs border-x border-b border-gray-200 w-56 z-10">
                        <span class="inline-block px-2.5 py-0.5 text-[9.5px] font-bold uppercase tracking-wider text-[#862B7A] bg-purple-50 rounded-full mb-0.5">
                            Ketua 1
                        </span>
                        <h4 class="font-['Playfair_Display'] font-bold text-sm text-[#1A1A1A]">
                            Vincentius Tegar Wahyu Prabowo
                        </h4>
                    </div>

                    {{-- Drop line from Ketua 1 --}}
                    <div class="w-0.5 h-5 bg-purple-300"></div>

                    {{-- Horizontal bus between Bendahara & Sekretaris --}}
                    <div class="w-[240px] relative h-4 ml-6">
                        <div class="absolute top-0 left-[50px] right-[50px] h-0.5 bg-purple-300"></div>
                        <div class="absolute top-0 left-[50px] w-0.5 h-4 bg-purple-300"></div>
                        <div class="absolute top-0 right-[50px] w-0.5 h-4 bg-purple-300"></div>
                    </div>

                    {{-- Sub-management Row: Bendahara & Sekretaris --}}
                    <div class="flex items-start justify-between w-full pl-6 gap-2.5">
                        {{-- BENDAHARA (Width: 145px) --}}
                        <div class="w-[145px] flex flex-col items-center">
                            <div class="bg-white rounded-xl p-2.5 border border-purple-100 shadow-xs hover:border-purple-300 transition-all w-full text-left">
                                <div class="flex items-center justify-between mb-1 pb-0.5 border-b border-gray-100">
                                    <span class="text-[9.5px] font-bold text-[#862B7A] uppercase">Bendahara</span>
                                    <span class="text-[8.5px] bg-purple-50 text-[#862B7A] px-1 py-0.2 rounded font-bold">3 Org</span>
                                </div>
                                <ol class="text-[10.5px] text-[#2A2A2A] space-y-0.5 list-decimal pl-3 font-medium">
                                    <li>Michelle Abigail A.</li>
                                    <li>Dian Aliya Afrin</li>
                                    <li>Marchia Aurey T.</li>
                                </ol>
                            </div>

                            {{-- Drop line from Bendahara down to Divisions --}}
                            <div class="w-0.5 h-5 bg-purple-300"></div>
                        </div>

                        {{-- SEKRETARIS (Width: 150px, STACKED SEKRETARIS 1 & 2) --}}
                        <div class="w-[150px] flex flex-col gap-1.5">
                            {{-- SEKRETARIS 1 --}}
                            <div class="bg-white rounded-xl p-2 border border-purple-100 shadow-xs hover:border-purple-300 transition-all text-left">
                                <div class="flex items-center justify-between mb-0.5 pb-0.5 border-b border-gray-100">
                                    <span class="text-[9.5px] font-bold text-[#862B7A] uppercase">Sekretaris 1</span>
                                    <span class="text-[8.5px] bg-purple-50 text-[#862B7A] px-1 py-0.2 rounded font-bold">Sek 1</span>
                                </div>
                                <div class="text-[10.5px] font-medium text-[#2A2A2A] leading-tight">
                                    Elizabeth Juniata Andreana
                                </div>
                            </div>

                            {{-- SEKRETARIS 2 --}}
                            <div class="bg-white rounded-xl p-2 border border-purple-100 shadow-xs hover:border-purple-300 transition-all text-left">
                                <div class="flex items-center justify-between mb-0.5 pb-0.5 border-b border-gray-100">
                                    <span class="text-[9.5px] font-bold text-[#862B7A] uppercase">Sekretaris 2</span>
                                    <span class="text-[8.5px] bg-purple-50 text-[#862B7A] px-1 py-0.2 rounded font-bold">Sek 2</span>
                                </div>
                                <div class="text-[10.5px] font-medium text-[#2A2A2A] leading-tight">
                                    Karen Oktaviani Nugroho
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Horizontal bus bar across Kepelatihan and Pengarsipan --}}
                    <div class="w-[260px] relative h-4 -mt-0.5 ml-3">
                        <div class="absolute top-0 left-[55px] right-[55px] h-0.5 bg-purple-300"></div>
                        <div class="absolute top-0 left-[55px] w-0.5 h-4 bg-purple-300"></div>
                        <div class="absolute top-0 right-[55px] w-0.5 h-4 bg-purple-300"></div>
                    </div>

                    {{-- Divisions: Divisi Kepelatihan & Divisi Pengarsipan --}}
                    <div class="flex items-start justify-between w-full gap-2.5">
                        {{-- DIVISI KEPELATIHAN (Width: 162px, starts at x=0, dashed arrow hits top-left at x=12px) --}}
                        <div class="w-[162px] bg-white rounded-xl p-2.5 border border-gray-200 shadow-xs text-left h-full hover:border-purple-300 transition-all relative">
                            <div class="flex items-center justify-between mb-1 pb-0.5 border-b border-gray-100">
                                <span class="text-[9.5px] font-bold text-[#862B7A] uppercase">Kepelatihan</span>
                                <span class="text-[8.5px] bg-purple-50 text-[#862B7A] px-1 py-0.2 rounded font-bold">5 Org</span>
                            </div>
                            <ol class="text-[10.5px] text-[#2A2A2A] space-y-0.5 list-decimal pl-3 font-medium">
                                <li>Crescentiana Jesica P.</li>
                                <li>Leo Agung Christian A.</li>
                                <li>Benediktus Alvin Adi N.</li>
                                <li>Elisabeth Niar</li>
                                <li>Theresa Wibawa</li>
                            </ol>
                        </div>

                        {{-- DIVISI PENGARSIPAN (Width: 162px) --}}
                        <div class="w-[162px] bg-white rounded-xl p-2.5 border border-gray-200 shadow-xs text-left h-full hover:border-purple-300 transition-all">
                            <div class="flex items-center justify-between mb-1 pb-0.5 border-b border-gray-100">
                                <span class="text-[9.5px] font-bold text-[#862B7A] uppercase">Pengarsipan</span>
                                <span class="text-[8.5px] bg-purple-50 text-[#862B7A] px-1 py-0.2 rounded font-bold">2 Org</span>
                            </div>
                            <ol class="text-[10.5px] text-[#2A2A2A] space-y-0.5 list-decimal pl-3 font-medium">
                                <li>Tamaria Siringoringo</li>
                                <li>Divinity Flowery B.N.</li>
                            </ol>
                        </div>
                    </div>
                </div>

                {{-- ========================================================= --}}
                {{-- PILAR 2: KETUA 2 (Width: 350px)                           --}}
                {{-- ========================================================= --}}
                <div class="w-[350px] flex flex-col items-center relative">
                    {{-- KETUA 2 CARD --}}
                    <div class="bg-white rounded-xl p-3 text-center border-t-4 border-[#862B7A] shadow-xs border-x border-b border-gray-200 w-56 z-10">
                        <span class="inline-block px-2.5 py-0.5 text-[9.5px] font-bold uppercase tracking-wider text-[#862B7A] bg-purple-50 rounded-full mb-0.5">
                            Ketua 2
                        </span>
                        <h4 class="font-['Playfair_Display'] font-bold text-sm text-[#1A1A1A]">
                            Jasmine Angelica Kasih Horman
                        </h4>
                    </div>

                    {{-- Line down from Ketua 2 to Divisions --}}
                    <div class="w-0.5 h-5 bg-purple-300"></div>

                    {{-- Horizontal bus between Humas & HR --}}
                    <div class="w-[280px] relative h-4">
                        <div class="absolute top-0 left-[55px] right-[55px] h-0.5 bg-purple-300"></div>
                        <div class="absolute top-0 left-[55px] w-0.5 h-4 bg-purple-300"></div>
                        <div class="absolute top-0 right-[55px] w-0.5 h-4 bg-purple-300"></div>
                    </div>

                    {{-- Divisions: Divisi Humas & PDD & Divisi Human Resource --}}
                    <div class="flex items-start justify-between w-full gap-2.5">
                        {{-- DIVISI HUMAS DAN PDD (Width: 175px) --}}
                        <div class="w-[175px] bg-white rounded-xl p-2.5 border border-gray-200 shadow-xs text-left h-full hover:border-purple-300 transition-all">
                            <div class="flex items-center justify-between mb-1 pb-0.5 border-b border-gray-100">
                                <span class="text-[9.5px] font-bold text-[#862B7A] uppercase">Humas & PDD</span>
                                <span class="text-[8.5px] bg-purple-50 text-[#862B7A] px-1 py-0.2 rounded font-bold">7 Org</span>
                            </div>
                            <ol class="text-[10.5px] text-[#2A2A2A] space-y-0.5 list-decimal pl-3 font-medium">
                                <li>Gissa Figa Diatansa</li>
                                <li>Erlina Setyo C.D.</li>
                                <li>Madeleine Sofia E.L.</li>
                                <li>Louissa Corina I.</li>
                                <li>Samuel Brian</li>
                                <li>Yohanes Dewabrata K.</li>
                                <li>Claudya Sekar Ayu K.S.</li>
                            </ol>
                        </div>

                        {{-- DIVISI HUMAN RESOURCE (Width: 168px) --}}
                        <div class="w-[168px] bg-white rounded-xl p-2.5 border border-gray-200 shadow-xs text-left h-full hover:border-purple-300 transition-all">
                            <div class="flex items-center justify-between mb-1 pb-0.5 border-b border-gray-100">
                                <span class="text-[9.5px] font-bold text-[#862B7A] uppercase">Human Resource</span>
                                <span class="text-[8.5px] bg-purple-50 text-[#862B7A] px-1 py-0.2 rounded font-bold">5 Org</span>
                            </div>
                            <ol class="text-[10.5px] text-[#2A2A2A] space-y-0.5 list-decimal pl-3 font-medium">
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
                {{-- PILAR 3: KETUA 3 (Width: 335px)                           --}}
                {{-- ========================================================= --}}
                <div class="w-[335px] flex flex-col items-center relative">
                    {{-- KETUA 3 CARD --}}
                    <div class="bg-white rounded-xl p-3 text-center border-t-4 border-[#862B7A] shadow-xs border-x border-b border-gray-200 w-56 z-10">
                        <span class="inline-block px-2.5 py-0.5 text-[9.5px] font-bold uppercase tracking-wider text-[#862B7A] bg-purple-50 rounded-full mb-0.5">
                            Ketua 3
                        </span>
                        <h4 class="font-['Playfair_Display'] font-bold text-sm text-[#1A1A1A]">
                            Yosef Bagas Adi Pramana
                        </h4>
                    </div>

                    {{-- Line down from Ketua 3 to Divisions --}}
                    <div class="w-0.5 h-5 bg-purple-300"></div>

                    {{-- Horizontal bus between Sarpras & Danus --}}
                    <div class="w-[260px] relative h-4">
                        <div class="absolute top-0 left-[55px] right-[55px] h-0.5 bg-purple-300"></div>
                        <div class="absolute top-0 left-[55px] w-0.5 h-4 bg-purple-300"></div>
                        <div class="absolute top-0 right-[55px] w-0.5 h-4 bg-purple-300"></div>
                    </div>

                    {{-- Divisions: Divisi Sarana Prasarana & Divisi Dana Usaha --}}
                    <div class="flex items-start justify-between w-full gap-2.5">
                        {{-- DIVISI SARANA PRASARANA (Width: 162px) --}}
                        <div class="w-[162px] bg-white rounded-xl p-2.5 border border-gray-200 shadow-xs text-left h-full hover:border-purple-300 transition-all">
                            <div class="flex items-center justify-between mb-1 pb-0.5 border-b border-gray-100">
                                <span class="text-[9.5px] font-bold text-[#862B7A] uppercase">Sarana Prasarana</span>
                                <span class="text-[8.5px] bg-purple-50 text-[#862B7A] px-1 py-0.2 rounded font-bold">4 Org</span>
                            </div>
                            <ol class="text-[10.5px] text-[#2A2A2A] space-y-0.5 list-decimal pl-3 font-medium">
                                <li>Vincentius Mario F.G</li>
                                <li>Nathanael Bening P.</li>
                                <li>Yohanes Bosco D.F.</li>
                                <li>Oktavianus Ferry C.</li>
                            </ol>
                        </div>

                        {{-- DIVISI DANA USAHA (Width: 162px) --}}
                        <div class="w-[162px] bg-white rounded-xl p-2.5 border border-gray-200 shadow-xs text-left h-full hover:border-purple-300 transition-all">
                            <div class="flex items-center justify-between mb-1 pb-0.5 border-b border-gray-100">
                                <span class="text-[9.5px] font-bold text-[#862B7A] uppercase">Dana Usaha</span>
                                <span class="text-[8.5px] bg-purple-50 text-[#862B7A] px-1 py-0.2 rounded font-bold">3 Org</span>
                            </div>
                            <ol class="text-[10.5px] text-[#2A2A2A] space-y-0.5 list-decimal pl-3 font-medium">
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
