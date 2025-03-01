<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StudioModel;
use App\Models\StudioKitchenModel;
use App\Models\EquipmentModel;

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
        $studio = StudioModel::with(['kitchens.pictures'])->findOrFail($id);
        $allEquipments = EquipmentModel::all(); // ดึงอุปกรณ์ทั้งหมด

        return view('studio.editstudio', compact('studio', 'allEquipments'));
    }
    public function uploadPicture(Request $request, $id)
    {
        $request->validate([
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('uploads', 'public'); // อัปโหลดไปที่ storage/app/public/uploads

                // บันทึก path ลงในตาราง Studio_Picture
                StudioPicture::create([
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
        $studio = StudioModel::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // อัปเดตชื่อและที่ตั้ง
        $studio->update([
            'name' => $request->name,
            'location' => $request->location,
        ]);

        // จัดการการอัปโหลดรูปใหม่
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('uploads', 'public');

                // บันทึก path ลงในตาราง Studio_Picture
                StudioPicture::create([
                    'idStudio_Kitchen' => $studio->idtable1,
                    'picture' => $path,
                ]);
            }
        }

        // อัปเดตอุปกรณ์ที่เลือก
        if ($request->has('equipments')) {
            $studio->equipments()->sync($request->equipments); // อัปเดตอุปกรณ์ที่เลือก
        }

        return redirect()->route('studio.myStudios')->with('success', 'อัปเดตสำเร็จ');
    }

    public function deletePicture($id)
    {
        $picture = StudioPicture::findOrFail($id);
        
        // ลบไฟล์จาก storage
        Storage::disk('public')->delete($picture->picture);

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