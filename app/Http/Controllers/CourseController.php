<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App\Models\CourseModel;
use App\Models\CourseMenuModel;
use App\Models\CourseStudentModel;
use App\Models\MenuModel;
use App\Models\ChefModel;


class CourseController extends Controller
{
    public function main()
    {
        try {
            // ดึงข้อมูลคอร์สและเมนูทั้งหมด
            $courses = DB::table('Course')
                ->where('Course.status', 'openning')  // แก้ตรงนี้
                ->join('Chef', 'Course.idChef', '=', 'Chef.idChef')
                ->join('Course_Menu', 'Course.idCourse', '=', 'Course_Menu.idCourse')
                ->join('Menu', 'Course_Menu.idMenu', '=', 'Menu.idMenu')
                ->leftJoin('DateCourse', 'Course.idCourse', '=', 'DateCourse.idCourse')
                ->leftJoin('Book_Studio', 'DateCourse.idBook_Studio', '=', 'Book_Studio.idBook_Studio')
                ->leftJoin('Studio_Kitchen', 'Book_Studio.idStudio_Kitchen', '=', 'Studio_Kitchen.idStudio_Kitchen')
                ->leftJoin('Course_Student', 'Course.idCourse', '=', 'Course_Student.idCourse')
                ->select(
                    'Course.idCourse as id',
                    'Course.price',
                    'Course.maxpeople as spots',
                    'Course.dateclose as deadline',
                    'Chef.name as chef',
                    DB::raw('GROUP_CONCAT(DISTINCT Studio_Kitchen.location) as locations'),
                    DB::raw('GROUP_CONCAT(DISTINCT DateCourse.date) as course_dates'),
                    DB::raw('GROUP_CONCAT(DISTINCT Menu.name) as menu_names'),
                    DB::raw('GROUP_CONCAT(DISTINCT Menu.picture) as menu_pictures'),
                    DB::raw('COUNT(DISTINCT Course_Student.idCourse_Student) as current_students')
                )
                ->groupBy('Course.idCourse', 'Course.price', 'Course.maxpeople', 'Course.dateclose', 'Chef.name')
                ->paginate(10);

            $data = [
                'courses' => $courses,
                'message' => null
            ];

            // ตรวจสอบว่ามีข้อมูลหรือไม่
            if ($courses->isEmpty()) {
                $data['message'] = 'ยังไม่มีคอร์สที่เปิดสอนในขณะนี้';
            }

            return view('user.maincourse', $data);
            
        } catch (\Exception $e) {
            return view('user.maincourse', [
                'courses' => collect([]),
                'message' => 'เกิดข้อผิดพลาดในการดึงข้อมูลคอร์ส: ' . $e->getMessage()
            ]);
        }
    }

