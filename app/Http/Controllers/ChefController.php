<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\MenuModel;
use App\Models\ChefModel;
use App\Models\MenuIngredientModel;
use App\Models\CourseModel;

class ChefController extends Controller
{
    
    public function myMenu()
    {
        // ดึง ID account ปัจจุบันจาก Auth
        $accountId = Auth::user()->idAccount;

        // ดึง Chef ID จาก account นี้
        $chef = ChefModel::where('idAccount', $accountId)->first();

        if (!$chef) {
            return redirect()->back()->with('error', 'ไม่พบข้อมูลเชฟ');
        }

        // ดึงเมนูทั้งหมดของเชฟ
        $menus = MenuModel::getByChef($chef->idChef);

        // ส่งข้อมูลไปที่ view
        return view('chef.myMenu', compact('menus'));
    }

    public function createMenu()
    {
        return view('chef.createMenu');
    }

    public function storeMenu(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $accountId = Auth::user()->idAccount;
        $chef = ChefModel::where('idAccount', $accountId)->first();

        if (!$chef) {
            return redirect()->route('chef.mymenu')->with('error', 'ไม่พบเชฟ');
        }

        $data = [
            'name' => $request->name,
            'description' => $request->description,
            'idChef' => $chef->idChef,
            'picture' => '',
        ];

        if ($request->hasFile('picture')) {
            $file = $request->file('picture');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storage/uploads'), $fileName);
            $data['picture'] = 'uploads/' . $fileName;
        }

        $menuId = MenuModel::insert($data);

        // จัดการกับวัตถุดิบ (ถ้ามี)
        if (isset($request->ingredients) && is_array($request->ingredients)) {
            foreach ($request->ingredients as $ingredient) {
                if (isset($ingredient['id']) && !empty($ingredient['id'])) {
                    DB::table('Menu_Ingredient')->insert([
                        'idMenu' => $menuId,
                        'idIngredeint' => $ingredient['id'],
                        'quantity' => $ingredient['quantity'] ?? 0,
                        'unit' => $ingredient['unit'] ?? 'กรัม',
                    ]);
                }
            }
        }

        return redirect()->route('chef.mymenu')->with('success', 'เพิ่มเมนูเรียบร้อย!');
    }

    public function editMenu($id)
    {
        $menu = MenuModel::get($id);
        return view('chef.editMenu', compact('menu'));
    }

    public function updateMenu(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'picture' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'description' => $request->description,
        ];

        // จัดการกับการอัปโหลดรูปภาพ
        if ($request->hasFile('picture')) {
            // ลบรูปเก่าถ้ามี
            $menu = MenuModel::get($id);
            if ($menu->picture && Storage::disk('public')->exists($menu->picture)) {
                Storage::disk('public')->delete($menu->picture);
            }
            
            // อัปโหลดรูปใหม่
            $picturePath = $request->file('picture')->store('uploads', 'public');
            $data['picture'] = $picturePath;
        }

        // อัพเดตข้อมูลเมนู
        MenuModel::updateMenu($id, $data);

        // จัดการกับวัตถุดิบ
        if (isset($request->ingredients) && is_array($request->ingredients)) {
            // ลบข้อมูลวัตถุดิบเก่าทั้งหมดของเมนูนี้
            DB::table('Menu_Ingredient')->where('idMenu', $id)->delete();
            
            // เพิ่มข้อมูลวัตถุดิบใหม่
            foreach ($request->ingredients as $ingredient) {
                if (isset($ingredient['id']) && !empty($ingredient['id'])) {
                    DB::table('Menu_Ingredient')->insert([
                        'idMenu' => $id,
                        'idIngredeint' => $ingredient['id'],
                        'quantity' => $ingredient['quantity'] ?? 0,
                        'unit' => $ingredient['unit'] ?? 'กรัม',
                    ]);
                }
            }
        }

        return redirect()->route('chef.mymenu')->with('success', 'อัปเดตเมนูสำเร็จ!');
    }

    public function deleteMenu($id)
    {
        // ลบรูปภาพก่อนลบเมนู
        $menu = MenuModel::get($id);
        if ($menu->picture && file_exists(public_path('storage/' . $menu->picture))) {
            unlink(public_path('storage/' . $menu->picture));
        }
        
        MenuModel::remove($id);
        return redirect()->route('chef.mymenu')->with('success', 'ลบเมนูเรียบร้อย');
    }

    public function createCourse()
    {
        return view('chef.createCourse');
    }

    public function deleteCourse($courseId)
    {
        // แก้ไขจาก courses เป็น Course (ตัวอักษรตัวใหญ่)
        $course = DB::table('Course')->where('idCourse', $courseId)->first();

        if (!$course) {
            return redirect()->back()->with('error', 'ไม่พบคอร์สที่ต้องการลบ');
        }
        
        // ตรวจสอบว่ามีนักเรียนลงทะเบียนหรือไม่
        // ต้องตรวจสอบจากตาราง Course_Student
        $studentCount = DB::table('Course_Student')
                        ->where('idCourse', $courseId)
                        ->count();
        
        if ($studentCount > 0) {
            return redirect()->back()->with('error', 'ไม่สามารถลบคอร์สที่มีผู้สมัครแล้ว');
        }
        
        // ค้นหาและอัปเดตสถานะของสตูดิโอที่เกี่ยวข้อง
        // ต้องค้นหาจากตาราง DateCourse และ Book_Studio
        $dateCourses = DB::table('DateCourse')
                        ->where('idCourse', $courseId)
                        ->get();
        
        foreach ($dateCourses as $dateCourse) {
            DB::table('Book_Studio')
                ->where('idBook_Studio', $dateCourse->idBook_Studio)
                ->where('status', 'used')
                ->update(['status' => 'complete']);
        }
        
        // ลบข้อมูลที่เกี่ยวข้องก่อน
        DB::table('Course_Menu')->where('idCourse', $courseId)->delete();
        DB::table('DateCourse')->where('idCourse', $courseId)->delete();
        
        // ลบคอร์ส
        DB::table('Course')->where('idCourse', $courseId)->delete();
        
        return redirect()->route('course.myCourse', 'ลบคอร์สเรียบร้อยแล้ว');
    }
}
