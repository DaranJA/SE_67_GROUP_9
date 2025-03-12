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
        $request->validate([
            'date' => 'required|date',
            'time' => 'required|in:08.00-12.00,13.00-17.00,08.00-17.00',
            'requested_equipments' => 'array',
        ]);

        $booking = BookStudioModel::create([
            'idStudio_Kitchen' => $id,
            'idChef' => Auth::id(),
            'date' => $request->date,
            'time' => $request->time,
            'status' => 'pending',
            'amount' => ($request->time === '08.00-17.00') ? StudioKitchenModel::find($id)->fulldayprice : StudioKitchenModel::find($id)->halfdayprice,
        ]);

        if (!$booking->idBook_Studio) {
            throw new \Exception('Error: Booking ID is NULL!');
        }
        
        if (!empty($request->requested_equipments)) {
            foreach ($request->requested_equipments as $equipmentId) {
                // ข้ามรายการที่ไม่ได้เลือกอุปกรณ์จริง ๆ
                if ($equipmentId !== "" && $equipmentId !== null) {
                    RequirementEquipmentModel::create([
                        'idBook_Studio' => $booking->idBook_Studio, // ✅ ใช้ idBook_Studio จากฐานข้อมูล
                        'idEquipment' => $equipmentId,
                        'status' => 'pending',
                    ]);
                }
            }
        }

        return redirect()->route('studio.index')->with('success', 'จองสำเร็จ! รอเจ้าของห้องอนุมัติอุปกรณ์เพิ่มเติม');
    }
}