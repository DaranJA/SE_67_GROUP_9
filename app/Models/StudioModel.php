<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class StudioModel extends Model
{
    protected $table = 'Studio';
    protected $primaryKey = 'idtable1';
    protected $fillable = ['name', 'pic_idcard', 'pic_dbd', 'status', 'description_status', 'idAccount'];
    public $timestamps = false; 

    public static function getAllStudios() {
        return DB::table('Studio')->get();
    }

    public static function getStudio($id) {
        return self::find($id);
    }

    public static function createStudio($data) {
        return self::create($data);
    }

    public static function updateStudio($id, $data) {
            $shop = self::find($id);
            if ($shop) {
                $shop->update($data);
                return $shop;
            }
            return null;
    }

    public function deleteStudio($id) {
        return $this->destroy($id);
    }

    public static function searchStudios($keyword) {
        return DB::select("SELECT * FROM Studio WHERE name like '$keyword' or status like '$keyword'");
    }

    public function getAvailableKitchens() {
        return $this->select('Studio.*, Studio_Kitchen.*')
                    ->join('Studio_Kitchen', 'Studio_Kitchen.idtable1 = Studio.idtable1')
                    ->where('Studio.status', 'complete')
                    ->findAll();
    }

    public function getKitchenCapacity($kitchenId) {
        return $this->select('Studio_Kitchen.capacity')
                    ->join('Studio_Kitchen', 'Studio_Kitchen.idtable1 = Studio.idtable1')
                    ->where('Studio_Kitchen.idStudio_Kitchen', $kitchenId)
                    ->first();
    }
}
