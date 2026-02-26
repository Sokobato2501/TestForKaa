<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QrController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/download-qr-pdf', [QrController::class, 'download']);
