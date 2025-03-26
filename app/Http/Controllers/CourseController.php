<?php

namespace App\Http\Controllers;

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

    public function myCourse()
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
            $courses = DB::table('Course')
                ->join('Chef', 'Course.idChef', '=', 'Chef.idChef')
                ->join('Course_Menu', 'Course.idCourse', '=', 'Course_Menu.idCourse')
                ->join('Menu', 'Course_Menu.idMenu', '=', 'Menu.idMenu')
                ->leftJoin('DateCourse', 'Course.idCourse', '=', 'DateCourse.idCourse')
                ->leftJoin('Book_Studio', 'DateCourse.idBook_Studio', '=', 'Book_Studio.idBook_Studio')
                ->leftJoin('Studio_Kitchen', 'Book_Studio.idStudio_Kitchen', '=', 'Studio_Kitchen.idStudio_Kitchen')
                ->leftJoin('Course_Student', 'Course.idCourse', '=', 'Course_Student.idCourse')
                ->where('Course.idChef', $chefId)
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

            if ($courses->isEmpty()) {
                $data['message'] = 'คุณยังไม่มีคอร์สที่เปิดสอน';
            }

            return view('chef.mycourse', $data);
        } catch (\Exception $e) {
            return redirect()->route('course.main')->with('error', 'เกิดข้อผิดพลาดในการดึงข้อมูลคอร์ส: ' . $e->getMessage());
        }
    }

    public function detail($id)
    {
        try {
            // ดึงข้อมูลคอร์สพร้อมข้อมูลที่เกี่ยวข้อง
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
            return redirect()->route('course.main')->with('error', 'ไม่พบข้อมูลคอร์ส');
            }

            // จัดกลุ่มข้อมูลตามสถานที่
            $groupedData = $course->groupBy('location')->map(function($group) {
                return [
                    'dates' => $group->pluck('course_date')->unique()->values(),
                    'times' => $group->pluck('course_time')->unique()->values(),
                ];
            });

            // ตรวจสอบว่าผู้ใช้สมัครคอร์สนี้ไปแล้วหรือไม่
            $userRegistered = false;
            if (auth()->check() && session('role') == 'user') {
                $userRegistered = DB::table('Course_Student')
                    ->where('idCourse', $id)
                    ->where('idAccount', auth()->user()->idAccount)
                    ->exists();
            }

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
                'user_registered' => $userRegistered,
            ];

            return view('user.coursedetail', ['course' => (object)$courseData]);
            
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
            // Add course name if you have a column for it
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
            // Create date course entry
            $booking = DB::table('Book_Studio')->where('idBook_Studio', $bookingId)->first();
            
            DB::table('DateCourse')->insert([
                'idBook_Studio' => $bookingId,
                'time' => $booking->time,
                'date' => $booking->date,
                'idCourse' => $courseId,
            ]);
            
            // Update booking status to 'used'
            DB::table('Book_Studio')
                ->where('idBook_Studio', $bookingId)
                ->update(['status' => 'used']);
        }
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

        
        $result = DB::table('Course_Student')->insert([
            'idCourse' => $id,
            'idAccount' => auth()->user()->idAccount
        ]);
        // ตรวจสอบการเพิ่มข้อมูลในฐานข้อมูล
        if (!$result) {
            \Log::error('Failed to insert into Course_Student', [
                'idCourse' => $id,
                'idAccount' => auth()->user()->idAccount
            ]);
            return redirect()->route('course.main')->with('error', 'เกิดข้อผิดพลาดในการบันทึกข้อมูลการสมัครคอร์ส');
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
            // ตรวจสอบการล็อกอิน
            if (!auth()->check()) {
                return redirect()->route('login.form_login')->with('error', 'กรุณาเข้าสู่ระบบก่อน');
            }

            // ดึงข้อมูลคอร์สที่ผู้ใช้สมัครแล้ว
            $userId = auth()->user()->idAccount;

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

            if ($courses->isEmpty()) {
                return view('user.registeredcourse', [
                    'message' => 'คุณยังไม่ได้สมัครคอร์สใด ๆ'
                ]);
            }

            return view('user.registeredcourse', [
                'courses' => $courses,
                'message' => null
            ]);

        } catch (\Exception $e) {
            return redirect()->route('course.main')->with('error', 'เกิดข้อผิดพลาดในการดึงข้อมูลคอร์สที่สมัครแล้ว: ' . $e->getMessage());
        }
    }

}
