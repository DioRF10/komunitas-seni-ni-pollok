<div x-show="loginModalOpen" x-cloak @click.self="loginModalOpen = false" @keydown.escape.window="loginModalOpen = false" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-ink/55 p-4 backdrop-blur-[2px]" role="dialog" aria-modal="true" aria-labelledby="login-modal-title">
    <div class="relative my-auto max-h-[90vh] w-full max-w-sm overflow-y-auto rounded-3xl bg-cream p-5 shadow-2xl ring-1 ring-white/50 sm:p-6">
        <button type="button" @click="loginModalOpen = false" aria-label="Tutup form masuk" class="absolute right-5 top-5 flex h-9 w-9 items-center justify-center rounded-full text-ink/70 transition hover:bg-ink/5 hover:text-ink">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18"/></svg>
        </button>
        <div class="mb-4 text-center">
            <img src="{{ asset('images/logo.png') }}" alt="Ni Pollok" class="mx-auto h-14 w-auto max-w-[210px] object-contain">
            <h2 id="login-modal-title" class="mt-2 text-xl font-bold text-ink">Masuk ke Akun Anda</h2>
        </div>
        <x-alert />
        <form method="POST" action="{{ route('login') }}" class="space-y-2.5">
            @csrf
            <x-input name="email" label="Email" type="email" required autofocus />
            <x-input name="password" label="Kata sandi" type="password" required autocomplete="current-password" />
            <label class="flex items-center gap-2 text-sm text-ink/75"><input type="checkbox" name="remember" class="rounded"> Ingat saya</label>
            <button class="btn btn-primary w-full">Masuk</button>
        </form>
        <p class="mt-4 text-center text-sm text-ink/70">Belum menjadi anggota? <a class="font-semibold text-ink underline" href="{{ route('register') }}">Daftar sekarang</a></p>
    </div>
</div>
