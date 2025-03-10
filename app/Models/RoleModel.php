<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\DB;

class RoleModel extends Model
{
    use HasFactory;

    protected $primaryKey = 'idRole';
    protected $table = 'Role'; // ✅ ระบุชื่อตาราง (ถ้าชื่อไม่ตรงกับ Laravel naming convention)
    protected $fillable = ['name']; // ✅ ต้องมี username และ password
    
    public static function getRole($id){
        return self::find($id);
    }
    public static function searchRole($keyword) {
        return self::where('name', 'LIKE', "%{$keyword}%")->get();
    }
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(Account::class, 'Role_Account', 'idAccount', 'idRole');
    }
}
