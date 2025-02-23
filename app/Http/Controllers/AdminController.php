<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    function chefmanage() {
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
            [
                'idChef' => 2,
                'name' => 'B',
                'pic_idcard' => 'picidcard2.exe',
                'pic_certificate' => 'piccer2.exe',
                'status' => 'decline',
                'description_status' => 'chef soma',
                'idAccount' => 4
            ],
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
        return view('admin.chefmanage',compact('dataChef'));
    }

    function shopmanage() {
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
        return view('admin.shopmanage',compact('dataShop'));
    }

    function studiomanage() {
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
                'idtable1' => 2,
                'name' => 'bStudio',
                'pic_idcard' => '',
                'pic_dbd' => '',
                'status' => 'decline',
                'description_status' => 'wrong id card',
                'idAccount' => 2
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
        return view('admin.studiomanage',compact('dataStudio'));
    }

    function user() {
        $dataUser['Account'] = [
            [
                'idAccount' => 1,
                'username' => 'user1',
                'phonenumber' => '0123456789',
                'email' => 'user1@emaIl.com',
                'password' => '123456',
                'fname' => 'userfname',
                'lname' => 'userlname',
                'picture' => 'pic1',
                'description' => 'user1',
            ],
            [
                'idAccount' => 2,
                'username' => 'user2',
                'phonenumber' => '1122334455',
                'email' => 'user2@gmail.com',
                'password' => '00112233',
                'fname' => 'fooooooooo',
                'lname' => 'yooooooooo',
                'picture' => 'pic2',
                'description' => 'user2',
            ],
            [
                'idAccount' => 3,
                'username' => 'chef1',
                'phonenumber' => '33333333',
                'email' => 'chef1@gmail.com',
                'password' => '345678',
                'fname' => 'super',
                'lname' => 'chef',
                'picture' => 'pic3',
                'description' => 'chef1',
            ],
            [
                'idAccount' => 4,
                'username' => 'chef2',
                'phonenumber' => '44444444',
                'email' => 'chef2@gmail.com',
                'password' => '456789',
                'fname' => 'power',
                'lname' => 'chef',
                'picture' => 'pic4',
                'description' => 'chef2',
            ],
            [
                'idAccount' => 5,
                'username' => 'shop1',
                'phonenumber' => '55555555',
                'email' => 'shop1@gmail.com',
                'password' => '567890',
                'fname' => 'eeeeee',
                'lname' => 'shop',
                'picture' => 'pic5',
                'description' => 'shop1',
            ],
            [
                'idAccount' => 6,
                'username' => 'shop2',
                'phonenumber' => '66666666',
                'email' => 'shop2@gmail.com',
                'password' => '678901',
                'fname' => 'ffffff',
                'lname' => 'shopppppp',
                'picture' => 'pic6',
                'description' => 'shop2',
            ],
            [
                'idAccount' => 7,
                'username' => 'test1',
                'phonenumber' => '12345678',
                'email' => 'test1@gmail.com',
                'password' => '1234567',
                'fname' => 'test',
                'lname' => 'test',
                'picture' => 'pic7',
                'description' => 'test1',
            ],
        ];
        return view('admin.home',compact('dataUser'));
    }
}
