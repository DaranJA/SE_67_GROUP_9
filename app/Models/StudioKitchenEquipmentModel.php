<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class StudioKitchenEquipmentModel extends Model
{
    protected $table = 'Studio_Kitchen_Equipment';
    protected $primaryKey = 'idStudio_Kitchen_Equipment';
    public $timestamps = false;

    protected $fillable = [
        'idEquipment',
        'idStudio_Kitchen'
    ];

    public static function getAll() {
        return DB::table('Studio_Kitchen_Equipment')
            ->join('Equipment', 'Equipment.idEquipment', '=', 'Studio_Kitchen_Equipment.idEquipment')
            ->join('Studio_Kitchen', 'Studio_Kitchen.idStudio_Kitchen', '=', 'Studio_Kitchen_Equipment.idStudio_Kitchen')
            ->select('Studio_Kitchen_Equipment.*', 'Equipment.name as equipment_name', 'Studio_Kitchen.roomname')
            ->get();
    }

    public static function get($id) {
        return DB::table('Studio_Kitchen_Equipment')
            ->where('idStudio_Kitchen_Equipment', $id)
            ->first();
    }

    public static function insert($data) {
        return DB::table('Studio_Kitchen_Equipment')->insert([
            'idEquipment' => $data['idEquipment'],
            'idStudio_Kitchen' => $data['idStudio_Kitchen']
        ]);
    }

    public static function updateEquipment($id, $data) {
        return DB::table('Studio_Kitchen_Equipment')
            ->where('idStudio_Kitchen_Equipment', $id)
            ->update($data);
    }

    public static function search($kitchenId) {
        return DB::table('Studio_Kitchen_Equipment')
            ->join('Equipment', 'Equipment.idEquipment', '=', 'Studio_Kitchen_Equipment.idEquipment')
            ->where('idStudio_Kitchen', $kitchenId)
            ->select('Studio_Kitchen_Equipment.*', 'Equipment.name as equipment_name')
            ->get();
    }

    public static function remove($id) {
        return DB::table('Studio_Kitchen_Equipment')
            ->where('idStudio_Kitchen_Equipment', $id)
            ->delete();
    }

    public function equipment() {
        return $this->belongsTo(EquipmentModel::class, 'idEquipment', 'idEquipment');
    }

    public function studioKitchen() {
        return $this->belongsTo(StudioKitchenModel::class, 'idStudio_Kitchen', 'idStudio_Kitchen');
    }
}
