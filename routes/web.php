<?php

use App\Http\Controllers\BoutiqueController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BoutiqueController::class, 'index'])->name('index');
 Route::get('/Detail/{id}', [BoutiqueController::class, 'show'])->name('boutique.show');