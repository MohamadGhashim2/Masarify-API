<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // 1. وظيفة إنشاء حساب جديد (Register)
    public function register(Request $request) {
        $fields = $request->validate([
            'name' => 'required|string',
            'email' => 'required|string|unique:users,email',
            'password' => 'required|string|confirmed'
        ]);

        $user = User::create([
            'name' => $fields['name'],
            'email' => $fields['email'],
            'password' => bcrypt($fields['password'])
        ]);

        // إصدار التوكن (بطاقة الدخول)
        $token = $user->createToken('masarifytoken')->plainTextToken;

        return response([
            'user' => $user,
            'token' => $token
        ], 201); // 201 تعني "تم الإنشاء بنجاح"
    }

    // 2. وظيفة تسجيل الدخول (Login)
    public function login(Request $request) {
        $fields = $request->validate([
            'email' => 'required|string',
            'password' => 'required|string'
        ]);

        // التأكد من البريد الإلكتروني
        $user = User::where('email', $fields['email'])->first();

        // التأكد من كلمة المرور
        if(!$user || !Hash::check($fields['password'], $user->password)) {
            return response(['message' => 'بيانات الدخول غير صحيحة'], 401);
        }

        $token = $user->createToken('masarifytoken')->plainTextToken;

        return response([
            'user' => $user,
            'token' => $token
        ], 200);
    }
}