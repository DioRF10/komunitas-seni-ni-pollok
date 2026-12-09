@extends('layouts.public')
@section('title', 'Daftar Anggota - Ni Pollok')
@section('hero')
<section class="mx-auto max-w-7xl px-5 pb-8 pt-28 sm:px-6 lg:px-12 lg:pt-36">
    <span class="mb-4 block h-0.5 w-12 bg-gold"></span>
    <h1 class="font-serif text-4xl font-bold text-ink sm:text-5xl">Daftar Anggota</h1>
    <p class="mt-3 text-ink/65">Bergabunglah bersama Komunitas Seni Ni Pollok dan lestarikan seni budaya Bali.</p>
</section>
@endsection
@section('content')
<section class="mx-auto max-w-7xl px-5 pb-16 sm:px-6 lg:px-12" x-data="{
    step: {{ $errors->has('persetujuan_aturan') || $errors->has('persetujuan_data_pribadi') ? 3 : ($errors->has('minat_seni') || $errors->has('alasan_bergabung') ? 2 : 1) }},
    availabilityUrl: @js(route('register.availability', [], false)),
    availability: { email: null, no_whatsapp: null },
    availabilityMessages: { email: '', no_whatsapp: '' },
    checkingAvailability: false,
    passwordMismatchState: false,
    resetAvailability(field, input) {
        this.availability[field] = null;
        this.availabilityMessages[field] = '';
        input.setCustomValidity('');
    },
    async checkAvailability(field, form) {
        const input = form.querySelector('[name=' + field + ']');
        const value = input.value.trim();
        input.setCustomValidity('');
        this.availability[field] = null;
        this.availabilityMessages[field] = '';
        if (!value) return false;

        if (field === 'email' && !input.checkValidity()) {
            this.availabilityMessages.email = 'Format email tidak valid.';
            return false;
        }

        if (field === 'no_whatsapp') {
            const digits = value.replace(/\D/g, '');
            const normalized = digits.startsWith('0') ? '62' + digits.slice(1) : digits;
            if (!/^628\d{8,12}$/.test(normalized)) {
                input.setCustomValidity('Format nomor WhatsApp tidak valid. Gunakan nomor Indonesia, misalnya 081234567890.');
                this.availabilityMessages.no_whatsapp = 'Format nomor WhatsApp tidak valid.';
                return false;
            }
        }

        this.availabilityMessages[field] = 'Memeriksa ketersediaan…';
        try {
            const url = new URL(this.availabilityUrl, window.location.origin);
            url.searchParams.set('field', field);
            url.searchParams.set('value', value);
            const response = await fetch(url, { headers: { Accept: 'application/json' } });
            if (!response.ok) throw new Error('Pemeriksaan gagal');
            const result = await response.json();
            if (input.value.trim() !== value) return null;
            this.availability[field] = result.available;
            this.availabilityMessages[field] = result.available ? 'Belum digunakan.' : (field === 'email' ? 'Email sudah digunakan.' : 'Nomor WhatsApp sudah digunakan.');
            input.setCustomValidity(result.available ? '' : this.availabilityMessages[field]);
            return result.available;
        } catch {
            this.availabilityMessages[field] = 'Belum bisa memeriksa. Coba lagi sebentar.';
            return null;
        }
    },
    validatePasswordConfirmation(form) {
        const password = form.querySelector('[name=password]');
        const confirmation = form.querySelector('[name=password_confirmation]');
        this.passwordMismatchState = confirmation.value.length > 0 && password.value !== confirmation.value;
        confirmation.setCustomValidity(this.passwordMismatchState ? 'Kata sandi dan ulangi kata sandi harus sama.' : '');
    },
    async continueStep(button) {
        const form = button.closest('form');
        if (this.step === 1) {
            this.validatePasswordConfirmation(form);
            const personalPanel = [...form.querySelectorAll('[data-step]')].find(panel => panel.dataset.step === '1');
            const personalInvalid = [...personalPanel.querySelectorAll('input, select, textarea')].find(field => !field.checkValidity());
            if (personalInvalid) {
                personalInvalid.reportValidity();
                return;
            }
            this.checkingAvailability = true;
            let results;
            try {
                results = await Promise.all([
                    this.checkAvailability('email', form),
                    this.checkAvailability('no_whatsapp', form)
                ]);
            } finally {
                this.checkingAvailability = false;
            }
            if (results.some(result => result === false)) {
                const invalid = ['email', 'no_whatsapp']
                    .map(name => form.querySelector('[name=' + name + ']'))
                    .find(field => !field.checkValidity());
                invalid?.reportValidity();
                return;
            }
        }

        const panel = [...form.querySelectorAll('[data-step]')].find(panel => panel.dataset.step === String(this.step));
        const invalid = [...panel.querySelectorAll('input, select, textarea')].find(field => !field.checkValidity());
        if (invalid) {
            invalid.reportValidity();
            return;
        }

        this.step++;
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
}">
    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-bata/20 bg-bata/5 px-5 py-4 text-sm text-bata" role="alert">
            <p class="font-semibold">Periksa kembali data pendaftaran Anda.</p>
            <ul class="mt-1 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    <form x-ref="registrationForm" method="POST" action="{{ route('register') }}" class="rounded-2xl border border-ink/10 bg-white/70 p-5 shadow-sm sm:p-8 lg:p-9" novalidate @submit.prevent="if (step !== 3) return; validatePasswordConfirmation($el); const invalid = [...$el.querySelectorAll('input, select, textarea')].find(field => !field.checkValidity()); if (invalid) { step = invalid.name.startsWith('persetujuan') ? 3 : (['minat_seni', 'alasan_bergabung'].includes(invalid.name) ? 2 : 1); $nextTick(() => invalid.reportValidity()); return; } $el.submit()">
        @csrf
        <ol class="mb-10 grid gap-5 sm:grid-cols-3" aria-label="Tahapan pendaftaran">
            @foreach ([1 => ['Data Pribadi', '9 data'], 2 => ['Data Keanggotaan', '2 data'], 3 => ['Persetujuan', '2 persetujuan']] as $number => [$label, $detail])
                <li class="flex items-center gap-3">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full font-bold" :class="step >= {{ $number }} ? 'bg-ink text-white' : 'bg-peach/60 text-ink'">
                        <template x-if="step > {{ $number }}"><svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/></svg></template>
                        <template x-if="step <= {{ $number }}"><span>{{ $number }}</span></template>
                    </span>
                    <span><strong class="block text-sm text-ink">{{ $label }}</strong><small class="text-ink/55">{{ $detail }}</small></span>
                    @if ($number < 3)<span class="hidden h-px flex-1 bg-gold/60 sm:block"></span>@endif
                </li>
            @endforeach
        </ol>

        <section x-show="step === 1" x-cloak data-step="1" aria-labelledby="step-one-title">
            <h2 id="step-one-title" class="font-serif text-2xl font-semibold text-ink">Data Pribadi</h2>
            <p class="mb-6 mt-2 text-sm text-ink/65">Mohon lengkapi data diri Anda dengan benar.</p>
            <div class="grid gap-x-7 gap-y-5 md:grid-cols-2">
                <x-input name="nama_lengkap" label="Nama Lengkap" required />
                <x-input name="tempat_lahir" label="Tempat Lahir" required />
                <x-input name="tanggal_lahir" label="Tanggal Lahir" type="date" required />
                <x-select name="jenis_kelamin" label="Jenis Kelamin" :options="['laki_laki' => 'Laki-laki', 'perempuan' => 'Perempuan']" kosong="Pilih jenis kelamin" required />
                <x-textarea name="alamat" label="Alamat Lengkap" rows="3" required />
                <div>
                    <x-input name="no_whatsapp" label="Nomor WhatsApp" placeholder="08xxxxxxxxxx" x-on:input="resetAvailability('no_whatsapp', $el)" required />
                    <p class="mt-1.5 text-xs text-ink/60">Satu nomor WhatsApp hanya dapat digunakan untuk satu akun anggota.</p>
                    <p class="mt-1 text-xs" :class="availability.no_whatsapp === true ? 'text-green-700' : 'text-bata'" x-show="availabilityMessages.no_whatsapp" x-text="availabilityMessages.no_whatsapp" aria-live="polite"></p>
                </div>
                <div>
                    <x-input name="email" label="Email" type="email" x-on:input="resetAvailability('email', $el)" required />
                    <p class="mt-1 text-xs" :class="availability.email === true ? 'text-green-700' : 'text-bata'" x-show="availabilityMessages.email" x-text="availabilityMessages.email" aria-live="polite"></p>
                </div>
                <div>
                    <x-input name="password" label="Kata Sandi" type="password" minlength="8" x-on:input="validatePasswordConfirmation($el.closest('form'))" required autocomplete="new-password" />
                    <p class="mt-1.5 text-xs text-ink/60">Gunakan minimal 8 karakter. Pilih kata sandi yang sulit ditebak.</p>
                </div>
                <div>
                    <x-input name="password_confirmation" label="Ulangi Kata Sandi" type="password" minlength="8" x-on:input="validatePasswordConfirmation($el.closest('form'))" required autocomplete="new-password" />
                    <p class="mt-1.5 text-xs text-bata" x-show="passwordMismatchState" x-text="'Kata sandi dan ulangi kata sandi harus sama.'" aria-live="polite"></p>
                </div>
            </div>
        </section>

        <section x-show="step === 2" x-cloak data-step="2" aria-labelledby="step-two-title">
            <h2 id="step-two-title" class="font-serif text-2xl font-semibold text-ink">Data Keanggotaan</h2>
            <p class="mb-6 mt-2 text-sm text-ink/65">Lengkapi informasi berikut untuk melanjutkan pendaftaran.</p>
            <div class="space-y-5">
                <x-select name="minat_seni" label="Bidang Seni yang Diminati" :options="['tari' => 'Seni Tari', 'tabuh' => 'Seni Tabuh', 'tembang' => 'Seni Tembang', 'seni_rupa' => 'Seni Rupa', 'lainnya' => 'Lainnya']" kosong="Pilih bidang seni" required />
                <x-textarea name="alasan_bergabung" label="Alasan Bergabung" rows="4" placeholder="Ceritakan alasan Anda bergabung dengan Ni Pollok..." required maxlength="2000" />
            </div>
        </section>

        <section x-show="step === 3" x-cloak data-step="3" aria-labelledby="step-three-title">
            <h2 id="step-three-title" class="font-serif text-2xl font-semibold text-ink">Persetujuan</h2>
            <p class="mb-6 mt-2 text-sm text-ink/65">Mohon baca dan setujui persyaratan berikut sebelum melanjutkan pendaftaran.</p>
            <div class="space-y-4">
                <label class="flex cursor-pointer items-center gap-4 rounded-2xl bg-peach/35 p-5 sm:p-6">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full text-ink" aria-hidden="true"><svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l5 5v13H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm7 0v5h5M9 13h6m-6 4h6"/></svg></span>
                    <span class="flex-1"><strong class="block text-ink">Persetujuan Aturan Komunitas</strong><small class="mt-1 block text-ink/65">Saya menyetujui dan bersedia mematuhi seluruh aturan dan ketentuan yang berlaku di Komunitas Seni Ni Pollok.</small></span>
                    <span class="flex shrink-0 items-center gap-2 text-sm"><input class="h-5 w-5 accent-ink" type="checkbox" name="persetujuan_aturan" value="1" required @checked(old('persetujuan_aturan'))> <span>Saya setuju <b class="text-bata">*</b></span></span>
                </label>
                <label class="flex cursor-pointer items-center gap-4 rounded-2xl bg-peach/35 p-5 sm:p-6">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full text-ink" aria-hidden="true"><svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m12 3 8 3v5c0 5-3.5 8-8 10-4.5-2-8-5-8-10V6l8-3Zm-3 9 2 2 4-4"/></svg></span>
                    <span class="flex-1"><strong class="block text-ink">Persetujuan Penggunaan Data Pribadi</strong><small class="mt-1 block text-ink/65">Saya menyetujui bahwa data pribadi yang saya berikan akan digunakan oleh Komunitas Seni Ni Pollok hanya untuk keperluan administrasi dan kegiatan komunitas.</small></span>
                    <span class="flex shrink-0 items-center gap-2 text-sm"><input class="h-5 w-5 accent-ink" type="checkbox" name="persetujuan_data_pribadi" value="1" required @checked(old('persetujuan_data_pribadi'))> <span>Saya setuju <b class="text-bata">*</b></span></span>
                </label>
            </div>
        </section>

        <div class="mt-8 flex items-center justify-between gap-4">
            <button type="button" x-show="step > 1" @click="step--" class="btn btn-outline min-w-32">Kembali</button>
            <a x-show="step === 1" href="{{ route('home') }}" class="btn btn-outline min-w-32">Batal</a>
            <button type="button" x-show="step < 3" x-on:click="continueStep($el)" x-bind:disabled="checkingAvailability" class="btn btn-primary min-w-40 disabled:cursor-wait disabled:opacity-60"><span x-show="!checkingAvailability">Selanjutnya</span><span x-show="checkingAvailability">Memeriksa…</span></button>
            <button type="submit" x-show="step === 3" class="btn btn-primary min-w-52">Kirim Pendaftaran</button>
        </div>
    </form>
    <p class="mt-5 text-center text-sm text-ink/70">Sudah punya akun? <button type="button" class="font-semibold text-ink underline" @click="loginModalOpen = true">Masuk</button></p>
</section>
@endsection
