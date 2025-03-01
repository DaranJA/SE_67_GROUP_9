<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class StudioPictureModel extends Model
{
    protected $table = 'Studio_picture';
    protected $primaryKey = 'idStudio_Picture';
    public $timestamps = false;

    protected $fillable = [
        'picture',
        'idStudio_Kitchen'
    ];

    // เชื่อมกับ StudioKitchen
    public function kitchen()
    {
        return $this->belongsTo(StudioKitchenModel::class, 'idStudio_Kitchen');
    }

    public static function getAll() {
        return DB::table('Studio_Picture')
            ->join('Studio_Kitchen', 'Studio_Kitchen.idStudio_Kitchen', '=', 'Studio_Picture.idStudio_Kitchen')
            ->select('Studio_Picture.*', 'Studio_Kitchen.roomname')
            ->get();
    }

    public static function get($id) {
        return DB::table('Studio_Picture')
            ->where('idStudio_Picture', $id)
            ->first();
    }

    public static function insert($data) {
        return DB::table('Studio_Picture')->insert([
            'picture' => $data['picture'],
            'idStudio_Kitchen' => $data['idStudio_Kitchen']
        ]);
    }

    public static function updatePicture($id, $data) {
        return DB::table('Studio_Picture')
            ->where('idStudio_Picture', $id)
            ->update([
                'picture' => $data['picture']
            ]);
    }

    public static function search($kitchenId) {
        return DB::table('Studio_Picture')
            ->where('idStudio_Kitchen', $kitchenId)
            ->get();
    }

    public static function remove($id) {
        return DB::table('Studio_Picture')
            ->where('idStudio_Picture', $id)
            ->delete();
    }

    public function studioKitchen() {
        return $this->belongsTo(StudioKitchenModel::class, 'idStudio_Kitchen', 'idStudio_Kitchen');
    }
}
