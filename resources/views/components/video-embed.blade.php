@props(['item'])

<div class="card overflow-hidden group" x-data="{ isPlaying: false }">
    <div class="relative aspect-video bg-black rounded-t-xl overflow-hidden">
        <!-- Poster / Thumbnail Mode -->
        <template x-if="!isPlaying">
            <div @click="isPlaying = true" class="relative w-full h-full cursor-pointer flex items-center justify-center">
                @if($item->youtube_id)
                    <img src="https://img.youtube.com/vi/{{ $item->youtube_id }}/hqdefault.jpg" alt="{{ $item->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" loading="lazy">
                @else
                    <div class="w-full h-full bg-[#1A1A1A] flex items-center justify-center">
                        <span class="text-white text-xs">Video Penampilan</span>
                    </div>
                @endif
                <div class="absolute inset-0 bg-black/30 group-hover:bg-black/20 transition-colors"></div>

                <!-- Play Button Icon -->
                <div class="relative z-10 w-14 h-14 rounded-full bg-[#862B7A] text-white flex items-center justify-center shadow-lg group-hover:scale-110 group-hover:bg-[#FFBC01] group-hover:text-[#1A1A1A] transition-all">
                    <svg class="w-6 h-6 ml-0.5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M8 5v14l11-7z"/>
                    </svg>
                </div>
            </div>
        </template>

        <!-- Active Iframe Mode -->
        <template x-if="isPlaying">
            <iframe
                src="https://www.youtube-nocookie.com/embed/{{ $item->youtube_id }}?autoplay=1&rel=0"
                title="{{ $item->title ?? 'YouTube video player' }}"
                class="w-full h-full"
                frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                allowfullscreen>
            </iframe>
        </template>
    </div>

    @if($item->title || $item->category)
        <div class="p-4">
            @if($item->category)
                <span class="text-[11px] font-semibold text-[#862B7A] uppercase tracking-wider">{{ $item->category }}</span>
            @endif
            @if($item->title)
                <h4 class="font-bold text-[#1A1A1A] text-sm mt-1 leading-snug">{{ $item->title }}</h4>
            @endif
        </div>
    @endif
</div>

