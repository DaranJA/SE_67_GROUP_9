<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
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

    function shopmanage() {
        $dataShop = ShopModel::getAllShop();
        return view('admin.shopmanage',compact('dataShop'));
    }

    function studiomanage() {
        $dataStudio = StudioModel::getAllStudio();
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
