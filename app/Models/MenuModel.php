<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MenuModel extends Model
{   
    use HasFactory;
    protected $table = 'Menu';
    protected $primaryKey = 'idMenu';
    public $timestamps = false;

    protected $fillable = ['name', 'description', 'picture', 'idChef'];

    public function chef()
    {
        return $this->belongsTo(ChefModel::class, 'idChef', 'idChef');
    }

    // ความสัมพันธ์กับ Course_Menu
    public function courseMenus()
    {
        return $this->hasMany(CourseMenuModel::class, 'idMenu', 'idMenu');
    }

    public static function getAll() {
        return DB::table('Menu')->get();
    }

    public static function get($id) {
        return DB::table('Menu')->where('idMenu', $id)->first();
    }

    public static function insert($data) {
        return DB::table('Menu')->insertGetId($data);
    }

    public static function updateMenu($id, $data) {
        $menu = self::get($id);
        
        // ถ้ามีการอัพเดตรูปภาพใหม่ และมีรูปภาพเก่าอยู่ ให้ลบรูปภาพเก่า
        if (isset($data['picture']) && !empty($data['picture']) && !empty($menu->picture)) {
            // ตรวจสอบว่าไฟล์มีอยู่จริงก่อนลบ
            if (file_exists(public_path('storage/' . $menu->picture))) {
                unlink(public_path('storage/' . $menu->picture));
            }
        }
        
        return DB::table('Menu')->where('idMenu', $id)->update($data);
    }

    public static function search($keyword) {
        return DB::table('Menu')
            ->where('name', 'LIKE', "%{$keyword}%")
            ->orWhere('description', 'LIKE', "%{$keyword}%")
            ->get();
    }

    public static function remove($id) {
        $menu = self::get($id);
        
        // ลบรูปภาพที่เกี่ยวข้องกับเมนูนี้
        if (!empty($menu->picture)) {
            if (file_exists(public_path('storage/' . $menu->picture))) {
                unlink(public_path('storage/' . $menu->picture));
            }
        }
        
        // ลบความสัมพันธ์กับวัตถุดิบ (ถ้ามี)
        DB::table('Menu_Ingredient')->where('idMenu', $id)->delete();
        
        return DB::table('Menu')->where('idMenu', $id)->delete();
    }

    public static function getByChef($chefId) {
        return DB::table('Menu')->where('idChef', $chefId)->get();
    }
}
