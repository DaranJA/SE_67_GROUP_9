<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
class ChefModel extends Model
{
    protected $table = 'Chef';
    protected $primaryKey = 'idChef';
    protected $fillable = ['name','pic_idcard','pic_certificate','status','description_status','idAccount', 'idAdmin', 'timeRequest']; // ระบุคอลัมน์ที่แก้ไขได้
    public $timestamps = false; 
    public $incrementing = true;

    
    /**
     * ดึงข้อมูลเชฟทั้งหมด
     */

    public function account()
    {
        return $this->belongsTo(Account::class, 'idAccount', 'idAccount');
    }

    public static function getAll() {
        return DB::table('Chef')->get();
    }

    /**
     * ดึงข้อมูลเชฟตาม ID
     */
    public static function get($id) {
        return DB::table('Chef')->where('idChef', $id)->first();
    }

    /**
     * ดึงข้อมูลเชฟตาม Account ID
     */
    public static function getByAccount($accountId) {
        return DB::table('Chef')->where('idAccount', $accountId)->first();
    }

    /**
     * เพิ่มเชฟใหม่
     */
    public static function insert($data) {
        // หา ID ล่าสุด
        $lastId = DB::table('Chef')->max('idChef');
        $newId = $lastId ? $lastId + 1 : 1;
        
        $validData = [
            'idChef' => $newId,
            'name' => $data['name'],
            'pic_idcard' => $data['pic_idcard'],
            'pic_certificate' => $data['pic_certificate'],
            'status' => $data['status'] ?? 'pending',
            'description_status' => $data['description_status'] ?? null,
            'idAccount' => $data['idAccount'],
            'idAdmin' => $data['idAdmin'] ?? null,
            'timeRequest' => now()
        ];
        
        DB::table('Chef')->insert($validData);
        return $newId;
    }

    public static function AdminSearchChef($keyword) {
        return self::where('name', 'LIKE', "%$keyword%")
                ->where('status', 'LIKE', "complete")
                ->get();
    }

    /**
     * อัปเดตข้อมูลเชฟ
     */
    public static function updateChef($id, $data) {
        return DB::table('Chef')->where('idChef', $id)->update($data);
    }

    /**
     * ลบเชฟ
     */
    public static function remove($id) {
        return DB::table('Chef')->where('idChef', $id)->delete();
    }

    public function chef()
    {
        return $this->hasOne(Chef::class, 'idAccount', 'idAccount');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'idAccount', 'idAccount');
    }
    
    public function menus()
    {
        return $this->hasMany(Menu::class, 'idChef', 'idChef');
    }
    
    public function bookings()
    {
        return $this->hasMany(BookStudio::class, 'idChef', 'idChef');
    }

    public static function searchChef($status)
    {
        $userId = Auth::id(); // ดึง ID ผู้ใช้ที่เข้าสู่ระบบ
    return self::where('status', $status)
              
               ->get();
    }

    public static function getChef($idChef)
{
    return self::where('idChef', $idChef)->first(); // หรือ 'idChef' ถ้าเป็นชื่อคอลัมน์
}

}