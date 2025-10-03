<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function register(Request $request)
    {

         $validator = Validator::make($request->all(), [

            "name" => "required",
            "email" => "required|email|unique:users",
            "password" => "required"

        ]);



        if ($validator->fails()) {

            return response()->json([
                "success" => false,
                "token" => null,
                "message" => $validator->errors()
            ],404);

        }
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->save();

        $token = $user->createToken("auth_token")->plainTextToken;
            return response()->json([
                "success" => true,
                "token" => $token,
                "message" => "User Registered Successfully."
            ]);

    }
      public function login(Request $request)
    {

         $validator = Validator::make($request->all(), [
            "email" => "required|email",
            "password" => "required"

        ]);



        if ($validator->fails()) {

            return response()->json([
                "success" => false,
                "token" => null,
                "message" => $validator->errors()
            ],404);

        }
        $user = User::where("email",$request->email)->first();

        if(!$user || !Hash::check($request->password,$user->password)){
            return response()->json([
                "success" => true,
                "token" => null,
                "message" => "User Condities"
            ]);

        }

        $token = $user->createToken("auth_token")->plainTextToken;
            return response()->json([
                "success" => true,
                "token" => $token,
                "message" => "User login Successfully."
            ]);

    }

    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json([
            "success" => true,
            "message" => "User Logout Successfully."
        ]);
    }
}
