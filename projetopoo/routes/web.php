<?php

use App\Http\Controllers\CharacterController;
use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    return view('welcome');
});

route::get("/test",[CharacterController::class, 'test']);
