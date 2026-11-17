@props(['settings' => [], 'members' => null])

@if($members && $members->isNotEmpty())
    <!-- ================================================================= -->
    <!-- DYNAMIC CMS / TEST ORG TREE                                       -->
    <!-- ================================================================= -->
    <div class="w-full overflow-x-auto pb-6 pt-2 rounded-3xl border border-gray-200/90 bg-gradient-to-b from-[#FAF8FA] to-white shadow-sm custom-scrollbar mb-8">
        <div class="min-w-[800px] mx-auto px-6 py-6 flex flex-col items-center">
            <ul class="flex justify-center gap-8 w-full">
                @foreach($members as $rootMember)
                    <x-org-node :member="$rootMember" :is-root="true" />
                @endforeach
            </ul>
        </div>
    </div>
@endif

<div x-data="{
    viewMode: 'tree', // 'tree' or 'cards'
    activePillar: 'semua'
}" class="w-full">

    <!-- View Mode & Filter Controls -->
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mb-8 bg-[#F7F5F8] p-3 sm:p-4 rounded-2xl border border-gray-200/80">
        <!-- View Toggle Buttons -->
        <div class="inline-flex p-1 bg-white rounded-xl shadow-sm border border-gray-200">
            <button
                @click="viewMode = 'tree'"
                type="button"
                :class="viewMode === 'tree' ? 'bg-[#862B7A] text-white shadow-sm' : 'text-[#6B6B6B] hover:text-[#862B7A]'"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11.5V14m0-2.5v-6a1.5 1.5 0 113 0m-3 6a1.5 1.5 0 00-3 0v2a7.5 7.5 0 0015 0v-5a1.5 1.5 0 00-3 0m-6-3V11m0-5.5v-1a1.5 1.5 0 013 0v1m0 0V11m0-5.5a1.5 1.5 0 013 0v3m0 0V11"/>
                </svg>
                <span>Bagan Pohon (Tree View)</span>
            </button>
            <button
                @click="viewMode = 'cards'"
                type="button"
                :class="viewMode === 'cards' ? 'bg-[#862B7A] text-white shadow-sm' : 'text-[#6B6B6B] hover:text-[#862B7A]'"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>
                <span>Daftar Bidang (Compact Cards)</span>
            </button>
        </div>

        <!-- Pillar Filter Pills (Visible when in cards mode or for quick jumps) -->
        <div class="flex items-center flex-wrap gap-1.5 justify-center">
            <button
                @click="activePillar = 'semua'"
                :class="activePillar === 'semua' ? 'bg-[#862B7A] text-white' : 'bg-white text-[#6B6B6B] hover:bg-purple-50 border border-gray-200'"
                class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all">
                Semua
            </button>
            <button
                @click="activePillar = 'pimpinan'"
                :class="activePillar === 'pimpinan' ? 'bg-[#862B7A] text-white' : 'bg-white text-[#6B6B6B] hover:bg-purple-50 border border-gray-200'"
                class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all">
                Pimpinan
            </button>
            <button
                @click="activePillar = 'ketua1'"
                :class="activePillar === 'ketua1' ? 'bg-[#862B7A] text-white' : 'bg-white text-[#6B6B6B] hover:bg-purple-50 border border-gray-200'"
                class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all">
                Bidang 1
            </button>
            <button
                @click="activePillar = 'ketua2'"
                :class="activePillar === 'ketua2' ? 'bg-[#862B7A] text-white' : 'bg-white text-[#6B6B6B] hover:bg-purple-50 border border-gray-200'"
                class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all">
                Bidang 2
            </button>
            <button
                @click="activePillar = 'ketua3'"
                :class="activePillar === 'ketua3' ? 'bg-[#862B7A] text-white' : 'bg-white text-[#6B6B6B] hover:bg-purple-50 border border-gray-200'"
                class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all">
                Bidang 3
            </button>
        </div>
    </div>

    <!-- ================================================================= -->
    <!-- VIEW 1: FULL EXPANSIVE TREE CANVAS (LELUASA & TIDAK BERTUMPUK)     -->
    <!-- ================================================================= -->
    <div x-show="viewMode === 'tree'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="w-full">
        <!-- Interactive Scroll Hint for Touch / Narrower screens -->
        <div class="flex items-center justify-between text-xs text-[#6B6B6B] mb-3 px-2">
            <span class="inline-flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                <span>💡 <strong>Tip:</strong> Bagan dirancang leluasa. Geser ke kanan/kiri jika menggunakan layar kecil.</span>
            </span>
            <span class="hidden md:inline-block text-[11px] bg-purple-50 text-[#862B7A] px-2.5 py-1 rounded-md font-medium">
                Periode {{ $settings['org_period'] ?? '2026/2027' }}
            </span>
        </div>

        <!-- Canvas Container with Horizontal Scroll -->
        <div class="w-full overflow-x-auto pb-6 pt-2 rounded-3xl border border-gray-200/90 bg-gradient-to-b from-[#FAF8FA] to-white shadow-sm custom-scrollbar">
            <div class="min-w-[1200px] max-w-[1360px] mx-auto px-6 py-6 flex flex-col items-center">

                <!-- 1. DOSEN PENDAMPING -->
                <div class="relative flex flex-col items-center">
                    <div class="bg-white rounded-2xl p-4 px-6 text-center border-2 border-purple-200 shadow-sm hover:shadow-md transition-all w-80">
                        <span class="inline-block px-3 py-0.5 text-[11px] font-extrabold uppercase tracking-wider text-[#862B7A] bg-purple-50 border border-purple-100 rounded-full mb-1">
                            Dosen Pendamping
                        </span>
                        <h4 class="font-['Playfair_Display'] font-bold text-base text-[#1A1A1A]">B. Lenny Setyowati, S.S., M.I.Kom.</h4>
                    </div>
                    <!-- Connector line down to Ketua -->
                    <div class="w-0.5 h-8 bg-purple-300"></div>
                </div>

                <!-- 2. EXECUTIVE TIER: ARTISTIC DIRECTOR <---> KETUA UMUM <---> DEWAN PEMBIMBING -->
                <div class="relative w-full flex items-center justify-center gap-8 my-1">

                    <!-- Left: Artistic Director -->
                    <div class="w-80 bg-white/95 rounded-2xl p-4 border border-dashed border-[#862B7A]/50 shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-2 pb-1.5 border-b border-purple-100">
                                <span class="px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-[#862B7A] bg-purple-50 rounded-full">
                                    Artistic Director
                                </span>
                                <span class="text-[10px] font-semibold text-purple-700 bg-purple-100/60 px-2 py-0.5 rounded-full">2 Konduktor</span>
                            </div>
                            <ol class="text-xs font-medium text-[#1A1A1A] space-y-1.5 pl-3 list-decimal">
                                <li class="font-semibold text-purple-900">Alfonso Andika Wiratma</li>
                                <li>Anggarda Tri Adi Nugraha</li>
                            </ol>
                        </div>
                    </div>

                    <!-- Lateral Connector Left -->
                    <div class="w-10 h-0.5 border-t-2 border-dashed border-purple-300"></div>

                    <!-- Center: KETUA UMUM (Highlight Card) -->
                    <div class="w-96 bg-gradient-to-b from-white via-amber-50/20 to-white rounded-3xl p-6 text-center ring-2 ring-[#FFBC01] shadow-xl transform hover:-translate-y-1 transition-all z-10 relative">
                        <div class="absolute -top-3.5 left-1/2 -translate-x-1/2">
                            <span class="inline-flex items-center gap-1.5 px-4 py-1 text-xs font-black uppercase tracking-widest text-[#1A1A1A] bg-[#FFBC01] rounded-full shadow-md">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                Ketua Umum
                            </span>
                        </div>
                        <div class="w-14 h-14 rounded-full mx-auto mt-2 mb-2 bg-[#FFBC01]/20 text-[#1A1A1A] flex items-center justify-center ring-4 ring-[#FFBC01]/40 font-bold text-xl font-['Playfair_Display']">
                            TA
                        </div>
                        <h3 class="font-['Playfair_Display'] font-bold text-xl text-[#1A1A1A]">Thea Atra Vania</h3>
                        <p class="text-xs text-[#6B6B6B] mt-0.5">Pemimpin Utama UKM Gratia Choir</p>
                    </div>

                    <!-- Lateral Connector Right -->
                    <div class="w-10 h-0.5 border-t-2 border-dashed border-purple-300"></div>

                    <!-- Right: Dewan Pembimbing -->
                    <div class="w-80 bg-white/95 rounded-2xl p-4 border border-dashed border-[#862B7A]/50 shadow-sm hover:shadow-md transition-all">
                        <div class="flex items-center justify-between mb-2 pb-1.5 border-b border-purple-100">
                            <span class="px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-[#862B7A] bg-purple-50 rounded-full">
                                Dewan Pembimbing
                            </span>
                            <span class="text-[10px] font-semibold text-purple-700 bg-purple-100/60 px-2 py-0.5 rounded-full">4 Anggota</span>
                        </div>
                        <ul class="text-xs font-medium text-[#1A1A1A] space-y-1 pl-2">
                            <li class="flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#862B7A]"></span>
                                <span>Clara Alverina</span>
                            </li>
                            <li class="flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#862B7A]"></span>
                                <span>Andrea Angelina Putri Andhini</span>
                            </li>
                            <li class="flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#862B7A]"></span>
                                <span>Dhiya Maridza Shelomita</span>
                            </li>
                            <li class="flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#862B7A]"></span>
                                <span>Elisabeth Dyah Ayu</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Connector Line Down from Ketua Umum to 3 Pillars -->
                <div class="w-0.5 h-8 bg-purple-300"></div>

                <!-- Horizontal Connector Bar Spanning the 3 Pillars -->
                <div class="w-[78%] h-0.5 bg-purple-300"></div>

                <!-- 3. THE THREE PILLARS (LELUASA & COMPACT) -->
                <div class="grid grid-cols-3 gap-8 w-full mt-0 items-start">

                    <!-- ============================================== -->
                    <!-- PILAR 1: KETUA 1 (Kepelatihan, Arsip, Adm)    -->
                    <!-- ============================================== -->
                    <div class="flex flex-col items-center">
                        <div class="w-0.5 h-6 bg-purple-300"></div>

                        <!-- Ketua 1 Card -->
                        <div class="w-full bg-white rounded-2xl p-4 text-center border-t-4 border-[#862B7A] shadow-md border-x border-b border-gray-200">
                            <span class="inline-block px-3 py-0.5 text-[11px] font-bold uppercase tracking-wider text-[#862B7A] bg-purple-50 rounded-full mb-1">
                                Ketua 1
                            </span>
                            <h4 class="font-['Playfair_Display'] font-bold text-base text-[#1A1A1A]">Vincentius Tegar Wahyu Prabowo</h4>
                        </div>

                        <!-- Connector down -->
                        <div class="w-0.5 h-4 bg-purple-300"></div>

                        <!-- Bendahara & Sekretaris (Compact Integrated Card) -->
                        <div class="w-full bg-purple-50/50 rounded-2xl p-3.5 border border-purple-100/80 shadow-xs mb-3">
                            <div class="grid grid-cols-2 gap-3 text-left">
                                <!-- Bendahara -->
                                <div class="bg-white p-2.5 rounded-xl border border-purple-100">
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="text-[10px] font-bold text-[#862B7A] uppercase tracking-wide">Bendahara</span>
                                        <span class="text-[9px] bg-purple-100 text-[#862B7A] px-1.5 rounded font-semibold">3 Orang</span>
                                    </div>
                                    <ol class="text-[11px] text-[#1A1A1A] space-y-0.5 list-decimal pl-3 font-medium">
                                        <li>Michelle Abigail Aurelia</li>
                                        <li>Dian Aliya Afrin</li>
                                        <li>Marchia Aurey Thalia</li>
                                    </ol>
                                </div>

                                <!-- Sekretaris -->
                                <div class="bg-white p-2.5 rounded-xl border border-purple-100">
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="text-[10px] font-bold text-[#862B7A] uppercase tracking-wide">Sekretaris</span>
                                        <span class="text-[9px] bg-purple-100 text-[#862B7A] px-1.5 rounded font-semibold">2 Orang</span>
                                    </div>
                                    <ul class="text-[11px] text-[#1A1A1A] space-y-1 font-medium">
                                        <li><span class="font-bold text-[#862B7A]">Sek 1:</span> Elizabeth Juniata A.</li>
                                        <li><span class="font-bold text-[#862B7A]">Sek 2:</span> Karen Oktaviani N.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Connector to Divisions -->
                        <div class="w-0.5 h-3 bg-purple-300"></div>
                        <div class="w-[80%] h-0.5 bg-purple-300"></div>

                        <!-- Two Divisions under Ketua 1 -->
                        <div class="grid grid-cols-2 gap-3 w-full mt-0">
                            <!-- Divisi Kepelatihan -->
                            <div class="flex flex-col items-center">
                                <div class="w-0.5 h-3 bg-purple-300"></div>
                                <div class="w-full bg-white rounded-2xl p-3 border border-gray-200 shadow-sm text-left hover:border-purple-300 transition-all">
                                    <div class="flex items-center justify-between mb-1.5 pb-1 border-b border-gray-100">
                                        <span class="text-[11px] font-bold text-[#862B7A] uppercase">Kepelatihan</span>
                                        <span class="text-[9px] bg-purple-50 text-[#862B7A] px-1.5 py-0.5 rounded font-bold">5 Orang</span>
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
                                <div class="w-full bg-white rounded-2xl p-3 border border-gray-200 shadow-sm text-left hover:border-purple-300 transition-all">
                                    <div class="flex items-center justify-between mb-1.5 pb-1 border-b border-gray-100">
                                        <span class="text-[11px] font-bold text-[#862B7A] uppercase">Pengarsipan</span>
                                        <span class="text-[9px] bg-purple-50 text-[#862B7A] px-1.5 py-0.5 rounded font-bold">2 Orang</span>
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
                    <!-- PILAR 2: KETUA 2 (Humas & HR)                 -->
                    <!-- ============================================== -->
                    <div class="flex flex-col items-center">
                        <div class="w-0.5 h-6 bg-purple-300"></div>

                        <!-- Ketua 2 Card -->
                        <div class="w-full bg-white rounded-2xl p-4 text-center border-t-4 border-[#862B7A] shadow-md border-x border-b border-gray-200">
                            <span class="inline-block px-3 py-0.5 text-[11px] font-bold uppercase tracking-wider text-[#862B7A] bg-purple-50 rounded-full mb-1">
                                Ketua 2
                            </span>
                            <h4 class="font-['Playfair_Display'] font-bold text-base text-[#1A1A1A]">Jasmine Angelica Kasih Horman</h4>
                        </div>

                        <!-- Connector down to divisions -->
                        <div class="w-0.5 h-4 bg-purple-300"></div>
                        <div class="w-[80%] h-0.5 bg-purple-300"></div>

                        <!-- Two Divisions under Ketua 2 -->
                        <div class="grid grid-cols-2 gap-3 w-full mt-0">
                            <!-- Divisi Humas & PDD (Compact 2-col member layout) -->
                            <div class="flex flex-col items-center">
                                <div class="w-0.5 h-3 bg-purple-300"></div>
                                <div class="w-full bg-white rounded-2xl p-3 border border-gray-200 shadow-sm text-left hover:border-purple-300 transition-all">
                                    <div class="flex items-center justify-between mb-1.5 pb-1 border-b border-gray-100">
                                        <span class="text-[11px] font-bold text-[#862B7A] uppercase">Humas & PDD</span>
                                        <span class="text-[9px] bg-purple-50 text-[#862B7A] px-1.5 py-0.5 rounded font-bold">7 Orang</span>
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
                                <div class="w-full bg-white rounded-2xl p-3 border border-gray-200 shadow-sm text-left hover:border-purple-300 transition-all">
                                    <div class="flex items-center justify-between mb-1.5 pb-1 border-b border-gray-100">
                                        <span class="text-[11px] font-bold text-[#862B7A] uppercase">Human Resource</span>
                                        <span class="text-[9px] bg-purple-50 text-[#862B7A] px-1.5 py-0.5 rounded font-bold">5 Orang</span>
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
                    <!-- PILAR 3: KETUA 3 (Sarpras & Danus)            -->
                    <!-- ============================================== -->
                    <div class="flex flex-col items-center">
                        <div class="w-0.5 h-6 bg-purple-300"></div>

                        <!-- Ketua 3 Card -->
                        <div class="w-full bg-white rounded-2xl p-4 text-center border-t-4 border-[#862B7A] shadow-md border-x border-b border-gray-200">
                            <span class="inline-block px-3 py-0.5 text-[11px] font-bold uppercase tracking-wider text-[#862B7A] bg-purple-50 rounded-full mb-1">
                                Ketua 3
                            </span>
                            <h4 class="font-['Playfair_Display'] font-bold text-base text-[#1A1A1A]">Yosef Bagas Adi Pramana</h4>
                        </div>

                        <!-- Connector down to divisions -->
                        <div class="w-0.5 h-4 bg-purple-300"></div>
                        <div class="w-[80%] h-0.5 bg-purple-300"></div>

                        <!-- Two Divisions under Ketua 3 -->
                        <div class="grid grid-cols-2 gap-3 w-full mt-0">
                            <!-- Divisi Sarana Prasarana -->
                            <div class="flex flex-col items-center">
                                <div class="w-0.5 h-3 bg-purple-300"></div>
                                <div class="w-full bg-white rounded-2xl p-3 border border-gray-200 shadow-sm text-left hover:border-purple-300 transition-all">
                                    <div class="flex items-center justify-between mb-1.5 pb-1 border-b border-gray-100">
                                        <span class="text-[11px] font-bold text-[#862B7A] uppercase">Sarana Prasarana</span>
                                        <span class="text-[9px] bg-purple-50 text-[#862B7A] px-1.5 py-0.5 rounded font-bold">4 Orang</span>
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
                                <div class="w-full bg-white rounded-2xl p-3 border border-gray-200 shadow-sm text-left hover:border-purple-300 transition-all">
                                    <div class="flex items-center justify-between mb-1.5 pb-1 border-b border-gray-100">
                                        <span class="text-[11px] font-bold text-[#862B7A] uppercase">Dana Usaha</span>
                                        <span class="text-[9px] bg-purple-50 text-[#862B7A] px-1.5 py-0.5 rounded font-bold">3 Orang</span>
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

    <!-- ================================================================= -->
    <!-- VIEW 2: COMPACT CARD DIRECTORY (LELUASA, MODERN, TERORGANISIR)    -->
    <!-- ================================================================= -->
    <div x-show="viewMode === 'cards'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="w-full max-w-6xl mx-auto space-y-6">

        <!-- 1. Pimpinan & Pembimbing Group -->
        <div x-show="activePillar === 'semua' || activePillar === 'pimpinan'" x-transition class="space-y-4">
            <div class="flex items-center gap-3 border-b border-purple-100 pb-2">
                <span class="w-2.5 h-2.5 rounded-full bg-[#862B7A]"></span>
                <h3 class="font-['Playfair_Display'] font-bold text-lg text-[#1A1A1A]">Pimpinan & Dewan Penasihat</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Dosen Pendamping -->
                <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-xs flex flex-col justify-between">
                    <div>
                        <span class="inline-block px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-[#862B7A] bg-purple-50 rounded-full mb-2">
                            Dosen Pendamping
                        </span>
                        <h4 class="font-['Playfair_Display'] font-bold text-lg text-[#1A1A1A]">B. Lenny Setyowati, S.S., M.I.Kom.</h4>
                    </div>
                    <p class="text-xs text-[#6B6B6B] mt-3 pt-3 border-t border-gray-100">Pembimbing Universitas</p>
                </div>

                <!-- Ketua Umum -->
                <div class="bg-gradient-to-b from-white to-amber-50/30 p-6 rounded-2xl border-2 border-[#FFBC01] shadow-md flex flex-col justify-between relative">
                    <span class="absolute top-3 right-3 px-2.5 py-0.5 bg-[#FFBC01] text-[#1A1A1A] text-[10px] font-extrabold uppercase rounded-full">
                        Ketua Umum
                    </span>
                    <div>
                        <div class="w-10 h-10 rounded-full bg-[#FFBC01]/30 flex items-center justify-center font-bold text-sm text-[#1A1A1A] mb-2">
                            TA
                        </div>
                        <h4 class="font-['Playfair_Display'] font-bold text-xl text-[#1A1A1A]">Thea Atra Vania</h4>
                        <p class="text-xs text-[#6B6B6B] mt-1">Koordinator & Penanggung Jawab Umum</p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-amber-100 flex items-center justify-between text-xs font-semibold text-[#862B7A]">
                        <span>Gratia Choir SCU</span>
                        <span>Periode 2026/2027</span>
                    </div>
                </div>

                <!-- Artistic Director & Dewan Pembimbing -->
                <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-xs space-y-4">
                    <div>
                        <span class="inline-block px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#862B7A] bg-purple-50 rounded-full mb-1.5">
                            Artistic Director
                        </span>
                        <ol class="text-xs font-semibold text-[#1A1A1A] space-y-0.5 list-decimal pl-4">
                            <li>Alfonso Andika Wiratma</li>
                            <li>Anggarda Tri Adi Nugraha</li>
                        </ol>
                    </div>
                    <div class="pt-3 border-t border-gray-100">
                        <span class="inline-block px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#862B7A] bg-purple-50 rounded-full mb-1.5">
                            Dewan Pembimbing
                        </span>
                        <ul class="text-xs text-[#1A1A1A] space-y-0.5 pl-1">
                            <li>&bull; Clara Alverina</li>
                            <li>&bull; Andrea Angelina Putri Andhini</li>
                            <li>&bull; Dhiya Maridza Shelomita</li>
                            <li>&bull; Elisabeth Dyah Ayu</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Pilar Bidang 1 -->
        <div x-show="activePillar === 'semua' || activePillar === 'ketua1'" x-transition class="bg-white rounded-3xl p-6 border border-gray-200 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-gray-100 gap-2">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-[#862B7A]">Pilar Kepengurusan 1</span>
                    <h3 class="font-['Playfair_Display'] font-bold text-xl text-[#1A1A1A]">Vincentius Tegar Wahyu Prabowo <span class="text-sm font-normal text-gray-500">(Ketua 1)</span></h3>
                </div>
                <span class="text-xs bg-purple-50 text-[#862B7A] px-3 py-1 rounded-full font-semibold self-start sm:self-auto">Bidang Teknis & Administrasi</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Bendahara & Sekretaris -->
                <div class="bg-purple-50/40 p-4 rounded-2xl border border-purple-100">
                    <span class="text-xs font-bold text-[#862B7A] uppercase tracking-wide block mb-1">Administrasi & Keuangan</span>
                    <div class="space-y-3 mt-2">
                        <div>
                            <p class="text-[11px] font-bold text-gray-500">BENDAHARA (3 Orang):</p>
                            <ol class="text-xs text-[#1A1A1A] space-y-0.5 list-decimal pl-4 font-medium">
                                <li>Michelle Abigail Aurellia</li>
                                <li>Dian Aliya Afrin</li>
                                <li>Marchia Aurey Thalia</li>
                            </ol>
                        </div>
                        <div class="pt-2 border-t border-purple-100">
                            <p class="text-[11px] font-bold text-gray-500">SEKRETARIS (2 Orang):</p>
                            <ul class="text-xs text-[#1A1A1A] space-y-0.5 font-medium">
                                <li><strong>Sekretaris 1:</strong> Elizabeth Juniata Andreana</li>
                                <li><strong>Sekretaris 2:</strong> Karen Oktaviani Nugroho</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Divisi Kepelatihan -->
                <div class="bg-white p-4 rounded-2xl border border-gray-200">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold text-[#862B7A] uppercase tracking-wide">Divisi Kepelatihan</span>
                        <span class="text-[10px] bg-purple-50 text-[#862B7A] px-2 py-0.5 rounded font-bold">5 Anggota</span>
                    </div>
                    <ol class="text-xs text-[#1A1A1A] space-y-1 list-decimal pl-4 font-medium">
                        <li>Crescentiana Jesica Prasojo</li>
                        <li>Leo Agung Christian Adhyaksa</li>
                        <li>Benediktus Alvin Adi Nugroho</li>
                        <li>Elisabeth Niar</li>
                        <li>Theresa Wibawa</li>
                    </ol>
                </div>

                <!-- Divisi Pengarsipan -->
                <div class="bg-white p-4 rounded-2xl border border-gray-200">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold text-[#862B7A] uppercase tracking-wide">Divisi Pengarsipan</span>
                        <span class="text-[10px] bg-purple-50 text-[#862B7A] px-2 py-0.5 rounded font-bold">2 Anggota</span>
                    </div>
                    <ol class="text-xs text-[#1A1A1A] space-y-1 list-decimal pl-4 font-medium">
                        <li>Tamaria Siringoringo</li>
                        <li>Divinity Flowery Baja Natalyn</li>
                    </ol>
                </div>
            </div>
        </div>

        <!-- 3. Pilar Bidang 2 -->
        <div x-show="activePillar === 'semua' || activePillar === 'ketua2'" x-transition class="bg-white rounded-3xl p-6 border border-gray-200 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-gray-100 gap-2">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-[#862B7A]">Pilar Kepengurusan 2</span>
                    <h3 class="font-['Playfair_Display'] font-bold text-xl text-[#1A1A1A]">Jasmine Angelica Kasih Horman <span class="text-sm font-normal text-gray-500">(Ketua 2)</span></h3>
                </div>
                <span class="text-xs bg-purple-50 text-[#862B7A] px-3 py-1 rounded-full font-semibold self-start sm:self-auto">Bidang Relasi & Pengembangan SDM</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Divisi Humas & PDD -->
                <div class="bg-white p-5 rounded-2xl border border-gray-200">
                    <div class="flex items-center justify-between mb-3 pb-2 border-b border-gray-100">
                        <span class="text-xs font-bold text-[#862B7A] uppercase tracking-wide">Divisi Humas & PDD</span>
                        <span class="text-[10px] bg-purple-50 text-[#862B7A] px-2 py-0.5 rounded font-bold">7 Anggota</span>
                    </div>
                    <ol class="text-xs text-[#1A1A1A] space-y-1.5 list-decimal pl-4 font-medium">
                        <li>Gissa Figa Diatansa</li>
                        <li>Erlina Setyo Chairunissa Damayanti</li>
                        <li>Madeleine Sofia Efata Luce</li>
                        <li>Louissa Corina Immanuela</li>
                        <li>Samuel Brian</li>
                        <li>Yohanes Dewabrata Krishantyo</li>
                        <li>Claudya Sekar Ayu Kurni Sari</li>
                    </ol>
                </div>

                <!-- Divisi Human Resource -->
                <div class="bg-white p-5 rounded-2xl border border-gray-200">
                    <div class="flex items-center justify-between mb-3 pb-2 border-b border-gray-100">
                        <span class="text-xs font-bold text-[#862B7A] uppercase tracking-wide">Divisi Human Resource</span>
                        <span class="text-[10px] bg-purple-50 text-[#862B7A] px-2 py-0.5 rounded font-bold">5 Anggota</span>
                    </div>
                    <ol class="text-xs text-[#1A1A1A] space-y-1.5 list-decimal pl-4 font-medium">
                        <li>Claudia Leonyta Febrina Kefi</li>
                        <li>Najwa Salsabila Nuryadin</li>
                        <li>Alexandreia Tristta Putri Kiara</li>
                        <li>Faustina Valenia Ayu Sofieta</li>
                        <li>Naomi Indah Tiurma Aritonang</li>
                    </ol>
                </div>
            </div>
        </div>

        <!-- 4. Pilar Bidang 3 -->
        <div x-show="activePillar === 'semua' || activePillar === 'ketua3'" x-transition class="bg-white rounded-3xl p-6 border border-gray-200 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-gray-100 gap-2">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-[#862B7A]">Pilar Kepengurusan 3</span>
                    <h3 class="font-['Playfair_Display'] font-bold text-xl text-[#1A1A1A]">Yosef Bagas Adi Pramana <span class="text-sm font-normal text-gray-500">(Ketua 3)</span></h3>
                </div>
                <span class="text-xs bg-purple-50 text-[#862B7A] px-3 py-1 rounded-full font-semibold self-start sm:self-auto">Bidang Fasilitas & Pendanaan</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Divisi Sarana Prasarana -->
                <div class="bg-white p-5 rounded-2xl border border-gray-200">
                    <div class="flex items-center justify-between mb-3 pb-2 border-b border-gray-100">
                        <span class="text-xs font-bold text-[#862B7A] uppercase tracking-wide">Divisi Sarana Prasarana</span>
                        <span class="text-[10px] bg-purple-50 text-[#862B7A] px-2 py-0.5 rounded font-bold">4 Anggota</span>
                    </div>
                    <ol class="text-xs text-[#1A1A1A] space-y-1.5 list-decimal pl-4 font-medium">
                        <li>Vincentius Mario F.G</li>
                        <li>Nathanael Bening Pratisthantara</li>
                        <li>Yohanes Bosco Dimas Fajar</li>
                        <li>Oktavianus Ferry Cahyo</li>
                    </ol>
                </div>

                <!-- Divisi Dana Usaha -->
                <div class="bg-white p-5 rounded-2xl border border-gray-200">
                    <div class="flex items-center justify-between mb-3 pb-2 border-b border-gray-100">
                        <span class="text-xs font-bold text-[#862B7A] uppercase tracking-wide">Divisi Dana Usaha</span>
                        <span class="text-[10px] bg-purple-50 text-[#862B7A] px-2 py-0.5 rounded font-bold">3 Anggota</span>
                    </div>
                    <ol class="text-xs text-[#1A1A1A] space-y-1.5 list-decimal pl-4 font-medium">
                        <li>Angela Dewi Kurniasari</li>
                        <li>Claudia Michaella Rahawarin</li>
                        <li>Nadine Stefanka</li>
                    </ol>
                </div>
            </div>
        </div>

    </div>
</div>
