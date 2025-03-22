<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\AccountModel;
use App\Models\ChefModel;
use App\Models\RoleModel;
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

    function updateChefStatus(Request $request, $idChef, $idAccount) {
        $dataChef = $request->validate([
            'status' => 'required',
            'description_status' => 'nullable',
            'idAdmin' => 'required'
        ]);

        $updatedChef = ChefModel::updateChef($idChef, $dataChef);
        
        if ($dataChef['status'] == 'complete') {
            $Role = RoleModel::searchRole('chef')->first();
            $user = Account::getUser($idAccount);
            $user->roles()->syncWithoutDetaching([$Role->idRole]); 
        }
        if ($updatedChef) {
            return redirect()->route('admin.chefmanage')->with('success', 'สถานะของเชฟได้รับการอัปเดตแล้ว!');
        }

        return back()->withErrors(['msg' => 'ไม่สามารถอัปเดตสถานะได้']);
    }

    public function searchChef(Request $request)
    {
        $query = $request->input('query');
        if ($query) {
            $chef = ChefModel::AdminSearchChef($query);
        } 
        else {
            $chef = ChefModel::searchChef('complete'); // ถ้าไม่ค้นหาให้แสดงทั้งหมด
        }

        return response()->json($chef);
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

    function updateShopStatus(Request $request, $idShop, $idAccount) {
        $dataShop = $request->validate([
            'status' => 'required',
            'description_status' => 'nullable',
            'idAdmin' => 'required',
        ]);

        $updatedShop = ShopModel::updateShop($idShop, $dataShop);
        if ($dataShop['status'] == 'complete') {
            $Role = RoleModel::searchRole('shop')->first();
            $user = Account::getUser($idAccount);
            $user->roles()->syncWithoutDetaching([$Role->idRole]); 
        }
        if ($updatedShop) {
            return redirect()->route('admin.shopmanage')->with('success', 'สถานะของร้านค้าได้รับการอัปเดตแล้ว!');
        }

        return back()->withErrors(['msg' => 'ไม่สามารถอัปเดตสถานะได้']);
    }

    public function searchShop(Request $request)
    {
        $query = $request->input('query');
        if ($query) {
            $shop = ShopModel::AdminSearchShop($query);
        } 
        else {
            $shop = ShopModel::searchShop('complete');// ถ้าไม่ค้นหาให้แสดงทั้งหมด
        }

        return response()->json($shop);
    }

    // Studio

    function studiomanage() {
        $dataStudio = StudioModel::search('complete');
        return view('admin.studiomanage',compact('dataStudio'));
    }

    function studioconfirm() {
        $dataStudio = StudioModel::search('pending');
        return view('admin.confirmstudio',compact('dataStudio'));
    }

    function verifyStudio($idStudio, $idAccount) {
        $dataStudio = StudioModel::get($idStudio);
        $dataUser = Account::getUser($idAccount);
        return view('admin.checkstudio',compact('dataStudio', 'dataUser'));
    }

    function updateStudioStatus(Request $request, $idStudio, $idAccount) {
        $dataStudio = $request->validate([
            'status' => 'required',
            'description_status' => 'nullable',
            'idAdmin' => 'required'
        ]);

        $updatedStudio = StudioModel::updateStudio($idStudio, $dataStudio);
        if ($dataStudio['status'] == 'complete') {
            $Role = RoleModel::searchRole('studio')->first();
            $user = Account::getUser($idAccount);
            $user->roles()->syncWithoutDetaching([$Role->idRole]); 
        }
        if ($updatedStudio) {
            return redirect()->route('admin.studiomanage')->with('success', 'สถานะของสตูดิโอได้รับการอัปเดตแล้ว!');
        }

        return back()->withErrors(['msg' => 'ไม่สามารถอัปเดตสถานะได้']);
    }
    public function searchStudio(Request $request)
    {
        $query = $request->input('query');
        if ($query) {
            $studio = StudioModel::AdminSearchStudio($query);
        } 
        else {
            $studio = StudioModel::search('complete'); // ถ้าไม่ค้นหาให้แสดงทั้งหมด
        }

        return response()->json($studio);
    }


    // User

    function user() {
        $dataUser = Account::getAllUser();
        return view('admin.home',compact('dataUser'));
    }

    public function profileUser($id) {
        $datauser = Account::getUser($id);
        return view('admin.userprofile',compact('datauser'));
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
    
    public function searchUser(Request $request)
    {
        $query = $request->input('query');
        if ($query) {
            $accounts = Account::searchUser($query);
        } 
        else {
            $accounts = Account::getAllUser(); // ถ้าไม่ค้นหาให้แสดงทั้งหมด
        }

        return response()->json($accounts);
    }


    //test function 
    public function getRole(){
        $id = 1;
        $user = Account::getUser($id);
        $roles = $user->roles;
        foreach($roles as $role){
            echo $role->name." ";
        }
        $idAccount = 4;
        $Role = RoleModel::searchRole('chef')->first();
        $Chef = Account::getUser($idAccount);            

        echo "///".$Role->idRole;
        echo "///".$Chef->username;

    }
}
