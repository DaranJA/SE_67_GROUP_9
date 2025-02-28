<?php

namespace App\Http\Controllers;

use App\Models\StudioModel;
use Illuminate\Http\Request;

class StudioController extends Controller
{
    public function index()
    {
        $studios = StudioModel::all();
        return view('studio.main', compact('studios'));
    }
    
    public function detail($id)
    {
        $studio = StudioModel::findOrFail($id);

        return view('studio.studiodetail', compact('studio'));
    }
    // ดึงสตูดิโอที่เจ้าของดูแล
    public function myStudios()
    {
        $ownerId = auth()->id(); // ดึง ID เจ้าของ (ถ้าใช้ Authentication)
        $studios = StudioModel::where('idAccount', $ownerId)->get();

        return view('studio.mystudios', compact('studios'));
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
        $studio = StudioModel::findOrFail($id);
        return view('studio.editstudio', compact('studio'));
    }

    // อัปเดตข้อมูลสตูดิโอ
    public function update(Request $request, $id)
    {
        $studio = StudioModel::findOrFail($id);
        $studio->update([
            'name' => $request->name,
            'location' => $request->location,
        ]);

        return redirect()->route('studio.myStudios')->with('success', 'อัปเดตสำเร็จ');
    }

    // ลบสตูดิโอ
    public function destroy($id)
    {
        $studio = StudioModel::findOrFail($id);
        $studio->delete();

        return redirect()->route('studio.myStudios')->with('success', 'ลบสตูดิโอสำเร็จ');
    }
}