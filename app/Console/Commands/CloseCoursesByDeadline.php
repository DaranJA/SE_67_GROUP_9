<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CloseCoursesByDeadline extends Command
{
    protected $signature = 'courses:close-by-deadline';
    protected $description = 'Close courses that have reached their deadline';

    public function handle()
    {
        $today = Carbon::now()->format('Y-m-d');
        
        // หาคอร์สที่ถึงวันปิดรับสมัครและยังเปิดรับสมัครอยู่
        $courses = DB::table('Course')
            ->where('status', 'openning')
            ->whereDate('dateclose', '<=', $today)
            ->get();
            
        $count = 0;
        foreach ($courses as $course) {
            DB::table('Course')
                ->where('idCourse', $course->idCourse)
                ->update(['status' => 'closed']);
            $count++;
        }
        
        $this->info("Closed {$count} courses that reached their deadline.");
        
        return 0;
    }
}
