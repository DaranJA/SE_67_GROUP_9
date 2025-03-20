<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\BookStudioModel;
use App\Models\StudioKitchenModel;
use App\Models\ChefModel;
use App\Models\RequirementEquipmentModel;
use App\Models\StudioPictureModel;

class StudioManageController extends Controller
{
    public function index(Request $request)
    {
        // ✅ ดึงค่า `status` จาก request ถ้าไม่มีให้เป็น `pending`
        $status = $request->get('status', 'pending');

        // ✅ ใช้ auth()->user() เพื่อให้ได้ Object ของผู้ใช้
        $user = auth()->user();

        // ✅ ดึง Studio ที่เป็นของเจ้าของห้องนี้
        $studioKitchens = StudioKitchenModel::where('idtable1', $user->idAccount)->pluck('idStudio_Kitchen');

        // ✅ ดึงเฉพาะการจองของ Studio Owner
        $bookings = BookStudioModel::whereIn('idStudio_Kitchen', $studioKitchens)
            ->where('status', $status)
            ->with(['chef.account', 'requirementEquipments.equipment'])
            ->get();
        $equipments = RequirementEquipmentModel::all();
        $duplicateIds = $bookings->pluck('idBook_Studio')->duplicates();
        if ($duplicateIds->isNotEmpty()) {
            \Log::warning("Duplicate idBook_Studio found: " . $duplicateIds->implode(', '));
        }
        return view('studio.managebooking', compact('bookings', 'status', 'equipments'));
    }

    public function manageBooking(Request $request)
    {
        // ดึงค่า status จาก request ถ้าไม่มีให้ใช้ค่า default 'pending'
        $status = $request->get('status', 'pending');

        // ดึงข้อมูลการจองทั้งหมดตามสถานะที่เลือก
        $bookings = BookStudioModel::where('status', $status)
                                ->with(['studio.account','chef.account', 'requirementEquipments.equipment'])
                                ->get();

        // ส่งข้อมูลการจองและสถานะไปยัง View
        return view('studio.managebooking', compact('bookings', 'status'));
    }
    public function chefbookingindex(Request $request)
    {
        // รับค่า status หรือใช้ค่า default 'pending'
        $status = $request->get('status', 'pending');

        // ตรวจสอบว่าเป็น Chef หรือไม่
        $user = Auth::user();
        $chef = ChefModel::where('idAccount', $user->idAccount)->first();

        // ดึงการจองที่เกี่ยวข้องกับ Chef และ status
        $bookings = BookStudioModel::where('idChef', $chef->idChef)
            ->where('status', $status)
            ->with(['studioKitchen', 'requirementEquipments.equipment']) // โหลดข้อมูลที่เกี่ยวข้อง
            ->get();

        $equipments = RequirementEquipmentModel::all();
        // ส่งข้อมูลไปยัง View
        return view('studio.mystudiorent', compact('bookings', 'status', 'equipments'));
    }
    public function approve($id)
    {
        $booking = BookStudioModel::findOrFail($id);

        // ตรวจสอบสถานะก่อนการอนุมัติ
        if ($booking->status != 'pending') {
            return redirect()->back()->with('error', 'สถานะไม่ถูกต้องสำหรับการอนุมัติ');
        }

        // เปลี่ยนสถานะการจองเป็น awaiting_confirmation
        $booking->status = 'awaiting_confirmation';
        $booking->save();

        // เปลี่ยนสถานะอุปกรณ์ที่ร้องขอ
        foreach ($booking->requirementEquipments as $equipment) {
            $equipment->status = 'approved'; // อัพเดตสถานะอุปกรณ์
            $equipment->save();
        }

        return redirect()->back()->with('success', 'คำขอการจองได้รับการอนุมัติแล้ว');
    }

