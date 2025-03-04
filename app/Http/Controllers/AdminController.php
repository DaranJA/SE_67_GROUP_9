<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\AccountModel;
use App\Models\ChefModel;
use App\Models\ShopModel;
use App\Models\StudioModel;
use Illuminate\Http\Request;
use Psy\VersionUpdater\Checker;

class AdminController extends Controller
{
    // Chef

    function chefmanage() {
        $dataChef = ChefModel::searchChef('complete');
        return view('admin.chefmanage', compact('dataChef'));
    }

    function chefconfirm() {
        $dataChef = ChefModel::searchChef('pending');
        return view('admin.confirmchef',compact('dataChef'));
    }

    function verifyChef($idChef, $idAccount) {
        $dataChef = ChefModel::getChef($idChef);
        $dataUser = Account::getUser($idAccount);
        return view('admin.checkchef',compact('dataChef', 'dataUser'));
    }

    function updateChefStatus(Request $request, $id) {
        $dataChef = $request->validate([
            'status' => 'required',
            'description_status' => 'nullable'
        ]);

        $updatedChef = ChefModel::updateChef($id, $dataChef);

        if ($updatedChef) {
            return redirect()->route('admin.chefmanage')->with('success', 'สถานะของเชฟได้รับการอัปเดตแล้ว!');
        }

        return back()->withErrors(['msg' => 'ไม่สามารถอัปเดตสถานะได้']);
    }

    // Shop

    function shopmanage() {
        $dataShop = ShopModel::searchShop('complete');
        return view('admin.shopmanage',compact('dataShop'));
    }

    function shopconfirm() {
        $dataShop = ShopModel::searchShop('pending');
        return view('admin.confirmshop',compact('dataShop'));
    }

    function verifyShop($idShop, $idAccount) {
        $dataShop = ShopModel::getShop($idShop);
        $dataUser = Account::getUser($idAccount);
        return view('admin.checkshop',compact('dataShop', 'dataUser'));
    }

    function updateShopStatus(Request $request, $id) {
        $dataShop = $request->validate([
            'status' => 'required',
            'description_status' => 'nullable'
        ]);

        $updatedShop = ShopModel::updateShop($id, $dataShop);

        if ($updatedShop) {
            return redirect()->route('admin.shopmanage')->with('success', 'สถานะของร้านค้าได้รับการอัปเดตแล้ว!');
        }

        return back()->withErrors(['msg' => 'ไม่สามารถอัปเดตสถานะได้']);
    }

    // Studio

    function studiomanage() {
        $dataStudio = StudioModel::searchStudios('complete');
        return view('admin.studiomanage',compact('dataStudio'));
    }

    function studioconfirm() {
        $dataStudio = StudioModel::searchStudios('pending');
        return view('admin.confirmstudio',compact('dataStudio'));
    }

    function verifyStudio($idStudio, $idAccount) {
        $dataStudio = StudioModel::getStudio($idStudio);
        $dataUser = Account::getUser($idAccount);
        return view('admin.checkstudio',compact('dataStudio', 'dataUser'));
    }

    function updateStudioStatus(Request $request, $id) {
        $dataStudio = $request->validate([
            'status' => 'required',
            'description_status' => 'nullable'
        ]);

        $updatedStudio = StudioModel::updateStudio($id, $dataStudio);

        if ($updatedStudio) {
            return redirect()->route('admin.studiomanage')->with('success', 'สถานะของสตูดิโอได้รับการอัปเดตแล้ว!');
        }

        return back()->withErrors(['msg' => 'ไม่สามารถอัปเดตสถานะได้']);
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
