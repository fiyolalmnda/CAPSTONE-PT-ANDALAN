<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CrewingExecutiveController;
use App\Http\Controllers\CrewingManagerController;
use App\Http\Controllers\HeadSupportController;
use App\Http\Controllers\KruKapalController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\StaffCrewingController;
use App\Http\Controllers\SuperAdminController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public & Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/', fn() => redirect()->route('login'))->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/forgot-password', [AuthController::class, 'resetPassword'])->name('password.reset.self');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Web Notifications API (semua role terautentikasi)
Route::middleware('auth')->prefix('notifikasi')->name('notifikasi.')->group(function () {
    Route::get('/', [NotifikasiController::class, 'index'])->name('index');
    Route::patch('/read-all', [NotifikasiController::class, 'markAllRead'])->name('read-all');
    Route::patch('/{notifikasi}/read', [NotifikasiController::class, 'markRead'])->name('read');
    Route::delete('/{notifikasi}', [NotifikasiController::class, 'destroy'])->name('destroy');
});

// Berkas dokumen pelaut terproteksi (inline preview atau ?download=1)
Route::middleware('auth')
    ->get('/dokumen/{dokumen}/file', [StaffCrewingController::class, 'serveDokumenFile'])
    ->name('dokumen.file');

// Default general dashboard -> arahkan ke dashboard sesuai role pengguna login
Route::middleware('auth')->get('/dashboard', function (Request $request) {
    return redirect()->route($request->user()->role?->dashboardRoute() ?? 'staff-crewing.dashboard');
})->name('dashboard');