    public function getEquipmentDetails($bookingId)
{
    $booking = BookStudioModel::find($bookingId);
    if (!$booking) {
        return response()->json(['error' => 'ไม่พบข้อมูลการจอง'], 404);
    }
    $equipmentRequests = RequirementEquipmentModel::where('idBook_Studio', $bookingId)
        ->with('equipment')
        ->get();
    if ($equipmentRequests->isEmpty()) {
        return response()->json(['message' => 'ไม่มีอุปกรณ์ที่ร้องขอ'], 200);
    }
    return response()->json($equipmentRequests, 200);
}

public function confirmEquipmentStatus(Request $request)
{
    try {
        \Log::info('Equipment Confirmation Request Data:', $request->all());
        
        $bookingId = $request->input('booking_id');
        $equipmentIds = $request->input('equipment_ids', []);

        \Log::info('Received Equipment IDs:', $equipmentIds);

        if (empty($equipmentIds)) {
            return response()->json(['success' => false, 'message' => 'ไม่พบข้อมูลอุปกรณ์ในฟอร์ม']);
        }

        // Process each equipment status
        foreach ($equipmentIds as $equipmentId) {
            $requirementEquipment = RequirementEquipmentModel::find($equipmentId);
            if ($requirementEquipment) {
                $status = $request->input("status.{$equipmentId}", 'approved');
                $requirementEquipment->status = $status;

                if ($status === 'declined') {
                    $description = $request->input("description.{$equipmentId}");
                    $requirementEquipment->description = $description;
                } else {
                    $requirementEquipment->description = null;
                }

                $requirementEquipment->save();
            }
        }

        // Update booking status
        $booking = BookStudioModel::find($bookingId);
        $booking->status = 'awaiting_confirmation';
        $booking->save();

        return response()->json(['success' => true, 'message' => '✅ ยืนยันการจองสำเร็จ! รอผู้เช่าชำระเงิน']);
    } catch (\Exception $e) {
        \Log::error("Error in confirmEquipmentStatus: " . $e->getMessage());
        return response()->json(['success' => false, 'message' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()], 500);
    }
}

    public function confirmPayment($id)
    {   
        $booking = BookStudioModel::findOrFail($id);

        if ($booking->status == 'awaiting_payment') {
            // เปลี่ยนสถานะการจองเป็น 'complete'
            $booking->status = 'complete';
            $booking->save();

            return redirect()->route('home')->with('success', 'ชำระเงินสำเร็จ!');
        }

        return redirect()->back()->with('error', 'ไม่สามารถยืนยันการชำระเงินได้');
    }
    public function confirmBooking($id)
    {
        $booking = BookStudioModel::findOrFail($id);
        // เปลี่ยนสถานะเป็น confirmed
        $booking->status = 'confirmed';
        $booking->save();
        return redirect()->route('chef.booking')->with('success', 'ยืนยันการจองสำเร็จ!');
    }

    public function cancelBooking($id)
    {
        $booking = BookStudioModel::findOrFail($id);
        // เปลี่ยนสถานะเป็น declined
        $booking->status = 'declined';
        $booking->description_status = "ยกเลิกการจอง";
        $booking->save();
        return response()->json(['success' => true, 'message' => 'การจองถูกยกเลิกแล้ว!']);
    }
    public function reject(Request $request, $id)
    {
        try {
            \Log::info("🔍 Debug: Rejecting booking ID: {$id}");
            \Log::info("📩 Request Data:", $request->all());

            $request->validate([
                'reason' => 'required|string|max:255'
            ]);

            $booking = BookStudioModel::findOrFail($id);

            \Log::info("✅ Found Booking:", $booking->toArray());

            $booking->update([
                'status' => 'declined',
                'description_status' => $request->reason
            ]);

            \Log::info("✅ Booking Updated Successfully!");

            return response()->json(['success' => true, 'message' => '✅ ปฏิเสธการจองเรียบร้อยแล้ว!']);
        } catch (\Exception $e) {
            \Log::error("❌ Error rejecting booking: " . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()], 500);
        }
    }
}
