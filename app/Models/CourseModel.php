<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CourseModel extends Model
{
    use HasFactory;

    protected $table = 'Course';
    protected $primaryKey = 'idCourse';
    protected $fillable = ['price', 'dataclose', 'maxpeople', 'idChef' ,'name'];
    public $timestamps = false;

    // ความสัมพันธ์กับ Chef
    public function chef()
    {
        return $this->belongsTo(ChefModel::class, 'idChef', 'idChef');
    }

    // ความสัมพันธ์กับ Course_Menu
    public function menus()
    {
        return $this->hasMany(CourseMenuModel::class, 'idCourse', 'idCourse');
    }

    // ความสัมพันธ์กับ Course_Student
    public function students()
    {
        return $this->hasMany(CourseStudentModel::class, 'idCourse', 'idCourse');
    }

    public function dateCourses()
    {
        return $this->hasMany(DateCourse::class, 'idCourse');
    }
    
    public function getAllCourses() {
        return $this->findAll();
    }
    
    public function getCourse($id) {
        return $this->find($id);
    }

    public function createCourse($data) {
        return $this->insert($data);
    }

    public function updateCourse($id, $data) {
        return $this->update($id, $data);
    }

    public function deleteCourse($id) {
        return $this->destroy($id);
    }

    public function searchCourses($keyword) {
        return $this->like('price', $keyword)
                    ->orLike('dataclose', $keyword)
                    ->findAll();
    }

    public function getAvailableCourses() {
        return $this->where('dataclose >', date('Y-m-d'))
                    ->where('maxpeople >', 0)
                    ->findAll();
    }

    public function getCoursesByChef($chefId) {
        return $this->where('idChef', $chefId)->findAll();
    }

    public function getPopularCourses() {
        return $this->select('Course.*, COUNT(Course_Student.idCourse) as student_count')
                    ->join('Course_Student', 'Course_Student.idCourse = Course.idCourse')
                    ->groupBy('Course.idCourse')
                    ->orderBy('student_count', 'DESC')
                    ->findAll();
    }
}
