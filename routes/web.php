<?php

use App\Http\Controllers\WebController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WorkerController;
use Illuminate\Support\Facades\Route;


Route::get('/dashboard', [WebController::class, 'dashboard'])->middleware('auth');
Route::get('/', function () {
    return redirect('/Login');
});

// ================= ADMIN =================
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::post('/User', [WebController::class, 'store']);
    Route::get('/User', [WebController::class, 'index']);
    Route::put('/User/{id}', [WebController::class, 'update']);
    Route::delete('/User/{id}', [WebController::class, 'destroy']);

    Route::get('/Alat', [WebController::class, 'alat']);

    Route::post('/alat/store', [WebController::class, 'storeAlat']);
    Route::put('/alat/update/{id}', [WebController::class, 'updateAlat']);
    Route::delete('/alat/delete/{id}', [WebController::class, 'destroyAlat']);

    Route::post('/kategori/store', [WebController::class, 'storeKategori']);
    Route::put('/kategori/update/{id}', [WebController::class, 'updateKategori']);
    Route::delete('/kategori/delete/{id}', [WebController::class, 'destroyKategori']);

    // ================= DATA PEMINJAMAN =================

    // READ
    Route::get(
        '/Data-Peminjaman',
        [WebController::class, 'data_peminjaman']
    );

    // CREATE
    Route::post(
        '/Create-Peminjaman',
        [WebController::class, 'create_peminjaman']
    );

    // UPDATE
    Route::put(
        '/Update-Peminjaman/{id}',
        [WebController::class, 'update_peminjaman']
    );

    // DELETE
    Route::delete(
        '/Delete-Peminjaman/{id}',
        [WebController::class, 'delete_peminjaman']
    );





    // ================= DATA PENGEMBALIAN =================

    // READ
    Route::get(
        '/Data-Pengembalian',
        [WebController::class, 'data_pengembalian']
    );

    // UPDATE
    Route::put(
        '/Update-Pengembalian/{id}',
        [WebController::class, 'update_pengembalian']
    );

    // DELETE
    Route::delete(
        '/Delete-Pengembalian/{id}',
        [WebController::class, 'delete_pengembalian']
    );


    Route::get('/Log', [WebController::class, 'log']);
});


// ======================================================
// USER
// ======================================================

Route::middleware(['auth', 'role:user'])->group(function () {

    // daftar alat
    Route::get(
        '/Daftar-alat',
        [UserController::class, 'daftarAlat']
    );
    // proses pinjam
    Route::post(
        '/Pinjam-Alat',
        [UserController::class, 'pinjam']
    );
    // pengembalian
    Route::get(
        '/Pengembalian-Alat',
        [UserController::class, 'pengembalian']
    );
    // proses pengembalian
    Route::post(
        '/Kembalikan-Alat/{id}',
        [UserController::class, 'kembalikan']
    );
});



// ======================================================
// WORKER
// ======================================================

Route::middleware(['auth', 'role:worker'])->group(function () {
    // penyetujuan
    Route::get(
        '/Penyetujuan-Pinjaman',
        [WorkerController::class, 'penyetujuan']
    );
    // approve
    Route::post(
        '/Approve/{id}',
        [WorkerController::class, 'approve']
    );
    // reject
    Route::post(
        '/Reject/{id}',
        [WorkerController::class, 'reject']
    );
    // monitoring pengembalian
    Route::get(
        '/Pemantauan-Pengembalian',
        [WorkerController::class, 'monitoring']
    );
    // laporan
    Route::get(
        '/Mencetak-Laporan',
        [WorkerController::class, 'laporan']
    );
});



// == Login Logout //
Route::get('/Login', [WebController::class, 'login']);
Route::get('/Register', [WebController::class, 'Register']);

// == Proses Login Dan Logout Register == //
Route::post('/proses_register', [WebController::class, 'proses_register']);
Route::post('/proses_login', [WebController::class, 'proses_login']);
Route::get('/Logout', [WebController::class, 'logout']);

Route::middleware('auth')->group(function () {

    Route::get('/Profile', [WebController::class, 'profile']);

    Route::post('/profile/photo', [WebController::class, 'updatePhoto']);

    Route::put('/profile/username', [WebController::class, 'updateUsername']);

    Route::put('/profile/email', [WebController::class, 'updateEmail']);

    Route::put('/profile/password', [WebController::class, 'updatePassword']);
});
