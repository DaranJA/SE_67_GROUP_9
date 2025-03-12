<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\MenuModel;
use App\Models\ChefModel;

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
        $menus = MenuModel::where('idChef', $chef->idChef)->get();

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
        ]);

        $accountId = session('idAccount');
        $chef = ChefModel::where('idAccount', $accountId)->first();

        if (!$chef) {
            return redirect()->route('chef.mymenu')->with('error', 'ไม่พบเชฟ');
        }

        MenuModel::insert([
            'name' => $request->name,
            'description' => $request->description,
            'picture' => '', // เพิ่มระบบอัปโหลดได้ในอนาคต
            'idChef' => $chef->idChef,
        ]);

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
        ]);

        MenuModel::updateMenu($id, [
            'name' => $request->name,
            'description' => $request->description,
            // 'picture' => '', // เพิ่มอัปเดตภาพในอนาคต
        ]);

        return redirect()->route('chef.mymenu')->with('success', 'อัปเดตเมนูสำเร็จ!');
    }

    public function deleteMenu($id)
    {
        MenuModel::remove($id);
        return redirect()->route('chef.mymenu')->with('success', 'ลบเมนูเรียบร้อย');
    }
}
