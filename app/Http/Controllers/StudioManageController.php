<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\BookStudioModel;
use App\Models\StudioKitchenModel;
use App\Models\ChefModel;
use App\Models\RequirementEquipmentModel;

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
        return view('studio.managebooking', compact('bookings', 'status', 'equipments'));
    }


    public function chefbookingindex(Request $request)
    {
        // ✅ ดึงค่า `status` จาก request ถ้าไม่มีให้เป็น `pending`
        $status = $request->get('status', 'pending');

        // ✅ ตรวจสอบว่าเป็น Chef
        $user = Auth::user();
        $chef = ChefModel::where('idAccount', $user->idAccount)->first();

        if (!$chef) {
            return redirect()->route('home')->with('error', 'คุณไม่ได้เป็นเชฟ');
        }

        // ✅ ดึงเฉพาะการจองที่เป็นของ Chef นี้
        $bookings = BookStudioModel::where('idChef', $chef->idChef)
            ->where('status', $status)
            ->with(['studioKitchen', 'requirementEquipments.equipment'])
            ->get();
        $equipments = RequirementEquipmentModel::all();
        return view('studio.mystudiorent', compact('bookings', 'status', 'equipments'));
    }
    public function confirmBooking($id)
    {
        $booking = BookStudioModel::findOrFail($id);

        // ✅ ตรวจสอบว่า Chef เป็นคนจองห้องนี้จริงหรือไม่
        $user = Auth::user();
        $chef = ChefModel::where('idAccount', $user->idAccount)->first();

        if (!$chef || $booking->idChef !== $chef->idChef) {
            return redirect()->route('chef.booking')->with('error', 'คุณไม่ได้เป็นเจ้าของการจองนี้');
        }

        // ✅ อัปเดตสถานะการจองเป็น "confirmed"
        $booking->status = 'confirmed';
        $booking->save();

        return redirect()->route('chef.booking')->with('success', 'ยืนยันการจองสำเร็จ!');
    }
    public function approve($id)
    {
        $booking = BookStudioModel::findOrFail($id);

        // ✅ ตรวจสอบก่อนเปลี่ยนค่า
        if (!in_array('awaiting_confirmation', ['pending', 'confirmed', 'awaiting_confirmation', 'complete'])) {
            return redirect()->back()->with('error', 'สถานะไม่ถูกต้อง');
        }

        $booking->status = 'awaiting_confirmation';
        $booking->save();

        return redirect()->back()->with('success', 'อนุมัติคำขอเรียบร้อยแล้ว');
    }

    public function getEquipmentDetails($bookingId)
    {
            // ✅ ตรวจสอบว่ามีการจองนี้หรือไม่
            $booking = BookStudioModel::find($bookingId);
            if (!$booking) {
                return response()->json(['error' => 'ไม่พบข้อมูลการจอง'], 404);
            }

            // ✅ Debugging: เช็คว่าค่าที่รับมาถูกต้องไหม
            \Log::info("Fetching equipment details for booking ID: " . $bookingId);

            // ✅ ดึงข้อมูลอุปกรณ์ที่ร้องขอ
            $equipmentRequests = RequirementEquipmentModel::where('idBook_Studio', $bookingId)
                ->with('equipment') // ดึงข้อมูลอุปกรณ์
                ->get();

            // ✅ Debugging: ถ้าไม่มีอุปกรณ์ให้ส่งข้อความ
            if ($equipmentRequests->isEmpty()) {
                return response()->json(['message' => 'ไม่มีอุปกรณ์ที่ร้องขอ'], 200);
            }

            return response()->json($equipmentRequests, 200);
    }
    public function confirmEquipmentStatus(Request $request)
    {
        // ✅ Debug Request Data

        foreach ($request->equipments as $id => $equipment) {
            RequirementEquipmentModel::where('idRequirement_Equipment', $id) // ใช้ $id ตรงนี้
                    ->update([
                        'status' => (string) ($equipment['status'] ?? 'pending'), // ✅ แปลงให้เป็น string เสมอ
                        'description' => (string) ($equipment['description'] ?? null)
                    ]);
        }        
        return redirect()->back()->with('success', 'อัปเดตสถานะอุปกรณ์เรียบร้อยแล้ว!');
    }
    public function reject(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required|string|max:255' // ✅ ตรวจสอบว่ามีเหตุผล
        ]);
    
        $booking = BookStudioModel::findOrFail($id);
        $booking->update([
            'status' => 'declined',
            'description_status' => $request->reason
        ]);
        dd($booking);
        return response()->json(['success' => true, 'message' => '✅ ปฏิเสธการจองเรียบร้อยแล้ว!']);
    }
}
