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
<<<<<<< HEAD
        $dataChef = ChefModel::getAllChef();
        return view('admin.chefmanage', compact('dataChef'));
    }

    function shopmanage() {
        $dataShop = ShopModel::getAllShop();
        return view('admin.shopmanage',compact('dataShop'));
    }

    function studiomanage() {
        $dataStudio = StudioModel::getAllStudios();
=======
        $dataChef['Chef'] = [
            [
                'idChef' => 1,
                'name' => 'A',
                'pic_idcard' => 'picidcard1.exe',
                'pic_certificate' => 'piccer1.exe',
                'status' => 'complete',
                'description_status' => 'chef sanji',
                'idAccount' => 3
            ],
        ];
        return view('admin.chefmanage',compact('dataChef'));
    }

    function chefconfirm() {
        $dataChef['Chef'] = [
            [
                'idChef' => 3,
                'name' => 'C',
                'pic_idcard' => 'picid3.exe',
                'pic_certificate' => 'piccer3.exe',
                'status' => 'pending',
                'description_status' => 'chef komatsu',
                'idAccount' => 1
            ],
        ];
        return view('admin.confirmchef',compact('dataChef'));
    }

    function shopmanage() {
        $dataShop['Shop'] = [

        ];
        return view('admin.shopmanage',compact('dataShop'));
    }

    function shopconfirm() {
        $dataShop['Shop'] = [
            [
                'idShop' => 1,
                'name' => 'shop1',
                'logo' => 'logoshop1',
                'pic_idcard' => 'pic_idcardshop1',
                'pic_dbd' => 'piv_dbdshop1',
                'status' => '',
                'description_status' => 'none',
                'idAccount' => 5
            ],
            [
                'idShop' => 2,
                'name' => 'shop2',
                'logo' => 'logoshop2',
                'pic_idcard' => 'pic_shop2',
                'pic_dbd' => 'pic_dbdshop2',
                'status' => '',
                'description_status' => 'eiei',
                'idAccount' => 6
            ],
        ];
        return view('admin.confirmshop',compact('dataShop'));
    }

    function studiomanage() {
        $dataStudio['Studio'] = [
            [
                'idtable1' => 4,
                'name' => 'IMIM Studio',
                'pic_idcard' => '',
                'pic_dbd' => '',
                'status' => 'complete',
                'description_status' => '',
                'idAccount' => 3
            ],
            [
                'idtable1' => 5,
                'name' => 'CKitchen71',
                'pic_idcard' => '',
                'pic_dbd' => '',
                'status' => 'complete',
                'description_status' => '',
                'idAccount' => 4
            ],
        ];
>>>>>>> a584b4a383d8d2edc0d2ed86d16bdd3ba09ccc83
        return view('admin.studiomanage',compact('dataStudio'));
    }

    function studioconfirm() {
        $dataStudio['Studio'] = [
            [
                'idtable1' => 1,
                'name' => 'aStudio',
                'pic_idcard' => '',
                'pic_dbd' => '',
                'status' => 'pending',
                'description_status' => '',
                'idAccount' => 1
            ],
            [
                'idtable1' => 3,
                'name' => 'bStudio',
                'pic_idcard' => '',
                'pic_dbd' => '',
                'status' => 'pending',
                'description_status' => '',
                'idAccount' => 2
            ],
        ];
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
