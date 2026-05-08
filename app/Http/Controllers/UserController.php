<?php

namespace App\Http\Controllers;

use Hash;
use Illuminate\Http\Request;
use App\Models\User;
use Validator;
class UserController extends Controller
{
    /**
     * Create a user from user inputs
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */

    public function store (Request $request){
        $validator = Validator::make($request->all(),[
            "name" => "required|string|unique:users,name",
            "email" => "required|email|unique:users,email",
            "password" => "required|string|min:8|max:255|confirmed",
            "first_name" => "required|string|min:2|max:64",
            "middle_name" => "sometimes|string|min:2|max:64",
            "last_name" => "required|string|min:2|max:64",
            "birth_date" => "required|date",
            "gender" => "required|in:Male,Female,Others",
            "contact_number" => "required|string|min:11|max:11",
        ]);
        if($validator->fails()){
            return response()->json([
                "ok" =>false,
                "message" => "Request didn't pass the validation",
                "errors" => $validator->errors()
            ],400);
        }

        $validated = $validator->validated();
        $user_input = collect($validated)->only(['name','email','role'])->toArray();
        $user_input['password'] = Hash::make($validated['password']);
        $profile_input = collect($validated)->only(['first_name','middle_name','last_name','birth_date','gender','contact_number'])->toArray();

        $user = User::create($user_input);
        $user->profile()->create($profile_input);
        return response()->json([
            "ok" => true,
            "message" => "User created successfully",
            "data" => $user->load('profile')
        ], 201);
    }

    public function index(){
        $user = User::with("profile")->get();
        return response()->json([
            "ok" => true,
            "message" => "User list retrived succcessfully",
            "data" =>$user
        ],200);
    }

    public function show ($id){
        $user = User::with("profile")->find($id);
        if(!$user){
            return response()->json([
                "ok" => false,
                "message" => "User not found"
            ],404);
        }
        $user->profile;
        return response()->json([
            "ok" => true,
            "message" => "User retrived successfully",
            "data" => $user
        ],200);
    }

    public function update (Request $request, User $user){
        $validator = Validator::make($request->all(),[
            "name" => "sometimes|string|unique:users,name",
            "email" => "sometimes|email|unique:users,email",
            "role" => "sometimes|in:Admin,Employee",
            "password" => "sometimes|string|min:8|max:255|confirmed",
            "first_name" => "sometimes|string|min:2|max:64",
            "middle_name" => "sometimes|string|min:2|max:64",
            "last_name" => "sometimes|string|min:2|max:64",
            "birth_date" => "sometimes|date",
            "gender" => "sometimes|in:Male,Female,Others",
            "contact_number" => "sometimes|string|min:11|max:11",
            "status" => "sometimes|in:Active,Inactive",
        ]);
        if($validator->fails()){
            return response()->json([
                "ok" => false,
                "message" => "Request didn't pass the validation",
                "errors" => $validator->errors()
            ],400);
        }

        $validated = $validator->validated();
        $user_input = collect($validated)->only(['name','email','role'])->toArray();
        if(isset($validated['password'])){
            $user_input['password'] = Hash::make($validated['password']);
        }

        $profile_input = collect($validated)->only(['first_name','middle_name','last_name','birth_date','gender','contact_number'])->toArray();
        $user->update($user_input);
        $user->profile->update($profile_input);
        return response()->json([
            "ok" => true,
            "message" => "User updated successfully",
            "data" => $user->load('profile')
        ], 200);
    }
    
    public function destroy(User $user){
        $user->delete();
        return response()->json([
            "ok" => true,
            "message" => "User deactivated successfully"
        ], 200);
    }

    public function restore($id){
        $user = User::withTrashed()->findOrFail($id);
        $user->restore();
        return response()->json([
            "ok" => true,
            "message" => "User restored successfully",
            "data" => $user
        ], 200);
    }
}