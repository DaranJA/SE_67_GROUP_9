<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseStudentModel extends Model
{
    use HasFactory;

    protected $table = 'Course_Student';
    protected $primaryKey = 'idCourse_Student';
    public $timestamps = false;
    protected $fillable = ['idAccount', 'idCourse'];
    

    // ความสัมพันธ์กับ Account
    public function account()
    {
        return $this->belongsTo(Account::class, 'idAccount', 'idAccount');
    }

    // ความสัมพันธ์กับ Course
    public function course()
    {
        return $this->belongsTo(CourseModel::class, 'idCourse', 'idCourse');
    }
}
