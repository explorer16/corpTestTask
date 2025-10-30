<?php

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Route;

Route::post('/endpoint', 'App\Http\Controllers\CodeController@saveCode')->withoutMiddleware([VerifyCsrfToken::class]);
