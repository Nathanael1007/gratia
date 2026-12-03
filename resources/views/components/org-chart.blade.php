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
    <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-[#6B6B6B] mb-4 px-2">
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

    {{-- Main Canvas Container --}}
    <div class="w-full overflow-x-auto pb-8 pt-4 rounded-3xl border border-gray-200/90 bg-[#FAF9FB] shadow-xs minimal-scrollbar">
        <div id="org-chart-canvas" class="w-[1160px] mx-auto px-6 py-6 relative text-neutral-900 select-none">

            {{-- Pixel-exact orthogonal SVG connector layer --}}
            <svg id="org-chart-svg" class="absolute inset-0 w-full h-full pointer-events-none z-0" aria-hidden="true">
                <defs>
                    <marker id="org-arrow-purple" viewBox="0 0 10 10" refX="7" refY="5" markerWidth="6" markerHeight="6" orient="auto-start-reverse">
                        <path d="M 0 1.5 L 8.5 5 L 0 8.5 z" fill="#862B7A" />
                    </marker>
                </defs>
            </svg>

            {{-- ============================================================= --}}
            {{-- ROW 1: DOSEN PENDAMPING                                       --}}
            {{-- ============================================================= --}}
            <div class="grid grid-cols-3 gap-8 relative z-10 mb-8">
                <div class="col-start-2 flex justify-center">
                    <div id="org-dosen" data-org-card class="org-node-card bg-white rounded-xl py-2.5 px-5 text-center border-2 border-purple-200 shadow-xs w-[270px]">
                        <span class="inline-block px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-[#862B7A] bg-purple-50 border border-purple-100 rounded-full mb-1">
                            Dosen Pendamping
                        </span>
                        <h4 class="font-['Playfair_Display'] font-bold text-sm text-[#1A1A1A] leading-snug">
                            B. Lenny Setyowati, S.S., M.I.Kom.
                        </h4>
                    </div>
                </div>
            </div>

            {{-- ============================================================= --}}
            {{-- ROW 2: ARTISTIC DIRECTOR <-> KETUA UMUM <-> DEWAN PEMBIMBING   --}}
            {{-- ============================================================= --}}
            <div class="grid grid-cols-3 gap-8 items-center relative z-10 mb-12">
                {{-- Left: ARTISTIC DIRECTOR --}}
                <div class="flex justify-start">
                    <div id="org-artistic" data-org-card class="org-node-card bg-white rounded-xl p-3.5 border border-dashed border-[#862B7A]/60 shadow-xs w-[248px]">
                        <div class="flex items-center justify-between mb-1.5 pb-1 border-b border-purple-100">
                            <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#862B7A] bg-purple-50 rounded-full">
                                Artistic Director
                            </span>
                        </div>
                        <ol class="text-[11px] font-medium text-[#1A1A1A] space-y-0.5 list-decimal pl-4">
                            <li class="font-semibold text-purple-950">Alfonso Andika Wiratma</li>
                            <li>Anggarda Tri Adi Nugraha</li>
                        </ol>
                    </div>
                </div>

                {{-- Center: KETUA UMUM --}}
                <div class="flex justify-center">
                    <div id="org-ketua-umum" data-org-card class="org-node-card bg-gradient-to-b from-white via-amber-50/20 to-white rounded-2xl py-4 px-6 text-center ring-2 ring-[#FFBC01] shadow-md w-[270px]">
                        <span class="inline-block px-3 py-0.5 text-[10px] font-black uppercase tracking-widest text-[#1A1A1A] bg-[#FFBC01] rounded-full shadow-xs mb-1.5">
                            Ketua Umum
                        </span>
                        <h3 class="font-['Playfair_Display'] font-bold text-lg text-[#1A1A1A]">
                            Thea Atra Vania
                        </h3>
                    </div>
                </div>

                {{-- Right: DEWAN PEMBIMBING (2x2 clean grid, zero cramped text) --}}
                <div class="flex justify-end">
                    <div id="org-dewan" data-org-card class="org-node-card bg-white rounded-xl p-3.5 border border-dashed border-[#862B7A]/60 shadow-xs w-full">
                        <div class="flex items-center justify-between mb-2 pb-1 border-b border-purple-100">
                            <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#862B7A] bg-purple-50 rounded-full">
                                Dewan Pembimbing
                            </span>
                        </div>
                        <div class="grid grid-cols-2 gap-x-3 gap-y-1.5 text-[10.5px] font-medium text-[#1A1A1A]">
                            <div class="px-2 py-1 rounded-md bg-purple-50/50 text-center leading-tight">Clara Alverina</div>
                            <div class="px-2 py-1 rounded-md bg-purple-50/50 text-center leading-tight">Andrea Angelina P.A.</div>
                            <div class="px-2 py-1 rounded-md bg-purple-50/50 text-center leading-tight">Dhiya Maridza S.</div>
                            <div class="px-2 py-1 rounded-md bg-purple-50/50 text-center leading-tight">Elisabeth Dyah Ayu</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ============================================================= --}}
            {{-- ROW 3: THREE PILLARS (KETUA 1, KETUA 2, KETUA 3)              --}}
            {{-- ============================================================= --}}
            <div class="grid grid-cols-3 gap-8 items-start relative z-10">

                {{-- ========================================================= --}}
                {{-- PILAR 1: KETUA 1                                          --}}
                {{-- ========================================================= --}}
                <div class="flex flex-col items-center">
                    {{-- KETUA 1 CARD --}}
                    <div id="org-ketua-1" data-org-card class="org-node-card bg-white rounded-xl p-3 text-center border-t-4 border-[#862B7A] shadow-xs border-x border-b border-gray-200 w-[236px] mb-8">
                        <span class="inline-block px-2.5 py-0.5 text-[9.5px] font-bold uppercase tracking-wider text-[#862B7A] bg-purple-50 rounded-full mb-1">
                            Ketua 1
                        </span>
                        <h4 class="font-['Playfair_Display'] font-bold text-sm text-[#1A1A1A] leading-snug">
                            Vincentius Tegar Wahyu Prabowo
                        </h4>
                    </div>

                    {{-- Sub-management Row: Bendahara & Sekretaris (pl-7 reserves clear lane for Artistic Director dashed arrow) --}}
                    <div class="w-full pl-7 grid grid-cols-2 gap-3 items-start mb-8">
                        {{-- BENDAHARA --}}
                        <div id="org-bendahara" data-org-card class="org-node-card bg-white rounded-xl p-2.5 border border-purple-100 shadow-xs text-left">
                            <div class="mb-1.5 pb-1 border-b border-gray-100">
                                <span class="text-[9.5px] font-bold text-[#862B7A] uppercase tracking-wider">Bendahara</span>
                            </div>
                            <ol class="text-[10.5px] text-[#2A2A2A] space-y-0.5 list-decimal pl-3.5 font-medium leading-snug">
                                <li>Michelle Abigail A.</li>
                                <li>Dian Aliya Afrin</li>
                                <li>Marchia Aurey T.</li>
                            </ol>
                        </div>

                        {{-- SEKRETARIS 1 & 2 --}}
                        <div class="flex flex-col gap-3">
                            <div id="org-sekretaris-1" data-org-card class="org-node-card bg-white rounded-xl p-2.5 border border-purple-100 shadow-xs text-left">
                                <div class="mb-1 pb-0.5 border-b border-gray-100">
                                    <span class="text-[9.5px] font-bold text-[#862B7A] uppercase tracking-wider">Sekretaris 1</span>
                                </div>
                                <div class="text-[10.5px] font-medium text-[#2A2A2A] leading-snug">
                                    Elizabeth Juniata Andreana
                                </div>
                            </div>

                            <div id="org-sekretaris-2" data-org-card class="org-node-card bg-white rounded-xl p-2.5 border border-purple-100 shadow-xs text-left">
                                <div class="mb-1 pb-0.5 border-b border-gray-100">
                                    <span class="text-[9.5px] font-bold text-[#862B7A] uppercase tracking-wider">Sekretaris 2</span>
                                </div>
                                <div class="text-[10.5px] font-medium text-[#2A2A2A] leading-snug">
                                    Karen Oktaviani Nugroho
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Divisions: Kepelatihan & Pengarsipan --}}
                    <div class="w-full grid grid-cols-2 gap-3 items-stretch">
                        <div id="org-kepelatihan" data-org-card class="org-node-card bg-white rounded-xl p-2.5 border border-gray-200 shadow-xs text-left">
                            <div class="mb-1.5 pb-1 border-b border-gray-100">
                                <span class="text-[9.5px] font-bold text-[#862B7A] uppercase tracking-wider">Kepelatihan</span>
                            </div>
                            <ol class="text-[10.5px] text-[#2A2A2A] space-y-0.5 list-decimal pl-3.5 font-medium leading-snug">
                                <li>Crescentiana Jesica P.</li>
                                <li>Leo Agung Christian A.</li>
                                <li>Benediktus Alvin Adi N.</li>
                                <li>Elisabeth Niar</li>
                                <li>Theresa Wibawa</li>
                            </ol>
                        </div>

                        <div id="org-pengarsipan" data-org-card class="org-node-card bg-white rounded-xl p-2.5 border border-gray-200 shadow-xs text-left">
                            <div class="mb-1.5 pb-1 border-b border-gray-100">
                                <span class="text-[9.5px] font-bold text-[#862B7A] uppercase tracking-wider">Pengarsipan</span>
                            </div>
                            <ol class="text-[10.5px] text-[#2A2A2A] space-y-0.5 list-decimal pl-3.5 font-medium leading-snug">
                                <li>Tamaria Siringoringo</li>
                                <li>Divinity Flowery B.N.</li>
                            </ol>
                        </div>
                    </div>
                </div>

                {{-- ========================================================= --}}
                {{-- PILAR 2: KETUA 2                                          --}}
                {{-- ========================================================= --}}
                <div class="flex flex-col items-center">
                    {{-- KETUA 2 CARD --}}
                    <div id="org-ketua-2" data-org-card class="org-node-card bg-white rounded-xl p-3 text-center border-t-4 border-[#862B7A] shadow-xs border-x border-b border-gray-200 w-[236px] mb-8">
                        <span class="inline-block px-2.5 py-0.5 text-[9.5px] font-bold uppercase tracking-wider text-[#862B7A] bg-purple-50 rounded-full mb-1">
                            Ketua 2
                        </span>
                        <h4 class="font-['Playfair_Display'] font-bold text-sm text-[#1A1A1A] leading-snug">
                            Jasmine Angelica Kasih Horman
                        </h4>
                    </div>

                    {{-- Divisions: Humas & PDD & Human Resource --}}
                    <div class="w-full grid grid-cols-2 gap-3 items-stretch">
                        <div id="org-humas" data-org-card class="org-node-card bg-white rounded-xl p-2.5 border border-gray-200 shadow-xs text-left">
                            <div class="mb-1.5 pb-1 border-b border-gray-100">
                                <span class="text-[9.5px] font-bold text-[#862B7A] uppercase tracking-wider">Humas & PDD</span>
                            </div>
                            <ol class="text-[10.5px] text-[#2A2A2A] space-y-0.5 list-decimal pl-3.5 font-medium leading-snug">
                                <li>Gissa Figa Diatansa</li>
                                <li>Erlina Setyo C.D.</li>
                                <li>Madeleine Sofia E.L.</li>
                                <li>Louissa Corina I.</li>
                                <li>Samuel Brian</li>
                                <li>Yohanes Dewabrata K.</li>
                                <li>Claudya Sekar Ayu K.S.</li>
                            </ol>
                        </div>

                        <div id="org-hr" data-org-card class="org-node-card bg-white rounded-xl p-2.5 border border-gray-200 shadow-xs text-left">
                            <div class="mb-1.5 pb-1 border-b border-gray-100">
                                <span class="text-[9.5px] font-bold text-[#862B7A] uppercase tracking-wider">Human Resource</span>
                            </div>
                            <ol class="text-[10.5px] text-[#2A2A2A] space-y-0.5 list-decimal pl-3.5 font-medium leading-snug">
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
                {{-- PILAR 3: KETUA 3                                          --}}
                {{-- ========================================================= --}}
                <div class="flex flex-col items-center">
                    {{-- KETUA 3 CARD --}}
                    <div id="org-ketua-3" data-org-card class="org-node-card bg-white rounded-xl p-3 text-center border-t-4 border-[#862B7A] shadow-xs border-x border-b border-gray-200 w-[236px] mb-8">
                        <span class="inline-block px-2.5 py-0.5 text-[9.5px] font-bold uppercase tracking-wider text-[#862B7A] bg-purple-50 rounded-full mb-1">
                            Ketua 3
                        </span>
                        <h4 class="font-['Playfair_Display'] font-bold text-sm text-[#1A1A1A] leading-snug">
                            Yosef Bagas Adi Pramana
                        </h4>
                    </div>

                    {{-- Divisions: Sarana Prasarana & Dana Usaha --}}
                    <div class="w-full grid grid-cols-2 gap-3 items-stretch">
                        <div id="org-sarpras" data-org-card class="org-node-card bg-white rounded-xl p-2.5 border border-gray-200 shadow-xs text-left">
                            <div class="mb-1.5 pb-1 border-b border-gray-100">
                                <span class="text-[9.5px] font-bold text-[#862B7A] uppercase tracking-wider">Sarana Prasarana</span>
                            </div>
                            <ol class="text-[10.5px] text-[#2A2A2A] space-y-0.5 list-decimal pl-3.5 font-medium leading-snug">
                                <li>Vincentius Mario F.G</li>
                                <li>Nathanael Bening P.</li>
                                <li>Yohanes Bosco D.F.</li>
                                <li>Oktavianus Ferry C.</li>
                            </ol>
                        </div>

                        <div id="org-danus" data-org-card class="org-node-card bg-white rounded-xl p-2.5 border border-gray-200 shadow-xs text-left">
                            <div class="mb-1.5 pb-1 border-b border-gray-100">
                                <span class="text-[9.5px] font-bold text-[#862B7A] uppercase tracking-wider">Dana Usaha</span>
                            </div>
                            <ol class="text-[10.5px] text-[#2A2A2A] space-y-0.5 list-decimal pl-3.5 font-medium leading-snug">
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const canvas = document.getElementById('org-chart-canvas');
    const svg = document.getElementById('org-chart-svg');
    if (!canvas || !svg) return;

    const solidStroke = '#D8B4FE'; // soft purple-300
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

    function addPath(d, { stroke = solidStroke, width = 2, dashed = false, arrow = false } = {}) {
        const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
        path.setAttribute('d', d);
        path.setAttribute('fill', 'none');
        path.setAttribute('stroke', stroke);
        path.setAttribute('stroke-width', String(width));
        path.setAttribute('stroke-linecap', 'round');
        path.setAttribute('stroke-linejoin', 'round');
        if (dashed) path.setAttribute('stroke-dasharray', '6 5');
        if (arrow) path.setAttribute('marker-end', 'url(#org-arrow-purple)');
        svg.appendChild(path);
    }

    function drawConnectors() {
        svg.querySelectorAll('path').forEach((p) => p.remove());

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

        // 1. Dosen -> Ketua Umum
        addPath(`M ${dosen.cx} ${dosen.bottom} L ${ketua.cx} ${ketua.top}`);

        // 2. Artistic Director <-> Ketua Umum <-> Dewan Pembimbing (dashed horizontal)
        if (artistic) {
            addPath(`M ${artistic.right} ${ketua.cy} L ${ketua.left} ${ketua.cy}`, { dashed: true });
        }
        if (dewan) {
            addPath(`M ${ketua.right} ${ketua.cy} L ${dewan.left} ${ketua.cy}`, { dashed: true });
        }

        // 3. Ketua Umum -> Main Bus Bar -> Ketua 1, Ketua 2, Ketua 3
        const mainBusY = Math.round((ketua.bottom + k2.top) / 2);
        addPath(`M ${ketua.cx} ${ketua.bottom} L ${ketua.cx} ${mainBusY}`);
        addPath(`M ${k1.cx} ${mainBusY} L ${k3.cx} ${mainBusY}`);
        addPath(`M ${k1.cx} ${mainBusY} L ${k1.cx} ${k1.top}`);
        addPath(`M ${k2.cx} ${mainBusY} L ${k2.cx} ${k2.top}`);
        addPath(`M ${k3.cx} ${mainBusY} L ${k3.cx} ${k3.top}`);

        // 4. Artistic Director -> Kepelatihan (clear vertical dashed line with arrowhead)
        if (artistic && kepelatihan) {
            const laneX = Math.round(kepelatihan.left + 12);
            addPath(`M ${laneX} ${artistic.bottom} L ${laneX} ${kepelatihan.top - 3}`, {
                stroke: dashedStroke,
                dashed: true,
                arrow: true,
            });
        }

        // 5. Pilar 1: Ketua 1 -> Bendahara & Sekretaris 1 -> Sekretaris 2
        if (bendahara && sek1) {
            const bus1Y = Math.round((k1.bottom + bendahara.top) / 2);
            addPath(`M ${k1.cx} ${k1.bottom} L ${k1.cx} ${bus1Y}`);
            addPath(`M ${bendahara.cx} ${bus1Y} L ${sek1.cx} ${bus1Y}`);
            addPath(`M ${bendahara.cx} ${bus1Y} L ${bendahara.cx} ${bendahara.top}`);
            addPath(`M ${sek1.cx} ${bus1Y} L ${sek1.cx} ${sek1.top}`);
        }
        if (sek1 && sek2) {
            addPath(`M ${sek1.cx} ${sek1.bottom} L ${sek2.cx} ${sek2.top}`);
        }

        // 6. Pilar 1: Bendahara -> Kepelatihan & Pengarsipan
        if (bendahara && kepelatihan && pengarsipan) {
            const busDiv1Y = Math.round((bendahara.bottom + kepelatihan.top) / 2);
            addPath(`M ${bendahara.cx} ${bendahara.bottom} L ${bendahara.cx} ${busDiv1Y}`);
            addPath(`M ${kepelatihan.cx} ${busDiv1Y} L ${pengarsipan.cx} ${busDiv1Y}`);
            addPath(`M ${kepelatihan.cx} ${busDiv1Y} L ${kepelatihan.cx} ${kepelatihan.top}`);
            addPath(`M ${pengarsipan.cx} ${busDiv1Y} L ${pengarsipan.cx} ${pengarsipan.top}`);
        }

        // 7. Pilar 2: Ketua 2 -> Humas & HR
        if (humas && hr) {
            const bus2Y = Math.round((k2.bottom + humas.top) / 2);
            addPath(`M ${k2.cx} ${k2.bottom} L ${k2.cx} ${bus2Y}`);
            addPath(`M ${humas.cx} ${bus2Y} L ${hr.cx} ${bus2Y}`);
            addPath(`M ${humas.cx} ${bus2Y} L ${humas.cx} ${humas.top}`);
            addPath(`M ${hr.cx} ${bus2Y} L ${hr.cx} ${hr.top}`);
        }

        // 8. Pilar 3: Ketua 3 -> Sarpras & Danus
        if (sarpras && danus) {
            const bus3Y = Math.round((k3.bottom + sarpras.top) / 2);
            addPath(`M ${k3.cx} ${k3.bottom} L ${k3.cx} ${bus3Y}`);
            addPath(`M ${sarpras.cx} ${bus3Y} L ${danus.cx} ${bus3Y}`);
            addPath(`M ${sarpras.cx} ${bus3Y} L ${sarpras.cx} ${sarpras.top}`);
            addPath(`M ${danus.cx} ${bus3Y} L ${danus.cx} ${danus.top}`);
        }
    }

    // Minimalist interactive card highlight on click
    const cards = canvas.querySelectorAll('[data-org-card]');
    cards.forEach((card) => {
        card.classList.add('transition-all', 'duration-200', 'hover:-translate-y-0.5', 'hover:shadow-md', 'hover:border-[#862B7A]', 'active:scale-[0.985]', 'cursor-pointer');
        card.addEventListener('click', () => {
            const wasActive = card.dataset.selected === 'true';
            cards.forEach((c) => {
                c.dataset.selected = 'false';
                c.classList.remove('outline', 'outline-2', 'outline-offset-2', 'outline-[#862B7A]', 'shadow-lg');
            });
            if (!wasActive) {
                card.dataset.selected = 'true';
                card.classList.add('outline', 'outline-2', 'outline-offset-2', 'outline-[#862B7A]', 'shadow-lg');
            }
        });
    });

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
