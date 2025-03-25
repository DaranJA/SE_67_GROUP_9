<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\AccountModel;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    function storeDataUser(Request $request) {
        $datauser = $request->validate([
            'username' => 'required',
            'phonenumber' => 'required',
            'email' => 'required',
            'password' => 'required',
            'fname' => 'required',
            'lname' => 'required',
            'picture' => 'required',
            'description' => 'required',
        ]);
        Account::storeUser($datauser);
        //return redirect()->route('')->with('success','สมัครบัญชีสำเร็จแล้ว');
    }

    public function editUser($id) {
        $datauser = Account::getUser($id);
        //return view('',compact('datauser'));
    }

    public function update(Request $request, $id){
        $datauser = $request->validate([
            'username' => 'sometimes',
            'phonenumber' => 'sometimes',
            'description' => 'sometimes',
        ]);
  
        Account::updateUser($id, $datauser);
        //return redirect()->route('')->with('success', 'บัญชีได้รับอัปเดตแล้ว!');
    }

    public function searchForAccount(Request $request)
    {
        $query = $request->input('query');
        if ($query) {
            $accounts = Account::searchForAccount($query);
        } 
        else {
            $accounts = Account::getAllUser(); // ถ้าไม่ค้นหาให้แสดงทั้งหมด
        }

        return response()->json($accounts);
    }
  
    public function destroy($id)
    {
        Account::deleteUser($id);
        //return redirect()->route('')->with('success', 'บัญชีถูกลบแล้ว!');
    }

    //test function
    public function getRole(){
        $id = 1;
        $user = Account::getUser($id);
        $roles = $user->roles;
        foreach($roles as $role){
            echo $role->name;
        }
    }

    public function getUserRoles($accountId)
    {
    $account = Account::find($accountId);

    if (!$account) {
        return response()->json(['message' => 'Account not found'], 404);
    }

    // ดึง Roles ของผู้ใช้
    $roles = $account->roles()->pluck('name');

    return response()->json([
        'account' => $account->name,
        'roles' => $roles
    ]);
}

}
