<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AccountModel;
use Illuminate\Http\Request;

class AccountController extends Controller
{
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
        //return redirect()->route('')->with('success','สมัครบัญชีสำเร็จแล้ว');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'username' => 'required',
            'phonenumber' => 'required',
            'description' => 'required',
        ]);
  
        AccountModel::updateUser($id, $request->username, $request->phonenumber, $request->description);
        //return redirect()->route('')->with('success', 'บัญชีได้รับอัปเดตแล้ว!');
    }
  
    public function destroy($id)
    {
        AccountModel::deletePost($id);
        //return redirect()->route('')->with('success', 'บัญชีถูกลบแล้ว!');
    }
}
