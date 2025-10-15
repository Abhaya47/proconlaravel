<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateRequest;
use App\Http\Requests\LoginRequest;
use App\Services\UserService;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;


class UserController extends Controller
{
    //
    public function __construct(readonly UserService $userService){}

    public function create(CreateRequest $request): Response
    {
        $fields = $request->validated();
        try {
            $user = ($this->userService->setUser($fields['name'], $fields['email'], $fields['password']));
        }
        catch (UniqueConstraintViolationException $exception) {
            return response(["message" => "User already exists!"], 409);
        }
        $token = $user->createToken('my-app-token')->plainTextToken;
        $response = [
            'user'=>$user,
            'token'=>$token
        ];
        return response($response,201);
    }

    public function login(LoginRequest $req): Response
    {
        $fields=$req->validated();
        $user=$this->userService->getUser($fields['email']);
        if($user==null){
            return response(json_encode([
                "message" => "Invalid email or password"
            ]), 401);
        }

        if (!$this->userService->checkPassword($user,$fields["password"])){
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
