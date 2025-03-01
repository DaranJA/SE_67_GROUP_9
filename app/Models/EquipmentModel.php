<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class EquipmentModel extends Model
{
    protected $table = 'Equipment';
    protected $primaryKey = 'idEquipment';
    public $timestamps = false;

    protected $fillable = [
        'name',
        'size'
    ];

    public function kitchens()
    {
        return $this->belongsToMany(StudioKitchenModel::class, 'Studio_Kitchen_Equipment', 'idEquipment', 'idStudio_Kitchen');
    }
    
    public static function getAll() {
        return DB::table('Equipment')
            ->select('idEquipment', 'name', 'size')
            ->get();
    }

    public static function get($id) {
        return DB::table('Equipment')
            ->where('idEquipment', $id)
            ->first();
    }

    public static function insert($data) {
        return DB::table('Equipment')->insert([
            'name' => $data['name'],
            'size' => $data['size']
        ]);
    }

    public static function updateEquipment($id, $data) {
        return DB::table('Equipment')
            ->where('idEquipment', $id)
            ->update([
                'name' => $data['name'],
                'size' => $data['size']
            ]);
    }

    public static function search($keyword) {
        return DB::table('Equipment')
            ->where('name', 'LIKE', "%{$keyword}%")
            ->orWhere('size', 'LIKE', "%{$keyword}%")
            ->get();
    }

    public static function remove($id) {
        return DB::table('Equipment')
            ->where('idEquipment', $id)
            ->delete();
    }

    public function studioKitchens() {
        return $this->belongsToMany(
            StudioKitchenModel::class,
            'Studio_Kitchen_Equipment',
            'idEquipment',
            'idStudio_Kitchen'
        );
    }
}
