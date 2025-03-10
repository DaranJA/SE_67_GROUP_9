<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequirementEquipmentModel extends Model
{
    use HasFactory;

    protected $table = 'Requirement_Equipment'; // กำหนดชื่อตารางให้ตรงกับฐานข้อมูล
    protected $primaryKey = 'idRequirement_Equipment'; // กำหนด Primary Key
    public $timestamps = false; // ปิดการใช้งาน created_at และ updated_at

    protected $fillable = [
        'idBook_Studio',
        'idEquipment',
        'status',
        'description',
    ];

    public function bookStudio()
    {
        return $this->belongsTo(BookStudioModel::class, 'idBook_Studio');
    }

    public function equipment()
    {
        return $this->belongsTo(EquipmentModel::class, 'idEquipment');
    }
}
