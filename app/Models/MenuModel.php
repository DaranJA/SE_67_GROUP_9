<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class MenuModel extends Model
{
    protected $table = 'Menu';
    protected $primaryKey = 'idMenu';
    public $timestamps = false;

    protected $fillable = ['name', 'description', 'picture', 'idChef'];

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
        return DB::table('Menu')->where('idMenu', $id)->update($data);
    }

    public static function search($keyword) {
        return DB::table('Menu')
            ->where('name', 'LIKE', "%{$keyword}%")
            ->orWhere('description', 'LIKE', "%{$keyword}%")
            ->get();
    }

    public static function remove($id) {
        return DB::table('Menu')->where('idMenu', $id)->delete();
    }

    public static function getByChef($chefId) {
        return DB::table('Menu')->where('idChef', $chefId)->get();
    }
}
