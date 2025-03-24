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

class StudioController extends Controller
{   
    public function index()
    {
        $kitchens = StudioKitchenModel::with(['pictures', 'equipments', 'studio'])
                ->paginate(10);
        return view('studio/main', compact('kitchens'));
    }
    public static function getStudio()
    {
        return self::all(); // ดึงข้อมูลทั้งหมดจากตาราง studios
    }
    public function userindex()
    {
        $kitchens = StudioKitchenModel::with(['pictures', 'equipments', 'studio'])
                ->paginate(10);
        return view('studio/userstudio', compact('kitchens'));
    }
    public function detail($id)
    {
        // ดึงข้อมูลห้องครัวพร้อมข้อมูลที่เกี่ยวข้อง
        $kitchen = StudioKitchenModel::with(['studio', 'pictures', 'equipments'])->findOrFail($id);

        return view('studio/studiodetail', compact('kitchen'));
    }
    public function rent($id)
    {
        // ดึงข้อมูลห้องครัวพร้อมข้อมูลที่เกี่ยวข้อง
        $kitchen = StudioKitchenModel::with(['studio', 'pictures', 'equipments'])->findOrFail($id);

        return view('studio.studiorent', compact('kitchen'));
    }
    
    public function getPictures($id)
    {
        $pictures = StudioPictureModel::where('idStudio_kitchen', $id)->get();
        return response()->json(['pictures' => $pictures]);
    }
    // ดึงสตูดิโอที่เจ้าของดูแล
    public function myKitchens()
    {
        $ownerId = auth()->id(); // ดึง ID เจ้าของ (ถ้าใช้ Authentication)
        
        // ดึงเฉพาะ Kitchen ที่มี Studio ของเจ้าของ
        $kitchens = StudioKitchenModel::whereHas('studio', function ($query) use ($ownerId) {
            $query->where('idAccount', $ownerId);
        })->with(['studio'])->get();
        
        return view('studio/mystudios', compact('kitchens'));
    }
    public function searchMyStudio(Request $request)
    {
        $query = $request->input('q');
        $ownerId = auth()->id(); // ดึง ID เจ้าของ (ถ้าใช้ Authentication)
        // ดึงข้อมูลสตูดิโอของผู้ใช้ที่ล็อกอิน
        $userStudios = StudioModel::where('idAccount', $ownerId)->pluck('idtable1');

        // ค้นหาห้องครัวที่เกี่ยวข้องกับสตูดิโอของผู้ใช้
        $kitchens = StudioKitchenModel::whereIn('idtable1', $userStudios)
            ->where(function ($q) use ($query) {
                $q->where('roomname', 'LIKE', "%$query%")
                  ->orWhere('location', 'LIKE', "%$query%");
            })
            ->get();

        return view('studio.mystudioSearch', compact('query', 'kitchens'));
    }

    // ค้นหาในหน้า Studio Index (สตูดิโอทั้งหมด)
    public function searchStudios(Request $request)
    {
        $query = $request->input('q');
        $capacity = $request->input('capacity'); // รับค่าความจุจากฟอร์ม
        $kitchens = StudioKitchenModel::query();

        // ค้นหาตามชื่อห้องหรือที่ตั้ง
        if ($query) {
            $kitchens->where('roomname', 'LIKE', "%$query%")
                    ->orWhere('location', 'LIKE', "%$query%");
        }

        // ค้นหาตามความจุ (กรณีมีการระบุ)
        if ($capacity) {
            $kitchens->where('capacity', '>=', $capacity);
        }

        // ใช้ paginate เพื่อแบ่งหน้าละ 10 รายการ
        $kitchens = $kitchens->with(['pictures', 'equipments', 'studio'])->paginate(10);

        return view('studio.studioSearch', compact('query', 'capacity', 'kitchens'));
    }

    // ค้นหาในหน้า MyStudio (สตูดิโอของฉัน)
    public function searchMyStudios(Request $request)
    {
        $query = $request->input('q');

        // ดึงสตูดิโอของผู้ใช้ที่ล็อกอิน
        $userStudios = StudioModel::where('idAccount', Auth::id())->pluck('idtable1');

        // ค้นหาห้องครัวที่เกี่ยวข้องกับสตูดิโอของผู้ใช้
        $kitchens = StudioKitchenModel::whereIn('idtable1', $userStudios)
            ->where(function ($q) use ($query) {
                $q->where('roomname', 'LIKE', "%$query%")
                  ->orWhere('location', 'LIKE', "%$query%");
            })
            ->get();

        return view('studio.mystudio_search_results', compact('query', 'kitchens'));
    }

