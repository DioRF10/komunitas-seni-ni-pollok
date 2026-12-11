@extends('layouts.panel')
@section('title', 'Dokumentasi')
@section('subtitle', 'Kelola foto dan video dokumentasi kegiatan komunitas.')
@section('content')
<div class="mb-5 flex justify-end"><a href="{{ route('admin.docs.create') }}" class="btn btn-primary w-full sm:w-auto">+ Unggah Dokumentasi</a></div>
<div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
    @forelse($items as $d)
        <div class="card overflow-hidden !p-0">
            @if($d->tipe === 'foto' && $d->photos)<img src="{{ $d->photos[0] }}" alt="{{ $d->judul }}" class="aspect-[4/3] w-full object-cover">
            @elseif($d->tipe === 'video')<div class="flex aspect-[4/3] items-center justify-center bg-ink text-sm text-white">&#9654; Video</div>
            @else<div class="flex aspect-[4/3] items-center justify-center bg-peach/30 px-4 text-center text-sm text-ink/65">Foto belum ditambahkan</div>@endif
            <div class="p-4">
                <p class="break-words font-semibold">{{ $d->judul }}</p>
                <p class="mt-1 text-xs text-ink/60">{{ $d->created_at?->translatedFormat('j F Y') ?? 'Tanggal tidak tersedia' }}</p>
                <div class="mt-1 flex items-center gap-2 text-xs text-ink/60"><span class="capitalize">{{ $d->tipe }}</span> &middot; <span>{{ $d->publik ? 'Publik' : 'Internal' }}</span></div>
                <div class="mt-3 flex flex-wrap gap-2">
                    <a href="{{ route('admin.docs.edit', $d) }}" class="btn btn-outline btn-sm">Ubah</a>
                    <form method="POST" action="{{ route('admin.docs.destroy', $d) }}" onsubmit="return confirm('Hapus dokumentasi ini?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form>
                </div>
            </div>
        </div>
    @empty
        <p class="text-ink/60 sm:col-span-2 lg:col-span-4">Belum ada dokumentasi.</p>
    @endforelse
</div>
<div class="mt-6">{{ $items->links() }}</div>
@endsection
