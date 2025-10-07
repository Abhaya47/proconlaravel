<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    //
    public function create(Request $req): Response
    {
        $fields = $req->validate([
            'name' => 'required',
            "email" => "required|email",
            "password" => "required",
        ]);
        /**
         * @var User $user
         */
        try {
            $user = User::create([
                'name' => $fields['name'],
                'email' => $fields['email'],
                'password' => Hash::make($fields['password'])
            ]);
        } catch (\Exception $exception) {
            return response(["message" => "User already exists!"], 409);
        }

        $token = $user->createToken('usertoken')->plainTextToken;
        $response = [
            'user' => $user,
            'token' => $token
        ];
        return response($response, 201);
    }

    public function login(Request $req): Response
    {
        $fields = $req->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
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
}
