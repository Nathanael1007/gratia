@props(['title', 'subtitle' => null, 'badge' => null, 'centered' => true])

<div class="mb-14 {{ $centered ? 'text-center' : '' }} animate-fade-up">
    @if($badge)
        <span class="inline-block px-3 py-1 bg-[#862B7A]/10 text-[#862B7A] text-xs font-semibold rounded-full uppercase tracking-wider mb-3">
            {{ $badge }}
        </span>
    @endif
    <h2 class="font-['Playfair_Display'] text-3xl sm:text-4xl lg:text-5xl font-bold text-[#1A1A1A] tracking-tight">
        {{ $title }}
    </h2>
    <div class="w-16 h-1 bg-[#FFBC01] rounded-full mt-4 {{ $centered ? 'mx-auto' : '' }}"></div>
    @if($subtitle)
        <p class="text-base sm:text-lg text-[#6B6B6B] mt-4 max-w-2xl leading-relaxed {{ $centered ? 'mx-auto' : '' }}">
            {{ $subtitle }}
        </p>
    @endif
</div>

