<?php

use App\Http\Controllers\NameController;
use Illuminate\Support\Facades\Route;

Route::get('/', [NameController::class, 'index'])->name('names.index');
Route::get('/nevek/{name}', [NameController::class, 'show'])
    ->where('name', "[\\p{L}\\p{M} '\x{2019}-]{1,80}")
    ->name('names.show');
