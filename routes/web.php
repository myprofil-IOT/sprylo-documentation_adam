<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DocumentationController;

Route::get('/', [DocumentationController::class, 'index'])
    ->name('documentation.index');
