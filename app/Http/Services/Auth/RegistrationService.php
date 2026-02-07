<?php

namespace App\Http\Services\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class RegistrationService
{
    public static function userRegistrationService(array $request): int
    {
        $validate = Validator::make($request, [
            "name" => "required",
            "email" => "required|email|unique:users,email",
            "password" => "required|min:8",
        ]);

        if ($validate->fails()) {
            return Response::HTTP_UNPROCESSABLE_ENTITY;
        }

        return self::registration($validate->validated());
    }

    private static function registration(array $data): int
    {
        $name = $data['name'];
        $email = $data['email'];
        $password = Hash::make($data['password']);

        return self::storeDatabase($name,$email,$password);
    }

    private static function storeDatabase($name, $email, $password): int
    {
        User::create([
            "name" => $name,
            "email" => $email,
            "password" => $password,
        ]);

        return Response::HTTP_OK;
    }
}
