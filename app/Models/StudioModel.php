<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class StudioModel extends Model
{
    protected $table = 'Studio';
    protected $primaryKey = 'idtable1';
    protected $allowedFields = ['name', 'pic_idcard', 'pic_dbd', 'status', 'description_status', 'idAccount'];

    public static function getAllStudios() {
        return DB::table('Studio')->get();
    }

    public function getStudio($id) {
        return $this->find($id);
    }

    public function createStudio($data) {
        return $this->insert($data);
    }

    public function updateStudio($id, $data) {
        return $this->update($id, $data);
    }

    public function deleteStudio($id) {
        return $this->delete($id);
    }

    public function searchStudios($keyword) {
        return $this->like('name', $keyword)
                    ->orLike('status', $keyword)
                    ->findAll();
    }

    public function getStudiosByStatus($status) {
        return $this->where('status', $status)->findAll();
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