    // แสดงหน้าเพิ่มสตูดิโอ
    public function create()
    {
        // ดึงอุปกรณ์ทั้งหมดจากฐานข้อมูล
        $allEquipments = EquipmentModel::all();

        // สร้างตัวแปร kitchen เป็นค่า null
        $kitchen = null;

        return view('studio.addstudio', [
            'kitchen' => null // ตั้งค่าเป็น `null` เพื่อใช้เช็คใน View
        ],compact('allEquipments'));
    }
    // บันทึกสตูดิโอใหม่
    public function store(Request $request)
    {
        // ตรวจสอบว่าผู้ใช้มี Studio หรือไม่ (ดึง idtable1 ของ Studio ที่เป็นของ Account นี้)
        $idtable1 = StudioModel::where('idAccount', auth()->id())->value('idtable1');

        if (!$idtable1) {
            return redirect()->back()->with('error', 'ไม่พบ Studio ที่เกี่ยวข้องกับบัญชีของคุณ');
        }

        // ตรวจสอบข้อมูลที่ส่งมา
        $request->validate([
            'roomname' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'halfdayprice' => 'required|numeric|min:0',
            'fulldayprice' => 'required|numeric|min:0',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'equipments' => 'nullable|array',
        ]);

        // สร้างห้องครัวใหม่ พร้อมกำหนด idtable1
        $kitchen = StudioKitchenModel::create([
            'idtable1' => $idtable1, // กำหนดให้เป็น Studio ของบัญชีนี้
            'roomname' => $request->roomname,
            'location' => $request->location,
            'capacity' => $request->capacity,
            'halfdayprice' => $request->halfdayprice,
            'fulldayprice' => $request->fulldayprice,
        ]);

        // บันทึกอุปกรณ์ที่เลือก
        if ($request->has('equipments') && !empty($request->equipments)) {
            $kitchen->equipments()->attach($request->equipments);
        }

        // อัปโหลดรูปภาพและบันทึก path ให้ถูกต้อง
        // ตรวจสอบว่ามีไฟล์ที่อัปโหลด
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                if ($image->isValid()) {
                    // บันทึกไฟล์ลง storage
                    $path = $image->store('public/uploads');

                    // ลบ "public/" ออกจาก path เพื่อให้แสดงใน blade ได้
                    $path = str_replace('public/', '', $path);

                    // บันทึกลง Database
                    StudioPictureModel::create([
                        'idStudio_Kitchen' => $kitchen->idStudio_Kitchen,
                        'picture' => $path,
                    ]);
                }
            }
        }
        return redirect()->route('studio.myKitchens')->with('success', 'เพิ่มห้องครัวและอัปโหลดรูปภาพสำเร็จ!');
    }



    // แสดงหน้าแก้ไข
    public function edit($id)
    {
        // ดึง Studio_Kitchen พร้อมรูปภาพที่เกี่ยวข้อง
        $kitchen = StudioKitchenModel::with('pictures')->where('idStudio_Kitchen', $id)->firstOrFail();
        
        // ดึง Studio ที่เกี่ยวข้อง
        $studio = StudioModel::where('idtable1', $kitchen->idtable1)->firstOrFail();
        
        $allEquipments = EquipmentModel::all(); // ดึงอุปกรณ์ทั้งหมด

        return view('studio.editstudio', compact('studio', 'allEquipments', 'kitchen'));
    }



    public function uploadPicture(Request $request, $id)
    {
        // ตรวจสอบว่าห้องครัวมีอยู่จริง
        $kitchen = StudioKitchenModel::findOrFail($id);

        // ตรวจสอบข้อมูลที่ส่งมา
        $request->validate([
            'images' => 'array|required',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // ตรวจสอบว่ามีไฟล์ที่อัปโหลด
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                if ($image->isValid()) {
                    // บันทึกไฟล์ลง storage
                    $path = $image->store('public/uploads');

                    // ลบ "public/" ออกจาก path เพื่อให้แสดงใน blade ได้
                    $path = str_replace('public/', '', $path);

                    // บันทึกลง Database
                    StudioPictureModel::create([
                        'idStudio_Kitchen' => $kitchen->idStudio_Kitchen,
                        'picture' => $path,
                    ]);
                }
            }
        }

        return redirect()->back()->with('success', 'อัปโหลดรูปภาพสำเร็จ!');
    }
    // อัปเดตข้อมูลสตูดิโอ
    public function update(Request $request, $id)
    {
        $kitchen = StudioKitchenModel::findOrFail($id);
        $studio = StudioModel::where('idtable1', $kitchen->idtable1)->firstOrFail();

        $request->validate([
            'roomname' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'halfdayprice' => 'required|numeric|min:0',
            'fulldayprice' => 'required|numeric|min:0',
            'equipments' => 'array',
        ]);

        // อัปเดตข้อมูล Studio
        $studio->update([
            'location' => $request->location,
        ]);

        // อัปเดตข้อมูล Studio_Kitchen
        $kitchen->update([
            'roomname' => $request->roomname,
            'capacity' => $request->capacity,
            'halfdayprice' => $request->halfdayprice,
            'fulldayprice' => $request->fulldayprice,
        ]);

        // อัปเดตอุปกรณ์ที่เลือก
        if ($request->has('equipments')) {
            $kitchen->equipments()->sync($request->equipments);
        } else {
            $kitchen->equipments()->detach(); // ถ้าไม่ได้เลือกอะไร ให้ลบทั้งหมด
        }

        return redirect()->route('studio.myKitchens')->with('success', 'อัปเดตสตูดิโอสำเร็จ');
    }

    public function addEquipment(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:Equipment,name',
            'size' => 'nullable|string|max:255',
        ]);

        // เพิ่มอุปกรณ์ใหม่ลงฐานข้อมูล
        $equipment = EquipmentModel::create([
            'name' => $request->name,
            'size' => $request->size,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'เพิ่มอุปกรณ์ใหม่สำเร็จ!',
            'equipment' => [
                'idEquipment' => $equipment->idEquipment,
                'name' => $equipment->name,
                'size' => $equipment->size,
            ]
        ]);
    }

    public function deletePicture($id)
    {
        $picture = StudioPictureModel::findOrFail($id); // Model ชื่อ StudioPicture ไม่ใช่ StudioPictureModel

        // ลบไฟล์จาก storage
        if (Storage::disk('public')->exists($picture->picture)) {
            Storage::disk('public')->delete($picture->picture);
        }

        // ลบข้อมูลออกจากฐานข้อมูล
        $picture->delete();

        return redirect()->back()->with('success', 'ลบรูปภาพสำเร็จ');
    }

    // ลบสตูดิโอ
    public function destroy($id)
    {
        // ค้นหา StudioModel
        $studio = StudioModel::findOrFail($id);

        // 🔹 ลบข้อมูลจากตาราง Studio_Kitchen_Equipment
        StudioKitchenEquipmentModel::whereIn('idStudio_Kitchen', function ($query) use ($id) {
            $query->select('idStudio_Kitchen')->from('Studio_Kitchen')->where('idtable1', $id);
        })->delete();

        // 🔹 ลบข้อมูลจากตาราง Studio_Picture
        $pictures = StudioPictureModel::whereIn('idStudio_Kitchen', function ($query) use ($id) {
            $query->select('idStudio_Kitchen')->from('Studio_Kitchen')->where('idtable1', $id);
        })->get();

        foreach ($pictures as $picture) {
            $imagePath = public_path('storage/' . $picture->picture);
            if (file_exists($imagePath)) {
                unlink($imagePath); // ลบไฟล์รูปภาพจาก storage
            }
            $picture->delete(); // ลบข้อมูลรูปภาพจากฐานข้อมูล
        }

        // 🔹 ลบข้อมูลจากตาราง Studio_Kitchen
        StudioKitchenModel::where('idtable1', $id)->delete();

        return redirect()->route('studio.myStudios')->with('success', 'ลบข้อมูลที่เกี่ยวข้องของสตูดิโอสำเร็จ!');
    }
    public function destroyKitchen($id)
    {
        // ค้นหา Studio_Kitchen
        $kitchen = StudioKitchenModel::findOrFail($id);

        // 🔹 ลบข้อมูลจากตาราง Studio_Kitchen_Equipment
        StudioKitchenEquipmentModel::where('idStudio_Kitchen', $id)->delete();

        // 🔹 ลบข้อมูลจากตาราง Studio_Picture
        $pictures = StudioPictureModel::where('idStudio_Kitchen', $id)->get();
        
        foreach ($pictures as $picture) {
            $imagePath = public_path('storage/' . $picture->picture);
            if (file_exists($imagePath)) {
                unlink($imagePath); // ลบไฟล์รูปภาพจาก storage
            }
            $picture->delete(); // ลบข้อมูลรูปภาพจากฐานข้อมูล
        }

        // 🔹 ลบข้อมูลจากตาราง Studio_Kitchen
        $kitchen->delete();

        return redirect()->route('studio.myKitchens')->with('success', 'ลบห้องครัวและข้อมูลที่เกี่ยวข้องเรียบร้อยแล้ว');
    }

}