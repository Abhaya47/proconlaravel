<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateRequest;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    //
    public function create(CreateRequest $req): Response
    {
        //validation
        $fields = $req->validated();
        /**
         * @var User $user
         */
        try {
            $user = User::create([
                'name' => $fields['name'],
                'email' => $fields['email'],
                'password' => Hash::make($fields['password'])
            ]);
        }
        catch (UniqueConstraintViolationException $exception) {
            return response(["message" => "User already exists!"], 409);
        }

        $token = $user->createToken('usertoken')->plainTextToken;
        $response = [
            'user' => $user,
            'token' => $token
        ];
        return response($response, 201);
    }

    public function login(LoginRequest $req): Response
    {
        $fields=$req->validated();
        $user = User::where("email", $fields["email"])->first();
        if ($user == null) {
            return response(json_encode([
                "message" => "Invalid email or password"
            ]), 401);
        }
        if ( ! Hash::check($fields["password"], $user->password) ){
            return response(json_encode([
                "message" => "Invalid email or password"
            ]), 401);
    }
        $token = $user->createToken('my-app-token')->plainTextToken;
        $response = [$token];
        return response($response, 201);
    }

    public function logout(): Response{
        Auth::user()->currentAccessToken()->delete();
        Auth::logout();
        return response("logged out", 200);
    }
}
