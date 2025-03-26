<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable; // ✅ ใช้ Authenticatable แทน Model
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use App\Models\RoleModel;

class Account extends Authenticatable
{
    use HasFactory;

    protected $primaryKey = 'idAccount';
    protected $table = 'Account'; // ✅ ระบุชื่อตาราง (ถ้าชื่อไม่ตรงกับ Laravel naming convention)
    protected $fillable = ['username','phonenumber','email','password','fname','lname','picture','description','isAdmin']; // ✅ ต้องมี username และ password
    protected $hidden = ['password']; // ✅ ป้องกันไม่ให้ password ถูกเรียกใช้โดยตรง
    public $timestamps = false; 
    protected $guarded = [];

    protected $casts = [
        'isAdmin' => 'boolean',
    ];
    
    public static function getAllUser(){
        return self::all();
    }

    public static function getUser($id){
        return self::find($id);
    }

    public static function storeUser($data){
        return self::create($data);
    }

    public static function updateUser($id, $data)
    {
        $user = self::find($id);
        if ($user) {
            $user->update($data);
            return $user;
        }
        return null;
    }

    public static function deleteUser($id)
    {
        $user = self::find($id);
        if ($user) {
            return $user->delete();
        }
        return false;    
    }
    public static function searchUser($keyword) {
        return self::where('username', 'LIKE', "%$keyword%")
                ->orWhere('phonenumber', 'LIKE', "%$keyword%")
                ->orWhere('email', 'LIKE', "%$keyword%")
                ->orWhere('fname', 'LIKE', "%$keyword%")
                ->orWhere('lname', 'LIKE', "%$keyword%")
                ->get();
    }
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(RoleModel::class, 'Role_Account', 'idAccount', 'idRole');
    }
    public function locations()
    {
        return $this->hasMany(LocationModel::class, 'idAccount', 'idAccount');
    }
}
