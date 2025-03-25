<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseMenu extends Model
{
    use HasFactory;

    protected $table = 'Course_Menu';
    protected $primaryKey = 'idCourse_Menu';
    public $timestamps = false;
    protected $fillable = ['idCourse', 'idMenu'];

    // ความสัมพันธ์กับ Course
    public function course()
    {
        return $this->belongsTo(CourseModel::class, 'idCourse', 'idCourse');
    }

    // ความสัมพันธ์กับ Menu
    public function menu()
    {
        return $this->belongsTo(MenuModel::class, 'idMenu', 'idMenu');
    }
}
