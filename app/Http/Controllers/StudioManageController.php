<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BookStudioModel;

class StudioManageController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'pending');
        $bookings = BookStudioModel::where('status', $status)
        ->with(['chef' => function ($query) {
            $query->with('account'); // ✅ ดึง Account ผ่าน Chef
        }, 'requirementEquipments.equipment'])
        ->get();

        return view('studio.manageBookings', compact('bookings'));
    }

    public function approve($id)
    {
        $booking = BookStudioModel::findOrFail($id);
        $booking->status = 'awaiting_confirmation';
        $booking->save();

        return redirect()->back()->with('success', 'อนุมัติคำขอเรียบร้อยแล้ว');
    }

    public function reject(Request $request, $id)
    {
        $booking = BookStudioModel::findOrFail($id);
        $booking->status = 'declined';
        $booking->description_status = $request->query('reason');
        $booking->save();

        return redirect()->back()->with('error', 'ปฏิเสธคำขอสำเร็จ');
    }
}
