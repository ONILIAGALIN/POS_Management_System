<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
class AuthController extends Controller
{
    /**
     * Create a users using the input from request
     * POST: /api/register
     * @param Request
     * @return \Illuminate\Http\Response
     */

    public function register(Request $request){
        $validator = validator($request->all(),[ //yung validator ay object dahil nasa loob ng variable
            "name" => "required|unique:users|min:4|max:64|string",
            "email" => "required|unique:users|email",
            "password" => "required|min:8|max:64|string|confirmed",
            "first_name" => "required|string|min:2|max:64",
            "middle_name" => "sometimes|string|min:2|max:64",
            "last_name" => "required|string|min:2|max:64",
            "birth_date" => "required|date",
            "gender" => "required|in:Male,Female,Others",
            "contact_number" => "required|string",
            "status" => "required|in:Active,Inactive",
        ]);

        if($validator->fails()){
            return response()->json([ //-> ay ginagamit kapag may instance ng object
                "ok" => false,
                "message" => "Request didn't pass the Validation",
                "errors" => $validator->errors(),
            ], 400);
        }
        $user_input = $validator->safe()->only(["name","email","password","role"]); // ibig sabihin nito ay kunin mo lang yung specific na fields mula sa validated data ni user
        $profile_input = $validator->safe()->except(["name", "email", "password", "role"]); // ibig sabihin nito ay kunin mo lahat ng fields maliban sa mga nakalist dito

        $user = User::create($user_input); //:: ay ginagamit sa static method or di ako nag create ng instance ng object
        $user->profile()->create($profile_input); // create ng profile record for this user. () means ay kung gusto mo mag create ng query builder instance
        $user->profile; // load the profile relationship
        $user->token = $user->createToken('RegisterToken')->accessToken;

        return response()->json([
            "ok" => true,
            "message" => "Registered successfully",
            "data" => $user
        ],201);
    }

    public function login(Request $request) {
        $validator = validator($request->all(), [
            "name" => "required",
            "password" => "required",
        ],);

        if($validator->fails()){
            return response()->json([
                "ok" => false,
                "message" => "Login unsuccessful",
            ],401);
        }

        if(!auth()->attempt($validator->validated())){
            return response()->json([
                "ok" => false,
                "message" => "Invalid credentials",
            ], 401);
        }

        $user = auth()->user();
        $user->profile;
        $user->token = $user->createToken(("login_token"))->accessToken;

        return response()->json([
            "ok" => true,
            "message" => "Login successful",
            "data" => $user
        ], 200);
    }
    
    /**
     * Retrieve the authenticated user information
     * GET: /api/user
     * @param Request
     * @return \Illuminate\Http\Response
     */

    public function checkToken(Request $request){
        $user = auth()->user();
        $user->profile;

        return response()->json([
            "ok" => true,
            "message" => "User info retrieved successfully",
            "data" => $request->user()
        ], 200);
    }
}
