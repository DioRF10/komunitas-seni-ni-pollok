@props(['status'])
@php
    $warna = [
        'lunas' => 'hijau', 'paid' => 'hijau', 'aktif' => 'hijau', 'hadir' => 'hijau', 'selesai' => 'hijau', 'dibuka' => 'hijau',
        'pending' => 'kuning', 'menunggu_verifikasi' => 'kuning', 'rencana' => 'kuning', 'izin' => 'kuning',
        'berlangsung' => 'biru',
        'belum_bayar' => 'merah', 'expired' => 'merah', 'nonaktif' => 'merah', 'ditolak' => 'merah', 'alpa' => 'merah', 'batal' => 'merah',
        'draft' => 'abu', 'ditutup' => 'abu',
    ][$status] ?? 'abu';
    $kelas = [
        'hijau' => 'bg-emerald-100 text-emerald-800',
        'kuning' => 'bg-amber-100 text-amber-800',
        'biru' => 'bg-sky-100 text-sky-800',
        'merah' => 'bg-red-100 text-red-800',
        'abu' => 'bg-gray-100 text-gray-700',
    ][$warna];
@endphp
<span class="inline-flex whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $kelas }}">{{ str_replace('_', ' ', $status) }}</span>
