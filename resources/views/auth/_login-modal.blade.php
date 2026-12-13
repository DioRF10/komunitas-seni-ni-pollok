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
            <div x-data="{ showPassword: false }">
                <label for="login-modal-password" class="mb-1 block text-sm font-medium text-ink">Kata sandi</label>
                <div class="relative">
                    <input id="login-modal-password" name="password" :type="showPassword ? 'text' : 'password'" required autocomplete="current-password" class="w-full rounded-xl border border-ink/20 bg-white px-4 py-2.5 pr-12 text-sm outline-none focus:border-gold focus:ring-2 focus:ring-gold/30">
                    <button type="button" @click="showPassword = !showPassword" :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'" :aria-pressed="showPassword.toString()" class="absolute inset-y-0 right-0 flex items-center px-4 text-ink/60 hover:text-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold" aria-controls="login-modal-password">
                        <svg x-show="!showPassword" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        <svg x-show="showPassword" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path stroke-linecap="round" stroke-linejoin="round" d="M9.9 5.2A9.8 9.8 0 0 1 12 5c6 0 9.5 7 9.5 7a16 16 0 0 1-3 3.8M6.2 6.2C3.8 7.8 2.5 12 2.5 12s3.5 7 9.5 7c1.2 0 2.3-.3 3.3-.8"/></svg>
                    </button>
                </div>
                @error('password')<p class="mt-1 text-xs text-bata">{{ $message }}</p>@enderror
            </div>
            <label class="flex items-center gap-2 text-sm text-ink/75"><input type="checkbox" name="remember" class="rounded"> Ingat saya</label>
            <button class="btn btn-primary w-full">Masuk</button>
        </form>
        <p class="mt-4 text-center text-sm text-ink/70">Belum menjadi anggota? <a class="font-semibold text-ink underline" href="{{ route('register') }}">Daftar sekarang</a></p>
    </div>
</div>
