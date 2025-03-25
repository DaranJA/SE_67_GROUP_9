<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\StudioModel;
use App\Models\StudioKitchenModel;
use App\Models\EquipmentModel;
use App\Models\StudioPictureModel;
use App\Models\StudioKitchenEquipmentModel;
use App\Models\BookStudioModel;
use App\Models\RequirementEquipmentModel;
use App\Models\ChefModel;

class StudioRentController extends Controller
{  
    public function create($id)
    {
        $kitchen = StudioKitchenModel::with('equipments', 'pictures')->findOrFail($id);
        
        // ดึงวันที่ที่ถูกจองไปแล้ว (เฉพาะที่ status เป็น 'complete' หรือ 'pending')
        $bookedDates = BookStudioModel::where('idStudio_Kitchen', $id)
            ->whereIn('status', ['complete', 'pending'])
            ->pluck('date')
            ->toArray();

        // ดึงเวลาที่ถูกจองไปแล้วของแต่ละวัน
        $bookedTimes = BookStudioModel::where('idStudio_Kitchen', $id)
            ->whereIn('status', ['complete', 'pending'])
            ->select('date', 'time')
            ->get()
            ->groupBy('date');

        // ดึงอุปกรณ์ที่ขาดอยู่
        $allEquipments = EquipmentModel::all();
        $missingEquipments = $allEquipments->diff($kitchen->equipments);

        return view('studio.studiorent', compact('kitchen', 'missingEquipments', 'bookedDates', 'bookedTimes'));
    }
    
    public function store(Request $request, $id)
    {
        try {
            \Log::info('Starting booking process...');
            \Log::info('Request data:', $request->all());

            $request->validate([
                'date' => 'required|date',
                'time' => 'required|in:08.00-12.00,13.00-17.00,08.00-17.00',
                'requested_equipments' => 'array',
            ]);

            // ตรวจสอบการจองซ้ำ
            $existingBookings = BookStudioModel::where('idStudio_Kitchen', $id)
                ->where('date', $request->date)
                ->whereIn('status', ['complete', 'pending'])
                ->get();

            foreach ($existingBookings as $booking) {
                // ถ้ามีการจองเต็มวัน
                if ($booking->time === '08.00-17.00') {
                    return redirect()->back()->with('error', 'ไม่สามารถจองได้ในวันนี้ เนื่องจากมีการจองเต็มวันแล้ว');
                }

                // ถ้าจองเต็มวัน แต่มีการจองครึ่งวันเช้าหรือบ่าย
                if ($request->time === '08.00-17.00' && 
                    ($booking->time === '08.00-12.00' || $booking->time === '13.00-17.00')) {
                    return redirect()->back()->with('error', 'ไม่สามารถจองเต็มวันได้ เนื่องจากมีการจองครึ่งวันแล้ว');
                }

                // ถ้าจองครึ่งวันเช้า แต่มีการจองเต็มวันหรือครึ่งวันเช้า
                if ($request->time === '08.00-12.00' && 
                    ($booking->time === '08.00-17.00' || $booking->time === '08.00-12.00')) {
                    return redirect()->back()->with('error', 'ไม่สามารถจองครึ่งวันเช้าได้ เนื่องจากมีการจองแล้ว');
                }

                // ถ้าจองครึ่งวันบ่าย แต่มีการจองเต็มวันหรือครึ่งวันบ่าย
                if ($request->time === '13.00-17.00' && 
                    ($booking->time === '08.00-17.00' || $booking->time === '13.00-17.00')) {
                    return redirect()->back()->with('error', 'ไม่สามารถจองครึ่งวันบ่ายได้ เนื่องจากมีการจองแล้ว');
                }
            }

            // ดึง idChef ของผู้ใช้ที่ล็อกอินจาก ChefModel
            $chef = ChefModel::where('idAccount', Auth::id())->first();
            \Log::info('Chef data:', ['chef' => $chef]);
            
            // ตรวจสอบว่ามีเชฟหรือไม่
            if (!$chef) {
                \Log::error('No chef found for user ID: ' . Auth::id());
                return redirect()->route('home')->with('error', 'คุณไม่ได้เป็นเชฟ');
            }

            // คำนวณราคา
            $kitchen = StudioKitchenModel::findOrFail($id);
            \Log::info('Kitchen data:', ['kitchen' => $kitchen]);
            
            $amount = ($request->time === '08.00-17.00') ? $kitchen->fulldayprice : $kitchen->halfdayprice;
            \Log::info('Calculated amount:', ['amount' => $amount]);

            // สร้างการจองใหม่
            $booking = new BookStudioModel();
            $booking->idStudio_Kitchen = $id;
            $booking->idChef = $chef->idChef;
            $booking->date = $request->date;
            $booking->time = $request->time;
            $booking->status = 'pending';
            $booking->amount = $amount;
            
            \Log::info('Attempting to save booking...');
            $saved = $booking->save();
            \Log::info('Booking save result:', ['saved' => $saved, 'booking' => $booking]);

            // ตรวจสอบการสร้างการจอง
            if (!$booking->idBook_Studio) {
                \Log::error('Booking ID is NULL after save');
                throw new \Exception('Error: Booking ID is NULL!');
            }

            // บันทึกอุปกรณ์ที่ร้องขอ
            if (!empty($request->requested_equipments)) {
                foreach ($request->requested_equipments as $equipmentId) {
                    if ($equipmentId !== "" && $equipmentId !== null) {
                        $requirement = new RequirementEquipmentModel();
                        $requirement->idBook_Studio = $booking->idBook_Studio;
                        $requirement->idEquipment = $equipmentId;
                        $requirement->status = 'pending';
                        $requirement->save();
                        \Log::info('Saved equipment requirement:', ['requirement' => $requirement]);
                    }
                }
            }

            \Log::info('Booking process completed successfully');
            
            // Redirect ไปที่หน้าจองของเชฟพร้อมข้อความแจ้งเตือน
            return redirect()->route('studio.userindex')->with('success', 'จองสำเร็จ! รอเจ้าของห้องอนุมัติอุปกรณ์เพิ่มเติม');

        } catch (\Exception $e) {
            \Log::error('Booking Error: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            return redirect()->back()->with('error', 'เกิดข้อผิดพลาดในการจอง กรุณาลองใหม่อีกครั้ง');
        }
    }

    public function completePayment($id)
    {
        try {
            // ค้นหาการจอง
            $booking = BookStudioModel::findOrFail($id);

            // ตรวจสอบว่าการจองอยู่ในสถานะที่ถูกต้อง
            if ($booking->status !== 'awaiting_confirmation') {
                return response()->json([
                    'success' => false,
                    'message' => 'ไม่สามารถชำระเงินได้: สถานะการจองไม่ถูกต้อง'
                ], 400);
            }

            // อัพเดทสถานะการจองเป็น complete
            $booking->update([
                'status' => 'complete',
                'payment_date' => now() // บันทึกวันที่ชำระเงิน
            ]);

            return response()->json([
                'success' => true,
                'message' => 'การชำระเงินสำเร็จแล้ว'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'เกิดข้อผิดพลาดในการชำระเงิน: ' . $e->getMessage()
            ], 500);
        }
    }
}