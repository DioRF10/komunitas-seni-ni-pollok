<figure class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-ink/5">
    @if($g->tipe === 'foto' && $g->url)
        <img src="{{ $g->url }}" alt="{{ $g->judul }}" loading="lazy" class="aspect-[4/3] w-full object-cover">
    @elseif($g->url)
        <video src="{{ $g->url }}" controls preload="metadata" class="aspect-[4/3] w-full bg-black object-cover"></video>
    @else
        <a href="{{ $g->video_url }}" target="_blank" rel="noopener" class="flex aspect-[4/3] items-center justify-center bg-ink text-sm font-semibold text-white">&#9654; Tonton video</a>
    @endif
    <figcaption class="p-3 text-sm font-medium">{{ $g->judul }}</figcaption>
</figure>
