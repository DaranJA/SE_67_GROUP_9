<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Account;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Hash; // ✅ เพิ่มการนำเข้า Hash

class LoginController  extends Controller
{

    public function hashAllPasswords()
    {
        $companies = Account::all();
    
        foreach ($companies as $company) {
            // ✅ ถ้ารหัสผ่านเข้ารหัสแล้ว ข้ามไป
            if (!Hash::needsRehash($company->password)) {
                continue;
            }
    
            // ✅ เข้ารหัสรหัสผ่านใหม่
            $company->password = Hash::make($company->password);
            $company->save();
        }
    }
   public function login(Request $request)
{
    $credentials = $request->only('username', 'password');

    if (Auth::attempt($credentials)) {
        return response()->json([
            'status' => 'success',
            'message' => 'Authenticated',
            'redirect' => url('/admin/home')
        ]);
    }

    return response()->json([
        'status' => 'error',
        'message' => 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง'
    ], 401);
}


    public function form_login()
    {
        return view('form_login');
    }

    public function form_register()
    {
        return view('form_register');
    }

    public function logout()
    {
        auth()->logout();
        return redirect('/'); 
    }
    
    
}






