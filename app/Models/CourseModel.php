<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CourseModel extends Model
{
    protected $table = 'Course';
    protected $primaryKey = 'idCourse';
    public $timestamps = false;

    protected $fillable = ['price', 'dataclose', 'maxpeople', 'idChef'];

    public static function getAll() {
        return DB::table('Course')->get();
    }

    public static function get($id) {
        return DB::table('Course')->where('idCourse', $id)->first();
    }

    public static function insert($data) {
        return DB::table('Course')->insertGetId($data);
    }

    public static function updateCourse($id, $data) {
        return DB::table('Course')->where('idCourse', $id)->update($data);
    }

    public static function search($keyword) {
        return DB::table('Course')
            ->where('price', 'LIKE', "%{$keyword}%")
            ->orWhere('dataclose', 'LIKE', "%{$keyword}%")
            ->get();
    }

    public static function remove($id) {
        return DB::table('Course')->where('idCourse', $id)->delete();
    }

    public static function getByChef($chefId) {
        return DB::table('Course')->where('idChef', $chefId)->get();
    }
}