    public function myCourse(Request $request)
    {
        try {
            // ตรวจสอบการล็อกอิน
            if (!auth()->check()) {
                return redirect()->route('login.form_login')->with('error', 'กรุณาเข้าสู่ระบบก่อน');
            }

            // ตรวจสอบ role
            if (!session()->has('role')) {
                return redirect()->route('login.form_login')->with('error', 'กรุณาเข้าสู่ระบบก่อน');
            }

            if (session('role') !== 'chef') {
                return redirect()->route('course.main')->with('error', 'กรุณาเข้าสู่ระบบในฐานะเชฟ');
            }

            $chefId = session('idChef');
            
            if (!$chefId) {
                return redirect()->route('course.main')->with('error', 'ไม่พบข้อมูลเชฟ กรุณาเข้าสู่ระบบใหม่');
            }

            // ดึงข้อมูลคอร์ส
            $query = DB::table('Course')
                ->join('Chef', 'Course.idChef', '=', 'Chef.idChef')
                ->join('Course_Menu', 'Course.idCourse', '=', 'Course_Menu.idCourse')
                ->join('Menu', 'Course_Menu.idMenu', '=', 'Menu.idMenu')
                ->leftJoin('DateCourse', 'Course.idCourse', '=', 'DateCourse.idCourse')
                ->leftJoin('Book_Studio', 'DateCourse.idBook_Studio', '=', 'Book_Studio.idBook_Studio')
                ->leftJoin('Studio_Kitchen', 'Book_Studio.idStudio_Kitchen', '=', 'Studio_Kitchen.idStudio_Kitchen')
                ->leftJoin('Course_Student', 'Course.idCourse', '=', 'Course_Student.idCourse')
                ->where('Course.idChef', $chefId);
            
            // กรองตามสถานะที่เลือก
            $status = $request->input('status');
            if ($status && $status != 'all') {
                $query->where('Course.status', $status);
            }
            
            $courses = $query->select(
                    'Course.idCourse as id',
                    'Course.price',
                    'Course.maxpeople as spots',
                    'Course.dateclose as deadline',
                    'Course.status',
                    'Chef.name as chef',
                    DB::raw('GROUP_CONCAT(DISTINCT Studio_Kitchen.location) as locations'),
                    DB::raw('GROUP_CONCAT(DISTINCT DateCourse.date) as course_dates'),
                    DB::raw('GROUP_CONCAT(DISTINCT Menu.name) as menu_names'),
                    DB::raw('GROUP_CONCAT(DISTINCT Menu.picture) as menu_pictures'),
                    DB::raw('COUNT(DISTINCT Course_Student.idCourse_Student) as current_students')
                )
                ->groupBy('Course.idCourse', 'Course.price', 'Course.maxpeople', 'Course.dateclose', 'Course.status', 'Chef.name')
                ->paginate(10);

            $data = [
                'courses' => $courses,
                'message' => null
            ];

            if ($courses->isEmpty()) {
                if ($status && $status != 'all') {
                    $statusText = [
                        'closing' => 'ที่กำลังปิดคอร์ส',
                        'openning' => 'ที่กำลังเปิดคอร์ส',
                        'closed' => 'ที่ปิดรับสมัคร',
                        'complete' => 'ที่การสอนเสร็จสิ้น'
                    ];
                    $data['message'] = 'คุณยังไม่มีคอร์ส' . ($statusText[$status] ?? '');
                } else {
                    $data['message'] = 'คุณยังไม่มีคอร์สที่เปิดสอน';
                }
            }

            return view('chef.mycourse', $data);
        } catch (\Exception $e) {
            return redirect()->route('course.main')->with('error', 'เกิดข้อผิดพลาดในการดึงข้อมูลคอร์ส: ' . $e->getMessage());
        }
    }
    public function detail($id)
    {
        try {
            // ดึงข้อมูลคอร์ส (โค้ดเดิมที่มีอยู่แล้ว)
            $course = DB::table('Course')
                ->join('Chef', 'Course.idChef', '=', 'Chef.idChef')
                ->leftJoin('Course_Menu', 'Course.idCourse', '=', 'Course_Menu.idCourse')
                ->leftJoin('Menu', 'Course_Menu.idMenu', '=', 'Menu.idMenu')
                ->leftJoin('DateCourse', 'Course.idCourse', '=', 'DateCourse.idCourse')
                ->leftJoin('Book_Studio', 'DateCourse.idBook_Studio', '=', 'Book_Studio.idBook_Studio')
                ->leftJoin('Studio_Kitchen', 'Book_Studio.idStudio_Kitchen', '=', 'Studio_Kitchen.idStudio_Kitchen')
                ->leftJoin('Course_Student', 'Course.idCourse', '=', 'Course_Student.idCourse')
                ->where('Course.idCourse', $id)
                ->select(
                    'Course.idCourse as id',
                    'Course.price',
                    'Course.maxpeople as spots',
                    'Course.dateclose as deadline',
                    'Course.status',
                    'Chef.name as chef',
                    DB::raw('GROUP_CONCAT(DISTINCT Studio_Kitchen.location) as locations'),
                    DB::raw('GROUP_CONCAT(DISTINCT DateCourse.date) as course_dates'),
                    DB::raw('GROUP_CONCAT(DISTINCT DateCourse.time) as course_times'),
                    DB::raw('GROUP_CONCAT(DISTINCT Menu.name) as menu_names'),
                    DB::raw('GROUP_CONCAT(DISTINCT Menu.description) as menu_descriptions'),
                    DB::raw('GROUP_CONCAT(DISTINCT Menu.picture) as menu_pictures'),
                    DB::raw('COUNT(DISTINCT Course_Student.idCourse_Student) as current_students')
                )
                ->groupBy('Course.idCourse', 'Course.price', 'Course.maxpeople', 'Course.dateclose', 'Course.status', 'Chef.name')
                ->first();

            // ตรวจสอบว่าผู้ใช้สมัครคอร์สนี้ไปแล้วหรือไม่
            $userRegistered = false;
            if (auth()->check() && session('role') == 'user') {
                $userRegistered = DB::table('Course_Student')
                    ->where('idCourse', $id)
                    ->where('idAccount', auth()->user()->idAccount)
                    ->exists();
            }
         
            // เพิ่มการดึงข้อมูลผู้สมัคร
            $students = DB::table('Course_Student')
                ->join('Account', 'Course_Student.idAccount', '=', 'Account.idAccount')
                ->where('Course_Student.idCourse', $id)
                ->select(
                    'Account.idAccount',
                    'Account.username',
                    'Account.fname',
                    'Account.lname',
                    'Account.picture',
                    'Account.email',
                    'Account.phonenumber',
                    'Course_Student.created_at as registration_time'
                )
                ->orderBy('Course_Student.created_at', 'desc')
                ->get();

            return view('user.coursedetail', [
                'course' => $course,
                'students' => $students,
                'userRegistered' => $userRegistered
            ]);
        } catch (\Exception $e) {
            return redirect()->route('course.main')->with('error', 'เกิดข้อผิดพลาดในการดึงข้อมูลคอร์ส: ' . $e->getMessage());
        }
    }

