<?php

use App\Http\Controllers\Auth\UserRegistrationController;
use Illuminate\Support\Facades\Route;

Route::post('/signup', [UserRegistrationController::class, 'userRegistration']);
