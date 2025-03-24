<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DateCourse extends Model
{
    use HasFactory;

    protected $table = 'DateCourse';
    protected $primaryKey = 'idDateCourse';
    public $timestamps = false;
    protected $fillable = ['idCourse', 'date', 'time', 'date', 'idBook_Studio'];

    // ความสัมพันธ์ระหว่าง DateCourse และ Course
    public function course()
    {
        return $this->belongsTo(CourseModel::class, 'idCourse');
    }

    // ความสัมพันธ์ระหว่าง DateCourse และ Book_Studio
    public function bookStudio()
    {
        return $this->belongsTo(BookStudioModel::class, 'idBook_Studio');
    }
}
