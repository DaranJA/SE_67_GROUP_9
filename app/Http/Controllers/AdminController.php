<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AccountModel;
use App\Models\ChefModel;
use App\Models\ShopModel;
use App\Models\StudioModel;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    
    function chefmanage() {
        $dataChef = ChefModel::getAllChef();
        return view('admin.chefmanage', compact('dataChef'));
    }

    function chefconfirm() {
        $dataChef = ChefModel::searchChef('pending');
        return view('admin.confirmchef',compact('dataChef'));
    }

    function shopmanage() {
        $dataShop = ShopModel::getAllShop();
        return view('admin.shopmanage',compact('dataShop'));
    }

    function shopconfirm() {
        $dataShop = ShopModel::searchShop('pending');
        return view('admin.confirmshop',compact('dataShop'));
    }

    function studiomanage() {
        $dataStudio = StudioModel::getAllStudios();
        return view('admin.studiomanage',compact('dataStudio'));
    }

    function studioconfirm() {
        $dataStudio = StudioModel::searchStudios('pending');
        return view('admin.confirmstudio',compact('dataStudio'));
    }

    function user() {
        $dataUser = AccountModel::getAllUser();
        return view('admin.home',compact('dataUser'));
    }

    function storeDataUser(Request $request) {
        $request->validate([
            'username' => 'required',
            'phonenumber' => 'required',
            'email' => 'required',
            'password' => 'required',
            'fname' => 'required',
            'lname' => 'required',
            'picture' => 'required',
            'description' => 'required',
        ]);
        AccountModel::storeUser($request->username, 
                                $request->phonenumber, 
                                $request->email, 
                                $request->password, 
                                $request->fname, 
                                $request->lname, 
                                $request->picture, 
                                $request->description);
        return redirect()->route('admin.home')->with('success','ข้อมูลของผู้ใช้งานถูกบันทึกเรียบร้อยแล้ว');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'username' => 'required',
            'phonenumber' => 'required',
            'description' => 'required',
        ]);
  
        AccountModel::updateUser($id, $request->username, $request->phonenumber, $request->description);
        return redirect()->route('admin.home')->with('success', 'โพสต์ถูกอัปเดตแล้ว!');
    }
  
    public function destroy($id)
    {
        AccountModel::deletePost($id);
        return redirect()->route('admin.home')->with('success', 'โพสต์ถูกลบแล้ว!');
    }
}
