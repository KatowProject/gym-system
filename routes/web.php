<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('authmiddleware');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit')->middleware('authmiddleware');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register')->middleware('authmiddleware');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit')->middleware('authmiddleware');

// Profile - Accessible for all authenticated users
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [AuthController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
});

Route::middleware(['auth'])->group(function () {
    Route::group(['prefix' => 'admin', 'middleware' => 'admin', 'as' => 'admin.'], function () {
        Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

        // Member Routes
        Route::resource('members', App\Http\Controllers\Admin\MemberController::class);
        Route::get('/members/kabupaten/{provinsi_id}', [App\Http\Controllers\Admin\MemberController::class, 'getKabupatenByProvinsi'])->name('members.kabupaten');
        Route::get('/members/kecamatan/{kabupaten_id}', [App\Http\Controllers\Admin\MemberController::class, 'getKecamatanByKabupaten'])->name('members.kecamatan');

        // Instruktur Routes
        Route::resource('instrukturs', App\Http\Controllers\Admin\InstrukturController::class);

        // Jadwal Routes
        Route::resource('jadwals', App\Http\Controllers\Admin\JadwalController::class);

        // Paket Gym Routes
        Route::resource('paket-gyms', App\Http\Controllers\Admin\PaketGymController::class);

        // Export Routes
        Route::get('/exports', [App\Http\Controllers\Admin\ExportController::class, 'index'])->name('exports.index');
        Route::get('/export/members', [App\Http\Controllers\Admin\ExportController::class, 'exportMembers'])->name('export.members');
        Route::get('/export/instrukturs', [App\Http\Controllers\Admin\ExportController::class, 'exportInstrukturs'])->name('export.instrukturs');
        Route::get('/export/jadwals', [App\Http\Controllers\Admin\ExportController::class, 'exportJadwals'])->name('export.jadwals');
        Route::get('/export/paket-gyms', [App\Http\Controllers\Admin\ExportController::class, 'exportPaketGyms'])->name('export.paket-gyms');

        // Print Routes
        Route::get('/print/members', [App\Http\Controllers\Admin\PrintController::class, 'printMembers'])->name('print.members');
        Route::get('/print/instrukturs', [App\Http\Controllers\Admin\PrintController::class, 'printInstrukturs'])->name('print.instrukturs');
        Route::get('/print/jadwals', [App\Http\Controllers\Admin\PrintController::class, 'printJadwals'])->name('print.jadwals');
        Route::get('/print/paket-gyms', [App\Http\Controllers\Admin\PrintController::class, 'printPaketGyms'])->name('print.paket-gyms');

        // Master Data Routes
        Route::resource('provinsis', App\Http\Controllers\Admin\ProvinsiController::class);
        Route::resource('kabupatens', App\Http\Controllers\Admin\KabupatenController::class);
        Route::resource('kecamatans', App\Http\Controllers\Admin\KecamatanController::class);
        Route::get('/kecamatans/kabupaten/{provinsi_id}', [App\Http\Controllers\Admin\KecamatanController::class, 'getKabupatenByProvinsi'])->name('kecamatans.kabupaten');
    });

    Route::group(['prefix' => 'user', 'as' => 'user.'], function () {
        Route::get('/dashboard', [App\Http\Controllers\User\UserController::class, 'dashboard'])->name('dashboard');

        // Profile & Data Diri
        Route::get('/profile', [App\Http\Controllers\User\ProfileController::class, 'index'])->name('profile.index');
        Route::put('/profile', [App\Http\Controllers\User\ProfileController::class, 'update'])->name('profile.update');
        Route::get('/profile/kabupaten/{provinsi_id}', [App\Http\Controllers\User\ProfileController::class, 'getKabupatenByProvinsi'])->name('profile.kabupaten');
        Route::get('/profile/kecamatan/{kabupaten_id}', [App\Http\Controllers\User\ProfileController::class, 'getKecamatanByKabupaten'])->name('profile.kecamatan');
        Route::get('/profile/export', [App\Http\Controllers\User\ProfileController::class, 'exportData'])->name('profile.export');

        // Paket Gym
        Route::get('/paket', [App\Http\Controllers\User\PaketController::class, 'index'])->name('paket.index');
        Route::post('/paket/{paketGym}/subscribe', [App\Http\Controllers\User\PaketController::class, 'subscribe'])->name('paket.subscribe');

        // Jadwal & Instruktur
        Route::get('/jadwal', [App\Http\Controllers\User\UserController::class, 'jadwal'])->name('jadwal');
        Route::get('/instruktur', [App\Http\Controllers\User\UserController::class, 'instruktur'])->name('instruktur');
    });
});
