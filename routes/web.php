<?php

use Illuminate\Support\Facades\Route;
use MatthijsNeijenhuijs\FilamentQrButton\Http\Controllers\QrCodePdfController;

Route::get('/filament-qr-button/qr-code-pdf', QrCodePdfController::class)
    ->name('filament-qr-button.pdf');
