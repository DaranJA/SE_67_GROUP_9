<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class StudioModel extends Model
{
    protected $table = 'Studio';
    protected $primaryKey = 'idtable1';
    public $timestamps = false;

    protected $fillable = ['name', 'pic_idcard', 'pic_dbd', 'status', 'description_status', 'idAccount', 'idAdmin' ,'timeRequest'];

    public function equipments()
    {
        return $this->belongsToMany(EquipmentModel::class, 'Studio_Kitchen_Equipment', 'idStudio_Kitchen', 'idEquipment');
    }
    public function kitchens()
    {
        return $this->hasMany(StudioKitchenModel::class, 'idtable1', 'idtable1');
    }

    public static function getAll() {
        return DB::table('Studio')->get();
    }

    public static function get($id) {
        return DB::table('Studio')->where('idtable1', $id)->first();
    }

    public static function insert($data) {
        return DB::table('Studio')->insertGetId($data);
    }

    public static function updateStudio($id, $data) {
        return DB::table('Studio')->where('idtable1', $id)->update($data);
    }

    public static function search($keyword) {
        return DB::table('Studio')
            ->where('name', 'LIKE', "%{$keyword}%")
            ->orWhere('status', 'LIKE', "%{$keyword}%")
            ->get();
    }

    public static function AdminSearchStudio($keyword) {
        return self::where('name', 'LIKE', "%$keyword%")
                ->where('status', 'LIKE', "complete")
                ->get();
    }

    public static function remove($id) {
        return DB::table('Studio')->where('idtable1', $id)->delete();
    }

    public static function getByStatus($status) {
        return DB::table('Studio')->where('status', $status)->get();
    }
}
