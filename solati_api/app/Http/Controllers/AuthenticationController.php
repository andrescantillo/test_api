<?php

namespace App\Http\Controllers;

use App\Helpers\LogActivity;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticationController extends Controller
{

    use ApiResponse;

    public function register(RegisterRequest $request)
    {
        $user = User::create($request->validated());

        $accessToken  = $user->createToken('authToken')->plainTextToken;

        LogActivity::addToLog('Success register','true','RegisterApi');

        return $this->successResponse(["user" => new UserResource($user),'access_token' => $accessToken],'User Created', 201);

    }


    /**
     * Logged in
     *
     * @return [json] message object
     */
    public function login(LoginRequest $request)
    {

        if (!Auth::attempt($request->validated())) {

            LogActivity::addToLog('Error login','false','LoginApi','','Credentials do not match please try again');

            return $this->errorResponse('Invalid Credentials',"Credentials do not match please try again",401);
        }

        $user = Auth::user();

        $user->tokens()->delete();

        $accessToken = $user->createToken('authToken')->plainTextToken;

        LogActivity::addToLog('Success login','true','LoginApi');
        return  $this->successResponse(['user' => new UserResource($user), 'access_token' => $accessToken],'Successfully logged in!',200);
    }


     /**
     * Logged out
     *
     * @return [json] message object
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        LogActivity::addToLog('Success logout','true','LogoutApi');
        return  $this->successResponse(null,'Successfully logged out!',200);
    }


    public function me(Request $request)
    {
        return $this->successResponse(new UserResource($request->user()),'The record was showed successfully',200);
    }

}
