<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\MuridController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\UjianController;
use App\Http\Controllers\GuruUjianController;
use App\Http\Controllers\GuruSoalController;
use App\Http\Controllers\GuruDashboardController;
use App\Http\Controllers\MuridDashboardController;
use App\Http\Controllers\MuridUjianController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

Route::get('/admin/dashboard', [AdminController::class, 'index'])
->name('admin.dashboard')->middleware(['auth', 'role:admin']);

Route::get('/admin/guru', [GuruController::class, 'index'])
->name('admin.guru.index')->middleware(['auth', 'role:admin']);
Route::get('/admin/guru/create', [GuruController::class, 'create'])
->name('admin.guru.create')->middleware(['auth', 'role:admin']);
Route::get('/admin/guru/{id}/edit', [GuruController::class, 'edit'])
->name('admin.guru.edit')->middleware(['auth', 'role:admin']);
Route::put('/admin/guru/{id}', [GuruController::class, 'update'])
->name('admin.guru.update')->middleware(['auth', 'role:admin']);
Route::delete('/admin/guru/{id}', [GuruController::class, 'destroy'])
->name('admin.guru.destroy')->middleware(['auth', 'role:admin']);
Route::post('/admin/guru', [GuruController::class, 'store'])
->name('admin.guru.store')->middleware(['auth', 'role:admin']);

Route::get('/admin/murid', [MuridController::class, 'index'])
->name('admin.murid.index')->middleware(['auth', 'role:admin']);
Route::get('/admin/murid/create', [MuridController::class, 'create'])
->name('admin.murid.create')->middleware(['auth', 'role:admin']);
Route::post('/admin/murid', [MuridController::class, 'store'])
->name('admin.murid.store')->middleware(['auth', 'role:admin']);
Route::get('/admin/murid/{id}/edit', [MuridController::class, 'edit'])
->name('admin.murid.edit')->middleware(['auth', 'role:admin']);
Route::put('/admin/murid/{id}', [MuridController::class, 'update'])
->name('admin.murid.update')->middleware(['auth', 'role:admin']);
Route::delete('/admin/murid/{id}', [MuridController::class, 'destroy'])
->name('admin.murid.destroy')->middleware(['auth', 'role:admin']);

Route::get('/admin/kelas', [KelasController::class, 'index'])
->name('admin.kelas.index')->middleware(['auth', 'role:admin']);
Route::get('/admin/kelas/create', [KelasController::class, 'create'])
->name('admin.kelas.create')->middleware(['auth', 'role:admin']);
Route::post('/admin/kelas', [KelasController::class, 'store'])
->name('admin.kelas.store')->middleware(['auth', 'role:admin']);
Route::get('/admin/kelas/{id}/edit', [KelasController::class, 'edit'])
->name('admin.kelas.edit')->middleware(['auth', 'role:admin']);
Route::put('/admin/kelas/{id}', [KelasController::class, 'update'])
->name('admin.kelas.update')->middleware(['auth', 'role:admin']);
Route::delete('/admin/kelas/{id}', [KelasController::class, 'destroy'])
->name('admin.kelas.destroy')->middleware(['auth', 'role:admin']);

Route::get('/admin/mapel', [MataPelajaranController::class, 'index'])
->name('admin.mapel.index')->middleware(['auth', 'role:admin']);
Route::get('/admin/mapel/create', [MataPelajaranController::class, 'create'])
->name('admin.mapel.create')->middleware(['auth', 'role:admin']);
Route::post('/admin/mapel', [MataPelajaranController::class, 'store'])
->name('admin.mapel.store')->middleware(['auth', 'role:admin']);
Route::get('/admin/mapel/{id}/edit', [MataPelajaranController::class, 'edit'])
->name('admin.mapel.edit')->middleware(['auth', 'role:admin']);
Route::put('/admin/mapel/{id}', [MataPelajaranController::class, 'update'])
->name('admin.mapel.update')->middleware(['auth', 'role:admin']);
Route::delete('/admin/mapel/{id}', [MataPelajaranController::class, 'destroy'])
->name('admin.mapel.destroy')->middleware(['auth', 'role:admin']);