    public function myCourseSearch(Request $request)
    {
        try {
            $search = $request->input('search');
            $chefId = session('idChef');
            
            // Debug log สำหรับ input
            \Log::info('Search input:', ['search' => $search]);
            
            // ดึงข้อมูลคอร์สและเมนูทั้งหมด
            $courses = DB::table('Course')
                ->join('Chef', 'Course.idChef', '=', 'Chef.idChef')
                ->join('Course_Menu', 'Course.idCourse', '=', 'Course_Menu.idCourse')
                ->join('Menu', 'Course_Menu.idMenu', '=', 'Menu.idMenu')
                ->leftJoin('DateCourse', 'Course.idCourse', '=', 'DateCourse.idCourse')
                ->leftJoin('Book_Studio', 'DateCourse.idBook_Studio', '=', 'Book_Studio.idBook_Studio')
                ->leftJoin('Studio_Kitchen', 'Book_Studio.idStudio_Kitchen', '=', 'Studio_Kitchen.idStudio_Kitchen')
                ->leftJoin('Course_Student', 'Course.idCourse', '=', 'Course_Student.idCourse')
                ->where('Course.idChef', $chefId)
                ->where(function($query) use ($search) {
                    // ค้นหาจากชื่อเมนู
                    $query->where('Menu.name', 'like', '%' . $search . '%')
                          ->orWhere('Menu.description', 'like', '%' . $search . '%')
                          // ค้นหาจากชื่อเชฟ
                          ->orWhere('Chef.name', 'like', '%' . $search . '%')
                          // ค้นหาจากสถานที่เรียน
                          ->orWhere('Studio_Kitchen.location', 'like', '%' . $search . '%')
                          // ค้นหาจากวันที่เรียน
                          ->orWhere(function($q) use ($search) {
                              try {
                                  // แปลงวันที่ภาษาไทยเป็นภาษาอังกฤษ
                                  $thaiDate = str_replace(
                                      ['มกราคม', 'กุมภาพันธ์', 'มีนาคม', 'เมษายน', 'พฤษภาคม', 'มิถุนายน', 
                                       'กรกฎาคม', 'สิงหาคม', 'กันยายน', 'ตุลาคม', 'พฤศจิกายน', 'ธันวาคม'],
                                      ['January', 'February', 'March', 'April', 'May', 'June', 
                                       'July', 'August', 'September', 'October', 'November', 'December'],
                                      $search
                                  );
                                  
                                  // แปลงวันที่เป็นรูปแบบ Y-m-d
                                  $date = \Carbon\Carbon::createFromFormat('d F Y', $thaiDate);
                                  $formattedDate = $date->format('Y-m-d');
                                  
                                  // ค้นหาวันที่ในรูปแบบ Y-m-d
                                  $q->where(function($subQ) use ($formattedDate) {
                                      $subQ->where('DateCourse.date', '=', $formattedDate)
                                           ->orWhere('Course.dateclose', '=', $formattedDate);
                                  });
                              } catch (\Exception $e) {
                                  // ถ้าแปลงวันที่ไม่สำเร็จ ให้ค้นหาด้วยข้อความเดิม
                                  $q->where(function($subQ) use ($search) {
                                      $subQ->where('DateCourse.date', 'like', '%' . $search . '%')
                                           ->orWhere('Course.dateclose', 'like', '%' . $search . '%');
                                  });
                              }
                          })
                          // ค้นหาจากราคา (ถ้าเป็นตัวเลข)
                          ->orWhere(function($q) use ($search) {
                              // แปลงราคาที่มีเครื่องหมายคั่นพันและคำว่า "บาท"
                              $priceStr = str_replace(['บาท', ',', ' '], '', $search);
                              if (is_numeric($priceStr)) {
                                  $price = floatval($priceStr);
                                  $q->where('Course.price', '<=', $price);
                              }
                          });
                })
                ->select(
                    'Course.idCourse as id',
                    'Course.price',
                    'Course.maxpeople as spots',
                    'Course.dateclose as deadline',
                    'Chef.name as chef',
                    DB::raw('GROUP_CONCAT(DISTINCT Studio_Kitchen.location) as locations'),
                    DB::raw('GROUP_CONCAT(DISTINCT DateCourse.date) as course_dates'),
                    DB::raw('GROUP_CONCAT(DISTINCT Menu.name) as menu_names'),
                    DB::raw('GROUP_CONCAT(DISTINCT Menu.picture) as menu_pictures'),
                    DB::raw('COUNT(DISTINCT Course_Student.idCourse_Student) as current_students')
                )
                ->groupBy('Course.idCourse', 'Course.price', 'Course.maxpeople', 'Course.dateclose', 'Chef.name')
                ->orderBy('Course.price', 'asc') // เรียงราคาจากน้อยไปมาก
                ->paginate(10);

            // Debug log สำหรับผลลัพธ์
            \Log::info('Search results:', [
                'total_results' => $courses->count(),
                'search_term' => $search
            ]);

            $data = [
                'courses' => $courses,
                'message' => null,
                'search' => $search
            ];

            // ตรวจสอบว่ามีข้อมูลหรือไม่
            if ($courses->isEmpty()) {
                $data['message'] = 'ไม่พบคอร์สที่ค้นหา';
            }

            return view('chef.mycoursesearch', $data);
            
        } catch (\Exception $e) {
            \Log::error('Search error:', [
                'error' => $e->getMessage(),
                'search' => $search
            ]);
            
            return view('chef.mycoursesearch', [
                'courses' => collect([]),
                'message' => 'เกิดข้อผิดพลาดในการค้นหาคอร์ส: ' . $e->getMessage(),
                'search' => $search
            ]);
        }
    }

