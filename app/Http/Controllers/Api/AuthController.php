<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;


class AuthController extends Controller
{
    public function register(Request $request){
        $validator = Validator::make($request->all(), [
            "name" => "required|string",
            "email" => "required|string|email",
            "password" => "required",
            "confirm_password" => "required|same:password"
        ]);

        if($validator->fails()){
            return response()->json([
                "status" => 0,
                "message" => "Validation erros.",
                "data" => $validator->errors()->all()
            ]);
        }

        $user = User::create([
            "name" => $request->name,
            "email" => $request->email,
            "password" => bcrypt($request->password)
        ]);

        $response = [];
        $response["token"] = $user->createToken("MyApp")->plainTextToken;
        $response["name"] = $user->name;
        $response["email"] = $user->email;

        return response()->json([
            "status" => 1,
            "message" => "User registered",
            "data" => $response
        ]);
    }
    public function login(Request $request){
        if(Auth::attempt(["email"=>$request->email, "password"=>$request->password])){
            $user = Auth::user();

            $response = [];
            $response["token"] = $user->createToken("MyApp")->plainTextToken;
            $response["name"] = $user->name;
            $response["email"] = $user->email;

            return response()->json([
                "status" => 1,
                "message" => "User registered",
                "data" => $response
            ]);
        }

        
        return response()->json([
            "status" => 0,
            "message" => "Authentication error.",
            "data" => null
        ]);
    }
}
