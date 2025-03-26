<?php

namespace App\Http\Controllers;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\ChefModel;
use App\Models\Account;
use App\Models\ShopModel;
use App\Models\StudioModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash; // ✅ เพิ่มการนำเข้า Hash
class UserController extends Controller
{
    
    public function index()
    {
        if (session('role') == "chef") {
            return view('chef.profile');
        } elseif (session('role') == "shop") {
            return view('shop.profile');
        } elseif (session('role') == "studio") {
            return view('studio.profile');
        } else {
            return view('user.profile');
        }
        
    }
    public function  address()
    {
        return view('user.address');
    }

    public function  add_address(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'location' => 'required|string|max:255',
                'name' => 'required|string|max:255',
                'phonenumber' => 'nullable|string|max:20',
            ]);
    
            $user = Auth::user();
    
        } catch (ValidationException $e) {
            dd($e->errors()); // แสดง error message ของ validation
        }

        DB::table('Location')->insert([
            'idAccount' => $user->idAccount,
            'location' => $request->location,
            'name' => $request->name,
            'phonenumber' => $request->phone,
        ]);
        return redirect()->back()->with('success', 'ที่อยู่ใหม่ถูกเพิ่มเรียบร้อย');
    }

    public function editaddress(Request $request)
{
    $user = Auth::user();
    try {
        $validatedData = $request->validate([
            'location' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'phonenumber' => 'required|string|max:20',
        ]);
    } catch (ValidationException $e) {
        return back()->withErrors($e->errors())->withInput();
    }

    DB::table('Location')
        ->where('idLocation', $request->idLocation)
        ->where('idAccount', $user->idAccount) // ป้องกันการแก้ไขของบัญชีอื่น
        ->update([
            'location' => $request->location,
            'name' => $request->name,
            'phonenumber' => $request->phonenumber,
        ]);

    return redirect()->back()->with('success', 'แก้ไขที่อยู่เรียบร้อยแล้ว');
}

