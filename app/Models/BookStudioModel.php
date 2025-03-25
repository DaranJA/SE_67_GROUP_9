<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookStudioModel extends Model
{
    use HasFactory;

    protected $table = 'Book_Studio'; // กำหนดชื่อตารางให้ตรงกับฐานข้อมูล
    protected $primaryKey = 'idBook_Studio'; // ระบุ Primary Key ที่ใช้
    public $timestamps = false;
    public $incrementing = true; // ✅ Laravel รู้ว่าเป็น AUTO_INCREMENT
    protected $keyType = 'int'; // ✅ ระบุว่า Primary Key เป็น Integer

    protected $fillable = [
        'date',
        'time',
        'status',
        'description_status',
        'idChef',
        'amount',
        'idStudio_Kitchen',
    ];

    public function chef()
    {
        return $this->belongsTo(ChefModel::class, 'idChef');
    }

    public function requirementEquipments()
    {
        return $this->hasMany(RequirementEquipmentModel::class, 'idBook_Studio', 'idBook_Studio');
    }


    public function studioKitchen()
    {
        return $this->belongsTo(StudioKitchenModel::class, 'idStudio_Kitchen');
    }
}
