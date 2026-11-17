@props(['member', 'isRoot' => false])

@php
    $isKetua = strtolower($member->position) === 'ketua';
    $hasChildren = $member->children && $member->children->isNotEmpty();
@endphp

<li class="relative flex flex-col items-center">
    {{-- Card Node --}}
    <div class="card p-4 text-center min-w-[150px] max-w-[210px] w-full transition-transform hover:-translate-y-1 relative z-10 {{ $isKetua ? 'ring-2 ring-[#FFBC01] shadow-md bg-amber-50/20' : 'border border-gray-100' }}">
        @if($member->getFirstMediaUrl('photo'))
            <img src="{{ $member->getFirstMediaUrl('photo') }}" alt="{{ $member->name }}" class="w-14 h-14 rounded-full mx-auto mb-2.5 object-cover ring-2 {{ $isKetua ? 'ring-[#FFBC01]' : 'ring-[#862B7A]' }}">
        @else
            <div class="w-14 h-14 rounded-full mx-auto mb-2.5 flex items-center justify-center {{ $isKetua ? 'bg-amber-100 text-[#FFBC01]' : 'bg-[#F7F5F8] text-[#862B7A]' }}">
                <svg class="w-7 h-7 text-[#862B7A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
        @endif

        <span class="inline-block px-2.5 py-0.5 text-[11px] font-semibold rounded-full uppercase tracking-wider {{ $isKetua ? 'bg-[#FFBC01] text-[#1A1A1A]' : 'bg-[#862B7A]/10 text-[#862B7A]' }}">
            {{ $member->position }}
        </span>
        <h4 class="font-bold text-sm text-[#1A1A1A] mt-2 leading-snug">{{ $member->name }}</h4>
    </div>

    {{-- Children branches (Desktop Tree) --}}
    @if($hasChildren)
        <div class="hidden md:flex flex-col items-center w-full">
            <!-- Down connector from parent -->
            <div class="w-0.5 h-6 bg-[#862B7A]"></div>

            <!-- Horizontal bar across children -->
            @if($member->children->count() > 1)
                <div class="relative w-full flex justify-center">
                    <div class="h-0.5 bg-[#862B7A]" style="width: calc(100% - {{ 100 / $member->children->count() }}%);"></div>
                </div>
            @endif

            <!-- Children row -->
            <ul class="flex justify-center gap-6 pt-0 relative w-full">
                @foreach($member->children as $child)
                    <div class="flex flex-col items-center">
                        <div class="w-0.5 h-6 bg-[#862B7A]"></div>
                        <x-org-node :member="$child" />
                    </div>
                @endforeach
            </ul>
        </div>

        {{-- Mobile Collapsible/Indented Tree --}}
        <div class="md:hidden w-full mt-3 pl-4 border-l-2 border-[#862B7A]/30" x-data="{ open: true }">
            <button @click="open = !open" type="button" class="flex items-center gap-1.5 text-xs text-[#862B7A] font-semibold my-1.5 hover:underline">
                <span x-text="open ? 'Sembunyikan bawahan' : 'Tampilkan bawahan (' + {{ $member->children->count() }} + ')'"></span>
                <svg class="w-3.5 h-3.5 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <ul x-show="open" class="space-y-3 pt-2">
                @foreach($member->children as $child)
                    <x-org-node :member="$child" />
                @endforeach
            </ul>
        </div>
    @endif
</li>

