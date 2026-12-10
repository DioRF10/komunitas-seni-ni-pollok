@extends('layouts.public')
@section('title', 'Tentang - Ni Pollok')

@section('content')
<div class="bg-cream">
    <section class="mx-auto grid max-w-7xl items-center gap-9 px-6 pb-9 pt-28 lg:grid-cols-[0.9fr_1.1fr] lg:px-12 lg:pb-6 lg:pt-28">
        <div class="max-w-xl">
            <span class="garis-emas"></span>
            <h1 class="font-serif text-3xl font-semibold leading-tight tracking-tight sm:text-4xl md:text-5xl">Tentang Ni Pollok</h1>
            <p class="mt-2 text-lg leading-relaxed text-ink/85">Mengenal sosok, warisan tari, dan komunitas seni dari Kelandis, Denpasar.</p>
            <p class="mt-6 max-w-lg leading-relaxed text-ink/75">Halaman ini mengajak Anda untuk mengenal lebih dekat sosok Ni Nyoman Pollok, perjalanan sejarahnya, serta bagaimana Komunitas Seni Ni Pollok melestarikan warisan budaya tari Bali hingga kini.</p>
        </div>
        <img src="{{ asset('images/hero-dancer.jpg') }}" alt="Penari Bali membawakan tarian tradisional" class="h-64 w-full rounded-2xl object-cover shadow-sm sm:h-80">
    </section>

    <section class="mx-auto max-w-7xl px-6 py-3 lg:px-12">
        <div class="grid items-center gap-7 rounded-2xl bg-peach/60 p-5 sm:p-7 lg:grid-cols-[0.8fr_1.2fr] lg:gap-8">
            <img src="{{ asset('images/balinese-painting.jpg') }}" alt="Potret penari Bali dengan busana tradisional" class="h-52 w-full rounded-xl object-cover sepia-[.45] sm:h-56">
            <div>
                <span class="garis-emas"></span>
                <h2 class="font-serif text-2xl font-semibold md:text-3xl">Mengenal Ni Nyoman Pollok</h2>
                <p class="mt-3 text-sm leading-relaxed text-ink/80">Ni Nyoman Pollok lahir pada 3 Maret 1917 di Banjar Kelandis. Sejak usia enam tahun, ia telah belajar tari Bali dan tumbuh menjadi penari Legong Keraton yang terkenal.</p>
                <p class="mt-3 text-sm leading-relaxed text-ink/80">Kepiawaiannya dalam menari menarik perhatian pelukis Belgia, Adrien-Jean Le Mayeur, yang datang ke Bali pada tahun 1932. Ia kemudian menjadi model lukisannya dan menikah dengannya pada tahun 1935. Ni Pollok wafat pada 21 Juli 1985.</p>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-6 py-7 lg:px-12" aria-label="Lini masa Ni Nyoman Pollok">
        <div class="relative grid grid-cols-2 gap-5 sm:grid-cols-4 sm:gap-3">
            <div class="absolute left-[12%] right-[12%] top-2 hidden h-px bg-gold/50 sm:block"></div>
            <div class="relative text-center"><span class="mx-auto block h-3 w-3 rounded-full bg-gold"></span><h3 class="mt-2 font-serif text-lg font-bold">1917</h3><p class="text-sm text-ink/75">Lahir di Kelandis</p></div>
            <div class="relative text-center"><span class="mx-auto block h-3 w-3 rounded-full bg-gold"></span><h3 class="mt-2 font-serif text-lg font-bold">Usia 6 Tahun</h3><p class="text-sm text-ink/75">Mulai belajar tari</p></div>
            <div class="relative text-center"><span class="mx-auto block h-3 w-3 rounded-full bg-gold"></span><h3 class="mt-2 font-serif text-lg font-bold">1932</h3><p class="text-sm text-ink/75">Bertemu Le Mayeur</p></div>
            <div class="relative text-center"><span class="mx-auto block h-3 w-3 rounded-full bg-gold"></span><h3 class="mt-2 font-serif text-lg font-bold">1935</h3><p class="text-sm text-ink/75">Menikah dan menjadi bagian dari kisah seni Bali</p></div>
        </div>
    </section>

    <section class="mx-auto grid max-w-7xl items-center gap-7 px-6 py-2 lg:grid-cols-2 lg:px-12">
        <img src="{{ asset('images/hero-ni-pollok.png') }}" alt="Para penari Bali tampil bersama di panggung" class="h-52 w-full rounded-2xl object-cover sm:h-60">
        <div>
            <span class="garis-emas"></span>
            <h2 class="font-serif text-2xl font-semibold md:text-3xl">Warisan Tari Legong Kelandis</h2>
            <p class="mt-3 text-sm leading-relaxed text-ink/80">Ni Pollok dikenal sebagai pelestari dan pembawa kejayaan tari Legong Keraton Lasem dengan gaya klasik Kelandis. Lewat gerak yang anggun, ekspresi yang mendalam, serta iringan gamelan yang khas, ia telah memberikan warisan berharga bagi dunia seni Bali.</p>
            <p class="mt-3 text-sm leading-relaxed text-ink/80">Kini, warisan tersebut terus dijaga dan dihidupkan oleh Komunitas Seni Ni Pollok, agar tetap dikenal dan dicintai oleh generasi muda.</p>
        </div>
    </section>

    <section class="mx-auto grid max-w-7xl items-center gap-7 px-6 py-8 lg:grid-cols-2 lg:px-12">
        <div>
            <span class="garis-emas"></span>
            <h2 class="font-serif text-2xl font-semibold md:text-3xl">Komunitas Seni Ni Pollok Hari Ini</h2>
            <p class="mt-3 text-sm leading-relaxed text-ink/80">Komunitas Seni Ni Pollok merupakan wadah bagi para penari, seniman, dan pecinta seni Bali yang berakar di Banjar Kelandis, Desa Sumerta Kauh, Denpasar. Komunitas ini berkomitmen untuk menghidupkan kembali tradisi tari Legong Kelandis melalui latihan, pementasan, dan kegiatan kesenian lainnya.</p>
        </div>
        <img src="{{ asset('images/wayang-puppets.jpg') }}" alt="Kegiatan seni dan budaya bersama komunitas" class="h-52 w-full rounded-2xl object-cover sm:h-60">
    </section>

    <section class="mx-auto grid max-w-7xl gap-3 px-6 pb-8 sm:grid-cols-3 lg:px-12">
        <article class="flex items-center gap-4 rounded-2xl border border-peach bg-white/40 p-4 shadow-sm">
            <span class="text-3xl text-gold" aria-hidden="true">✦</span><div><h3 class="font-semibold">Latihan &amp; Pembelajaran</h3><p class="mt-1 text-sm text-ink/75">Membina generasi muda dalam mempelajari tari klasik Bali.</p></div>
        </article>
        <article class="flex items-center gap-4 rounded-2xl border border-peach bg-white/40 p-4 shadow-sm">
            <span class="text-3xl text-gold" aria-hidden="true">♬</span><div><h3 class="font-semibold">Pementasan Budaya</h3><p class="mt-1 text-sm text-ink/75">Menampilkan karya seni untuk melestarikan budaya Bali.</p></div>
        </article>
        <article class="flex items-center gap-4 rounded-2xl border border-peach bg-white/40 p-4 shadow-sm">
            <span class="text-3xl text-gold" aria-hidden="true">✺</span><div><h3 class="font-semibold">Regenerasi Seniman</h3><p class="mt-1 text-sm text-ink/75">Menyiapkan penerus seni tari untuk masa depan.</p></div>
        </article>
    </section>

    <section class="mx-auto max-w-7xl px-6 pb-1 lg:px-12">
        <div class="rounded-2xl bg-ink px-6 py-6 text-center text-white sm:px-10">
            <h2 class="font-serif text-2xl font-semibold md:text-3xl">Warisan yang Terus Hidup</h2>
            <p class="mt-1 text-sm text-white/85">Mari bersama menjaga dan melestarikan seni tari Bali, untuk generasi yang akan datang.</p>
            <a href="{{ route('events.index') }}" class="btn btn-cream mt-4 !px-5 !py-2 text-xs">Jelajahi Kegiatan</a>
        </div>
    </section>
</div>
@endsection
