<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Services\Auth\RegistrationService;
use Illuminate\Http\Request;

class UserRegistrationController extends Controller
{
    public function userRegistration(Request $request)
    {
        $requestData = $request->all();
        return response()->json(RegistrationService::userRegistrationService($requestData));
    }
}
