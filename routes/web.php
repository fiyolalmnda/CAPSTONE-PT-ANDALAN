<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('landing');
})->name('home');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Default general dashboard redirect to Staff Crewing
Route::get('/dashboard', function () {
    return view('roles.staff-crewing.dashboard');
})->name('dashboard');

/*
|--------------------------------------------------------------------------
| 1. Role: Staff Crewing
|--------------------------------------------------------------------------
*/
Route::prefix('staff-crewing')->name('staff-crewing.')->group(function () {
    Route::get('/dashboard', function () {
        return view('roles.staff-crewing.dashboard');
    })->name('dashboard');

    Route::get('/kru', function () {
        return view('roles.staff-crewing.kru');
    })->name('kru');

    Route::get('/kapal', function () {
        return view('roles.staff-crewing.kapal');
    })->name('kapal');

    Route::get('/dokumen', function () {
        return view('roles.staff-crewing.dokumen');
    })->name('dokumen');

    Route::get('/roster', function () {
        return view('roles.staff-crewing.roster');
    })->name('roster');

    Route::get('/laporan', function () {
        return redirect()->route('staff-crewing.dashboard');
    })->name('laporan');
});

// Shortcuts for convenience
Route::get('/kru', function () {
    return view('roles.staff-crewing.kru'); })->name('kru.index');
Route::get('/kapal', function () {
    return view('roles.staff-crewing.kapal'); })->name('kapal.index');
Route::get('/dokumen', function () {
    return view('roles.staff-crewing.dokumen'); })->name('dokumen.index');
Route::get('/roster', function () {
    return view('roles.staff-crewing.roster'); })->name('roster.index');
Route::get('/laporan', function () {
    return redirect()->route('staff-crewing.dashboard'); })->name('laporan.index');

/*
|--------------------------------------------------------------------------
| 2. Role: Crewing Manager
|--------------------------------------------------------------------------
*/
Route::prefix('crewing-manager')->name('crewing-manager.')->group(function () {
    Route::get('/dashboard', function () {
        return view('roles.crewing-manager.dashboard');
    })->name('dashboard');

    Route::get('/review-plotting', function () {
        return view('roles.crewing-manager.review-plotting');
    })->name('review-plotting');

    Route::get('/riwayat-review', function () {
        return view('roles.crewing-manager.riwayat-review');
    })->name('riwayat-review');

    // Legacy route redirects for backward-compatibility
    Route::get('/persetujuan-plotting', function () {
        return redirect()->route('crewing-manager.review-plotting');
    })->name('approval');

    Route::get('/monitoring-armada', function () {
        return redirect()->route('crewing-manager.dashboard');
    })->name('armada');

    Route::get('/evaluasi-kru', function () {
        return redirect()->route('crewing-manager.riwayat-review');
    })->name('evaluasi');
});

/*
|--------------------------------------------------------------------------
| 3. Role: Kru Kapal (Pelaut)
|--------------------------------------------------------------------------
*/
Route::prefix('kru-kapal')->name('kru-kapal.')->group(function () {
    Route::get('/dashboard', function () {
        return view('roles.kru-kapal.dashboard');
    })->name('dashboard');

    Route::get('/jadwal-penugasan', function () {
        return view('roles.kru-kapal.jadwal-penugasan');
    })->name('jadwal');

    Route::get('/dokumen-saya', function () {
        return view('roles.kru-kapal.dokumen-saya');
    })->name('dokumen');

    Route::get('/profil-pelaut', function () {
        return view('roles.kru-kapal.profil-pelaut');
    })->name('profil');
});

/*
|--------------------------------------------------------------------------
| 4. Role: Crewing Executive
|--------------------------------------------------------------------------
*/
Route::prefix('crewing-executive')->name('crewing-executive.')->group(function () {
    Route::get('/dashboard', function () {
        return view('roles.crewing-executive.dashboard');
    })->name('dashboard');

    // 1. Informasi Plotting Kru Kapal yang diajukan Staff
    Route::get('/plotting-kru', function () {
        return view('roles.crewing-executive.plotting-kru');
    })->name('plotting-kru');

    // 2. Pembuatan Surat Mutasi
    Route::get('/surat-mutasi', function () {
        return view('roles.crewing-executive.surat-mutasi');
    })->name('surat-mutasi');

    // 3. Calling Kru Onboard via WhatsApp
    Route::get('/calling-kru', function () {
        return view('roles.crewing-executive.calling-kru');
    })->name('calling-kru');

    // 4. Riwayat Mutasi (Surat Mutasi)
    Route::get('/riwayat-mutasi', function () {
        return view('roles.crewing-executive.riwayat-mutasi');
    })->name('riwayat-mutasi');

    // Legacy route redirects for backward-compatibility
    Route::get('/persetujuan-final', function () {
        return redirect()->route('crewing-executive.surat-mutasi');
    })->name('approval');

    Route::get('/analitik-strategis', function () {
        return redirect()->route('crewing-executive.calling-kru');
    })->name('analitik');

    Route::get('/laporan', function () {
        return redirect()->route('crewing-executive.riwayat-mutasi');
    })->name('laporan');
});

/*
|--------------------------------------------------------------------------
| 5. Role: Super Admin
|--------------------------------------------------------------------------
*/
Route::prefix('super-admin')->name('super-admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('roles.super-admin.dashboard');
    })->name('dashboard');

    Route::get('/manajemen-pengguna', function () {
        return view('roles.super-admin.manajemen-pengguna');
    })->name('users');

    Route::get('/log-aktivitas', function () {
        return view('roles.super-admin.log-aktivitas');
    })->name('logs');

    // Legacy redirect
    Route::get('/audit-log', function () {
        return redirect()->route('super-admin.logs');
    })->name('audit');
});

/*
|--------------------------------------------------------------------------
| 6. Role: Head of Support Service
|--------------------------------------------------------------------------
*/
Route::prefix('head-support')->name('head-support.')->group(function () {
    Route::get('/dashboard', function () {
        return view('roles.head-support.dashboard');
    })->name('dashboard');

    Route::get('/monitoring-mcu', function () {
        return view('roles.head-support.monitoring-mcu');
    })->name('medis');
});
