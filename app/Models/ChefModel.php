<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ChefModel extends Model
{
    protected $table = 'Chef';
    protected $primaryKey = 'idChef';
    public $timestamps = false;

    protected $fillable = [
        'name',
        'pic_idcard',
        'pic_certificate',
        'status',
        'description_status'
    ];

    public static function getAll() {
        return DB::table('Chef')->get();
    }

    public static function get($id) {
        return DB::table('Chef')->where('idChef', $id)->first();
    }

    public static function insert($data) {
        return DB::table('Chef')->insertGetId($data);
    }

    public static function updateChef($id, $data) {
        return DB::table('Chef')->where('idChef', $id)->update($data);
    }

    public static function search($keyword) {
        return DB::table('Chef')
            ->where('name', 'LIKE', "%{$keyword}%")
            ->orWhere('status', 'LIKE', "%{$keyword}%")
            ->get();
    }

    public static function remove($id) {
        return DB::table('Chef')->where('idChef', $id)->delete();
    }

    public static function getByStatus($status) {
        return DB::table('Chef')->where('status', $status)->get();
    }

    public static function getActiveCourses($chefId) {
        return DB::table('Chef')
            ->join('Course', 'Course.idChef', '=', 'Chef.idChef')
            ->where('Chef.idChef', $chefId)
            ->where('Course.dataclose', '>', now())
            ->select('Course.*')
            ->get();
    }
}
