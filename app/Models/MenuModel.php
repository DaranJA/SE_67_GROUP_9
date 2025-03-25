<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MenuModel extends Model
{
    protected $table = 'Menu';
    protected $primaryKey = 'idMenu';
    public $timestamps = false;
    public $incrementing = true;

    protected $fillable = ['name', 'description', 'picture', 'idChef'];

    /**
     * ดึงข้อมูลเมนูทั้งหมด
     */
    public static function getAll() {
        return DB::table('Menu')->get();
    }

    /**
     * ดึงข้อมูลเมนูตาม ID
     */
    public static function get($id) {
        return DB::table('Menu')->where('idMenu', $id)->first();
    }

    /**
     * ดึงข้อมูลเมนูตาม Chef ID
     */
    public static function getByChef($chefId) {
        return DB::table('Menu')->where('idChef', $chefId)->get();
    }

    /**
     * เพิ่มเมนูใหม่
     */
    public static function insert($data) {
        // หา ID ล่าสุด
        $lastId = DB::table('Menu')->max('idMenu');
        $newId = $lastId ? $lastId + 1 : 1;
        
        $validData = [
            'idMenu' => $newId,
            'name' => $data['name'],
            'description' => $data['description'],
            'picture' => $data['picture'],
            'idChef' => $data['idChef']
        ];
        
        DB::table('Menu')->insert($validData);
        return $newId;
    }

    /**
     * อัปเดตข้อมูลเมนู
     */
    public static function updateMenu($id, $data) {
        return DB::table('Menu')->where('idMenu', $id)->update($data);
    }

    /**
     * ลบเมนู
     */
    public static function remove($id) {
        // ลบความสัมพันธ์กับวัตถุดิบก่อน
        DB::table('Menu_Ingredient')->where('idMenu', $id)->delete();
        
        // ลบเมนู
        return DB::table('Menu')->where('idMenu', $id)->delete();
    }
}