public function deleteAddress($idLocation)
{
    $user = Auth::user();

    // ตรวจสอบว่า idLocation เป็นของผู้ใช้จริง ๆ
    $deleted = DB::table('Location')
        ->where('idLocation', $idLocation)
        ->where('idAccount', $user->idAccount)
        ->delete();

    if ($deleted) {
        return redirect()->back()->with('success', 'ลบที่อยู่เรียบร้อยแล้ว');
    } else {
        return redirect()->back()->with('error', 'ไม่สามารถลบที่อยู่นี้ได้');
    }
}



   

   

    public function editProfile(Request $request)
    {
        // รับข้อมูลผู้ใช้ที่ล็อกอินอยู่
        if(session('role') == "user")
        {
            $user = Auth::user();
            // dd( $request);
            // ตรวจสอบข้อมูลที่รับเข้ามา
          
            try {
                $validatedData = $request->validate([
                    'username' => 'required|string|max:255',
                    'email' => 'required|email|max:255|unique:Account,email,' . Auth::user()->email . ',email',
                    'phonenumber' => 'nullable|string|max:20',
                    'password' => 'nullable|min:6|confirmed',
                    'fname' => 'nullable|string|max:255',
                    'lname' => 'nullable|string|max:255',
                    'picture' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,jfif|max:2048',
                    'description' => 'nullable|string|max:45',
                ]);
        
                
        
            } catch (ValidationException $e) {
                dd($e->errors()); // แสดง error message ของ validation
            }
            
           
            
            // กำหนดค่าเริ่มต้นของรูปภาพ
            $picture = $user->picture; // ใช้รูปเดิมถ้าไม่มีอัปโหลดใหม่
          
            // ตรวจสอบว่ามีการอัปโหลดรูปภาพใหม่หรือไม่
            if ($request->hasFile('picture')) {
                $file = $request->file('picture'); 
                $filename = time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('storage/uploads/profile/'), $filename);
                $picture = 'storage/uploads/profile/' . $filename; // อัปเดต path ใหม่
            }
           
        
            // กำหนดค่าพารามิเตอร์ที่จะอัปเดต
            $idAccount = $user->idAccount;
            $username = $request->username;
            $phonenumber = $request->phonenumber;
            $email = $request->email;
            $password = Hash::make($request->password);
            $fname = $request->fname;
            $lname = $request->lname;
            $description = $request->description;
        
            // ใช้ SQL อัปเดตข้อมูลในฐานข้อมูล
            DB::update("UPDATE Account 
                SET username = ?, phonenumber = ?, email = ?, fname = ?, lname = ?, picture = ?, description = ? 
                WHERE idAccount = ?", 
            [
                $username, $phonenumber, $email, $fname, $lname, $picture, $description, $idAccount
            ]);
        
        
            return redirect()->route('user.index')
                ->with('success', 'อัปเดตโปรไฟล์สำเร็จ!');
        }

        else if(session('role') == "chef")
        {
            $user = Auth::user();
            $idchef = DB::table('Chef')->where('idAccount', $user->idAccount)->value('idChef');
          
        
            // ตรวจสอบข้อมูลที่รับเข้ามา
            $request->validate([
                'username' => 'required|string|max:255',
                'picture' => 'nullable|image|mimes:jpeg,png,jpg,gif,jfif|max:2048',
                'description' => 'nullable|string|max:45',
            ]);
        
            // กำหนดค่าเริ่มต้นของรูปภาพ
            $picture = $user->picture; // ใช้รูปเดิมถ้าไม่มีอัปโหลดใหม่
        
            // ตรวจสอบว่ามีการอัปโหลดรูปภาพใหม่หรือไม่
            if ($request->hasFile('picture')) {
                $file = $request->file('picture'); 
                $filename = time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('storage/uploads/profile/'), $filename);
                $picture = 'storage/uploads/profile/' . $filename; // อัปเดต path ใหม่
            }
        
            // กำหนดค่าพารามิเตอร์ที่จะอัปเดต
            $idAccount = $user->idAccount;
            $username = $request->username;
            $description = $request->description;
            $phonenumber = $request->phonenumber;
        
            // ใช้ SQL อัปเดตข้อมูลในฐานข้อมูล
            DB::update("UPDATE Account 
                SET  phonenumber = ?, picture = ?, description = ? 
                WHERE idAccount = ?", 
            [
                $phonenumber,$picture, $description, $idAccount
            ]);

            DB::update("UPDATE Chef 
            SET  name = ? 
            WHERE idChef = ?", 
            [
            $username, $idchef
            ]);
        
        
            return redirect()->route('user.index')
                ->with('success', 'อัปเดตโปรไฟล์สำเร็จ!');
        }

        else if(session('role') == "studio")
        {
            $user = Auth::user();
            $idstudio = DB::table('Studio')->where('idAccount', $user->idAccount)->value('idtable1');
          
        
            // ตรวจสอบข้อมูลที่รับเข้ามา
            $request->validate([
                'username' => 'required|string|max:255',
                'picture' => 'nullable|image|mimes:jpeg,png,jpg,gif,jfif|max:2048',
                'description' => 'nullable|string|max:45',
            ]);
        
            // กำหนดค่าเริ่มต้นของรูปภาพ
            $picture = $user->picture; // ใช้รูปเดิมถ้าไม่มีอัปโหลดใหม่
        
            // ตรวจสอบว่ามีการอัปโหลดรูปภาพใหม่หรือไม่
            if ($request->hasFile('picture')) {
                $file = $request->file('picture'); 
                $filename = time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('storage/uploads/profile/'), $filename);
                $picture = 'storage/uploads/profile/' . $filename; // อัปเดต path ใหม่
            }
        
            // กำหนดค่าพารามิเตอร์ที่จะอัปเดต
            $idAccount = $user->idAccount;
            $username = $request->username;
            $description = $request->description;
            $phonenumber = $request->phonenumber;
        
            // ใช้ SQL อัปเดตข้อมูลในฐานข้อมูล
            DB::update("UPDATE Account 
                SET  phonenumber = ?, picture = ?, description = ? 
                WHERE idAccount = ?", 
            [
                $phonenumber,$picture, $description, $idAccount
            ]);

            DB::update("UPDATE Studio
            SET  name = ? 
            WHERE idtable1 = ?", 
            [
            $username, $idstudio
            ]);
        
        
            return redirect()->route('user.index')
                ->with('success', 'อัปเดตโปรไฟล์สำเร็จ!');
        }

        else if(session('role') == "shop")
        {
            $user = Auth::user();
            $idshop = DB::table('Shop')->where('idAccount', $user->idAccount)->value('idShop');
            $shop = DB::table('Shop')->where('idAccount', $user->idAccount)->where('status', "complete")->first();
          
        
            // ตรวจสอบข้อมูลที่รับเข้ามา
            try {
                $validatedData = $request->validate([
                    'username' => 'required|string|max:255',
                    'picture' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,jfif|max:2048',
                    'description' => 'nullable|string|max:45',
                ]);
        
                
        
            } catch (ValidationException $e) {
                dd($e->errors()); // แสดง error message ของ validation
            }
        
            // กำหนดค่าเริ่มต้นของรูปภาพ
            $picture = $shop->logo; // ใช้รูปเดิมถ้าไม่มีอัปโหลดใหม่
        
            // ตรวจสอบว่ามีการอัปโหลดรูปภาพใหม่หรือไม่
            if ($request->hasFile('picture')) {
                $file = $request->file('picture'); 
                $filename = time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('storage/uploads/logo/'), $filename);
                $picture = 'storage/uploads/logo/' . $filename; // อัปเดต path ใหม่
            }
           
        
            // กำหนดค่าพารามิเตอร์ที่จะอัปเดต
            $idAccount = $user->idAccount;
            $username = $request->username;
            $description = $request->description;
            $phonenumber = $request->phonenumber;
        
            // ใช้ SQL อัปเดตข้อมูลในฐานข้อมูล
            DB::update("UPDATE Account 
                SET  phonenumber = ?,  description = ? 
                WHERE idAccount = ?", 
            [
                $phonenumber, $description, $idAccount
            ]);

            DB::update("UPDATE Shop
            SET  name = ? , logo = ?
            WHERE idshop = ?", 
            [
            $username, $picture, $idshop
            ]);
        
        
            return redirect()->route('user.index')
                ->with('success', 'อัปเดตโปรไฟล์สำเร็จ!');
        }
    }
    


    public function formeditprofile()
    {
        if (session('role') == "chef") {
            return view('chef.formeditprofile');
        } elseif (session('role') == "shop") {
            return view('shop.formeditprofile');
        } elseif (session('role') == "studio") {
            return view('studio.formeditprofile');
        } else {
            return view('user.formeditprofile');
        }
      
    }

  



    public function formchef()
    {
        $userId = Auth::id(); // ดึง id ของผู้ใช้ที่ล็อกอิน

        // ตรวจสอบว่าผู้ใช้เคยส่งคำขอหรือไม่
        $existingRequest = ChefModel::where('idAccount', $userId)
                                    ->where('status', 'pending')
                                    ->first();
    
        if ($existingRequest) {
            return redirect()->route('course.main')->with('error', 'คุณได้ส่งคำขอแล้ว และกำลังอยู่ในระหว่างตรวจสอบ!');
        }
            return view('user.formchef');
       
      
    }

    public function formstudio()
    {
        $userId = Auth::id(); // ดึง id ของผู้ใช้ที่ล็อกอิน

        // ตรวจสอบว่าผู้ใช้เคยส่งคำขอหรือไม่
     
        $existingRequest = StudioModel::where('idAccount', $userId)
                                    ->where('status', 'pending')
                                    ->first();
        
    
        if ($existingRequest) {
            return redirect()->route('course.main')
            ->with('error', 'คุณได้ส่งคำขอแล้ว และกำลังอยู่ในระหว่างตรวจสอบ!')
            ;
        }
       
            return view('user.formstudio');
    
    }

    

    public function formshop()
    {
        $userId = Auth::id(); // ดึง id ของผู้ใช้ที่ล็อกอิน

        // ตรวจสอบว่าผู้ใช้เคยส่งคำขอหรือไม่
        $existingRequest = ShopModel::where('idAccount', $userId)
                                    ->where('status', 'pending')
                                    ->first();
    
        if ($existingRequest) {
            return redirect()->route('course.main')->with('error', 'คุณได้ส่งคำขอแล้ว และกำลังอยู่ในระหว่างตรวจสอบ!');
        }
       
            return view('user.formshop');
       
      
    }
    
    public function chef(Request $request)
{
    try {
        $validatedData = $request->validate([
            'first_name' => 'required|string|max:255',
            'chef_name' => 'required|string|max:255',
            'id_card' => 'required|image|mimes:jpeg,png,jpg,webp,jfif,pdf|max:2048',
            'education_cert' => 'required|image|mimes:jpeg,png,jpg,webp,jfif,pdf|max:2048',
        ]);
    } catch (ValidationException $e) {
        return back()->withErrors($e->errors())->withInput();
    }


    if ($request->hasFile('id_card')) {
        $file = $request->file('id_card'); 
        $filename = time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('storage/uploads/id_cards/'), $filename);
        $id_card = 'storage/uploads/id_cards/' . $filename; // อัปเดต path ใหม่
    }

    if ($request->hasFile('education_cert')) {
        $file = $request->file('education_cert'); 
        $filename = time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('storage/uploads/education_certs/'), $filename);
        $education_cert = 'storage/uploads/education_certs/' . $filename; // อัปเดต path ใหม่
    }

    $accountId = DB::table('Account')->where('fname', $request->first_name)->value('idAccount');
    $timeRequest = Carbon::now('Asia/Bangkok');
    // บันทึกข้อมูลลงในฐานข้อมูล
    DB::insert("INSERT INTO Chef (name, pic_idcard, pic_certificate, idAccount, status , timeRequest) 
    VALUES (?, ?, ?, ?, ?,?)", 
    [
        $request->chef_name,         // ชื่อเชฟจาก request
        $id_card,                    // รหัสบัตรประชาชน
        $education_cert,             // ใบรับรองการศึกษา
        $accountId,                  // ไอดีของบัญชี
        'pending'         ,           // สถานะของเชฟ
        $timeRequest
    ]);

    return redirect()->route('course.main')->with('success', 'ส่งคำขอเรียบร้อยแล้ว!');
}


    public function shop(Request $request)
    {
            // ตรวจสอบข้อมูลที่รับมา
        try {
            $request->validate([
                'first_name' => 'required|string|max:255',
                'shop_name' => 'required|string|max:255',
                'id_card' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
                'education_cert' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
                'logo' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            ]);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }
       
       
    
        // โฟลเดอร์สำหรับเก็บไฟล์ (ใน public/uploads)
        
        if ($request->hasFile('id_card')) {
            $file = $request->file('id_card'); 
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('storage/uploads/id_cards/'), $filename);
            $id_card = 'storage/uploads/id_cards/' . $filename; // อัปเดต path ใหม่
        }
    
        if ($request->hasFile('education_cert')) {
            $file = $request->file('education_cert'); 
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('storage/uploads/education_certs/'), $filename);
            $education_cert = 'storage/uploads/education_certs/' . $filename; // อัปเดต path ใหม่
        }

        if ($request->hasFile('logo')) {
            $file = $request->file('logo'); 
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('storage/uploads/education_certs/'), $filename);
            $logo = 'storage/uploads/logo/' . $filename; // อัปเดต path ใหม่
        }

        $timeRequest = Carbon::now('Asia/Bangkok');
        $accountId = DB::table('Account')->where('fname',  $request->first_name)->value('idAccount');

        // บันทึกข้อมูลลงในฐานข้อมูล
        DB::insert("INSERT INTO Shop (name, pic_idcard, pic_dbd, logo, idAccount, status, timeRequest) 
        VALUES (?, ?, ?, ?, ?, ?,?)", 
        [
            $request->shop_name,  // ชื่อร้านจาก request
            $id_card,              // รหัสบัตรประชาชน
            $education_cert,       // ใบรับรองการศึกษา
            $logo,                 // โลโก้ของร้าน
            $accountId,            // ไอดีของบัญชี
            'pending'    ,          // สถานะร้านที่กำหนด
            $timeRequest
        ]);


        return redirect()->route('course.main')->with('success', 'ส่งคำขอเรียบร้อยแล้ว!');

    }

    public function studio(Request $request)
    {
        // ตรวจสอบข้อมูลที่รับมา

        try {
            $request->validate([
                'first_name' => 'required|string|max:255',
                'studio_name' => 'required|string|max:255',
                'id_card' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
                'dbd' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            ]);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }
       
    
        if ($request->hasFile('id_card')) {
            $file = $request->file('id_card'); 
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('storage/uploads/id_cards/'), $filename);
            $id_card = 'storage/uploads/id_cards/' . $filename; // อัปเดต path ใหม่
        }

        if ($request->hasFile('dbd')) {
            $file = $request->file('dbd'); 
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('storage/uploads/dbd/'), $filename);
            $logo = 'storage/uploads/dbd/' . $filename; // อัปเดต path ใหม่
        }
        $accountId = DB::table('Account')->where('fname',  $request->first_name)->value('idAccount');
       
        $timeRequest = Carbon::now('Asia/Bangkok');
        
        DB::insert("INSERT INTO Studio (name, pic_idcard, pic_dbd, idAccount, status, timeRequest) 
            VALUES (?, ?, ?, ?, ?, ?)", 
            [
                $request->studio_name,  // ค่าจากฟอร์ม studio_name
                $id_card,                // ค่าของ id_card
                $logo,                   // ค่าของ logo
                $accountId,              // ค่าของ accountId
                'pending',               // ค่า status ที่กำหนด
                $timeRequest    // เวลาที่จะเก็บใน timeRequest
            ]);

        return redirect()->route('course.main')->with('success', 'ส่งคำขอเรียบร้อยแล้ว!');

    }

    public function checkrole()
    {
        return view('user.checkrole');

    }

    


}
