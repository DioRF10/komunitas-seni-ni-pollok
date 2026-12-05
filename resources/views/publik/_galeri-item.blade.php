<figure class="group relative aspect-[4/3] overflow-hidden rounded-2xl border border-peach/70 bg-peach/30 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:shadow-md">
    <div class="relative h-full w-full overflow-hidden">
        @if($g->tipe === 'foto' && $g->photos)
            <button type="button" class="block h-full w-full cursor-zoom-in" aria-label="Perbesar foto dokumentasi" @click="$dispatch('open-image', { src: $el.querySelector('img').currentSrc, alt: $el.querySelector('img').alt })">
                <img src="{{ $g->photos[0] }}" alt="{{ $g->judul }}" loading="lazy" class="block h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]">
            </button>
        @elseif($g->url)
            <video src="{{ $g->url }}" controls preload="metadata" class="block h-full w-full bg-black object-cover" aria-label="Video {{ $g->judul }}"></video>
        @else
            <a href="{{ $g->video_url }}" target="_blank" rel="noopener" class="flex h-full items-center justify-center bg-ink text-sm font-semibold text-white">&#9654; Tonton video</a>
        @endif
        <time datetime="{{ $g->created_at?->toDateString() }}" class="absolute left-3 top-3 rounded-full border border-peach/60 bg-cream/90 px-3 py-1 text-xs font-medium text-ink shadow-sm backdrop-blur-sm">
            {{ $g->created_at?->translatedFormat('j F Y') ?? 'Tanggal tidak tersedia' }}
        </time>
        <div class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/85 via-black/50 to-transparent px-4 pb-4 pt-12 text-white sm:px-5 sm:pb-5">
            <h2 class="line-clamp-2 font-serif text-base font-semibold leading-snug sm:text-lg">{{ $g->judul }}</h2>
            @if($g->deskripsi)<p class="mt-1 line-clamp-2 text-xs leading-relaxed text-white/85">{{ $g->deskripsi }}</p>@endif
        </div>
    </div>
</figure>
