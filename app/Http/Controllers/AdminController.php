<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\AccountModel;
use App\Models\ChefModel;
use App\Models\ShopModel;
use App\Models\StudioModel;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Chef

    function chefmanage() {
        $dataChef = ChefModel::getAllChef();
        return view('admin.chefmanage', compact('dataChef'));
    }

    function chefconfirm() {
        $dataChef = ChefModel::searchChef('pending');
        return view('admin.confirmchef',compact('dataChef'));
    }

    // Shop

    function shopmanage() {
        $dataShop = ShopModel::getAllShop();
        return view('admin.shopmanage',compact('dataShop'));
    }

    function shopconfirm() {
        $dataShop = ShopModel::searchShop('pending');
        return view('admin.confirmshop',compact('dataShop'));
    }

    // Studio

    function studiomanage() {
        $dataStudio = StudioModel::getAllStudios();
        return view('admin.studiomanage',compact('dataStudio'));
    }

    function studioconfirm() {
        $dataStudio = StudioModel::searchStudios('pending');
        return view('admin.confirmstudio',compact('dataStudio'));
    }

    // User

    function user() {
        $dataUser = Account::getAllUser();
        return view('admin.home',compact('dataUser'));
    }

    public function editUser($id) {
        $datauser = Account::getUser($id);
        return view('admin.edituser',compact('datauser'));
    }

    public function updateUser(Request $request, $id)
    {
        // ตรวจสอบค่าที่รับมา
        $datauser = $request->validate([
            'username' => 'required',
            'phonenumber' => 'required',
            'description' => 'nullable',
        ]);

        // อัปเดตข้อมูลผู้ใช้
        $updatedUser = Account::updateUser($id, $datauser);

        if ($updatedUser) {
            return redirect()->route('admin.home')->with('success', 'บัญชีได้รับการอัปเดตแล้ว!');
        }

        return back()->withErrors(['msg' => 'ไม่สามารถอัปเดตข้อมูลได้']);
    }
  
    public function destroy($id)
    {
        Account::deleteUser($id);
        return redirect()->route('admin.home')->with('success', 'บัญชีถูกลบแล้ว!');
    }
    
    //test function 
    public function getRole(){
        $id = 1;
        $user = Account::getUser($id);
        $roles = $user->roles;
        foreach($roles as $role){
            echo $role->name." ";
        }
    }
}
