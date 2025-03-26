<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CompleteCourses extends Command
{
    protected $signature = 'courses:complete';
    protected $description = 'Mark courses as complete when they have ended';

    public function handle()
    {
        // หาคอร์สที่มีสถานะ 'closed'
        $closedCourses = DB::table('Course')
            ->where('status', 'closed')
            ->get();
            
        $count = 0;
        
        foreach ($closedCourses as $course) {
            // หาวันที่ใช้สตูดิโอล่าสุดของคอร์สนี้
            $latestStudioDate = DB::table('DateCourse')
                ->where('idCourse', $course->idCourse)
                ->join('Book_Studio', 'DateCourse.idBook_Studio', '=', 'Book_Studio.idBook_Studio')
                ->orderBy('Book_Studio.date', 'desc')
                ->first();
                
            if ($latestStudioDate) {
                $lastDate = Carbon::parse($latestStudioDate->date);
                $oneDayAfter = $lastDate->copy()->addDay();
                
                // ถ้าวันนี้เป็นวันหลังจากวันใช้สตูดิโอล่าสุด 1 วันหรือมากกว่า
                if (Carbon::now()->gte($oneDayAfter)) {
                    // อัปเดตสถานะเป็น 'complete'
                    DB::table('Course')
                        ->where('idCourse', $course->idCourse)
                        ->update(['status' => 'complete']);
                    $count++;
                }
            }
        }
        
        $this->info("Marked {$count} courses as complete.");
        
        return 0;
    }
}
