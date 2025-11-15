<?php

use App\Http\Controllers\videoController;
use Illuminate\Routing\ViewController;
use Illuminate\Support\Facades\Route;

Route::get('/',[ videoController::class, 'index']);
Route::post('/download', [videoController::class, 'download']);