@extends('layouts.public')
@section('title', 'Kegiatan dan Latihan Anggota')
@section('content')
<section class="bg-cream pb-16 pt-28">
    <div class="mx-auto max-w-6xl space-y-7 px-5 sm:px-6 lg:px-12">
        @if($errors->any())
            <div class="rounded-xl bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
            </div>
        @endif
        <x-alert />

        <section class="rounded-3xl border border-peach/80 bg-white/65 p-5 shadow-sm sm:p-6">
            <div class="mb-5 flex flex-wrap items-end justify-between gap-2">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-ink/55">Jadwal resmi</p>
                    <h2 class="mt-1 font-serif text-2xl font-semibold">Minggu ini</h2>
                </div>
                <p class="text-sm text-ink/65">{{ $awalMinggu->translatedFormat('d M') }} &ndash; {{ $awalMinggu->copy()->endOfWeek()->translatedFormat('d M Y') }}</p>
            </div>
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($hariMingguan as $nomorHari => $namaHari)
                    @php
                        $tanggal = $tanggalMingguan->get($nomorHari);
                        $jadwalHari = $jadwalMingguan->filter(fn ($item) => $item->tanggal->isSameDay($tanggal));
                    @endphp
                    <div class="min-h-28 rounded-2xl border border-peach/70 {{ $tanggal->isToday() ? 'bg-gold/10' : 'bg-cream/50' }} p-3">
                        <p class="text-xs font-semibold uppercase text-ink/55">{{ $namaHari }} <span class="ml-1 text-ink">{{ $tanggal->format('d M') }}</span></p>
                        @forelse($jadwalHari as $jadwal)
                            <div class="mt-2 border-l-2 border-gold pl-2">
                                <p class="text-sm font-semibold">{{ $jadwal->judul }}</p>
                                <p class="text-xs text-ink/65">{{ ucfirst($jadwal->jenis) }}{{ $jadwal->waktu_mulai ? ' &middot; '.substr($jadwal->waktu_mulai, 0, 5).' WITA' : '' }}</p>
                                <p class="text-xs text-ink/60">{{ $jadwal->lokasi }}</p>
                            </div>
                        @empty
                            <p class="mt-3 text-xs text-ink/45">Belum ada jadwal</p>
                        @endforelse
                    </div>
                @endforeach
            </div>
        </section>

        <form method="POST" action="{{ route('member.ketersediaan.save') }}" class="rounded-3xl border border-peach/80 bg-white/65 p-4 shadow-sm sm:p-5">
            @csrf
            <div class="flex flex-col gap-4 xl:flex-row xl:items-center">
                <div class="flex min-w-0 items-center gap-4 xl:w-[42%]">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-peach/60 text-ink">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="5" width="17" height="16" rx="2"/><path stroke-linecap="round" d="M7.5 3v4M16.5 3v4M3.5 10h17M8 14h.01M12 14h.01M16 14h.01M8 18h.01M12 18h.01"/></svg>
                    </span>
                    <span>
                        <span class="block font-serif text-xl font-semibold">Jadwal Latihan Rutin</span>
                        <span class="mt-1 block text-sm text-ink/65">Pilih hari latihan yang biasanya bisa kamu ikuti.</span>
                    </span>
                </div>

                <div class="grid grid-cols-4 gap-2 sm:grid-cols-7 xl:flex-1">
                    @php $singkatanHari = [1 => 'Sen', 2 => 'Sel', 3 => 'Rab', 4 => 'Kam', 5 => 'Jum', 6 => 'Sab', 7 => 'Min']; @endphp
                    @foreach($hariMingguan as $nomorHari => $namaHari)
                        @php $isian = $ketersediaan->get($nomorHari); $tanggal = $tanggalMingguan->get($nomorHari); @endphp
                        <label class="group relative cursor-pointer">
                            <input type="checkbox" name="bisa[{{ $nomorHari }}]" value="1" @checked(old('bisa.'.$nomorHari, $isian?->bisa ?? false)) class="peer sr-only">
                            <span class="sr-only">Bisa latihan {{ $namaHari }}</span>
                            <span class="flex h-[62px] flex-col items-center justify-center rounded-xl border border-peach/80 bg-cream/40 text-center text-xs text-ink transition peer-checked:border-ink peer-checked:bg-ink peer-checked:font-semibold peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-gold">
                                <span>{{ $singkatanHari[$nomorHari] }}</span>
                                <span class="mt-0.5 text-sm font-semibold">{{ $tanggal->format('d') }}</span>
                            </span>
                            <span class="mx-auto mt-1 block h-1.5 w-1.5 rounded-full {{ old('bisa.'.$nomorHari, $isian?->bisa ?? false) ? 'bg-ink' : 'bg-transparent' }}" aria-hidden="true"></span>
                        </label>
                    @endforeach
                </div>

                <button class="btn btn-primary shrink-0">{{ $sudahMengisiKetersediaan ? 'Simpan' : 'Simpan Jadwal' }}</button>
            </div>

            <details class="mt-2 border-t border-peach/60 pt-3">
                <summary class="w-fit cursor-pointer text-xs font-semibold text-ink/70 hover:text-ink">Tambah atau ubah catatan tiap hari</summary>
                <div class="mt-3 grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($hariMingguan as $nomorHari => $namaHari)
                        @php $isian = $ketersediaan->get($nomorHari); @endphp
                        <div>
                            <label for="catatan-{{ $nomorHari }}" class="mb-1 block text-xs font-medium text-ink/65">{{ $namaHari }}</label>
                            <input id="catatan-{{ $nomorHari }}" name="catatan[{{ $nomorHari }}]" type="text" maxlength="150" value="{{ old('catatan.'.$nomorHari, $isian?->catatan) }}" placeholder="Contoh: setelah pukul 17.00" class="w-full rounded-lg border border-peach bg-white px-3 py-2 text-xs text-ink placeholder:text-ink/45 focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/20">
                            @error('catatan.'.$nomorHari)<p class="mt-1 text-xs text-bata">{{ $message }}</p>@enderror
                        </div>
                    @endforeach
                </div>
                <p class="mt-2 text-xs text-ink/55">Hari yang tidak dipilih berarti tidak bisa latihan. Catatan maksimal 150 karakter.</p>
            </details>
        </form>

            <section id="kegiatan-mendatang">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                    <h2 class="border-l-4 border-gold pl-3 font-serif text-2xl font-semibold">{{ $semuaKegiatan ? 'Semua Kegiatan dan Latihan' : 'Kegiatan dan Latihan Mendatang' }}</h2>
                    <a href="{{ route('member.kegiatan', $semuaKegiatan ? [] : ['semua' => 1]) }}#kegiatan-mendatang" class="inline-flex items-center gap-2 text-sm font-semibold text-ink underline underline-offset-4">
                        {{ $semuaKegiatan ? 'Lihat Mendatang' : 'Lihat Semua' }} <span aria-hidden="true">&#8594;</span>
                    </a>
                </div>

                <div class="space-y-3">
                    @forelse($activities as $a)
                        @php $catatanHadir = $kehadiran->get($a->id); @endphp
                        <article x-data="{ detailOpen: false, absenceOpen: false }" class="overflow-hidden rounded-2xl border border-peach/70 bg-white shadow-sm transition hover:shadow-md">
                            <div class="grid sm:grid-cols-[104px_1fr]">
                                <div class="flex min-h-20 flex-row items-center justify-center gap-2 px-4 py-3 text-center text-ink sm:flex-col sm:gap-0 sm:py-4">
                                    <span class="text-xs font-semibold uppercase tracking-wide text-ink/65">{{ $a->tanggal->translatedFormat('M') }}</span>
                                    <span class="font-serif text-3xl font-bold leading-tight">{{ $a->tanggal->format('d') }}</span>
                                    <span class="text-xs text-ink/55">{{ $a->tanggal->format('Y') }}</span>
                                </div>
                                <div class="flex flex-col justify-center gap-3 border-t border-peach/50 p-4 sm:flex-row sm:items-center sm:justify-between sm:border-l sm:border-t-0 sm:py-5 sm:pl-5 sm:pr-5">
                                    <div>
                                        <div class="mb-1.5 flex flex-wrap items-center gap-2">
                                            <span class="rounded-full bg-peach/70 px-2.5 py-1 text-[11px] font-semibold capitalize text-ink">{{ $a->jenis }}</span>
                                            @if($catatanHadir)<x-badge :status="$catatanHadir->status" />@endif
                                        </div>
                                        <h3 class="font-serif text-xl font-semibold">{{ $a->judul }}</h3>
                                        <div class="mt-2 flex flex-wrap gap-x-5 gap-y-1 text-sm text-ink/70">
                                            @if($a->waktu_mulai)<span class="inline-flex items-center gap-1.5"><span class="text-gold" aria-hidden="true">&#9676;</span>{{ substr($a->waktu_mulai, 0, 5) }} WITA</span>@endif
                                            <span class="inline-flex items-center gap-1.5"><span class="text-gold" aria-hidden="true">&#9679;</span>{{ $a->lokasi }}</span>
                                        </div>
                                    </div>
                                    <div class="flex shrink-0 flex-wrap gap-2 self-start sm:self-center">
                                        @if($a->tanggal->gte(today()) && ! $catatanHadir?->dicatat_pengurus)
                                            <button type="button" @click="absenceOpen = !absenceOpen" :aria-expanded="absenceOpen.toString()" class="inline-flex items-center justify-center rounded-full border {{ $catatanHadir?->izin_dari_anggota ? 'border-amber-200 bg-amber-50 text-amber-900' : 'border-ink/30 text-ink hover:border-ink hover:bg-cream' }} px-4 py-2.5 text-sm font-semibold transition">
                                                <span x-text="absenceOpen ? 'Tutup' : '{{ $catatanHadir?->izin_dari_anggota ? 'Izin sudah dikirim · lihat' : 'Tidak bisa hadir?' }}'">{{ $catatanHadir?->izin_dari_anggota ? 'Izin sudah dikirim · lihat' : 'Tidak bisa hadir?' }}</span>
                                            </button>
                                        @elseif($catatanHadir?->dicatat_pengurus)
                                            <span class="rounded-full bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-900">Kehadiran dicatat</span>
                                        @endif
                                        @if($a->deskripsi || $a->pengumuman)
                                            <button type="button" @click="detailOpen = !detailOpen" :aria-expanded="detailOpen.toString()" class="inline-flex items-center justify-center rounded-full border border-peach/80 px-4 py-2.5 text-sm font-semibold text-ink/75 transition hover:bg-cream">
                                                <span x-text="detailOpen ? 'Tutup detail' : 'Detail'">Detail</span>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div x-show="absenceOpen" x-cloak x-transition class="border-t border-peach/70 bg-white px-5 py-4 sm:pl-[124px]">
                                @if($catatanHadir?->izin_dari_anggota)
                                    <div class="mb-3 rounded-xl bg-amber-50 px-4 py-3 text-sm text-amber-900"><strong>Alasan izin:</strong> {{ $catatanHadir->alasan_izin }}</div>
                                    <form method="POST" action="{{ route('member.kegiatan.izin.cancel', $a) }}">@csrf @method('DELETE')<button class="text-sm font-semibold text-ink underline underline-offset-4">Batalkan pemberitahuan</button></form>
                                @else
                                    <form method="POST" action="{{ route('member.kegiatan.izin', $a) }}" class="space-y-3">
                                        @csrf
                                        <div>
                                            <label for="alasan-izin-{{ $a->id }}" class="mb-1.5 block text-sm font-semibold">Alasan tidak dapat hadir</label>
                                            <textarea id="alasan-izin-{{ $a->id }}" name="alasan" rows="2" maxlength="500" required placeholder="Tuliskan alasan (maksimal 500 karakter)" class="w-full rounded-xl border border-peach bg-white px-3 py-2.5 text-sm focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/20"></textarea>
                                        </div>
                                        <button class="btn btn-primary btn-sm">Kirim konfirmasi tidak hadir</button>
                                    </form>
                                @endif
                            </div>
                            <div x-show="detailOpen" x-cloak x-transition class="border-t border-peach/70 bg-cream/40 px-5 py-4 sm:pl-[124px]">
                                @if($a->deskripsi)<p class="whitespace-pre-line text-sm text-ink/80">{{ $a->deskripsi }}</p>@endif
                                @if($a->pengumuman)<p class="mt-3 rounded-xl bg-gold/15 p-3 text-sm"><strong>Pengumuman:</strong> {{ $a->pengumuman }}</p>@endif
                            </div>
                        </article>
                    @empty
                        <p class="rounded-2xl border border-peach/80 bg-white/65 p-6 text-center text-sm text-ink/60">Belum ada kegiatan atau latihan mendatang.</p>
                    @endforelse
                </div>
                <div class="mt-5">{{ $activities->links() }}</div>
            </section>


    </div>
</section>
@endsection