/*
|--------------------------------------------------------------------------
| 1. Role: Staff Crewing (Plotting Roster juga dapat di-take over Crewing Manager)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:staff-crewing'])->prefix('staff-crewing')->name('staff-crewing.')->group(function () {
    Route::get('/dashboard', [StaffCrewingController::class, 'dashboard'])->name('dashboard');

    Route::get('/kru', [StaffCrewingController::class, 'kru'])->name('kru');
    Route::post('/kru', [StaffCrewingController::class, 'storeKru'])->name('kru.store');
    Route::put('/kru/{kru}', [StaffCrewingController::class, 'updateKru'])->name('kru.update');
    Route::delete('/kru/{kru}', [StaffCrewingController::class, 'destroyKru'])->name('kru.destroy');

    Route::get('/kapal', [StaffCrewingController::class, 'kapal'])->name('kapal');
    Route::post('/kapal', [StaffCrewingController::class, 'storeKapal'])->name('kapal.store');
    Route::put('/kapal/{kapal}', [StaffCrewingController::class, 'updateKapal'])->name('kapal.update');
    Route::delete('/kapal/{kapal}', [StaffCrewingController::class, 'destroyKapal'])->name('kapal.destroy');
    Route::patch('/kapal/{kapal}/toggle-status', [StaffCrewingController::class, 'toggleKapalStatus'])->name('kapal.toggle');

    Route::get('/dokumen', [StaffCrewingController::class, 'dokumen'])->name('dokumen');
    Route::post('/dokumen', [StaffCrewingController::class, 'storeDokumen'])->name('dokumen.store');

    Route::get('/laporan', fn() => redirect()->route('staff-crewing.dashboard'))->name('laporan');
});

Route::middleware(['auth', 'role:staff-crewing,crewing-manager'])->prefix('staff-crewing')->name('staff-crewing.')->group(function () {
    Route::get('/roster', [StaffCrewingController::class, 'roster'])->name('roster');
    Route::post('/roster', [StaffCrewingController::class, 'storeRoster'])->name('roster.store');
    Route::put('/roster/{crewChange}', [StaffCrewingController::class, 'updateRoster'])->name('roster.update');
    Route::patch('/roster/{crewChange}/publish', [StaffCrewingController::class, 'publishRoster'])->name('roster.publish');
    Route::delete('/roster/{crewChange}', [StaffCrewingController::class, 'destroyRoster'])->name('roster.destroy');
});

// Shortcuts
Route::middleware(['auth', 'role:staff-crewing'])->group(function () {
    Route::get('/kru', [StaffCrewingController::class, 'kru'])->name('kru.index');
    Route::get('/kapal', [StaffCrewingController::class, 'kapal'])->name('kapal.index');
    Route::get('/dokumen', [StaffCrewingController::class, 'dokumen'])->name('dokumen.index');
    Route::get('/laporan', fn() => redirect()->route('staff-crewing.dashboard'))->name('laporan.index');
});
Route::middleware(['auth', 'role:staff-crewing,crewing-manager'])
    ->get('/roster', [StaffCrewingController::class, 'roster'])
    ->name('roster.index');

/*
|--------------------------------------------------------------------------
| 2. Role: Crewing Manager
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:crewing-manager'])->prefix('crewing-manager')->name('crewing-manager.')->group(function () {
    Route::get('/dashboard', [CrewingManagerController::class, 'dashboard'])->name('dashboard');
    Route::get('/review-plotting', [CrewingManagerController::class, 'reviewPlotting'])->name('review-plotting');
    Route::post('/review-plotting/{crewChange}/approve', [CrewingManagerController::class, 'approvePlotting'])->name('review-plotting.approve');
    Route::post('/review-plotting/{crewChange}/revise', [CrewingManagerController::class, 'revisePlotting'])->name('review-plotting.revise');
    Route::get('/riwayat-review', [CrewingManagerController::class, 'riwayatReview'])->name('riwayat-review');

    // Legacy redirects
    Route::get('/persetujuan-plotting', fn() => redirect()->route('crewing-manager.review-plotting'))->name('approval');
    Route::get('/monitoring-armada', fn() => redirect()->route('crewing-manager.dashboard'))->name('armada');
    Route::get('/evaluasi-kru', fn() => redirect()->route('crewing-manager.riwayat-review'))->name('evaluasi');
});

/*
|--------------------------------------------------------------------------
| 3. Role: Kru Kapal (Pelaut)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:kru-kapal'])->prefix('kru-kapal')->name('kru-kapal.')->group(function () {
    Route::get('/dashboard', [KruKapalController::class, 'dashboard'])->name('dashboard');
    Route::get('/jadwal-penugasan', [KruKapalController::class, 'jadwal'])->name('jadwal');

    Route::get('/dokumen-saya', [KruKapalController::class, 'dokumen'])->name('dokumen');
    Route::post('/dokumen-saya', [KruKapalController::class, 'storeDokumen'])->name('dokumen.store');
    Route::put('/dokumen-saya/{dokumen}', [KruKapalController::class, 'updateDokumen'])->name('dokumen.update');
    Route::delete('/dokumen-saya/{dokumen}', [KruKapalController::class, 'destroyDokumen'])->name('dokumen.destroy');

    Route::get('/profil-pelaut', [KruKapalController::class, 'profil'])->name('profil');
    Route::put('/profil-pelaut', [KruKapalController::class, 'updateProfil'])->name('profil.update');
});

/*
|--------------------------------------------------------------------------
| 4. Role: Crewing Executive
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:crewing-executive'])->prefix('crewing-executive')->name('crewing-executive.')->group(function () {
    Route::get('/dashboard', [CrewingExecutiveController::class, 'dashboard'])->name('dashboard');
    Route::get('/plotting-kru', [CrewingExecutiveController::class, 'plottingKru'])->name('plotting-kru');

    Route::get('/surat-mutasi', [CrewingExecutiveController::class, 'suratMutasi'])->name('surat-mutasi');
    Route::post('/surat-mutasi', [CrewingExecutiveController::class, 'storeSuratMutasi'])->name('surat-mutasi.store');

    Route::get('/calling-kru', [CrewingExecutiveController::class, 'callingKru'])->name('calling-kru');
    Route::patch('/calling-kru/{calling}', [CrewingExecutiveController::class, 'updateCallingKru'])->name('calling-kru.update');

    Route::get('/riwayat-mutasi', [CrewingExecutiveController::class, 'riwayatMutasi'])->name('riwayat-mutasi');
    Route::get('/riwayat-mutasi/pdf', [CrewingExecutiveController::class, 'downloadSuratMutasiPdf'])->name('riwayat-mutasi.pdf');

    // Legacy redirects
    Route::get('/persetujuan-final', fn() => redirect()->route('crewing-executive.surat-mutasi'))->name('approval');
    Route::get('/analitik-strategis', fn() => redirect()->route('crewing-executive.calling-kru'))->name('analitik');
    Route::get('/laporan', fn() => redirect()->route('crewing-executive.riwayat-mutasi'))->name('laporan');
});

/*
|--------------------------------------------------------------------------
| 5. Role: Super Admin
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:super-admin'])->prefix('super-admin')->name('super-admin.')->group(function () {
    Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/manajemen-pengguna', [SuperAdminController::class, 'users'])->name('users');
    Route::post('/manajemen-pengguna', [SuperAdminController::class, 'storeUser'])->name('users.store');
    Route::patch('/manajemen-pengguna/{user}/toggle', [SuperAdminController::class, 'toggleUserStatus'])->name('users.toggle');
    Route::delete('/manajemen-pengguna/{user}', [SuperAdminController::class, 'destroyUser'])->name('users.destroy');

    Route::get('/log-aktivitas', [SuperAdminController::class, 'logs'])->name('logs');
    Route::get('/audit-log', fn() => redirect()->route('super-admin.logs'))->name('audit');
});

/*
|--------------------------------------------------------------------------
| 6. Role: Head of Support Service
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:head-support'])->prefix('head-support')->name('head-support.')->group(function () {
    Route::get('/dashboard', [HeadSupportController::class, 'dashboard'])->name('dashboard');
    Route::get('/monitoring-mcu', [HeadSupportController::class, 'monitoringMcu'])->name('medis');
});

Route::get('/_vercel-migrate', function (Request $request) {
    $expectedToken = (string) config('app.vercel_setup_token', '');
    $providedToken = $request->query('token');

    if ($expectedToken === '' || ! is_string($providedToken) || ! hash_equals($expectedToken, $providedToken)) {
        abort(404);
    }

    Artisan::call('migrate', ['--force' => true]);
    $migrateOutput = trim(Artisan::output());

    $seeded = false;
    $seedOutput = null;
    if ($request->boolean('seed')) {
        if (\App\Models\User::count() === 0 || $request->boolean('force_seed')) {
            Artisan::call('db:seed', ['--force' => true]);
            $seeded = true;
            $seedOutput = trim(Artisan::output());
        } else {
            $seedOutput = 'Data user sudah tersedia; seed dilewati agar tidak duplikat (tambahkan &force_seed=1 jika perlu).';
        }
    }

    return response()->json([
        'ok' => true,
        'driver' => DB::connection()->getDriverName(),
        'migrate_output' => $migrateOutput,
        'seeded' => $seeded,
        'seed_output' => $seedOutput,
        'users_count' => \App\Models\User::count(),
    ]);
})->withoutMiddleware([
    \Illuminate\Session\Middleware\StartSession::class,
    \Illuminate\View\Middleware\ShareErrorsFromSession::class,
    \Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class,
])->name('vercel.migrate');
