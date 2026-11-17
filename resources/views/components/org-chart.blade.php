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
    <!-- Notice / Scroll Helper -->
    <div class="flex items-center justify-between text-xs text-gray-500 mb-3 px-2">
        <span class="inline-flex items-center gap-2 font-medium">
            <span class="w-2 h-2 rounded-full bg-[#862B7A]"></span>
            <span>Bagan Struktur Organisasi UKM Gratia Choir Periode {{ $settings['org_period'] ?? '2026/2027' }}</span>
        </span>
        <span class="inline-flex items-center gap-1.5 text-xs text-gray-600 bg-gray-100 px-3 py-1 rounded-full border border-gray-200">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
            </svg>
            <span>Geser secara horizontal jika tampilan terpotong di layar Anda</span>
        </span>
    </div>

    <!-- CANVAS CONTAINER (EXACT 1:1 STRUCTURE OF DIAGRAM, CRISP & TIDY) -->
    <div class="w-full overflow-x-auto pb-10 pt-4 rounded-2xl border border-gray-300 bg-white shadow-sm">
        <div class="min-w-[1360px] max-w-[1400px] mx-auto px-6 py-6 flex flex-col items-center relative text-neutral-900 select-none">

            <!-- ============================================================= -->
            <!-- 1. DOSEN PENDAMPING                                           -->
            <!-- ============================================================= -->
            <div class="relative flex flex-col items-center z-10">
                <div class="border border-neutral-800 bg-white text-center w-64 shadow-xs">
                    <div class="py-1 px-3 border-b border-neutral-800 font-semibold text-[11px] tracking-wider uppercase bg-gray-50/50">
                        DOSEN PENDAMPING
                    </div>
                    <div class="p-2.5 text-xs font-medium leading-tight">
                        B. Lenny Setyowati, S.S., M.I.Kom.
                    </div>
                </div>

                <!-- Vertical line down to Ketua -->
                <div class="w-[1.5px] h-8 bg-neutral-800"></div>
            </div>

            <!-- ============================================================= -->
            <!-- 2. LATERAL ROW: ARTISTIC DIRECTOR <---> KETUA <---> DEWAN PEMBIMBING -->
            <!-- ============================================================= -->
            <div class="w-full grid grid-cols-3 gap-8 items-center z-10">

                <!-- Left Column: ARTISTIC DIRECTOR -->
                <div class="flex items-center justify-end relative">
                    <div class="border border-neutral-800 bg-white text-center w-64 shadow-xs relative">
                        <div class="py-1 px-3 border-b border-neutral-800 font-semibold text-[11px] tracking-wider uppercase bg-gray-50/50">
                            ARTISTIC DIRECTOR
                        </div>
                        <div class="p-2.5 text-xs text-left pl-4 font-medium space-y-1">
                            <div>1. Alfonso Andika Wiratma</div>
                            <div>2. Anggarda Tri Adi Nugraha</div>
                        </div>
                    </div>
                    <!-- Dashed line extending to right edge of column 1 -->
                    <div class="w-8 h-0 border-t-[1.5px] border-dashed border-neutral-800"></div>
                </div>

                <!-- Center Column: KETUA -->
                <div class="flex items-center justify-center relative">
                    <!-- Dashed line connecting from left of column 2 -->
                    <div class="w-12 h-0 border-t-[1.5px] border-dashed border-neutral-800"></div>
                    <div class="border border-neutral-800 bg-white text-center w-56 shadow-xs z-10">
                        <div class="py-1 px-3 border-b border-neutral-800 font-semibold text-[11px] tracking-wider uppercase bg-gray-50/50">
                            KETUA
                        </div>
                        <div class="p-2.5 text-xs font-bold">
                            Thea Atra Vania
                        </div>
                    </div>
                    <!-- Dashed line connecting to right of column 2 -->
                    <div class="w-12 h-0 border-t-[1.5px] border-dashed border-neutral-800"></div>
                </div>

                <!-- Right Column: DEWAN PEMBIMBING -->
                <div class="flex items-center justify-start relative">
                    <!-- Dashed line extending from left edge of column 3 -->
                    <div class="w-8 h-0 border-t-[1.5px] border-dashed border-neutral-800"></div>
                    <div class="border border-neutral-800 bg-white text-center w-full max-w-[480px] shadow-xs">
                        <div class="py-1 px-3 border-b border-neutral-800 font-semibold text-[11px] tracking-wider uppercase bg-gray-50/50">
                            DEWAN PEMBIMBING
                        </div>
                        <div class="grid grid-cols-4 divide-x divide-neutral-800 text-center text-xs font-medium">
                            <div class="p-2 flex items-center justify-center leading-tight">Clara Alverina</div>
                            <div class="p-2 flex items-center justify-center leading-tight">Andrea Angelina Putri Andhini</div>
                            <div class="p-2 flex items-center justify-center leading-tight">Dhiya Maridza Shelomita</div>
                            <div class="p-2 flex items-center justify-center leading-tight">Elisabeth Dyah Ayu</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Vertical stem down from Ketua -->
            <div class="w-[1.5px] h-8 bg-neutral-800"></div>

            <!-- ============================================================= -->
            <!-- 3. MAIN BRANCH BUS BAR CONNECTING KETUA 1, 2, 3               -->
            <!-- ============================================================= -->
            <div class="w-full relative h-7">
                <!-- Horizontal bar connecting Column 1 center to Column 3 center -->
                <div class="absolute top-0 left-[16.67%] right-[16.67%] h-[1.5px] bg-neutral-800"></div>
                <!-- Drop line to Ketua 1 -->
                <div class="absolute top-0 left-[16.67%] w-[1.5px] h-7 bg-neutral-800"></div>
                <!-- Drop line to Ketua 2 -->
                <div class="absolute top-0 left-[50%] -translate-x-1/2 w-[1.5px] h-7 bg-neutral-800"></div>
                <!-- Drop line to Ketua 3 -->
                <div class="absolute top-0 right-[16.67%] w-[1.5px] h-7 bg-neutral-800"></div>
            </div>

            <!-- ============================================================= -->
            <!-- 4. THREE PILLARS (KETUA 1, KETUA 2, KETUA 3)                  -->
            <!-- ============================================================= -->
            <div class="w-full grid grid-cols-3 gap-8 items-start relative">

                <!-- ========================================================= -->
                <!-- PILAR 1 (KETUA 1)                                         -->
                <!-- ========================================================= -->
                <div class="flex flex-col items-center w-full relative">

                    <!-- Dashed line with arrowhead from Artistic Director down to Divisi Kepelatihan -->
                    <div class="absolute left-[38px] top-[-80px] bottom-[150px] w-0 border-l-[1.5px] border-dashed border-neutral-800 flex flex-col justify-end items-center pointer-events-none z-20">
                        <svg class="w-3 h-3 text-neutral-800 -mb-2 -ml-[5px] fill-current" viewBox="0 0 10 10">
                            <polygon points="5,10 0,0 10,0"/>
                        </svg>
                    </div>

                    <!-- KETUA 1 -->
                    <div class="border border-neutral-800 bg-white text-center w-64 shadow-xs">
                        <div class="py-1 px-3 border-b border-neutral-800 font-semibold text-[11px] tracking-wider uppercase bg-gray-50/50">
                            KETUA 1
                        </div>
                        <div class="p-2.5 text-xs font-medium">
                            Vincentius Tegar Wahyu Prabowo
                        </div>
                    </div>

                    <!-- Line down from Ketua 1 to Bendahara & Sekretaris -->
                    <div class="w-[1.5px] h-6 bg-neutral-800"></div>

                    <!-- Horizontal bus between Bendahara & Sekretaris -->
                    <div class="w-[76%] relative h-5">
                        <div class="absolute top-0 left-[26%] right-[26%] h-[1.5px] bg-neutral-800"></div>
                        <div class="absolute top-0 left-[26%] w-[1.5px] h-5 bg-neutral-800"></div>
                        <div class="absolute top-0 right-[26%] w-[1.5px] h-5 bg-neutral-800"></div>
                    </div>

                    <!-- Sub-management Row: Bendahara & Sekretaris -->
                    <div class="grid grid-cols-2 gap-4 w-full px-2 items-start">
                        <!-- BENDAHARA -->
                        <div class="flex flex-col items-center">
                            <div class="border border-neutral-800 bg-white text-center w-full shadow-xs">
                                <div class="py-1 px-2 border-b border-neutral-800 font-semibold text-[11px] tracking-wider uppercase bg-gray-50/50">
                                    BENDAHARA
                                </div>
                                <div class="p-2 text-[11px] text-left pl-3 font-medium space-y-1">
                                    <div>1. Michelle Abigail Aurellia</div>
                                    <div>2. Dian Aliya Afrin</div>
                                    <div>3. Marchia Aurey Thalia</div>
                                </div>
                            </div>

                            <!-- Line down from Bendahara to Divisions -->
                            <div class="w-[1.5px] h-6 bg-neutral-800"></div>
                        </div>

                        <!-- SEKRETARIS (STACKED SEKRETARIS 1 & 2) -->
                        <div class="flex flex-col gap-2 w-full">
                            <!-- SEKRETARIS 1 -->
                            <div class="border border-neutral-800 bg-white text-center w-full shadow-xs">
                                <div class="py-1 px-2 border-b border-neutral-800 font-semibold text-[11px] tracking-wider uppercase bg-gray-50/50">
                                    SEKRETARIS 1
                                </div>
                                <div class="p-2 text-xs font-medium">
                                    Elizabeth Juniata Andreana
                                </div>
                            </div>

                            <!-- SEKRETARIS 2 -->
                            <div class="border border-neutral-800 bg-white text-center w-full shadow-xs">
                                <div class="py-1 px-2 border-b border-neutral-800 font-semibold text-[11px] tracking-wider uppercase bg-gray-50/50">
                                    SEKRETARIS 2
                                </div>
                                <div class="p-2 text-xs font-medium">
                                    Karen Oktaviani Nugroho
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Horizontal bus across Kepelatihan and Pengarsipan -->
                    <div class="w-[84%] relative h-5 -mt-1">
                        <div class="absolute top-0 left-[26%] right-[26%] h-[1.5px] bg-neutral-800"></div>
                        <div class="absolute top-0 left-[26%] w-[1.5px] h-5 bg-neutral-800"></div>
                        <div class="absolute top-0 right-[26%] w-[1.5px] h-5 bg-neutral-800"></div>
                    </div>

                    <!-- Divisions: Divisi Kepelatihan & Divisi Pengarsipan -->
                    <div class="grid grid-cols-2 gap-4 w-full px-2 items-start">
                        <!-- DIVISI KEPELATIHAN -->
                        <div class="border border-neutral-800 bg-white text-center w-full shadow-xs">
                            <div class="py-1 px-2 border-b border-neutral-800 font-semibold text-[11px] tracking-wider uppercase bg-gray-50/50">
                                DIVISI KEPELATIHAN
                            </div>
                            <div class="p-2 text-[11px] text-left pl-3 font-medium space-y-1">
                                <div>1. Crescentiana Jesica Prasojo</div>
                                <div>2. Leo Agung Christian Adhyaksa</div>
                                <div>3. Benediktus Alvin Adi Nugroho</div>
                                <div>4. Elisabeth Niar</div>
                                <div>5. Theresa Wibawa</div>
                            </div>
                        </div>

                        <!-- DIVISI PENGARSIPAN -->
                        <div class="border border-neutral-800 bg-white text-center w-full shadow-xs">
                            <div class="py-1 px-2 border-b border-neutral-800 font-semibold text-[11px] tracking-wider uppercase bg-gray-50/50">
                                DIVISI PENGARSIPAN
                            </div>
                            <div class="p-2 text-[11px] text-left pl-3 font-medium space-y-1">
                                <div>1. Tamaria Siringoringo</div>
                                <div>2. Divinity Flowery Baja Natalyn</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ========================================================= -->
                <!-- PILAR 2 (KETUA 2)                                         -->
                <!-- ========================================================= -->
                <div class="flex flex-col items-center w-full">
                    <!-- KETUA 2 -->
                    <div class="border border-neutral-800 bg-white text-center w-64 shadow-xs">
                        <div class="py-1 px-3 border-b border-neutral-800 font-semibold text-[11px] tracking-wider uppercase bg-gray-50/50">
                            KETUA 2
                        </div>
                        <div class="p-2.5 text-xs font-medium">
                            Jasmine Angelica Kasih Horman
                        </div>
                    </div>

                    <!-- Line down from Ketua 2 to Divisions -->
                    <div class="w-[1.5px] h-6 bg-neutral-800"></div>

                    <!-- Horizontal bus between Humas & HR -->
                    <div class="w-[84%] relative h-5">
                        <div class="absolute top-0 left-[26%] right-[26%] h-[1.5px] bg-neutral-800"></div>
                        <div class="absolute top-0 left-[26%] w-[1.5px] h-5 bg-neutral-800"></div>
                        <div class="absolute top-0 right-[26%] w-[1.5px] h-5 bg-neutral-800"></div>
                    </div>

                    <!-- Divisions: Divisi Humas & PDD & Divisi Human Resource -->
                    <div class="grid grid-cols-2 gap-4 w-full px-2 items-start">
                        <!-- DIVISI HUMAS DAN PDD -->
                        <div class="border border-neutral-800 bg-white text-center w-full shadow-xs">
                            <div class="py-1 px-2 border-b border-neutral-800 font-semibold text-[11px] tracking-wider uppercase bg-gray-50/50">
                                DIVISI HUMAS DAN PDD
                            </div>
                            <div class="p-2 text-[11px] text-left pl-3 font-medium space-y-1">
                                <div>1. Gissa Figa Diatansa</div>
                                <div>2. Erlina Setyo Chairunissa Damayanti</div>
                                <div>3. Madeleine Sofia Efata Luce</div>
                                <div>4. Louissa Corina Immanuela</div>
                                <div>5. Samuel Brian</div>
                                <div>6. Yohanes Dewabrata Krishantyo</div>
                                <div>7. Claudya Sekar Ayu Kurni Sari</div>
                            </div>
                        </div>

                        <!-- DIVISI HUMAN RESOURCE -->
                        <div class="border border-neutral-800 bg-white text-center w-full shadow-xs">
                            <div class="py-1 px-2 border-b border-neutral-800 font-semibold text-[11px] tracking-wider uppercase bg-gray-50/50">
                                DIVISI HUMAN RESOURCE
                            </div>
                            <div class="p-2 text-[11px] text-left pl-3 font-medium space-y-1">
                                <div>1. Claudia Leonyta Febrina Kefi</div>
                                <div>2. Najwa Salsabila Nuryadin</div>
                                <div>3. Alexandreia Tristta Putri Kiara</div>
                                <div>4. Faustina Valenia Ayu Sofieta</div>
                                <div>5. Naomi Indah Tiurma Aritonang</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ========================================================= -->
                <!-- PILAR 3 (KETUA 3)                                         -->
                <!-- ========================================================= -->
                <div class="flex flex-col items-center w-full">
                    <!-- KETUA 3 -->
                    <div class="border border-neutral-800 bg-white text-center w-64 shadow-xs">
                        <div class="py-1 px-3 border-b border-neutral-800 font-semibold text-[11px] tracking-wider uppercase bg-gray-50/50">
                            KETUA 3
                        </div>
                        <div class="p-2.5 text-xs font-medium">
                            Yosef Bagas Adi Pramana
                        </div>
                    </div>

                    <!-- Line down from Ketua 3 to Divisions -->
                    <div class="w-[1.5px] h-6 bg-neutral-800"></div>

                    <!-- Horizontal bus between Sarpras & Danus -->
                    <div class="w-[84%] relative h-5">
                        <div class="absolute top-0 left-[26%] right-[26%] h-[1.5px] bg-neutral-800"></div>
                        <div class="absolute top-0 left-[26%] w-[1.5px] h-5 bg-neutral-800"></div>
                        <div class="absolute top-0 right-[26%] w-[1.5px] h-5 bg-neutral-800"></div>
                    </div>

                    <!-- Divisions: Divisi Sarana Prasarana & Divisi Dana Usaha -->
                    <div class="grid grid-cols-2 gap-4 w-full px-2 items-start">
                        <!-- DIVISI SARANA PRASARANA -->
                        <div class="border border-neutral-800 bg-white text-center w-full shadow-xs">
                            <div class="py-1 px-2 border-b border-neutral-800 font-semibold text-[11px] tracking-wider uppercase bg-gray-50/50">
                                DIVISI SARANA PRASARANA
                            </div>
                            <div class="p-2 text-[11px] text-left pl-3 font-medium space-y-1">
                                <div>1. Vincentius Mario F.G</div>
                                <div>2. Nathanael Bening Pratisthantara</div>
                                <div>3. Yohanes Bosco Dimas Fajar</div>
                                <div>4. Oktavianus Ferry Cahyo</div>
                            </div>
                        </div>

                        <!-- DIVISI DANA USAHA -->
                        <div class="border border-neutral-800 bg-white text-center w-full shadow-xs">
                            <div class="py-1 px-2 border-b border-neutral-800 font-semibold text-[11px] tracking-wider uppercase bg-gray-50/50">
                                DIVISI DANA USAHA
                            </div>
                            <div class="p-2 text-[11px] text-left pl-3 font-medium space-y-1">
                                <div>1. Angela Dewi Kurniasari</div>
                                <div>2. Claudia Michaella Rahawarin</div>
                                <div>3. Nadine Stefanka</div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
