<?php

use App\Http\Controllers\InstallmentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [InstallmentController::class, 'index'])->name('installment.index');
Route::post('/calculate', [InstallmentController::class, 'calculate'])->name('installment.calculate');