    public function mainSearch(Request $request)
    {   
        try {
            $search = $request->input('search');
            
            // Debug log สำหรับ input
            \Log::info('Search input:', ['search' => $search]);
            
            // ดึงข้อมูลคอร์สและเมนูทั้งหมด
            $courses = DB::table('Course')
                ->join('Chef', 'Course.idChef', '=', 'Chef.idChef')
                ->join('Course_Menu', 'Course.idCourse', '=', 'Course_Menu.idCourse')
                ->join('Menu', 'Course_Menu.idMenu', '=', 'Menu.idMenu')
                ->leftJoin('DateCourse', 'Course.idCourse', '=', 'DateCourse.idCourse')
                ->leftJoin('Book_Studio', 'DateCourse.idBook_Studio', '=', 'Book_Studio.idBook_Studio')
                ->leftJoin('Studio_Kitchen', 'Book_Studio.idStudio_Kitchen', '=', 'Studio_Kitchen.idStudio_Kitchen')
                ->leftJoin('Course_Student', 'Course.idCourse', '=', 'Course_Student.idCourse')
                ->where(function($query) use ($search) {
                    // ค้นหาจากชื่อเมนู
                    $query->where('Menu.name', 'like', '%' . $search . '%')
                          ->orWhere('Menu.description', 'like', '%' . $search . '%')
                          // ค้นหาจากชื่อเชฟ
                          ->orWhere('Chef.name', 'like', '%' . $search . '%')
                          // ค้นหาจากสถานที่เรียน
                          ->orWhere('Studio_Kitchen.location', 'like', '%' . $search . '%')
                          // ค้นหาจากวันที่เรียน
                          ->orWhere(function($q) use ($search) {
                              try {
                                  // แปลงวันที่ภาษาไทยเป็นภาษาอังกฤษ
                                  $thaiDate = str_replace(
                                      ['มกราคม', 'กุมภาพันธ์', 'มีนาคม', 'เมษายน', 'พฤษภาคม', 'มิถุนายน', 
                                       'กรกฎาคม', 'สิงหาคม', 'กันยายน', 'ตุลาคม', 'พฤศจิกายน', 'ธันวาคม'],
                                      ['January', 'February', 'March', 'April', 'May', 'June', 
                                       'July', 'August', 'September', 'October', 'November', 'December'],
                                      $search
                                  );
                                  
                                  // แปลงวันที่เป็นรูปแบบ Y-m-d
                                  $date = \Carbon\Carbon::createFromFormat('d F Y', $thaiDate);
                                  $formattedDate = $date->format('Y-m-d');
                                  
                                  // ค้นหาวันที่ในรูปแบบ Y-m-d
                                  $q->where(function($subQ) use ($formattedDate) {
                                      $subQ->where('DateCourse.date', '=', $formattedDate)
                                           ->orWhere('Course.dateclose', '=', $formattedDate);
                                  });
                              } catch (\Exception $e) {
                                  // ถ้าแปลงวันที่ไม่สำเร็จ ให้ค้นหาด้วยข้อความเดิม
                                  $q->where(function($subQ) use ($search) {
                                      $subQ->where('DateCourse.date', 'like', '%' . $search . '%')
                                           ->orWhere('Course.dateclose', 'like', '%' . $search . '%');
                                  });
                              }
                          })
                          // ค้นหาจากราคา (ถ้าเป็นตัวเลข)
                          ->orWhere(function($q) use ($search) {
                              // แปลงราคาที่มีเครื่องหมายคั่นพันและคำว่า "บาท"
                              $priceStr = str_replace(['บาท', ',', ' '], '', $search);
                              if (is_numeric($priceStr)) {
                                  $price = floatval($priceStr);
                                  $q->where('Course.price', '<=', $price);
                              }
                          });
                })
                ->select(
                    'Course.idCourse as id',
                    'Course.price',
                    'Course.maxpeople as spots',
                    'Course.dateclose as deadline',
                    'Chef.name as chef',
                    DB::raw('GROUP_CONCAT(DISTINCT Studio_Kitchen.location) as locations'),
                    DB::raw('GROUP_CONCAT(DISTINCT DateCourse.date) as course_dates'),
                    DB::raw('GROUP_CONCAT(DISTINCT Menu.name) as menu_names'),
                    DB::raw('GROUP_CONCAT(DISTINCT Menu.picture) as menu_pictures'),
                    DB::raw('COUNT(DISTINCT Course_Student.idCourse_Student) as current_students')
                )
                ->groupBy('Course.idCourse', 'Course.price', 'Course.maxpeople', 'Course.dateclose', 'Chef.name')
                ->orderBy('Course.price', 'asc') // เรียงราคาจากน้อยไปมาก
                ->paginate(10);

            $data = [
                'courses' => $courses,
                'message' => null,
                'search' => $search
            ];
            // ตรวจสอบว่ามีข้อมูลหรือไม่
            if ($courses->isEmpty()) {
                $data['message'] = 'ไม่พบคอร์สที่ค้นหา';
            }

            return view('user.maincoursesearch', $data);
            
        } catch (\Exception $e) {
            \Log::error('Search error:', [
                'error' => $e->getMessage(),
                'search' => $search
            ]);
            
            return view('user.maincoursesearch', [
                'courses' => collect([]),
                'message' => 'เกิดข้อผิดพลาดในการค้นหาคอร์ส: ' . $e->getMessage(),
                'search' => $search
            ]);
        }
    }
    public function store(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'course_name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'maxpeople' => 'required|integer|min:1',
            'dateclose' => 'required|date',
            'menus' => 'required|array',
            'bookings' => 'required|array',
        ]);

        // Get the authenticated user
        $user = auth()->user();
        $chef = DB::table('Chef')->where('idAccount', $user->idAccount)->first();

        // Create the course
        $courseId = DB::table('Course')->insertGetId([
            'price' => $validated['price'],
            'dateclose' => $validated['dateclose'],
            'maxpeople' => $validated['maxpeople'],
            'idChef' => $chef->idChef,
            'status' => 'closing',
            'name' => $validated['course_name'] // assuming course_name is saved to 'name'
        ]);

        // Associate menus with the course
        foreach ($validated['menus'] as $menuId) {
            DB::table('Course_Menu')->insert([
                'idCourse' => $courseId,
                'idMenu' => $menuId,
            ]);
        }

        // Associate bookings with the course and update their status to 'used'
        foreach ($validated['bookings'] as $bookingId) {
            $booking = DB::table('Book_Studio')->where('idBook_Studio', $bookingId)->first();

            DB::table('DateCourse')->insert([
                'idBook_Studio' => $bookingId,
                'time' => $booking->time,
                'date' => $booking->date,
                'idCourse' => $courseId,
            ]);

            DB::table('Book_Studio')
                ->where('idBook_Studio', $bookingId)
                ->update(['status' => 'used']);
        }

        return redirect()->route('course.myCourse')->with('success', 'สร้างคอร์สใหม่เรียบร้อยแล้ว');
    }
    public function register($id)
    {
        try {
            // ตรวจสอบว่าผู้ใช้ล็อกอินหรือไม่
            if (!auth()->check()) {
                return redirect()->route('login.form_login')->with('error', 'กรุณาเข้าสู่ระบบก่อนสมัครคอร์ส');
            }

            // ตรวจสอบว่าเป็น user หรือไม่
            if (session('role') !== 'user') {
                return redirect()->back()->with('error', 'เฉพาะผู้ใช้ทั่วไปเท่านั้นที่สามารถสมัครคอร์สได้');
            }

            // ตรวจสอบว่าผู้ใช้สมัครคอร์สนี้ไปแล้วหรือไม่
            $existingRegistration = DB::table('Course_Student')
                ->where('idCourse', $id)
                ->where('idAccount', auth()->user()->idAccount)
                ->first();

            if ($existingRegistration) {
                return redirect()->back()->with('error', 'คุณได้สมัครคอร์สนี้ไปแล้ว');
            }

            // ตรวจสอบว่าคอร์สมีอยู่จริงหรือไม่
            $course = DB::table('Course')
                ->join('Chef', 'Course.idChef', '=', 'Chef.idChef')
                ->join('Course_Menu', 'Course.idCourse', '=', 'Course_Menu.idCourse')
                ->join('Menu', 'Course_Menu.idMenu', '=', 'Menu.idMenu')
                ->leftJoin('DateCourse', 'Course.idCourse', '=', 'DateCourse.idCourse')
                ->leftJoin('Book_Studio', 'DateCourse.idBook_Studio', '=', 'Book_Studio.idBook_Studio')
                ->leftJoin('Studio_Kitchen', 'Book_Studio.idStudio_Kitchen', '=', 'Studio_Kitchen.idStudio_Kitchen')
                ->leftJoin('Course_Student', 'Course.idCourse', '=', 'Course_Student.idCourse')
                ->where('Course.idCourse', $id)
                ->select(
                    'Course.idCourse as id',
                    'Course.price',
                    'Course.maxpeople as spots',
                    'Course.dateclose as deadline',
                    'Chef.name as chef',
                    'Studio_Kitchen.location as location',
                    'DateCourse.date as course_date',
                    'DateCourse.time as course_time',
                    DB::raw('GROUP_CONCAT(DISTINCT Menu.name) as menu_names'),
                    DB::raw('GROUP_CONCAT(DISTINCT Menu.description) as menu_descriptions'),
                    DB::raw('GROUP_CONCAT(DISTINCT Menu.picture) as menu_pictures'),
                    DB::raw('COUNT(DISTINCT Course_Student.idCourse_Student) as current_students')
                )
                ->groupBy('Course.idCourse', 'Course.price', 'Course.maxpeople', 'Course.dateclose', 'Chef.name', 'Studio_Kitchen.location', 'DateCourse.date', 'DateCourse.time')
                ->get();

            if ($course->isEmpty()) {
                return redirect()->back()->with('error', 'ไม่พบข้อมูลคอร์ส');
            }

            // จัดกลุ่มข้อมูลตามสถานที่
            $groupedData = $course->groupBy('location')->map(function($group) {
                return [
                    'dates' => $group->pluck('course_date')->unique()->values(),
                    'times' => $group->pluck('course_time')->unique()->values(),
                ];
            });

            // สร้างข้อมูลสำหรับ view
            $courseData = [
                'id' => $course->first()->id,
                'price' => $course->first()->price,
                'spots' => $course->first()->spots,
                'deadline' => $course->first()->deadline,
                'chef' => $course->first()->chef,
                'menu_names' => $course->first()->menu_names,
                'menu_descriptions' => $course->first()->menu_descriptions,
                'menu_pictures' => $course->first()->menu_pictures,
                'current_students' => $course->first()->current_students,
                'locations' => $groupedData->keys()->toArray(),
                'schedule' => $groupedData->toArray(),
            ];

            // redirect ไปยังหน้า registercourse
            return view('user.registercourse', ['course' => (object)$courseData]);

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'เกิดข้อผิดพลาดในการสมัครคอร์ส: ' . $e->getMessage());
        }
    }

    public function payment($id)
    {   
        try {
            \Log::info('Payment method started', ['idCourse' => $id, 'idAccount' => auth()->user()->idAccount]);

            // ตรวจสอบว่าผู้ใช้ล็อกอินหรือไม่
            if (!auth()->check()) {
                \Log::info('User not logged in.');
                return redirect()->route('login.form_login')->with('error', 'กรุณาเข้าสู่ระบบก่อนชำระเงิน');
            }

            // ตรวจสอบว่าผู้ใช้สมัครคอร์สนี้ไปแล้วหรือไม่
            $existingRegistration = DB::table('Course_Student')
                ->where('idCourse', $id)
                ->where('idAccount', auth()->user()->idAccount)
                ->first();

            if ($existingRegistration) {
                \Log::info('User already registered for course.', [
                    'idCourse' => auth()->user()->idAccount,
                    'idAccount' => $id
                ]);
                return redirect()->route('course.main')->with('error', 'คุณได้สมัครคอร์สนี้ไปแล้ว');
            }

            // เพิ่มเงื่อนไขตรวจสอบจำนวนผู้สมัคร
            $course = DB::table('Course')->where('idCourse', $id)->first();
            if (!$course) {
                return redirect()->route('course.main')->with('error', 'ไม่พบข้อมูลคอร์ส');
            }
            
            // นับจำนวนผู้สมัครปัจจุบัน
            $currentStudents = DB::table('Course_Student')
                ->where('idCourse', $id)
                ->count();
                
            // ตรวจสอบว่าจำนวนผู้สมัครเต็มหรือยัง
            if ($currentStudents >= $course->maxpeople) {
                return redirect()->route('course.main')->with('error', 'คอร์สนี้มีผู้สมัครเต็มแล้ว');
            }
            
            // บันทึกข้อมูลการสมัครคอร์ส
            $result = DB::table('Course_Student')->insert([
                'idCourse' => $id,
                'idAccount' => auth()->user()->idAccount,
                'created_at' => now()
            ]);
            
            // ตรวจสอบการเพิ่มข้อมูลในฐานข้อมูล
            if (!$result) {
                \Log::error('Failed to insert into Course_Student', [
                    'idCourse' => $id,
                    'idAccount' => auth()->user()->idAccount
                ]);
                return redirect()->route('course.main')->with('error', 'เกิดข้อผิดพลาดในการบันทึกข้อมูลการสมัครคอร์ส');
            }
            
            // ตรวจสอบอีกครั้งว่าจำนวนผู้สมัครเต็มหรือยัง (หลังจากเพิ่มผู้สมัครใหม่)
            $updatedStudentCount = DB::table('Course_Student')
                ->where('idCourse', $id)
                ->count();
                
            // ถ้าจำนวนผู้สมัครเท่ากับหรือมากกว่าจำนวนที่รับสมัครสูงสุด ให้เปลี่ยนสถานะคอร์ส
            if ($updatedStudentCount >= $course->maxpeople) {
                DB::table('Course')
                    ->where('idCourse', $id)
                    ->update(['status' => 'closed']);
                \Log::info('Course status changed to closed due to full capacity', ['idCourse' => $id]);
            }

            // Redirect ไปที่หน้า course.main พร้อมแจ้งเตือน
            return redirect()->route('course.main')->with('success', 'สมัครคอร์สและชำระเงินเรียบร้อยแล้ว');

    } catch (\Exception $e) {
        // log ข้อผิดพลาดในการชำระเงิน
        \Log::error('Payment error:', [
            'error' => $e->getMessage(),
            'idCourse' => $id,
            'idAccount' => auth()->user()->idAccount ?? null
        ]);
        return redirect()->route('course.main')->with('error', 'เกิดข้อผิดพลาดในการชำระเงิน: ' . $e->getMessage());
    }
}
public function registeredCourses()
{
    try {
        // ตรวจสอบการ login
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'กรุณาเข้าสู่ระบบก่อน');
        }

        // ดึงข้อมูลคอร์สที่ผู้ใช้สมัครแล้ว
        $userId = Auth::id(); // หรือ auth()->user()->idAccount;

        // Debug: ตรวจสอบ user ID
        \Log::info('User ID: ' . $userId);

        $courses = DB::table('Course')
            ->join('Course_Student', 'Course.idCourse', '=', 'Course_Student.idCourse')
            ->join('Chef', 'Course.idChef', '=', 'Chef.idChef')
            ->join('Course_Menu', 'Course.idCourse', '=', 'Course_Menu.idCourse')
            ->join('Menu', 'Course_Menu.idMenu', '=', 'Menu.idMenu')
            ->leftJoin('DateCourse', 'Course.idCourse', '=', 'DateCourse.idCourse')
            ->leftJoin('Book_Studio', 'DateCourse.idBook_Studio', '=', 'Book_Studio.idBook_Studio')
            ->leftJoin('Studio_Kitchen', 'Book_Studio.idStudio_Kitchen', '=', 'Studio_Kitchen.idStudio_Kitchen')
            ->where('Course_Student.idAccount', $userId)
            ->select(
                'Course.idCourse as id',
                'Course.price',
                'Course.maxpeople as spots',
                'Course.dateclose as deadline',
                'Chef.name as chef',
                DB::raw('GROUP_CONCAT(DISTINCT Studio_Kitchen.location) as locations'),
                DB::raw('GROUP_CONCAT(DISTINCT DateCourse.date) as course_dates'),
                DB::raw('GROUP_CONCAT(DISTINCT Menu.name) as menu_names'),
                DB::raw('GROUP_CONCAT(DISTINCT Menu.picture) as menu_pictures'),
                DB::raw('COUNT(DISTINCT Course_Student.idCourse_Student) as current_students')
            )
            ->groupBy('Course.idCourse', 'Course.price', 'Course.maxpeople', 'Course.dateclose', 'Chef.name')
            ->get();

        // Debug: ตรวจสอบจำนวนคอร์ส
        \Log::info('Courses count: ' . $courses->count());

        if ($courses->isEmpty()) {
            return view('user.registeredcourse', [
                'courses' => collect(), // ส่งคอลเลกชันว่าง
                'message' => 'คุณยังไม่ได้สมัครคอร์สใด ๆ'
            ]);
        }

        return view('user.registeredcourse', [
            'courses' => $courses,
            'message' => null
        ]);

    } catch (\Exception $e) {
        // Log error สำหรับการ debug
        \Log::error('Error in registeredCourses: ' . $e->getMessage());
        
        return redirect()->route('course.main')->with('error', 'เกิดข้อผิดพลาดในการดึงข้อมูลคอร์สที่สมัครแล้ว: ' . $e->getMessage());
    }
}

