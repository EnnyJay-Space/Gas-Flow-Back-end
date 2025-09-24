<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\CustomerProfile;
use App\Models\VendorProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "first_name" => "required|string|max:255",
            "last_name" => "required|string|max:255",
            "email" => "required|string|email|max:255|unique:users",
            "password" => "required|string|min:8|confirmed",
            "user_type" => "required|in:customer,vendor",
            "phone_number" => "nullable|string|max:20|unique:users",
        ]);

        if ($validator->fails()) {
            return response()->json(["errors" => $validator->errors()], 422);
        }

        $user = User::create([
            "first_name" => $request->first_name,
            "last_name" => $request->last_name,
            "email" => $request->email,
            "password" => Hash::make($request->password),
            "user_type" => $request->user_type,
            "phone_number" => $request->phone_number,
        ]);

        if ($request->user_type === "customer") {
            CustomerProfile::create(["user_id" => $user->id]);
        } elseif ($request->user_type === "vendor") {
            VendorProfile::create(["user_id" => $user->id]);
        }

        $token = $user->createToken("authToken")->accessToken;

        return response()->json(["user" => $user, "access_token" => $token], 201);
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "email" => "required|string|email",
            "password" => "required|string",
        ]);

        if ($validator->fails()) {
            return response()->json(["errors" => $validator->errors()], 422);
        }

        $credentials = request(["email", "password"]);

        if (!auth()->attempt($credentials)) {
            return response()->json(["message" => "Unauthorized"], 401);
        }

        $user = $request->user();
        $token = $user->createToken("authToken")->accessToken;

        return response()->json(["user" => $user, "access_token" => $token]);
    }

    public function logout(Request $request)
    {
        $request->user()->token()->revoke();
        return response()->json(["message" => "Successfully logged out"]);
    }
}