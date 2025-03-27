<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LocationModel extends Model
{
    use HasFactory;
    protected $table = 'Location'; // กำหนดชื่อตาราง (หากไม่ใช่ชื่อเริ่มต้น)
    protected $primaryKey = 'idLocation'; // ระบุ Primary Key
    protected $fillable = ['location','name','phonenumber','idAccount'];
    public $timestamps = false; // ปิด timestamps ถ้าไม่มี created_at และ updated_at

    // ความสัมพันธ์กับ Account (ถ้ามี)
    public function account()
    {
        return $this->belongsTo(Account::class, 'idAccount', 'idAccount');
    }

    public static function getUserLocation($idAccount){
        return self::where('idAccount', $idAccount)->get();
    }
}