public function edit($id)
{
    $user = auth()->user();
    $chef = DB::table('Chef')->where('idAccount', $user->idAccount)->first();
    
    if (!$chef) {
        return redirect()->route('user.dashboard')->with('error', 'คุณไม่มีสิทธิ์เข้าถึงหน้านี้');
    }
    
    $course = DB::table('Course')->where('idCourse', $id)->first();
    
    if (!$course || $course->idChef != $chef->idChef) {
        return redirect()->route('course.main')->with('error', 'คุณไม่มีสิทธิ์แก้ไขคอร์สนี้');
    }
    
    // Get all menus of the chef
    $menus = DB::table('Menu')->where('idChef', $chef->idChef)->get();
    
    // Get selected menus for this course
    $selectedMenus = DB::table('Course_Menu')
        ->where('idCourse', $id)
        ->pluck('idMenu')
        ->toArray();
        
    // Get current studios for this course
    $currentStudios = DB::table('DateCourse')
        ->where('idCourse', $id)
        ->join('Book_Studio', 'DateCourse.idBook_Studio', '=', 'Book_Studio.idBook_Studio')
        ->join('Studio_Kitchen', 'Book_Studio.idStudio_Kitchen', '=', 'Studio_Kitchen.idStudio_Kitchen')
        ->select(
            'Book_Studio.*', 
            'Studio_Kitchen.roomname', 
            'Studio_Kitchen.location', 
            'Studio_Kitchen.capacity',
            'Studio_Kitchen.idStudio_Kitchen',
            'DateCourse.idDateCourse'
        )
        ->get();
        
    // Get available studios (status = 'complete')
    $availableStudios = DB::table('Book_Studio')
        ->where('idChef', $chef->idChef)
        ->where('status', 'complete')
        ->join('Studio_Kitchen', 'Book_Studio.idStudio_Kitchen', '=', 'Studio_Kitchen.idStudio_Kitchen')
        ->select(
            'Book_Studio.*', 
            'Studio_Kitchen.roomname', 
            'Studio_Kitchen.location', 
            'Studio_Kitchen.capacity',
            'Studio_Kitchen.idStudio_Kitchen'
        )
        ->get();
        
    // Get studio images
    $studioImages = [];
    $allStudios = $currentStudios->merge($availableStudios);
    
    foreach ($allStudios as $studio) {
        $pictures = DB::table('Studio_picture')
            ->where('idStudio_Kitchen', $studio->idStudio_Kitchen)
            ->get();
            
        if ($pictures->count() > 0) {
            $studioImages[$studio->idStudio_Kitchen] = $pictures;
        }
    }
    
    // Get current students count
    $currentStudentsCount = DB::table('Course_Student')
        ->where('idCourse', $id)
        ->count();
    
    // Add current students count to course object
    $course->current_students = $currentStudentsCount;
    
    return view('chef.editCourse', compact(
        'course', 
        'menus', 
        'selectedMenus', 
        'currentStudios', 
        'availableStudios', 
        'studioImages'
    ));
}

