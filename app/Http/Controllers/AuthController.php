<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;


class AuthController extends Controller
{
    function signup(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);
        return response()->json([
            'status' => true,
            'message' => 'Account Create Successfully',
            'user' => [
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'created_at' => $user->created_at,
                'updated_at' => $user->updated_at,
            ],
            // 'user' => $user,
        ]);
    }
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);
        $user = User::where('email', $request->email)->first();
        if ($user && password_verify($request->password, $user->password)) {
            $token = $user->createToken('auth_token')->plainTextToken;
            return response([
                'status' => true,
                'messaage' => 'login successfuly',
                'token' => $token,
                'user_id' => $user->id
            ]);
        }
        return response()->json([
            'status' => false,
            'message' => 'Invalid Credintial',
        ], 401);
    }
    public function changepassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|min:6',
        ]);
        if (!password_verify($request->old_password, $request->user()->password)) {
            return response()->json([
                'status' => false,
                'messege' => 'old password is incoreect',

            ], 401);
        }
        $request->user()->update([
            'password' => bcrypt($request->new_password)
        ]);
        return response()->json([
            'status' => true,
            'message' => 'password change successfuly',
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'status' => true,
            'message' => 'Logout Successfuly',
        ]);
    }

    public function getalluser(Request $request)
    {
        $user = User::all();
        return response()->json([
            'status' => true,
            'message' => 'users list fetch successfuly',
            'users' => $user,
        ]);
    }
}
