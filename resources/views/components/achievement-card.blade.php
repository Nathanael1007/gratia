@props(['achievement'])

<div class="card interactive-card p-6 flex flex-col justify-between h-full group hover:border-[#862B7A]/40">
    <div>
        <!-- Media Photo if exists -->
        @if($achievement->getFirstMediaUrl('photo'))
            <div class="h-44 w-full rounded-xl overflow-hidden mb-5 bg-gray-100">
                <img src="{{ $achievement->getFirstMediaUrl('photo') }}" alt="{{ $achievement->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            </div>
        @endif

        <div class="flex items-center justify-between gap-3 mb-3">
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold uppercase tracking-wider {{ $achievement->level === 'internasional' ? 'bg-[#FFBC01] text-[#1A1A1A]' : 'bg-[#862B7A]/10 text-[#862B7A]' }}">
                {{ ucfirst($achievement->level) }}
            </span>
            <span class="text-xs font-bold text-[#6B6B6B] bg-gray-100 px-2 py-0.5 rounded">{{ $achievement->year }}</span>
        </div>

        @if($achievement->rank)
            <div class="flex items-center gap-1.5 text-sm font-bold text-[#862B7A] mb-2">
                <span>🏆</span>
                <span>{{ $achievement->rank }}</span>
            </div>
        @endif

        <h3 class="font-['Playfair_Display'] text-lg font-bold text-[#1A1A1A] group-hover:text-[#862B7A] transition-colors leading-snug">
            {{ $achievement->title }}
        </h3>

        @if($achievement->description)
            @php
                $lines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $achievement->description))));
            @endphp
            @if(count($lines) > 1)
                <ul class="mt-3 space-y-1.5 text-sm text-[#6B6B6B] leading-relaxed">
                    @foreach($lines as $line)
                        <li class="flex items-start gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#862B7A] shrink-0 mt-2"></span>
                            <span>{{ preg_replace('/^[•\-\*]\s*/u', '', $line) }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-sm text-[#6B6B6B] mt-2 leading-relaxed">
                    {{ preg_replace('/^[•\-\*]\s*/u', '', $lines[0] ?? $achievement->description) }}
                </p>
            @endif
        @endif
    </div>

    @if($achievement->organizer)
        <div class="mt-4 pt-3 border-t border-gray-100 text-xs text-[#6B6B6B] flex items-center justify-between">
            <span class="italic">Penyelenggara:</span>
            <span class="font-medium text-[#1A1A1A]">{{ $achievement->organizer }}</span>
        </div>
    @endif
</div>