/**
 * Update the specified course in storage.
 */
public function update(Request $request, $id)
{
    $user = auth()->user();
    $chef = DB::table('Chef')->where('idAccount', $user->idAccount)->first();
    
    if (!$chef) {
        return redirect()->route('user.dashboard')->with('error', 'คุณไม่มีสิทธิ์เข้าถึงหน้านี้');
    }
    
    // Validate request
    $request->validate([
        'price' => 'required|numeric|min:1',
        'maxpeople' => 'required|integer|min:1',
        'dateclose' => 'required|date|after_or_equal:today',
        'menus' => 'required|array|min:1',
    ]);
    
    $course = DB::table('Course')->where('idCourse', $id)->first();
    
    if (!$course || $course->idChef != $chef->idChef) {
        return redirect()->route('course.main')->with('error', 'คุณไม่มีสิทธิ์แก้ไขคอร์สนี้');
    }
    
    // Get current students count
    $currentStudentsCount = DB::table('Course_Student')
        ->where('idCourse', $id)
        ->count();
    
    // Check if maxpeople is not less than current students
    if ($request->maxpeople < $currentStudentsCount) {
        return redirect()->back()->with('error', 'จำนวนผู้เรียนสูงสุดต้องไม่น้อยกว่าจำนวนผู้เรียนปัจจุบัน');
    }
    
    // Get current studios
    $currentStudios = DB::table('DateCourse')
        ->where('idCourse', $id)
        ->pluck('idBook_Studio')
        ->toArray();
        
    // Get selected studios from form
    $selectedCurrentStudios = $request->input('current_studios', []);
    $selectedNewStudios = $request->input('new_studios', []);
    $allSelectedStudios = array_merge($selectedCurrentStudios, $selectedNewStudios);
    
    // Check if at least one studio is selected
    if (empty($allSelectedStudios)) {
        return redirect()->back()->with('error', 'กรุณาเลือกสตูดิโออย่างน้อย 1 รายการ');
    }
    
    // Check if closing date is at least 3 days before the earliest studio booking
    $studioBookings = DB::table('Book_Studio')
        ->whereIn('idBook_Studio', $allSelectedStudios)
        ->get();
        
    $earliestBookingDate = null;
    foreach ($studioBookings as $booking) {
        $bookingDate = Carbon::parse($booking->date);
        if ($earliestBookingDate === null || $bookingDate->lt($earliestBookingDate)) {
            $earliestBookingDate = $bookingDate;
        }
    }
    
    $closingDate = Carbon::parse($request->dateclose);
        if ($earliestBookingDate && $closingDate->diffInDays($earliestBookingDate) < 3) {
            return redirect()->back()->with('error', 'วันปิดรับสมัครต้องเป็นวันก่อนวันที่เช่าสตูดิโออย่างน้อย 3 วัน');
        }
    
    // Start transaction
    DB::beginTransaction();
    
    try {
        // Update course basic info
        DB::table('Course')->where('idCourse', $id)->update([
            'price' => $request->price,
            'maxpeople' => $request->maxpeople,
            'dateclose' => $request->dateclose,
        ]);
        
        // Update menus
        // First, remove all current menus
        DB::table('Course_Menu')->where('idCourse', $id)->delete();
        
        // Then add selected menus
        $menuIds = $request->menus;
        foreach ($menuIds as $menuId) {
            DB::table('Course_Menu')->insert([
                'idCourse' => $id,
                'idMenu' => $menuId,
            ]);
        }
        
        // Update studios
        // Find studios to remove (in current but not in selected)
        $studiosToRemove = array_diff($currentStudios, $selectedCurrentStudios);
        
        // Remove studios that are no longer selected
        if (!empty($studiosToRemove)) {
            DB::table('DateCourse')
                ->where('idCourse', $id)
                ->whereIn('idBook_Studio', $studiosToRemove)
                ->delete();
                
            // Update these studios back to 'complete' status
            DB::table('Book_Studio')
                ->whereIn('idBook_Studio', $studiosToRemove)
                ->update([
                    'status' => 'complete',
                ]);
        }
        
        // Add new studios
        foreach ($selectedNewStudios as $bookingId) {
            $booking = DB::table('Book_Studio')
                ->where('idBook_Studio', $bookingId)
                ->first();
                
            if ($booking) {
                // Add to DateCourse table
                DB::table('DateCourse')->insert([
                    'idBook_Studio' => $bookingId,
                    'idCourse' => $id,
                    'date' => $booking->date,
                    'time' => $booking->time,
                ]);
                
                // Update booking status to 'used'
                DB::table('Book_Studio')
                    ->where('idBook_Studio', $bookingId)
                    ->update([
                        'status' => 'used',
                    ]);
            }
        }
        
        DB::commit();
        
        return redirect()->route('chef.mymenu')->with('success', 'คอร์สถูกอัปเดตเรียบร้อยแล้ว');
    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()->with('error', 'เกิดข้อผิดพลาด: ' . $e->getMessage());
    }
}

