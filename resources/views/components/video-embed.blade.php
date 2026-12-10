@props(['item'])

<div class="card interactive-card overflow-hidden group h-full flex flex-col justify-between hover:border-[#862B7A]/35" data-video-card data-youtube-id="{{ $item->youtube_id }}" data-video-title="{{ $item->title ?? 'YouTube video player' }}">
    <div class="relative aspect-video bg-black rounded-t-xl overflow-hidden">
        @if($item->performance_year)
            <span class="absolute top-3 left-3 z-20 inline-flex items-center px-2.5 py-1 rounded-full bg-black/70 backdrop-blur-sm text-[#FFBC01] border border-white/15 text-[11px] font-bold tracking-wide pointer-events-none">
                {{ $item->performance_year }}
            </span>
        @endif

        <!-- Poster / Thumbnail Mode -->
        <div data-video-poster data-video-toggle class="relative w-full h-full cursor-pointer flex items-center justify-center">
            @if($item->youtube_id)
                <img src="https://img.youtube.com/vi/{{ $item->youtube_id }}/hqdefault.jpg" alt="{{ $item->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" loading="lazy">
            @else
                <div class="w-full h-full bg-[#1A1A1A] flex items-center justify-center">
                    <span class="text-white text-xs">Video Penampilan</span>
                </div>
            @endif
            <div class="absolute inset-0 bg-black/30 group-hover:bg-black/20 transition-colors"></div>

            <!-- Play Button Icon -->
            <div class="relative z-10 w-14 h-14 rounded-full bg-[#862B7A] text-white flex items-center justify-center shadow-lg group-hover:scale-110 group-active:scale-95 group-hover:bg-[#FFBC01] group-hover:text-[#1A1A1A] transition-all duration-200">
                <svg class="w-6 h-6 ml-0.5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M8 5v14l11-7z"/>
                </svg>
            </div>
        </div>

        <!-- Active Iframe Mode -->
        <div data-video-player class="hidden w-full h-full"></div>
    </div>

    @if($item->title || $item->category || $item->youtube_id)
        <div class="p-4 flex-1 flex flex-col justify-between gap-2.5">
            <div>
                @if($item->event_label || $item->category)
                    <span class="text-[11px] font-semibold text-[#862B7A] uppercase tracking-wider">
                        {{ $item->event_label ?? $item->category }}
                    </span>
                @endif
                @if($item->title)
                    <h4 class="font-bold text-[#1A1A1A] text-sm mt-1 leading-snug group-hover:text-[#862B7A] transition-colors">
                        {{ $item->title }}
                    </h4>
                @endif
            </div>

            @if($item->youtube_id)
                <div class="pt-2 border-t border-gray-100 flex items-center justify-between text-[11px]">
                    <button
                        type="button"
                        data-video-toggle
                        class="font-semibold text-[#6B6B6B] hover:text-[#862B7A] active:scale-95 transition-all cursor-pointer">
                        <span data-video-toggle-label>Putar Video</span>
                    </button>
                    <a
                        href="https://youtu.be/{{ $item->youtube_id }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-1 font-semibold text-[#862B7A] hover:text-[#6e2164] active:scale-95 transition-all">
                        <span>YouTube</span>
                        <span aria-hidden="true">↗</span>
                    </a>
                </div>
            @endif
        </div>
    @endif
</div>
