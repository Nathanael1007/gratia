@props(['milestone', 'index' => 0])

@php
    $isEven = ($index % 2 === 0);
@endphp

<div class="relative flex items-start gap-6 md:gap-0 my-8 animate-fade-up">
    <!-- Dot marker -->
    <div class="timeline-dot z-20 top-5" aria-hidden="true"></div>

    <!-- Desktop Alternating Layout -->
    <div class="w-full flex flex-col md:flex-row items-center">
        <!-- Left Side -->
        <div class="w-full md:w-1/2 pl-12 md:pl-0 {{ $isEven ? 'md:pr-12 md:text-right' : 'md:order-2 md:pl-12 md:text-left' }}">
            <div class="card p-6 inline-block w-full max-w-lg text-left {{ $isEven ? 'md:text-right' : '' }}">
                <span class="inline-block px-3 py-1 bg-[#FFBC01] text-[#1A1A1A] font-bold text-xs rounded-full uppercase tracking-wider mb-2">
                    Tahun {{ $milestone->year }}
                </span>
                <h3 class="font-['Playfair_Display'] text-xl font-bold text-[#1A1A1A] mb-2">
                    {{ $milestone->title }}
                </h3>
                @if($milestone->description)
                    <p class="text-sm text-[#6B6B6B] leading-relaxed">
                        {{ $milestone->description }}
                    </p>
                @endif
                @if($milestone->getFirstMediaUrl('photo'))
                    <div class="mt-4 rounded-xl overflow-hidden max-h-48 {{ $isEven ? 'md:ml-auto' : '' }}">
                        <img src="{{ $milestone->getFirstMediaUrl('photo') }}" alt="{{ $milestone->title }}" class="w-full h-full object-cover">
                    </div>
                @endif
            </div>
        </div>

        <!-- Empty opposite side for spacing on desktop -->
        <div class="hidden md:block md:w-1/2 {{ $isEven ? 'md:order-2' : 'md:order-1' }}"></div>
    </div>
</div>

