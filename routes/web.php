<?php

use App\Http\Controllers\DownloadController;
use App\Http\Controllers\IndexController;
use Illuminate\Support\Facades\Route;

Route::get('/', [IndexController::class, 'show']);

//Route::get('/WebApp', [IndexController::class, 'showWebAppPage']);
Route::prefix('/WebApp')->group(function () {
    Route::get('/', [IndexController::class, 'showWebAppPage'])->name('webApp.main');
    Route::get('/roulette', [IndexController::class, 'showRoulettePage'])->name('webApp.roulette');
    Route::get('/profile', [IndexController::class, 'showProfilePage'])->name('webApp.profile');
    Route::get('/upload', [IndexController::class, 'showUploadPage'])->name('webApp.upload');
    Route::get('/payment', [IndexController::class, 'showPaymentPage'])->name('webApp.payment');
    Route::get('/admin', [IndexController::class, 'showAdminPage'])->name('webApp.admin');
});
Route::get('/files/{criptedFileName}', [DownloadController::class, 'download']);
