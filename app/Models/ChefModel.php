<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ChefModel extends Model
{
    use HasFactory;
    protected $table = 'Chef'; // เชื่อมกับตาราง Chef
    protected $primaryKey = 'idChef';
    protected $fillable = ['name','pic_idcard','pic_certificate','status','description_status']; // ระบุคอลัมน์ที่แก้ไขได้

    public static function getAllChef() {
        return DB::table('Chef')->get();
    }
    public static function searchChef($keyword) {
        return DB::select("SELECT * FROM Chef WHERE name like '$keyword' or status like '$keyword'");
    }
}
