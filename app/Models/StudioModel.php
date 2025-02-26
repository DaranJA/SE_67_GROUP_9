<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class StudioModel extends Model
{
    use HasFactory;
    protected $table = 'Studio'; // เชื่อมกับตาราง Studio
    protected $primaryKey = 'idtable1';
    protected $fillable = ['name','pic_idcard','pic_dbd','status','description_status']; // ระบุคอลัมน์ที่แก้ไขได้

    public static function getAllStudio() {
        return DB::table('Studio')->get();
    }

}
