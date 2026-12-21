<?php
use App\Http\Controllers\{AdminController, DepoimentoController};
use Illuminate\Support\Facades\Route;

Route::get('/', [DepoimentoController::class, 'index'])->name('home');
Route::post('/depoimentos', [DepoimentoController::class, 'store'])->middleware('throttle:3,10')->name('depoimentos.store');

Route::get('/admin/login', [AdminController::class, 'form'])->name('login');
Route::post('/admin/login', [AdminController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin');
    Route::patch('/depoimentos/{depoimento}', [AdminController::class, 'alternar'])->name('admin.alternar');
    Route::delete('/depoimentos/{depoimento}', [AdminController::class, 'excluir'])->name('admin.excluir');
    Route::post('/sair', [AdminController::class, 'sair'])->name('admin.sair');
});
