<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\StudioModel;
use App\Models\StudioKitchenModel;
use App\Models\EquipmentModel;
use App\Models\StudioPictureModel;

class StudioController extends Controller
{   
    public function index()
    {
        $studios = StudioModel::whereHas('kitchens')
                ->with(['kitchens.equipments'])
                ->get();

        return view('studio/main', compact('studios'));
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

        return view('studio.rent', compact('kitchen'));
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
    // แสดงหน้าเพิ่มสตูดิโอ
    public function create()
    {
        return view('studio.addstudio');
    }

    // บันทึกสตูดิโอใหม่
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string',
        ]);

        StudioModel::create([
            'name' => $request->name,
            'location' => $request->location,
            'status' => 'active',
            'idAccount' => auth()->id(),
        ]);

        return redirect()->route('studio.myStudios')->with('success', 'เพิ่มสตูดิโอสำเร็จ');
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
        $request->validate([
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                // อัปโหลดไปที่ storage/app/public/uploads/
                $path = $image->store('uploads', 'public');

                // บันทึกลงในฐานข้อมูล
                StudioPictureModel::create([
                    'idStudio_Kitchen' => $id,
                    'picture' => $path,
                ]);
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
        $studio = StudioModel::findOrFail($id);
        $studio->delete();

        return redirect()->route('studio.myStudios')->with('success', 'ลบสตูดิโอสำเร็จ');
    }
}