<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\ChefModel;
use App\Models\ShopModel;
use App\Models\StudioModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class UserController extends Controller
{
    
    public function index()
    {
        if(session(['role' => "chef"])){
            return view('chef.profile');
        }
        else  if(session(['role' => "shop"]))
        {
            return view('shop.profile');
        }
        else  if(session(['role' => "studio"]))
        {
            return view('studio.profile');
        }
        else{
            return view('user.profile');
        }
      
    }

    public function formeditprofile()
    {
        // if(session(['role' => "chef"])){
        //     return view('chef.profile');
        // }
        // else
        // {
            return view('user.formeditprofile');
        // }
      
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
            return redirect()->route('course.main')->with('error', 'คุณได้ส่งคำขอแล้ว และกำลังอยู่ในระหว่างตรวจสอบ!');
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
        // ตรวจสอบข้อมูลที่รับมา
        $request->validate([
            'first_name' => 'required|string|max:255',
            'chef_name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'id_card' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'education_cert' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);
    
        // โฟลเดอร์สำหรับเก็บไฟล์ (ใน public/uploads)
        $destinationPath = public_path('storage/uploads');
    
        // อัปโหลดไฟล์ไปยัง public/uploads และสร้างชื่อไฟล์ใหม่
        $idCardFileName = time() . '_idcard.' . $request->file('id_card')->getClientOriginalExtension();
        $educationCertFileName = time() . '_certificate.' . $request->file('education_cert')->getClientOriginalExtension();
    
        $request->file('id_card')->move($destinationPath, $idCardFileName);
        $request->file('education_cert')->move($destinationPath, $educationCertFileName);
        $accountId = DB::table('Account')->where('fname',  $request->first_name)->value('idAccount');

        // บันทึกข้อมูลลงในฐานข้อมูล
        ChefModel::create([
            'name' => $request->chef_name,
            'pic_idcard' => $idCardFileName,
            'pic_certificate' => $educationCertFileName,
            'idAccount' =>  $accountId,
            'status' => "pending"
        ]);

        return back()->with('success', 'ส่งคำขอเรียบร้อยแล้ว!');
    }

    public function shop(Request $request)
    {
        // ตรวจสอบข้อมูลที่รับมา
        $request->validate([
            'first_name' => 'required|string|max:255',
            'shop_name' => 'required|string|max:255',
            'id_card' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'education_cert' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'logo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);
    
        // โฟลเดอร์สำหรับเก็บไฟล์ (ใน public/uploads)
        $destinationPath = public_path('storage/uploads');
    
        // อัปโหลดไฟล์ไปยัง public/uploads และสร้างชื่อไฟล์ใหม่
        $idCardFileName = time() . '_idcard.' . $request->file('id_card')->getClientOriginalExtension();
        $educationCertFileName = time() . '_certificate.' . $request->file('education_cert')->getClientOriginalExtension();
        $logo = time() . '_logo.' . $request->file('logo')->getClientOriginalExtension();
    
        $request->file('id_card')->move($destinationPath, $idCardFileName);
        $request->file('education_cert')->move($destinationPath, $educationCertFileName);
        $request->file('logo')->move($destinationPath, $logo);
        $accountId = DB::table('Account')->where('fname',  $request->first_name)->value('idAccount');

        // บันทึกข้อมูลลงในฐานข้อมูล
        ShopModel::create([
            'name' => $request->shop_name,
            'pic_idcard' => $idCardFileName,
            'pic_dbd' => $educationCertFileName,
            'logo' => $logo,
            'idAccount' =>  $accountId,
            'status' => "pending"
        ]);

        return redirect()->route('course.main')->with('success', 'ส่งคำขอเรียบร้อยแล้ว!');

    }

    public function studio(Request $request)
    {
        // ตรวจสอบข้อมูลที่รับมา
        $request->validate([
            'first_name' => 'required|string|max:255',
            'studio_name' => 'required|string|max:255',
            'id_card' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'logo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);
    
        // โฟลเดอร์สำหรับเก็บไฟล์ (ใน public/uploads)
        $destinationPath = public_path('storage/uploads');
    
        // อัปโหลดไฟล์ไปยัง public/uploads และสร้างชื่อไฟล์ใหม่
        $idCardFileName = time() . '_idcard.' . $request->file('id_card')->getClientOriginalExtension();
        $logo = time() . '_logo.' . $request->file('logo')->getClientOriginalExtension();
    
        $request->file('id_card')->move($destinationPath, $idCardFileName);
        $request->file('logo')->move($destinationPath, $logo);
        $accountId = DB::table('Account')->where('fname',  $request->first_name)->value('idAccount');

        // บันทึกข้อมูลลงในฐานข้อมูล
        StudioModel::create([
            'name' => $request->studio_name,
            'pic_idcard' => $idCardFileName,
            'pic_dbd' => $logo,
            'idAccount' =>  $accountId,
            'status' => "pending"
        ]);

        return redirect()->route('course.main')->with('success', 'ส่งคำขอเรียบร้อยแล้ว!');

    }


}
