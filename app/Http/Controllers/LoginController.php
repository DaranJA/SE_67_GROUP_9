<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Account;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Hash; // ✅ เพิ่มการนำเข้า Hash

use Illuminate\Support\Facades\Session;
use NunoMaduro\Collision\Contracts\Writer;
use PhpParser\Node\Expr\BinaryOp\Equal;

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
     
        session()->put('allrole', [
            ['id' => 1, 'name' => 'Chef'],
            ['id' => 2, 'name' => 'Shop'],
            ['id' => 3, 'name' => 'Studio'],
            ['id' => 4, 'name' => 'User']
        ]);

        if (Auth::attempt($credentials))  {
            $user = Auth::user();
           
            if ($user->isAdmin)
            {
                session()->put('role', 'Admin'); 
                return response()->json([
                    'status' => 'success',
                    'message' => 'Authenticated',
                    'redirect' => url('/admin/home')
                ]);
            }
            else{
                session()->put('role', 'User'); 
                return response()->json([
                    'status' => 'success',
                    'message' => 'Authenticated',
                    'redirect' => url('/user/maincourse')
                ]);
            }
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

    public function changerole(Request $request)
    {
        Session::put('role', $request->input('role'));

        // Redirect ไปหน้า main/course
        return redirect('/user/maincourse');
    }

    public function register(Request $request)
    {
        // $credentials = $request->only('fname', 'lname','username','email','password','phonenumber');
        // dd( $credentials);
        $company = new Account;
        $company->fname = $request->fname;
        $company->lname = $request->lname;
        $company->username = $request->username;
        $company->password = Hash::make($request->password);
        $company->email = $request->email;
        $company->phonenumber = $request->phonenumber;
        $company->save();
        return redirect('/'); 
    }
    
    
}






