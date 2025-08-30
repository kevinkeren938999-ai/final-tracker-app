<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\PicController;
use App\Http\Controllers\MasterSiteController;
use App\Http\Controllers\ApiController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Rute utama akan menampilkan daftar tiket
Route::get('/', [TicketController::class, 'index'])->name('home');

// --- RUTE TICKET ---
// Rute spesifik harus didefinisikan SEBELUM Rute Resource
Route::get('/tickets/export', [TicketController::class, 'export'])->name('tickets.export');
Route::get('/tickets/waiting', [TicketController::class, 'waitingTickets'])->name('tickets.waiting');

// Rute resource akan menangani semua proses CRUD lainnya (create, store, edit, update, destroy)
Route::resource('tickets', TicketController::class);


// --- RUTE LAINNYA ---
// Rute untuk mengelola data PIC (CRUD)
Route::resource('pics', PicController::class);

// Rute untuk proses import data Master Site
Route::post('master-sites/import', [MasterSiteController::class, 'import'])->name('master-sites.import');

// MODIFIKASI: Mengubah rute autofill agar lebih fleksibel
Route::get('/api/site-details', [ApiController::class, 'getSiteDetails'])->name('api.sites.details');
// ... rute lainnya ...

// MODIFIKASI: Mengubah rute autofill agar lebih fleksibel
Route::get('/api/site-details', [ApiController::class, 'getSiteDetails'])->name('api.sites.details');

// BARU: Rute khusus untuk autocomplete PIC
Route::get('/api/search-pics', [ApiController::class, 'searchPics'])->name('api.search.pics');

Route::get('/tickets/{ticket}/generate-sim', [TicketController::class, 'generateSim'])->name('tickets.generateSim');
// Tambahkan baris ini untuk menangani permintaan cetak SIM
Route::get('/tickets/{ticket}/generate-sim', [App\Http\Controllers\TicketController::class, 'generateSim'])->name('tickets.generateSim');
Route::get('/site-check/{site_id}', [ApiController::class, 'checkSiteSim']);
// Rute auth bawaan (jika ada)
Route::get('/site-check/{site_id}', [App\Http\Controllers\ApiController::class, 'checkSiteSim']);
// ...
// routes/web.php
Route::get('/check-sap-data', [TicketController::class, 'checkSapData'])->name('tickets.checkSapData');

// routes/web.php
Route::post('/tickets/{ticket}/upload-permit', [TicketController::class, 'uploadPermit'])->name('tickets.uploadPermit');

// routes/web.php
Route::get('/tasks', [TicketController::class, 'tasks'])->name('tasks.index');

// routes/web.php
Route::get('/get-site-details', [TicketController::class, 'getSiteDetails'])->name('tickets.getSiteDetails');

Route::get('/tickets/{ticket}/generate-pst-excel', [TicketController::class, 'generatePstExcel'])->name('tickets.generatePstExcel');

// routes/web.php
Route::get('/tickets/info/{ticket}', [TicketController::class, 'getInfo'])->name('tickets.getInfo');



// Rute auth bawaan (jika ada)
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});