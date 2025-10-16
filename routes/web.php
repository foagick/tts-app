<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TranslationController;

Route::get('/', [TranslationController::class, 'index'])->name('tts.index');
Route::post('/', [TranslationController::class, 'store'])->name('tts.store');
Route::get('/tts/download/{filename}', [\App\Http\Controllers\TtsDownloadController::class, 'download'])->name('tts.download');
