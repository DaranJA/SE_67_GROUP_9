<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class StudioKitchenModel extends Model
{
    protected $table = 'Studio_Kitchen';
    protected $primaryKey = 'idStudio_Kitchen';
    public $timestamps = false;

    protected $fillable = ['capacity', 'location', 'halfdayprice', 'fulldayprice', 'roomname', 'idtable1'];

    public static function getAll() {
        return DB::table('Studio_Kitchen')->get();
    }

    public static function get($id) {
        return DB::table('Studio_Kitchen')->where('idStudio_Kitchen', $id)->first();
    }

    public static function insert($data) {
        return DB::table('Studio_Kitchen')->insertGetId($data);
    }

    public static function updateKitchen($id, $data) {
        return DB::table('Studio_Kitchen')->where('idStudio_Kitchen', $id)->update($data);
    }

    public static function search($keyword) {
        return DB::table('Studio_Kitchen')
            ->where('roomname', 'LIKE', "%{$keyword}%")
            ->orWhere('location', 'LIKE', "%{$keyword}%")
            ->get();
    }

    public static function remove($id) {
        return DB::table('Studio_Kitchen')->where('idStudio_Kitchen', $id)->delete();
    }

    public static function getByCapacity($capacity) {
        return DB::table('Studio_Kitchen')->where('capacity', '>=', $capacity)->get();
    }
}