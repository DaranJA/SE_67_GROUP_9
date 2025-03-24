<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DateCourse extends Model
{
    protected $table = 'DateCourse';
    protected $primaryKey = 'idDateCourse';
    public $timestamps = false;
    
    protected $fillable = [
        'idBook_Studio', 'time', 'date', 'idCourse'
    ];
    
    public function bookStudio()
    {
        return $this->belongsTo(BookStudio::class, 'idBook_Studio', 'idBook_Studio');
    }
    
    public function course()
    {
        return $this->belongsTo(Course::class, 'idCourse', 'idCourse');
    }
}