Route::get('/admin/ujian', [UjianController::class, 'index'])
->name('admin.ujian.index')->middleware(['auth', 'role:admin']);
Route::get('/admin/mapel', [MataPelajaranController::class, 'index'])
->name('admin.mapel.index')->middleware(['auth', 'role:admin']);

Route::get('/guru/dashboard', [GuruDashboardController::class, 'index'])
->name('guru.dashboard')->middleware(['auth', 'role:guru']);
Route::get('/guru/ujian', [GuruUjianController::class, 'index'])
->name('guru.ujian.index')->middleware(['auth', 'role:guru']);
Route::get('/guru/ujian/create', [GuruUjianController::class, 'create'])
->name('guru.ujian.create')->middleware(['auth', 'role:guru']);
Route::get('/guru/ujian/{id}/edit', [GuruUjianController::class, 'edit'])
->name('guru.ujian.edit')->middleware(['auth', 'role:guru']);
Route::post('/guru/ujian', [GuruUjianController::class, 'store'])
->name('guru.ujian.store')->middleware(['auth', 'role:guru']);
Route::put('/guru/ujian/{id}', [GuruUjianController::class, 'update'])
->name('guru.ujian.update')->middleware(['auth', 'role:guru']);
Route::get('/guru/ujian/{ujian_id}/soal', [GuruSoalController::class, 'index'])
->name('guru.soal.index')->middleware(['auth', 'role:guru']);
Route::get('/guru/ujian/{ujian_id}/soal/create', [GuruSoalController::class, 'create'])
->name('guru.soal.create')->middleware(['auth', 'role:guru']);
Route::post('/guru/ujian/{ujian_id}/soal', [GuruSoalController::class, 'store'])
->name('guru.soal.store')->middleware(['auth', 'role:guru']);
Route::get('/guru/ujian/{ujian_id}/soal/{soal_id}/edit', [GuruSoalController::class, 'edit'])
->name('guru.soal.edit')->middleware(['auth', 'role:guru']);
Route::put('/guru/ujian/{ujian_id}/soal/{soal_id}', [GuruSoalController::class, 'update'])
->name('guru.soal.update')->middleware(['auth', 'role:guru']);
Route::delete('/guru/ujian/{ujian_id}/soal/{soal_id}', [GuruSoalController::class, 'destroy'])
->name('guru.soal.destroy')->middleware(['auth', 'role:guru']);
Route::delete('/guru/ujian/{id}', [GuruUjianController::class, 'destroy'])
->name('guru.ujian.destroy')->middleware(['auth', 'role:guru']);
Route::post('/guru/ujian/{id}/publish', [GuruUjianController::class, 'publish'])
->name('guru.ujian.publish')->middleware(['auth', 'role:guru']);

Route::get('/murid/dashboard', [MuridDashboardController::class, 'index'])
->name('murid.dashboard')->middleware(['auth', 'role:murid']);
Route::get('/ujian', [MuridUjianController::class, 'index'])
->name('ujian.index')->middleware(['auth', 'role:murid']);
Route::get('/ujian/{id}/mulai', [MuridUjianController::class, 'mulai'])
->name('ujian.mulai')->middleware(['auth', 'role:murid']);
Route::post('/murid/ujian/{id}/jawaban', [MuridUjianController::class, 'simpanJawaban'])
->name('murid.ujian.jawaban')->middleware(['auth', 'role:murid']);
Route::post('/murid/ujian/{id}/selesaikan', [MuridUjianController::class, 'selesaikan'])
->name('murid.ujian.selesaikan')->middleware(['auth', 'role:murid']);
Route::get('/murid/ujian', [MuridUjianController::class, 'index'])
->name('murid.ujian.index')->middleware(['auth', 'role:murid']);
Route::get('/murid/ujian/{id}/mulai', [MuridUjianController::class, 'mulai'])
->name('murid.ujian.mulai')->middleware(['auth', 'role:murid']);
Route::get('/murid/ujian/hasil/{id}', [MuridUjianController::class, 'hasil'])
->name('murid.ujian.hasil')->middleware(['auth', 'role:murid']);