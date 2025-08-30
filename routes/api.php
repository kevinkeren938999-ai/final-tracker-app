<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Rute-rute ini tidak memiliki state session dan ditujukan untuk
| komunikasi antar mesin (seperti JavaScript ke server).
|
*/

// Rute ini akan merespons permintaan info site dari JavaScript untuk autofill
Route::get('/site-info', [ApiController::class, 'getSiteInfo']);

// Rute ini akan merespons permintaan pencarian PIC untuk autosuggest
Route::get('/pic-search', [ApiController::class, 'searchPic']);
