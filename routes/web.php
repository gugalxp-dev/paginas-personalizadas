<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PublicController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Landing Page
Route::get('/', [HomeController::class, 'index'])->name('home');

// Wizard de Criação de Páginas
Route::prefix('criar')->group(function () {
    Route::get('/', [PageController::class, 'start'])->name('page.start');
    Route::post('/', [PageController::class, 'store'])->name('page.store');

    Route::get('/{uuid}/informacoes', [PageController::class, 'step1'])->name('page.step1');
    Route::post('/{uuid}/informacoes', [PageController::class, 'updateStep1'])->name('page.update_step1');

    Route::get('/{uuid}/tema', [PageController::class, 'step2'])->name('page.step2');
    Route::post('/{uuid}/tema', [PageController::class, 'updateStep2'])->name('page.update_step2');

    Route::get('/{uuid}/imagens', [PageController::class, 'step3'])->name('page.step3');
    Route::post('/{uuid}/imagens', [PageController::class, 'updateStep3'])->name('page.update_step3');

    Route::get('/{uuid}/musica', [PageController::class, 'step4'])->name('page.step4');
    Route::post('/{uuid}/musica', [PageController::class, 'updateStep4'])->name('page.update_step4');

    Route::get('/{uuid}/preview', [PageController::class, 'step5'])->name('page.step5');

    Route::get('/{uuid}/dados', [PageController::class, 'step6'])->name('page.step6');
    Route::post('/{uuid}/dados', [PageController::class, 'updateStep6'])->name('page.update_step6');
});

// Upload de arquivos
Route::post('/upload/image/{uuid}', [PageController::class, 'uploadImage'])->name('upload.image');
Route::post('/upload/audio/{uuid}', [PageController::class, 'uploadAudio'])->name('upload.audio');
Route::delete('/upload/{upload}', [PageController::class, 'deleteUpload'])->name('upload.delete');

// Sistema de Pagamento
Route::prefix('pagamento')->group(function () {
    Route::get('/{uuid}', [PaymentController::class, 'show'])->name('payment.show');
    Route::post('/{uuid}', [PaymentController::class, 'process'])->name('payment.process');
    Route::get('/{uuid}/sucesso', [PaymentController::class, 'success'])->name('payment.success');
    Route::post('/webhook', [PaymentController::class, 'webhook'])->name('payment.webhook');
    Route::get('/{uuid}/eventos', [PaymentController::class, 'paymentEvents'])->name('payment.events');
});

// Páginas Públicas
Route::get('/p/{token}', [PublicController::class, 'show'])->name('public.show');

// Sistema de Recuperação
Route::get('/recuperar', [PublicController::class, 'recover'])->name('public.recover');
Route::post('/recuperar', [PublicController::class, 'sendRecovery'])->name('public.send_recovery');
