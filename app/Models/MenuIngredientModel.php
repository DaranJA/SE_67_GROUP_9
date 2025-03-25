<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class MenuIngredientModel extends Model
{
    protected $table = 'Menu_Ingredient';
    protected $primaryKey = 'idMenu_Ingredient';
    public $timestamps = false;
    public $incrementing = true;

    // แก้ไข $fillable ให้รวม quantity และ unit
    protected $fillable = ['idIngredeint', 'idMenu', 'quantity', 'unit'];

    /**
     * ดึงข้อมูลความสัมพันธ์ระหว่างเมนูและวัตถุดิบทั้งหมด
     */
    public static function getAll() {
        return DB::table('Menu_Ingredient')->get();
    }

    /**
     * ดึงข้อมูลความสัมพันธ์ระหว่างเมนูและวัตถุดิบตาม ID
     */
    public static function get($id) {
        return DB::table('Menu_Ingredient')->where('idMenu_Ingredient', $id)->first();
    }

    /**
     * ดึงข้อมูลวัตถุดิบทั้งหมดของเมนูที่ระบุ
     */
    public static function getIngredientsByMenu($menuId) {
        return DB::table('Menu_Ingredient')
            ->join('Ingredient', 'Menu_Ingredient.idIngredeint', '=', 'Ingredient.idIngredeint')
            ->select('Ingredient.*', 'Menu_Ingredient.*')
            ->where('Menu_Ingredient.idMenu', $menuId)
            ->get();
    }

    /**
     * เพิ่มความสัมพันธ์ระหว่างเมนูและวัตถุดิบ
     */
    public static function insert($data) {
        // หา ID ล่าสุด
        $lastId = DB::table('Menu_Ingredient')->max('idMenu_Ingredient');
        $newId = $lastId ? $lastId + 1 : 1;
        
        $validData = [
            'idMenu_Ingredient' => $newId,
            'idMenu' => $data['idMenu'],
            'idIngredeint' => $data['idIngredeint'],
            'quantity' => $data['quantity'] ?? 0,
            'unit' => $data['unit'] ?? 'กรัม'
        ];
        
        DB::table('Menu_Ingredient')->insert($validData);
        return $newId;
    }

    /**
     * อัปเดตความสัมพันธ์ระหว่างเมนูและวัตถุดิบ
     */
    public static function updateRelation($id, $data) {
        return DB::table('Menu_Ingredient')->where('idMenu_Ingredient', $id)->update($data);
    }

    /**
     * ลบความสัมพันธ์ระหว่างเมนูและวัตถุดิบ
     */
    public static function remove($id) {
        return DB::table('Menu_Ingredient')->where('idMenu_Ingredient', $id)->delete();
    }

    /**
     * ลบความสัมพันธ์ทั้งหมดของเมนูที่ระบุ
     */
    public static function removeByMenu($menuId) {
        return DB::table('Menu_Ingredient')->where('idMenu', $menuId)->delete();
    }

    /**
     * ตรวจสอบว่าเมนูมีวัตถุดิบที่ระบุหรือไม่
     */
    public static function hasIngredient($menuId, $ingredientId) {
        return DB::table('Menu_Ingredient')
            ->where('idMenu', $menuId)
            ->where('idIngredeint', $ingredientId)
            ->exists();
    }
}
