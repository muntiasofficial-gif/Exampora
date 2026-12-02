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

Route::get('/guru/dashboard', function () {
    return view('guru.dashboard');
})->name('guru.dashboard')->middleware(['auth', 'role:guru']);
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

Route::get('/murid/dashboard', function () {
    return view('murid.dashboard');
})->name('murid.dashboard')->middleware(['auth', 'role:murid']);