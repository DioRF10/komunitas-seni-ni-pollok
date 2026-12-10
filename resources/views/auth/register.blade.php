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
    agreementModal: null,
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
                <div class="flex flex-col gap-4 rounded-2xl bg-peach/35 p-5 sm:flex-row sm:items-center sm:p-6">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full text-ink" aria-hidden="true"><svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l5 5v13H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm7 0v5h5M9 13h6m-6 4h6"/></svg></span>
                    <div class="flex-1"><strong class="block text-ink">Persetujuan Aturan Komunitas</strong><small class="mt-1 block text-ink/65">Mohon baca isi persetujuan sebelum menyetujui.</small><button type="button" @click="agreementModal = 'aturan'" class="mt-2 text-sm font-semibold text-ink underline underline-offset-4">Lihat isi persetujuan</button></div>
                    <label class="flex shrink-0 cursor-pointer items-center gap-2 text-sm"><input class="h-5 w-5 accent-ink" type="checkbox" name="persetujuan_aturan" value="1" required @checked(old('persetujuan_aturan'))> <span>Saya setuju <b class="text-bata">*</b></span></label>
                </div>
                <div class="flex flex-col gap-4 rounded-2xl bg-peach/35 p-5 sm:flex-row sm:items-center sm:p-6">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full text-ink" aria-hidden="true"><svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m12 3 8 3v5c0 5-3.5 8-8 10-4.5-2-8-5-8-10V6l8-3Zm-3 9 2 2 4-4"/></svg></span>
                    <div class="flex-1"><strong class="block text-ink">Persetujuan Penggunaan Data Pribadi</strong><small class="mt-1 block text-ink/65">Mohon baca isi persetujuan sebelum menyetujui.</small><button type="button" @click="agreementModal = 'data_pribadi'" class="mt-2 text-sm font-semibold text-ink underline underline-offset-4">Lihat isi persetujuan</button></div>
                    <label class="flex shrink-0 cursor-pointer items-center gap-2 text-sm"><input class="h-5 w-5 accent-ink" type="checkbox" name="persetujuan_data_pribadi" value="1" required @checked(old('persetujuan_data_pribadi'))> <span>Saya setuju <b class="text-bata">*</b></span></label>
                </div>
            </div>
        </section>

        <div class="mt-8 flex items-center justify-between gap-4">
            <button type="button" x-show="step > 1" @click="step--" class="btn btn-outline min-w-32">Kembali</button>
            <a x-show="step === 1" href="{{ route('home') }}" class="btn btn-outline min-w-32">Batal</a>
            <button type="button" x-show="step < 3" x-on:click="continueStep($el)" x-bind:disabled="checkingAvailability" class="btn btn-primary min-w-40 disabled:cursor-wait disabled:opacity-60"><span x-show="!checkingAvailability">Selanjutnya</span><span x-show="checkingAvailability">Memeriksa…</span></button>
            <button type="submit" x-show="step === 3" class="btn btn-primary min-w-52">Kirim Pendaftaran</button>
        </div>
    </form>
    <div x-show="agreementModal !== null" x-cloak x-transition.opacity @click.self="agreementModal = null" @keydown.escape.window="agreementModal = null" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-ink/55 p-4 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="agreement-modal-title">
        <div class="relative my-auto max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-3xl bg-cream p-6 shadow-2xl sm:p-8">
            <button type="button" @click="agreementModal = null" aria-label="Tutup isi persetujuan" class="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-full text-ink/70 transition hover:bg-ink/5 hover:text-ink">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18"/></svg>
            </button>
            <h3 id="agreement-modal-title" class="pr-10 font-serif text-2xl font-semibold text-ink" x-text="agreementModal === 'aturan' ? 'Persetujuan Aturan Komunitas' : 'Persetujuan Penggunaan Data Pribadi'"></h3>
            <div class="mt-5 space-y-5 text-sm leading-relaxed text-ink/75">
                <article x-show="agreementModal === 'data_pribadi'">
                    <p class="italic text-ink/60">Mohon baca isi persetujuan sebelum menyetujui.</p>
                    <ol class="mt-4 list-decimal space-y-0 pl-6 marker:font-semibold marker:text-ink">
                        <li><strong class="text-ink">Data yang dikumpulkan.</strong> Nama lengkap, tempat dan tanggal lahir, jenis kelamin, alamat, nomor WhatsApp, email, bidang seni yang diminati, dan alasan bergabung. Selama saya menjadi anggota, sistem juga mencatat data kehadiran dan riwayat iuran saya.</li>
                        <li><strong class="text-ink">Tujuan penggunaan.</strong> Data saya digunakan hanya untuk:
                            <ol class="mt-2 list-[lower-alpha] space-y-0 pl-6 font-normal marker:text-ink/70">
                                <li>mengelola keanggotaan dan menghubungi saya terkait kegiatan komunitas;</li>
                                <li>mengelola iuran, kehadiran, dan jadwal latihan;</li>
                                <li>mencatat keterlibatan saya dalam acara dan penampilan;</li>
                                <li>membuat laporan internal komunitas.</li>
                            </ol>
                        </li>
                        <li><strong class="text-ink">Siapa yang dapat mengakses.</strong> Data pribadi saya hanya dapat dilihat oleh pengurus. Anggota lain tidak dapat melihat data pribadi saya. Anggota hanya melihat ringkasan keuangan komunitas tanpa rincian pembayaran perorangan. Data saya tidak dijual atau diberikan kepada pihak lain, kecuali untuk memenuhi ketentuan hukum yang berlaku.</li>
                        <li><strong class="text-ink">Dokumentasi foto dan video.</strong> Saya menyetujui foto atau video kegiatan yang memuat saya ditampilkan pada website dan media sosial Komunitas Seni Ni Pollok sebagai dokumentasi dan publikasi kegiatan. Jika saya keberatan terhadap dokumentasi tertentu, saya dapat meminta pengurus untuk menurunkannya.</li>
                        <li><strong class="text-ink">Penyimpanan dan keamanan.</strong> Data disimpan pada sistem informasi komunitas. Kata sandi saya disimpan dalam bentuk terenkripsi, dan akses ke data dibatasi sesuai peran pengguna.</li>
                        <li><strong class="text-ink">Jangka waktu.</strong> Data saya disimpan selama saya menjadi anggota. Setelah saya berhenti, data saya dinonaktifkan di sistem dan dihapus apabila saya memintanya.</li>
                        <li><strong class="text-ink">Hak saya.</strong> Saya dapat meminta pengurus untuk melihat, memperbaiki, atau menghapus data saya, serta menarik persetujuan ini kapan saja, dengan konsekuensi keanggotaan saya dapat tidak dilanjutkan. Permintaan disampaikan kepada pengurus melalui nomor WhatsApp resmi komunitas yang tercantum pada halaman Kontak website.</li>
                        <li><strong class="text-ink">Usia.</strong> Saya menyatakan telah berusia minimal 18 tahun.</li>
                    </ol>
                </article>
                <article x-show="agreementModal === 'aturan'">
                    <p class="italic text-ink/60">Mohon baca isi persetujuan sebelum menyetujui.</p>
                    <p>Dengan mendaftar sebagai anggota Komunitas Seni Ni Pollok, saya bersedia mematuhi aturan berikut:</p>
                    <ol class="mt-4 list-decimal space-y-0 pl-6 marker:font-semibold marker:text-ink">
                        <li><strong class="text-ink">Data, usia, dan akun.</strong> Saya berusia minimal 18 tahun. Data yang saya isi pada pendaftaran adalah benar dan sesuai identitas saya. Akun saya bersifat pribadi dan tidak saya pinjamkan kepada orang lain.</li>
                        <li><strong class="text-ink">Latihan dan kegiatan.</strong> Saya berusaha hadir pada latihan dan kegiatan sesuai jadwal yang ditetapkan pengurus. Jika berhalangan, saya memberi tahu pengurus melalui fitur pemberitahuan di sistem sebelum kegiatan dimulai.</li>
                        <li><strong class="text-ink">Penjadwalan latihan.</strong> Saya mengisi ketersediaan hari latihan dengan jujur dan memperbaruinya jika kesibukan saya berubah. Saya memahami bahwa pengurus menetapkan jadwal latihan dengan mengutamakan hari yang dapat diikuti oleh paling banyak anggota, sehingga jadwal tersebut belum tentu sesuai dengan ketersediaan setiap anggota. Jika saya tidak dapat mengikuti jadwal yang ditetapkan, saya menyampaikannya kepada pengurus, dengan ketentuan:
                            <ol class="mt-2 list-[lower-alpha] space-y-0 pl-6 font-normal marker:text-ink/70">
                                <li>ketidakhadiran yang diberitahukan melalui sistem dicatat sebagai izin dan tidak dianggap pelanggaran;</li>
                                <li>apabila saya tidak dapat mengikuti jadwal latihan secara terus-menerus, pengurus akan membicarakannya secara musyawarah bersama saya, dan keanggotaan saya tidak otomatis dinonaktifkan.</li>
                            </ol>
                        </li>
                        <li><strong class="text-ink">Iuran.</strong> Saya membayar iuran anggota setiap bulan sesuai nominal yang ditetapkan pengurus, secara tunai atau transfer bank. Untuk transfer, saya mengunggah bukti pembayaran melalui sistem.</li>
                        <li><strong class="text-ink">Sikap dan etika.</strong> Saya menghormati sesama anggota, pengurus, dan pelatih, serta menjaga nama baik komunitas, baik saat kegiatan maupun di luar kegiatan.</li>
                        <li><strong class="text-ink">Budaya dan perlengkapan.</strong> Saya menghormati nilai adat dan budaya Bali dalam setiap latihan dan penampilan, serta menjaga perlengkapan, kostum, dan sarana milik komunitas.</li>
                        <li><strong class="text-ink">Penampilan.</strong> Jika saya terlibat dalam suatu acara atau penampilan, saya mengikuti arahan pengurus dan berkomitmen mengikuti persiapan hingga acara selesai.</li>
                        <li><strong class="text-ink">Dokumentasi.</strong> Saya memahami bahwa kegiatan dapat didokumentasikan dalam bentuk foto atau video sebagaimana dijelaskan pada persetujuan penggunaan data pribadi.</li>
                        <li><strong class="text-ink">Pelanggaran.</strong> Pelanggaran terhadap aturan ini dibicarakan oleh pengurus secara musyawarah. Apabila tidak ada perbaikan, pengurus dapat menonaktifkan keanggotaan. Ketidakhadiran sebagaimana diatur pada butir 3 bukan merupakan pelanggaran.</li>
                        <li><strong class="text-ink">Perubahan aturan.</strong> Pengurus dapat memperbarui aturan ini, dan perubahannya diumumkan kepada anggota.</li>
                        <li><strong class="text-ink">Pengunduran diri.</strong> Jika ingin berhenti menjadi anggota, saya menyampaikannya kepada pengurus.</li>
                    </ol>
                </article>
            </div>
            <button type="button" @click="agreementModal = null" class="btn btn-primary mt-6 w-full sm:w-auto">Tutup</button>
        </div>
    </div>
    <p class="mt-5 text-center text-sm text-ink/70">Sudah punya akun? <button type="button" class="font-semibold text-ink underline" @click="loginModalOpen = true">Masuk</button></p>
</section>
@endsection
