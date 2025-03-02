<?php
/*
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class AccountModel extends Model
{
    use HasFactory;
    protected $table = 'Account';
    protected $primaryKey = 'idAccount';
    protected $fillable = ['username','phonenumber','email','password','fname','lname','picture','description'];
    
    public static function getAllUser(){
        return DB::table('Account')->get();
        //return DB::select("SELECT * FROM Account");
    }

    public static function getUser($id){
        return DB::table('Account')->where('idAccount', $id)->first();
    }

    public static function storeUser($username, $phonenumber, $email, $password, $fname, $lname, $picture, $description){
        return DB::table('Account')->insert([
            'username' => $username,
            'phonenumber' => $phonenumber,
            'email' => $email,
            'password' => $password,
            'fname' => $fname,
            'lname' => $lname,
            'picture' => $picture,
            'description' => $description,
        ]);
    }

    public static function updateUser($id, $username, $phonenumber, $description)
    {
        return DB::table('Account')->where('id', $id)->update([
            'username' => $username,
            'phonenumber' => $phonenumber,
            'description' => $description,
        ]);
    }

    public static function deleteUser($id)
    {
        return DB::table('Account')->where('id', $id)->delete();
    }
}
*/