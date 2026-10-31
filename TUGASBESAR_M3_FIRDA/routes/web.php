<?php

use App\Http\Controllers\TopikController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/topik');

// Satu baris ini membuat route index, store, edit, update, destroy
Route::resource('topik', TopikController::class)->except(['create', 'show']);
