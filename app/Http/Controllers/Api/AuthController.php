<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Hash;
use App\Http\Controllers\Api\UserController;
use App\Models\User;
// use Illuminate\Support\Facades\Auth;
class AuthController extends Controller
{
    public function loginAttempt(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required'
        ]);
        if ($validate->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validate->errors()
            ]);
        }
        if (Auth::attempt($request->only('email', 'password'))) {
            $user = Auth::user();
            $token = $user->createToken('login')->plainTextToken;
            return response()->json([
                'success' => true,
                'message' => 'Login Successful',
                'token' => $token,
                // 'user' => $user
            ]);
        }
        return response()->json([
            'success' => false,
            'message' => 'Invalid email or password'
        ]);
    }
    public function registerAttempt(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'name' => 'required|min:6',
            'date_of_birth' => 'required|date',
            'email' => 'required|email|unique:users,email',
            'address' => 'required',
            'password' => 'required|min:8'
        ]);
        if ($validate->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validate->errors()
            ]);
        }
        $age = Carbon::parse($request->date_of_birth)->age;
        $user = User::create([
            'name' => $request->name,
            'date_of_birth' => $request->date_of_birth,
            'age' => $age,
            'email' => $request->email,
            'address' => $request->address,
            'password' => Hash::make($request->password)
        ]);
        $token = $user->createToken('signup')->plainTextToken;
        return response()->json([
            'success' => true,
            'message' => 'Registered Successfully',
            'token' => $token,
            // 'user' => $user
        ]);
    }
    public function logout(){
        // dd(Auth::user());
        Auth::user()->currentAccessToken()->delete();
        return response()->json([
            'success'=> true,
            'message' => 'Logout Successful'
        ]);
    }
}