public function index()
{
    $user = auth()->user();
    $chef = DB::table('Chef')->where('idAccount', $user->idAccount)->first();
    
    if (!$chef) {
        return redirect()->route('user.dashboard')->with('error', 'คุณไม่มีสิทธิ์เข้าถึงหน้านี้');
    }
    
    $courses = DB::table('Course')
        ->where('idChef', $chef->idChef)
        ->orderBy('dateclose', 'desc')
        ->get();
        
    // เพิ่มข้อมูลเพิ่มเติมสำหรับแต่ละคอร์ส เช่น จำนวนนักเรียน
    foreach ($courses as $course) {
        $course->student_count = DB::table('Course_Student')
            ->where('idCourse', $course->idCourse)
            ->count();
            
        // เพิ่มข้อมูลเมนูของคอร์ส
        $course->menus = DB::table('Course_Menu')
            ->join('Menu', 'Course_Menu.idMenu', '=', 'Menu.idMenu')
            ->where('Course_Menu.idCourse', $course->idCourse)
            ->select('Menu.*')
            ->get();
    }
    
    return view('chef.mycourse', compact('courses'));
    }

    public function openCourse($id)
    {
        // ตรวจสอบว่าผู้ใช้เป็นเจ้าของคอร์สหรือไม่
        $userId = auth()->user()->idAccount;
        $chef = DB::table('Chef')->where('idAccount', $userId)->first();
        
        if (!$chef) {
            return redirect()->back()->with('error', 'คุณไม่มีสิทธิ์ในการเปิดคอร์สนี้');
        }
        
        $course = DB::table('Course')->where('idCourse', $id)->first();
        
        if (!$course || $course->idChef != $chef->idChef) {
            return redirect()->back()->with('error', 'คุณไม่มีสิทธิ์ในการเปิดคอร์สนี้');
        }
        
        // อัปเดตสถานะคอร์สเป็น 'openning'
        DB::table('Course')->where('idCourse', $id)->update(['status' => 'openning']);
        
        return redirect()->route('course.myCourse')->with('success', 'เปิดคอร์สเรียบร้อยแล้ว');
    }

    public function closeCourse($id)
    {
        try {
            // ตรวจสอบการล็อกอิน
            if (!auth()->check()) {
                return redirect()->route('login.form_login')->with('error', 'กรุณาเข้าสู่ระบบก่อน');
            }

            // ตรวจสอบ role
            if (session('role') !== 'chef') {
                return redirect()->route('course.main')->with('error', 'กรุณาเข้าสู่ระบบในฐานะเชฟ');
            }

            $chefId = session('idChef');
            
            // ตรวจสอบว่าคอร์สนี้เป็นของเชฟที่ล็อกอินหรือไม่
            $course = DB::table('Course')
                ->where('idCourse', $id)
                ->where('idChef', $chefId)
                ->first();
                
            if (!$course) {
                return redirect()->route('course.myCourse')->with('error', 'ไม่พบคอร์สหรือคุณไม่มีสิทธิ์ในการจัดการคอร์สนี้');
            }
            
            // ตรวจสอบว่าคอร์สอยู่ในสถานะ openning หรือไม่
            if ($course->status !== 'openning') {
                return redirect()->route('course.myCourse')->with('error', 'คอร์สนี้ไม่ได้อยู่ในสถานะเปิดรับสมัคร');
            }
            
            // เปลี่ยนสถานะเป็น closed
            DB::table('Course')
                ->where('idCourse', $id)
                ->update(['status' => 'closed']);
                
            return redirect()->route('course.myCourse')->with('success', 'ปิดการรับสมัครคอร์สเรียบร้อยแล้ว');
        } catch (\Exception $e) {
            return redirect()->route('course.myCourse')->with('error', 'เกิดข้อผิดพลาดในการปิดคอร์ส: ' . $e->getMessage());
        }
    }

    public function completeCourse($id)
    {
        try {
            // ตรวจสอบการล็อกอิน
            if (!auth()->check()) {
                return redirect()->route('login.form_login')->with('error', 'กรุณาเข้าสู่ระบบก่อน');
            }

            // ตรวจสอบ role
            if (session('role') !== 'chef') {
                return redirect()->route('course.main')->with('error', 'กรุณาเข้าสู่ระบบในฐานะเชฟ');
            }

            $chefId = session('idChef');
            
            // ตรวจสอบว่าคอร์สนี้เป็นของเชฟที่ล็อกอินหรือไม่
            $course = DB::table('Course')
                ->where('idCourse', $id)
                ->where('idChef', $chefId)
                ->first();
                
            if (!$course) {
                return redirect()->route('course.myCourse')->with('error', 'ไม่พบคอร์สหรือคุณไม่มีสิทธิ์ในการจัดการคอร์สนี้');
            }
            
            // ตรวจสอบว่าคอร์สอยู่ในสถานะ closed หรือไม่
            if ($course->status !== 'closed') {
                return redirect()->route('course.myCourse')->with('error', 'คอร์สนี้ไม่ได้อยู่ในสถานะปิดรับสมัคร');
            }
            
            // เปลี่ยนสถานะเป็น complete
            DB::table('Course')
                ->where('idCourse', $id)
                ->update(['status' => 'complete']);
                
            return redirect()->route('course.myCourse')->with('success', 'อัปเดตสถานะคอร์สเป็นเสร็จสิ้นเรียบร้อยแล้ว');
        } catch (\Exception $e) {
            \Log::error('Error completing course:', [
                'error' => $e->getMessage(),
                'idCourse' => $id
            ]);
            return redirect()->route('course.myCourse')->with('error', 'เกิดข้อผิดพลาดในการอัปเดตสถานะคอร์ส: ' . $e->getMessage());
        }
    }
    /*public function register(Request $request, $id)
    {
        try {
            // ตรวจสอบการล็อกอิน
            if (!auth()->check()) {
                return redirect()->route('login.form_login')->with('error', 'กรุณาเข้าสู่ระบบก่อนลงทะเบียนคอร์ส');
            }

            // ตรวจสอบคอร์ส
            $course = DB::table('Course')->where('idCourse', $id)->first();
            if (!$course) {
                return redirect()->route('course.main')->with('error', 'ไม่พบคอร์สที่ต้องการลงทะเบียน');
            }
            
            // ตรวจสอบสถานะคอร์ส
            if ($course->status !== 'openning') {
                return redirect()->route('course.detail', $id)->with('error', 'คอร์สนี้ไม่เปิดรับสมัครในขณะนี้');
            }
            
            // ตรวจสอบจำนวนผู้สมัคร
            $currentStudentsCount = DB::table('Course_Student')
                ->where('idCourse', $id)
                ->count();
                
            if ($currentStudentsCount >= $course->maxpeople) {
                // อัปเดตสถานะคอร์สเป็นปิด
                DB::table('Course')
                    ->where('idCourse', $id)
                    ->update(['status' => 'closed']);
                    
                return redirect()->route('course.detail', $id)->with('error', 'คอร์สนี้มีผู้สมัครเต็มแล้ว');
            }
            
            // ตรวจสอบว่าผู้ใช้สมัครคอร์สนี้ไปแล้วหรือไม่
            $existingRegistration = DB::table('Course_Student')
                ->where('idCourse', $id)
                ->where('idAccount', auth()->user()->idAccount)
                ->first();
                
            if ($existingRegistration) {
                return redirect()->route('course.detail', $id)->with('error', 'คุณได้ลงทะเบียนคอร์สนี้ไปแล้ว');
            }
            
            // บันทึกการลงทะเบียน
            DB::table('Course_Student')->insert([
                'idCourse' => $id,
                'idAccount' => auth()->user()->idAccount,
                'created_at' => now() // เพิ่มเวลาสมัคร
            ]);
            
            // ตรวจสอบว่าคอร์สเต็มหรือยัง
            $newStudentCount = DB::table('Course_Student')
                ->where('idCourse', $id)
                ->count();
                
            if ($newStudentCount >= $course->maxpeople) {
                DB::table('Course')
                    ->where('idCourse', $id)
                    ->update(['status' => 'closed']);
            }
            
            return redirect()->route('course.detail', $id)->with('success', 'ลงทะเบียนคอร์สเรียบร้อยแล้ว');
        } catch (\Exception $e) {
            return redirect()->route('course.detail', $id)->with('error', 'เกิดข้อผิดพลาดในการลงทะเบียน: ' . $e->getMessage());
        }
    }*/
}
