@props(['status'])
@php
    $warna = [
        'lunas' => 'hijau', 'paid' => 'hijau', 'aktif' => 'hijau', 'hadir' => 'hijau', 'selesai' => 'hijau', 'dibuka' => 'hijau', 'pendaftaran_dibuka' => 'hijau',
        'pending' => 'kuning', 'menunggu_verifikasi' => 'kuning', 'rencana' => 'kuning', 'izin' => 'kuning', 'segera_dibuka' => 'kuning', 'kuota_penuh' => 'kuning', 'pendaftaran_ditutup' => 'kuning',
        'berlangsung' => 'biru',
        'belum_bayar' => 'merah', 'expired' => 'merah', 'nonaktif' => 'merah', 'ditolak' => 'merah', 'alpa' => 'merah', 'batal' => 'merah', 'dibatalkan' => 'merah',
        'draft' => 'abu', 'ditutup' => 'abu',
    ][$status] ?? 'abu';
    $kelas = [
        'hijau' => 'bg-emerald-100 text-emerald-800',
        'kuning' => 'bg-amber-100 text-amber-800',
        'biru' => 'bg-sky-100 text-sky-800',
        'merah' => 'bg-red-100 text-red-800',
        'abu' => 'bg-gray-100 text-gray-700',
    ][$warna];
    $label = [
        'pendaftaran_dibuka' => 'Pendaftaran Dibuka', 'pendaftaran_ditutup' => 'Pendaftaran Ditutup',
        'segera_dibuka' => 'Segera Dibuka', 'kuota_penuh' => 'Kuota Penuh', 'dibatalkan' => 'Dibatalkan',
    ][$status] ?? str_replace('_', ' ', $status);
@endphp
<span class="inline-flex whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $kelas }}">{{ $label }}</span>
