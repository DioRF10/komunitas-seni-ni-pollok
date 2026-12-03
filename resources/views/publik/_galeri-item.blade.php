<figure>
    <div class="relative overflow-hidden rounded-2xl">
        @if($g->tipe === 'foto' && $g->photos)
            <button type="button" class="block w-full cursor-zoom-in" aria-label="Perbesar foto dokumentasi" @click="$dispatch('open-image', { src: $el.querySelector('img').currentSrc, alt: $el.querySelector('img').alt })">
                <img src="{{ $g->photos[0] }}" alt="{{ $g->judul }}" loading="lazy" class="block h-auto w-full">
            </button>
        @elseif($g->url)
            <video src="{{ $g->url }}" controls preload="metadata" class="block h-auto w-full bg-black" aria-label="Video {{ $g->judul }}"></video>
        @else
            <a href="{{ $g->video_url }}" target="_blank" rel="noopener" class="flex aspect-[4/3] items-center justify-center bg-ink text-sm font-semibold text-white">&#9654; Tonton video</a>
        @endif
        <time datetime="{{ $g->created_at?->toDateString() }}" class="absolute left-2 top-2 rounded-full bg-cream/90 px-2 py-1 text-[10px] font-medium text-ink shadow-sm backdrop-blur-sm sm:text-xs">
            {{ $g->created_at?->translatedFormat('j F Y') ?? 'Tanggal tidak tersedia' }}
        </time>
        <div class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/85 via-black/50 to-transparent px-3 pb-3 pt-10 text-white">
            <h2 class="line-clamp-2 text-sm font-semibold leading-snug">{{ $g->judul }}</h2>
            @if($g->deskripsi)<p class="mt-1 line-clamp-3 text-xs leading-relaxed text-white/85">{{ $g->deskripsi }}</p>@endif
        </div>
    </div>
</figure>
