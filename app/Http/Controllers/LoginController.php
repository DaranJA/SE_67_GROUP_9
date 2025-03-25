<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Account;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Hash; // ✅ เพิ่มการนำเข้า Hash

use Illuminate\Support\Facades\Session;
use NunoMaduro\Collision\Contracts\Writer;
use PhpParser\Node\Expr\BinaryOp\Equal;
use Illuminate\Support\Facades\DB;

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
            ['id' => 1, 'name' => 'chef'],
            ['id' => 2, 'name' => 'shop'],
            ['id' => 3, 'name' => 'studio'],
            ['id' => 4, 'name' => 'user']
        ]);

        if (Auth::attempt($credentials))  {
            $user = Auth::user();

            $query = DB::table('Role_Account') // ✅ ใช้ชื่อตารางเดิม
            ->join('Role', 'Role_Account.idRole', '=', 'Role.idRole') // ✅ ใช้ Role (ตัวพิมพ์ใหญ่)
            ->where('Role_Account.idAccount', $user->idAccount)
            ->pluck('Role.name') // ✅ ดึงชื่อ Role จากตาราง Role
            ->toArray(); // ✅ แปลงเป็น Array
        
            session()->put('user_roles', $query); // ✅ เก็บค่าลง Session
          
            
           
            if ($user->isAdmin)
            {
                session()->put('role', 'admin'); 
                return response()->json([
                    'status' => 'success',
                    'message' => 'Authenticated',
                    'redirect' => url('/admin/home')
                ]);
            }
            else{
                session()->put('role', 'user'); 
                return response()->json([
                    'status' => 'success',
                    'message' => 'Authenticated',
                    'redirect' => url('course/all')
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
        $role = $request->input('role');
        Session::put('role', $role);

        // ถ้าเป็น chef ให้ดึง idChef จากตาราง Chef
        if ($role === 'chef') {
            $chefId = DB::table('Chef')
                ->where('idAccount', auth()->id())
                ->value('idChef');
            
            if ($chefId) {
                Session::put('idChef', $chefId);
            } else {
                return redirect('/course/all')->with('error', 'ไม่พบข้อมูลเชฟ กรุณาติดต่อผู้ดูแลระบบ');
            }
        }

        // ถ้าเป็น studio ให้ไปหน้า /studio
        if ($role === 'studio') {
            return redirect('/studio');
        }

        // Redirect ไปหน้า main/course สำหรับ role อื่นๆ
        return redirect('/course/all');
    }

    
    public function register(Request $request)
    {
        // ✅ 1. กำหนดข้อความแจ้งเตือนภาษาไทย
        $messages = [
            'username.required' => 'กรุณากรอกชื่อผู้ใช้',
            'username.unique' => 'ชื่อผู้ใช้นี้ถูกใช้ไปแล้ว',
            'email.required' => 'กรุณากรอกอีเมล',
            'email.unique' => 'อีเมลนี้ถูกใช้ไปแล้ว',
            'phonenumber.required' => 'กรุณากรอกเบอร์โทรศัพท์',
            'phonenumber.unique' => 'เบอร์โทรศัพท์นี้ถูกใช้ไปแล้ว',
            'password.required' => 'กรุณากรอกรหัสผ่าน',
            'password.min' => 'รหัสผ่านต้องมีอย่างน้อย 8 ตัวอักษร',
            'password.confirmed' => 'การยืนยันรหัสผ่านไม่ตรงกัน',
            'password.regex' => 'รหัสผ่านต้องมีตัวอักษรพิมพ์ใหญ่และอักขระพิเศษอย่างน้อย 1 ตัว',
        ];
        

    
        // ✅ 2. ตรวจสอบข้อมูล (เปลี่ยน Table เป็น `accounts`)
        $validator = Validator::make($request->all(), [
            'username' => 'required|string|max:255|unique:Account,username',
            'email' => 'required|email|max:255|unique:Account,email',
            'phonenumber' => 'required|string|max:20|unique:Account,phonenumber',
           'password' => [
        'required',
        'string',
        'min:8',
        'confirmed',
        'regex:/[A-Z]/',         // ต้องมีตัวพิมพ์ใหญ่
        'regex:/[@$!%*#?&_]/',    // ต้องมีอักขระพิเศษ
    ]
        ], $messages);
    
        // ❌ ถ้าข้อมูลไม่ถูกต้อง ส่งกลับไปพร้อม Error
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
    
        // ✅ 3. บันทึกข้อมูลลงในตาราง `accounts`
        $account = new Account();
        $account->fname = $request->fname;
        $account->lname = $request->lname;
        $account->username = $request->username;
        $account->password = Hash::make($request->password);
        $account->email = $request->email;
        $account->phonenumber = $request->phonenumber;
        $account->picture = 'storage/uploads/profile.png';
        $account->save();
    
        // ✅ 4. ค้นหา `idAccount` และ `idRole`
        $accountId = DB::table('Account')->where('username', $account->username)->value('idAccount');
        $roleId = DB::table('Role')->where('name', 'user')->value('idRole');
    
        if (!$accountId || !$roleId) {
            return back()->withErrors(['database' => 'เกิดข้อผิดพลาดในการเพิ่มบทบาทผู้ใช้'])->withInput();
        }
    
        // ✅ 5. เพิ่มบทบาทให้ผู้ใช้ใหม่
        DB::table('Role_Account')->insert([
            'idAccount' => $accountId,
            'idRole' => $roleId,
        ]);
    
        return redirect('/')->with('success', '✅ สมัครสมาชิกสำเร็จ!');
    }
    
    
    
}






