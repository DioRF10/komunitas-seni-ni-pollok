<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Member\MemberAreaController;
use App\Http\Controllers\Publik\HomeController;
use App\Http\Controllers\Publik\WorkshopController as PublikWorkshop;
use App\Http\Controllers\Publik\XenditWebhookController;
use Illuminate\Support\Facades\Route;

// ===== Publik (masyarakat) =====
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::view('/tentang', 'publik.tentang')->name('tentang');
Route::view('/kontak', 'publik.kontak')->name('kontak');
Route::get('/acara', [HomeController::class, 'events'])->name('events.index');
Route::get('/dokumentasi', [HomeController::class, 'galeri'])->name('galeri');

Route::get('/workshop', [PublikWorkshop::class, 'index'])->name('workshops.index');
Route::get('/workshop/pendaftaran/{externalId}/kwitansi', [PublikWorkshop::class, 'kwitansi'])->name('workshop.kwitansi');
Route::get('/workshop/pendaftaran/{externalId}', [PublikWorkshop::class, 'sukses'])->name('workshop.sukses');
Route::post('/workshop/pendaftaran/{externalId}/batal', [PublikWorkshop::class, 'cancel'])->middleware('throttle:10,1')->name('workshop.cancel');
Route::get('/workshop/{workshop}/kuota', [PublikWorkshop::class, 'kuota'])->name('workshop.kuota');
Route::get('/workshop/{workshop}', [PublikWorkshop::class, 'show'])->name('workshop.show');
Route::post('/workshop/{workshop}/daftar', [PublikWorkshop::class, 'register'])->middleware('throttle:10,1')->name('workshop.register');

Route::post('/webhook/xendit', [XenditWebhookController::class, 'handle'])->name('webhook.xendit');
Route::get('/pendaftaran/status/{member}', [AuthController::class, 'registrationStatus'])->middleware('signed')->name('register.status');

// ===== Autentikasi =====
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:6,1');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::get('/daftar/cek-ketersediaan', [AuthController::class, 'checkRegistrationAvailability'])->middleware('throttle:30,1')->name('register.availability');
    Route::post('/daftar', [AuthController::class, 'register'])->middleware('throttle:6,1');
});
Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ===== Anggota =====
Route::middleware(['auth', 'role:anggota'])->prefix('anggota')->name('member.')->group(function () {
    Route::get('/', [MemberAreaController::class, 'dashboard'])->name('dashboard');
    Route::get('/iuran', [MemberAreaController::class, 'iuran'])->name('iuran');
    Route::post('/iuran/{due}/bayar', [MemberAreaController::class, 'bayar'])->name('iuran.bayar');
    Route::get('/kegiatan', [MemberAreaController::class, 'kegiatan'])->name('kegiatan');
    Route::get('/ketersediaan-latihan', [MemberAreaController::class, 'ketersediaan'])->name('ketersediaan');
    Route::post('/ketersediaan-latihan', [MemberAreaController::class, 'simpanKetersediaan'])->name('ketersediaan.save');
    Route::post('/kegiatan/{activity}/izin', [MemberAreaController::class, 'beriIzin'])->name('kegiatan.izin');
    Route::delete('/kegiatan/{activity}/izin', [MemberAreaController::class, 'batalkanIzin'])->name('kegiatan.izin.cancel');
    Route::get('/keuangan', [MemberAreaController::class, 'keuangan'])->name('keuangan');
});

// ===== Pengurus =====
Route::middleware(['auth', 'role:pengurus'])->prefix('pengurus')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('members', Admin\MemberController::class)->except('show');
    Route::post('members/{member}/setujui', [Admin\MemberController::class, 'approve'])->name('members.approve');
    Route::post('members/{member}/tolak', [Admin\MemberController::class, 'reject'])->name('members.reject');

    Route::get('iuran', [Admin\DueController::class, 'index'])->name('dues.index');
    Route::post('iuran/buat', [Admin\DueController::class, 'generate'])->name('dues.generate');
    Route::post('iuran/{due}/tunai', [Admin\DueController::class, 'tunai'])->name('dues.tunai');
    Route::post('iuran/{due}/verifikasi', [Admin\DueController::class, 'verifikasi'])->name('dues.verifikasi');
    Route::post('iuran/{due}/tolak', [Admin\DueController::class, 'tolak'])->name('dues.tolak');
    Route::get('iuran/{due}/bukti', [Admin\DueController::class, 'bukti'])->name('dues.bukti');

    Route::get('keuangan', [Admin\TransactionController::class, 'index'])->name('finance.index');
    Route::post('keuangan', [Admin\TransactionController::class, 'store'])->name('finance.store');
    Route::delete('keuangan/{transaction}', [Admin\TransactionController::class, 'destroy'])->name('finance.destroy');

    Route::resource('kegiatan', Admin\ActivityController::class)->parameters(['kegiatan' => 'activity'])->names('activities')->except('show');
    Route::get('kegiatan/{activity}/kehadiran', [Admin\ActivityController::class, 'attendance'])->name('activities.attendance');
    Route::post('kegiatan/{activity}/kehadiran', [Admin\ActivityController::class, 'saveAttendance'])->name('activities.attendance.save');
    Route::get('kegiatan/ketersediaan-latihan', [Admin\ActivityController::class, 'availability'])->name('activities.availability');

    Route::get('workshop/verifikasi-pembayaran', [Admin\WorkshopController::class, 'verifyPayment'])->name('workshops.verify-payment');
    Route::resource('workshop', Admin\WorkshopController::class)->parameters(['workshop' => 'workshop'])->names('workshops');
    Route::post('peserta/{registration}/verifikasi', [Admin\WorkshopController::class, 'verifikasi'])->name('registrations.verifikasi');
    Route::post('peserta/{registration}/hadir', [Admin\WorkshopController::class, 'hadir'])->name('registrations.hadir');

    Route::resource('acara', Admin\EventController::class)->parameters(['acara' => 'event'])->names('events')->except('show');
    Route::resource('dokumentasi', Admin\DocumentationController::class)->parameters(['dokumentasi' => 'doc'])->names('docs')->except('show');
});
