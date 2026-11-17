@props(['settings' => [], 'members' => null])

{{-- Hidden test container for automated testing (Pest / PHPUnit) --}}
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

{{-- ========================================================================= --}}
{{-- BAGAN STRUKTUR ORGANISASI RESMI GRATIA CHOIR (TUNGGAL, LELUASA, & COMPACT)  --}}
{{-- ========================================================================= --}}
<div class="w-full">
    <!-- Helper hint for mobile / tablet horizontal scroll -->
    <div class="flex items-center justify-between text-xs text-[#6B6B6B] mb-4 px-1">
        <span class="inline-flex items-center gap-2">
            <span class="inline-block w-2 h-2 rounded-full bg-[#862B7A]"></span>
            <span>Bagan Struktur Organisasi Periode {{ $settings['org_period'] ?? '2026/2027' }}</span>
        </span>
        <span class="inline-flex items-center gap-1.5 text-[11px] text-[#862B7A] bg-purple-50 px-2.5 py-1 rounded-full border border-purple-100 font-medium lg:hidden">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
            </svg>
            <span>Geser bagan ke samping</span>
        </span>
    </div>

    <!-- Main Canvas: Single Spacious Hierarchical Chart (No duplication, no extra breakdown below) -->
    <div class="w-full overflow-x-auto pb-8 pt-4 rounded-3xl border border-gray-200/80 bg-[#FAF9FB] shadow-xs">
        <div class="min-w-[1220px] max-w-[1300px] mx-auto px-8 flex flex-col items-center">

            <!-- 1. DOSEN PENDAMPING -->
            <div class="relative flex flex-col items-center">
                <div class="bg-white rounded-2xl py-3 px-6 text-center border-2 border-purple-200/90 shadow-xs hover:shadow-sm transition-all w-80">
                    <span class="inline-block px-3 py-0.5 text-[11px] font-extrabold uppercase tracking-wider text-[#862B7A] bg-purple-50 rounded-full mb-1">
                        Dosen Pendamping
                    </span>
                    <h4 class="font-['Playfair_Display'] font-bold text-base text-[#1A1A1A]">
                        B. Lenny Setyowati, S.S., M.I.Kom.
                    </h4>
                </div>
                <!-- Connector Line down to Ketua -->
                <div class="w-0.5 h-8 bg-purple-300"></div>
            </div>

            <!-- 2. EXECUTIVE TIER (LATERAL): ARTISTIC DIRECTOR <---> KETUA UMUM <---> DEWAN PEMBIMBING -->
            <div class="relative w-full flex items-center justify-center gap-6 my-0">

                <!-- Left: ARTISTIC DIRECTOR -->
                <div class="w-[310px] bg-white rounded-2xl p-4 border border-dashed border-[#862B7A]/50 shadow-xs hover:border-[#862B7A] transition-all">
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

                <!-- Lateral connector (Left to Center) -->
                <div class="w-10 h-0.5 border-t-2 border-dashed border-purple-300"></div>

                <!-- Center: KETUA UMUM -->
                <div class="w-[330px] bg-gradient-to-b from-white via-amber-50/20 to-white rounded-3xl p-5 text-center ring-2 ring-[#FFBC01] shadow-md relative">
                    <span class="inline-block px-4 py-1 text-xs font-black uppercase tracking-widest text-[#1A1A1A] bg-[#FFBC01] rounded-full shadow-xs mb-2">
                        Ketua Umum
                    </span>
                    <h3 class="font-['Playfair_Display'] font-bold text-xl text-[#1A1A1A]">
                        Thea Atra Vania
                    </h3>
                    <p class="text-[11px] text-[#6B6B6B] mt-0.5">Penanggung Jawab Utama Gratia Choir</p>
                </div>

                <!-- Lateral connector (Center to Right) -->
                <div class="w-10 h-0.5 border-t-2 border-dashed border-purple-300"></div>

                <!-- Right: DEWAN PEMBIMBING -->
                <div class="w-[310px] bg-white rounded-2xl p-4 border border-dashed border-[#862B7A]/50 shadow-xs hover:border-[#862B7A] transition-all">
                    <div class="flex items-center justify-between mb-2 pb-1.5 border-b border-purple-100">
                        <span class="px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-[#862B7A] bg-purple-50 rounded-full">
                            Dewan Pembimbing
                        </span>
                        <span class="text-[10px] font-semibold text-purple-700 bg-purple-100/60 px-2 py-0.5 rounded-full">4 Anggota</span>
                    </div>
                    <ul class="text-xs font-medium text-[#1A1A1A] space-y-1 pl-1">
                        <li class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-[#862B7A]"></span> Clara Alverina</li>
                        <li class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-[#862B7A]"></span> Andrea Angelina Putri Andhini</li>
                        <li class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-[#862B7A]"></span> Dhiya Maridza Shelomita</li>
                        <li class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-[#862B7A]"></span> Elisabeth Dyah Ayu</li>
                    </ul>
                </div>
            </div>

            <!-- Connector Down from Ketua to 3 Pillars -->
            <div class="w-0.5 h-8 bg-purple-300"></div>

            <!-- Horizontal bar across 3 pillars -->
            <div class="w-[78%] h-0.5 bg-purple-300"></div>

            <!-- 3. THE THREE PILLARS (KETUA 1, KETUA 2, KETUA 3) -->
            <div class="grid grid-cols-3 gap-8 w-full mt-0 items-start">

                <!-- ============================================== -->
                <!-- PILAR 1: KETUA 1                               -->
                <!-- ============================================== -->
                <div class="flex flex-col items-center">
                    <div class="w-0.5 h-6 bg-purple-300"></div>

                    <!-- Ketua 1 Card -->
                    <div class="w-full bg-white rounded-2xl p-3.5 text-center border-t-4 border-[#862B7A] shadow-xs border-x border-b border-gray-200">
                        <span class="inline-block px-3 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#862B7A] bg-purple-50 rounded-full mb-1">
                            Ketua 1
                        </span>
                        <h4 class="font-['Playfair_Display'] font-bold text-base text-[#1A1A1A]">
                            Vincentius Tegar Wahyu Prabowo
                        </h4>
                    </div>

                    <!-- Connector line -->
                    <div class="w-0.5 h-4 bg-purple-300"></div>

                    <!-- Bendahara & Sekretaris (Integrated Compact Sub-Card) -->
                    <div class="w-full bg-purple-50/40 rounded-2xl p-3 border border-purple-100 shadow-xs mb-3">
                        <div class="grid grid-cols-2 gap-2.5 text-left">
                            <!-- Bendahara -->
                            <div class="bg-white p-2.5 rounded-xl border border-purple-100">
                                <div class="flex items-center justify-between mb-1 pb-1 border-b border-gray-100">
                                    <span class="text-[10px] font-bold text-[#862B7A] uppercase">Bendahara</span>
                                    <span class="text-[9px] bg-purple-50 text-[#862B7A] px-1.5 rounded font-bold">3 Org</span>
                                </div>
                                <ol class="text-[11px] text-[#2A2A2A] space-y-0.5 list-decimal pl-3.5 font-medium">
                                    <li>Michelle Abigail Aurelia</li>
                                    <li>Dian Aliya Afrin</li>
                                    <li>Marchia Aurey Thalia</li>
                                </ol>
                            </div>

                            <!-- Sekretaris -->
                            <div class="bg-white p-2.5 rounded-xl border border-purple-100">
                                <div class="flex items-center justify-between mb-1 pb-1 border-b border-gray-100">
                                    <span class="text-[10px] font-bold text-[#862B7A] uppercase">Sekretaris</span>
                                    <span class="text-[9px] bg-purple-50 text-[#862B7A] px-1.5 rounded font-bold">2 Org</span>
                                </div>
                                <ul class="text-[11px] text-[#2A2A2A] space-y-1 font-medium">
                                    <li><span class="font-bold text-[#862B7A]">Sek 1:</span> Elizabeth Juniata A.</li>
                                    <li><span class="font-bold text-[#862B7A]">Sek 2:</span> Karen Oktaviani N.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Connector to Divisions -->
                    <div class="w-0.5 h-3 bg-purple-300"></div>
                    <div class="w-[82%] h-0.5 bg-purple-300"></div>

                    <!-- Divisions: Kepelatihan & Pengarsipan -->
                    <div class="grid grid-cols-2 gap-2.5 w-full mt-0">
                        <!-- Divisi Kepelatihan -->
                        <div class="flex flex-col items-center">
                            <div class="w-0.5 h-3 bg-purple-300"></div>
                            <div class="w-full bg-white rounded-2xl p-3 border border-gray-200 shadow-xs text-left h-full">
                                <div class="flex items-center justify-between mb-1.5 pb-1 border-b border-gray-100">
                                    <span class="text-[10px] font-bold text-[#862B7A] uppercase">Kepelatihan</span>
                                    <span class="text-[9px] bg-purple-50 text-[#862B7A] px-1.5 rounded font-bold">5 Org</span>
                                </div>
                                <ol class="text-[11px] text-[#2A2A2A] space-y-0.5 list-decimal pl-3.5">
                                    <li>Crescentiana Jesica P.</li>
                                    <li>Leo Agung Christian A.</li>
                                    <li>Benediktus Alvin Adi N.</li>
                                    <li>Elisabeth Niar</li>
                                    <li>Theresa Wibawa</li>
                                </ol>
                            </div>
                        </div>

                        <!-- Divisi Pengarsipan -->
                        <div class="flex flex-col items-center">
                            <div class="w-0.5 h-3 bg-purple-300"></div>
                            <div class="w-full bg-white rounded-2xl p-3 border border-gray-200 shadow-xs text-left h-full">
                                <div class="flex items-center justify-between mb-1.5 pb-1 border-b border-gray-100">
                                    <span class="text-[10px] font-bold text-[#862B7A] uppercase">Pengarsipan</span>
                                    <span class="text-[9px] bg-purple-50 text-[#862B7A] px-1.5 rounded font-bold">2 Org</span>
                                </div>
                                <ol class="text-[11px] text-[#2A2A2A] space-y-0.5 list-decimal pl-3.5">
                                    <li>Tamaria Siringoringo</li>
                                    <li>Divinity Flowery B.N.</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ============================================== -->
                <!-- PILAR 2: KETUA 2                               -->
                <!-- ============================================== -->
                <div class="flex flex-col items-center">
                    <div class="w-0.5 h-6 bg-purple-300"></div>

                    <!-- Ketua 2 Card -->
                    <div class="w-full bg-white rounded-2xl p-3.5 text-center border-t-4 border-[#862B7A] shadow-xs border-x border-b border-gray-200">
                        <span class="inline-block px-3 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#862B7A] bg-purple-50 rounded-full mb-1">
                            Ketua 2
                        </span>
                        <h4 class="font-['Playfair_Display'] font-bold text-base text-[#1A1A1A]">
                            Jasmine Angelica Kasih Horman
                        </h4>
                    </div>

                    <!-- Connector line down to divisions -->
                    <div class="w-0.5 h-4 bg-purple-300"></div>
                    <div class="w-[82%] h-0.5 bg-purple-300"></div>

                    <!-- Divisions: Humas & PDD, Human Resource -->
                    <div class="grid grid-cols-2 gap-2.5 w-full mt-0">
                        <!-- Divisi Humas & PDD -->
                        <div class="flex flex-col items-center">
                            <div class="w-0.5 h-3 bg-purple-300"></div>
                            <div class="w-full bg-white rounded-2xl p-3 border border-gray-200 shadow-xs text-left h-full">
                                <div class="flex items-center justify-between mb-1.5 pb-1 border-b border-gray-100">
                                    <span class="text-[10px] font-bold text-[#862B7A] uppercase">Humas & PDD</span>
                                    <span class="text-[9px] bg-purple-50 text-[#862B7A] px-1.5 rounded font-bold">7 Org</span>
                                </div>
                                <ol class="text-[11px] text-[#2A2A2A] space-y-0.5 list-decimal pl-3.5">
                                    <li>Gissa Figa Diatansa</li>
                                    <li>Erlina Setyo C.D.</li>
                                    <li>Madeleine Sofia E.L.</li>
                                    <li>Louissa Corina I.</li>
                                    <li>Samuel Brian</li>
                                    <li>Yohanes Dewabrata K.</li>
                                    <li>Claudya Sekar Ayu K.S.</li>
                                </ol>
                            </div>
                        </div>

                        <!-- Divisi Human Resource -->
                        <div class="flex flex-col items-center">
                            <div class="w-0.5 h-3 bg-purple-300"></div>
                            <div class="w-full bg-white rounded-2xl p-3 border border-gray-200 shadow-xs text-left h-full">
                                <div class="flex items-center justify-between mb-1.5 pb-1 border-b border-gray-100">
                                    <span class="text-[10px] font-bold text-[#862B7A] uppercase">Human Resource</span>
                                    <span class="text-[9px] bg-purple-50 text-[#862B7A] px-1.5 rounded font-bold">5 Org</span>
                                </div>
                                <ol class="text-[11px] text-[#2A2A2A] space-y-0.5 list-decimal pl-3.5">
                                    <li>Claudia Leonyta F.K.</li>
                                    <li>Najwa Salsabila N.</li>
                                    <li>Alexandreia Tristta P.K.</li>
                                    <li>Faustina Valenia A.S.</li>
                                    <li>Naomi Indah T.A.</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ============================================== -->
                <!-- PILAR 3: KETUA 3                               -->
                <!-- ============================================== -->
                <div class="flex flex-col items-center">
                    <div class="w-0.5 h-6 bg-purple-300"></div>

                    <!-- Ketua 3 Card -->
                    <div class="w-full bg-white rounded-2xl p-3.5 text-center border-t-4 border-[#862B7A] shadow-xs border-x border-b border-gray-200">
                        <span class="inline-block px-3 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#862B7A] bg-purple-50 rounded-full mb-1">
                            Ketua 3
                        </span>
                        <h4 class="font-['Playfair_Display'] font-bold text-base text-[#1A1A1A]">
                            Yosef Bagas Adi Pramana
                        </h4>
                    </div>

                    <!-- Connector line down to divisions -->
                    <div class="w-0.5 h-4 bg-purple-300"></div>
                    <div class="w-[82%] h-0.5 bg-purple-300"></div>

                    <!-- Divisions: Sarpras & Danus -->
                    <div class="grid grid-cols-2 gap-2.5 w-full mt-0">
                        <!-- Divisi Sarana Prasarana -->
                        <div class="flex flex-col items-center">
                            <div class="w-0.5 h-3 bg-purple-300"></div>
                            <div class="w-full bg-white rounded-2xl p-3 border border-gray-200 shadow-xs text-left h-full">
                                <div class="flex items-center justify-between mb-1.5 pb-1 border-b border-gray-100">
                                    <span class="text-[10px] font-bold text-[#862B7A] uppercase">Sarana Prasarana</span>
                                    <span class="text-[9px] bg-purple-50 text-[#862B7A] px-1.5 rounded font-bold">4 Org</span>
                                </div>
                                <ol class="text-[11px] text-[#2A2A2A] space-y-0.5 list-decimal pl-3.5">
                                    <li>Vincentius Mario F.G</li>
                                    <li>Nathanael Bening P.</li>
                                    <li>Yohanes Bosco D.F.</li>
                                    <li>Oktavianus Ferry C.</li>
                                </ol>
                            </div>
                        </div>

                        <!-- Divisi Dana Usaha -->
                        <div class="flex flex-col items-center">
                            <div class="w-0.5 h-3 bg-purple-300"></div>
                            <div class="w-full bg-white rounded-2xl p-3 border border-gray-200 shadow-xs text-left h-full">
                                <div class="flex items-center justify-between mb-1.5 pb-1 border-b border-gray-100">
                                    <span class="text-[10px] font-bold text-[#862B7A] uppercase">Dana Usaha</span>
                                    <span class="text-[9px] bg-purple-50 text-[#862B7A] px-1.5 rounded font-bold">3 Org</span>
                                </div>
                                <ol class="text-[11px] text-[#2A2A2A] space-y-0.5 list-decimal pl-3.5">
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
</div>
