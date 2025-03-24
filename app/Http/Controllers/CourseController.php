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
            // ตรวจสอบว่ามีข้อมูลในตารางหรือไม่
            $courseCount = DB::table('Course')->count();
            $chefCount = DB::table('Chef')->count();
            $menuCount = DB::table('Menu')->count();
            $courseMenuCount = DB::table('Course_Menu')->count();

            // ดึงข้อมูลคอร์สจากฐานข้อมูล
            $courses = DB::table('Course')
                ->join('Chef', 'Course.idChef', '=', 'Chef.idChef')
                ->join('Course_Menu', 'Course.idCourse', '=', 'Course_Menu.idCourse')
                ->join('Menu', 'Course_Menu.idMenu', '=', 'Menu.idMenu')
                ->select(
                    'Course.idCourse as id',
                    'Menu.name as title',
                    'Chef.name as chef',
                    'Course.price',
                    'Course.maxpeople as spots',
                    'Menu.picture as image_url'
                )
                ->paginate(10);

            $data = [
                'courses' => $courses,
                'message' => null,
                'debug' => [
                    'course_count' => $courseCount,
                    'chef_count' => $chefCount,
                    'menu_count' => $menuCount,
                    'course_menu_count' => $courseMenuCount
                ]
            ];

            // ตรวจสอบว่ามีข้อมูลหรือไม่
            if ($courses->isEmpty()) {
                $data['message'] = 'ยังไม่มีคอร์สที่เปิดสอนในขณะนี้';
            }

            // ตรวจสอบว่า role เป็น chef หรือ user
            
            return view('user.maincourse', $data);
            
        } catch (\Exception $e) {
            // กรณีเกิดข้อผิดพลาด
            return view('user.maincourse', [
                'courses' => collect([]),
                'message' => 'เกิดข้อผิดพลาดในการดึงข้อมูลคอร์ส: ' . $e->getMessage()
            ]);
        }
    }

    public function myCourse()
    {
        try {
            // Log the current session data
            \Log::info('Session data:', [
                'role' => session('role'),
                'idChef' => session('idChef'),
                'all_session' => session()->all()
            ]);

            // ตรวจสอบการล็อกอิน
            if (!auth()->check()) {
                \Log::warning('User is not authenticated');
                return redirect()->route('login.form_login')->with('error', 'กรุณาเข้าสู่ระบบก่อน');
            }

            // ตรวจสอบ role
            if (!session()->has('role')) {
                \Log::warning('No role found in session');
                return redirect()->route('login.form_login')->with('error', 'กรุณาเข้าสู่ระบบก่อน');
            }

            if (session('role') !== 'chef') {
                \Log::warning('User is not a chef. Role: ' . session('role'));
                return redirect()->route('course.main')->with('error', 'กรุณาเข้าสู่ระบบในฐานะเชฟ');
            }

            $chefId = session('idChef');
            
            if (!$chefId) {
                \Log::warning('No chef ID found in session');
                return redirect()->route('course.main')->with('error', 'ไม่พบข้อมูลเชฟ กรุณาเข้าสู่ระบบใหม่');
            }

            // ดึงข้อมูลคอร์ส
            $courses = DB::table('Course')
                ->join('Chef', 'Course.idChef', '=', 'Chef.idChef')
                ->join('Course_Menu', 'Course.idCourse', '=', 'Course_Menu.idCourse')
                ->join('Menu', 'Course_Menu.idMenu', '=', 'Menu.idMenu')
                ->where('Course.idChef', $chefId)
                ->select(
                    'Course.idCourse as id',
                    'Menu.name as title',
                    'Chef.name as chef',
                    'Course.price',
                    'Course.maxpeople as spots',
                    'Menu.picture as image_url'
                )
                ->paginate(10);

            $data = [
                'courses' => $courses,
                'message' => null
            ];

            if ($courses->isEmpty()) {
                $data['message'] = 'คุณยังไม่มีคอร์สที่เปิดสอน';
            }

            \Log::info('Rendering mycourse view with data:', [
                'course_count' => $courses->count(),
                'chef_id' => $chefId
            ]);

            // เพิ่ม log เพื่อดูว่าโค้ดทำงานถึงจุดนี้หรือไม่
            \Log::info('About to render view');

            // เพิ่ม log เพื่อดูว่า view ถูกสร้างหรือไม่
            \Log::info('View path: ' . view('chef.mycourse', $data)->render());

            return view('chef.mycourse', $data);
        } catch (\Exception $e) {
            \Log::error('Error in myCourse method: ' . $e->getMessage());
            return redirect()->route('course.main')->with('error', 'เกิดข้อผิดพลาดในการดึงข้อมูลคอร์ส: ' . $e->getMessage());
        }
    }
    
    public function store(Request $request)
    {
        // ตรวจสอบว่าผู้ใช้มีข้อมูล Chef หรือไม่
        $user = auth()->user();
        $chef = DB::table('Chef')->where('idAccount', $user->idAccount)->where('status', 'complete')->first();
        
        if (!$chef) {
            return redirect()->back()->with('error', 'คุณไม่มีสิทธิ์สร้างคอร์ส');
        }
        
        // บันทึกข้อมูลคอร์ส
        $courseId = DB::table('Course')->insertGetId([
            'price' => $request->price,
            'dateclose' => $request->dateclose,
            'maxpeople' => $request->maxpeople,
            'idChef' => $chef->idChef
        ]);
        
        // บันทึกเมนูที่เลือก
        if ($request->has('menus')) {
            foreach ($request->menus as $menuId) {
                DB::table('Course_Menu')->insert([
                    'idCourse' => $courseId,
                    'idMenu' => $menuId
                ]);
            }
        }
        
        // บันทึกการจองสตูดิโอที่เลือก
        if ($request->has('bookings')) {
            foreach ($request->bookings as $bookingId) {
                $booking = DB::table('Book_Studio')->where('idBook_Studio', $bookingId)->first();
                
                DB::table('DateCourse')->insert([
                    'idBook_Studio' => $bookingId,
                    'time' => $booking->time,
                    'date' => $booking->date,
                    'idCourse' => $courseId
                ]);
            }
        }
        
        return redirect()->route('course.myCourse')->with('success', 'สร้างคอร์สเรียบร้อยแล้ว');
    }
    
}
