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
    protected $fillable = ['name','pic_idcard','pic_certificate','status','description_status','idAccount', 'idAdmin', 'timeRequest']; // ระบุคอลัมน์ที่แก้ไขได้
    public $timestamps = false; 

    public function account()
    {
        return $this->belongsTo(Account::class, 'idAccount');
    }
    public function bookings() {
        return $this->hasMany(BookStudioModel::class, 'idChef');
    }
    public static function getAllChef() {
        return DB::table('Chef')->get();
    }

    public static function getChef($id){
        return self::find($id);
    }

    public static function storeChef($data){
        return self::create($data);
    }

    public static function searchChef($keyword) {
        return DB::select("SELECT * FROM Chef WHERE name like '$keyword' or status like '$keyword'");
    }

    public static function AdminSearchChef($keyword) {
        return self::where('name', 'LIKE', "%$keyword%")
                ->where('status', 'LIKE', "complete")
                ->get();
    }
    
    public static function updateChef($id, $data)
    {
        $chef = self::find($id);
        if ($chef) {
            $chef->update($data);
            return $chef;
        }
        return null;
    }

    public static function deleteChef($id)
    {
        $chef = self::find($id);
        if ($chef) {
            return $chef->delete();
        }
        return false;    
    }
}
