@extends('layouts/navbarstudio')
@section('title', 'แก้ไขสตูดิโอ')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-3xl font-bold text-center mb-6">แก้ไขสตูดิโอ</h1>

    <form action="{{ route('studio.update', $studio->idtable1) }}" method="POST" class="bg-white p-6 rounded-lg shadow-md">
        @csrf
        <label class="block mb-2">ชื่อสตูดิโอ:</label>
        <input type="text" name="name" value="{{ $studio->name }}" required class="w-full border p-2 rounded mb-4">

        <label class="block mb-2">ที่ตั้ง:</label>
        <input type="text" name="location" value="{{ $studio->location }}" required class="w-full border p-2 rounded mb-4">
    </form>

    <!-- อัปโหลดรูป -->
    <form action="{{ route('studio.uploadPicture', $studio->idtable1) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-lg shadow-md mt-4">
        @csrf
        <label class="block mb-2">อัปโหลดรูปภาพใหม่:</label>
        <input type="file" name="images[]" multiple class="w-full border p-2 rounded mb-4">
        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded-lg shadow-md">
            📤 อัปโหลดรูปภาพ
        </button>
    </form>

    <!-- แสดงรูปที่มีอยู่ -->
    <p class="font-semibold mt-4">รูปภาพที่มีอยู่:</p>
    <div class="flex flex-wrap gap-4">
        @foreach ($studio->pictures as $picture)
            <div class="relative w-32 h-32">
                <img src="{{ asset('storage/' . $picture->picture) }}" class="w-full h-full object-cover rounded-lg">
                <form action="{{ route('studio.picture.delete', $picture->idStudio_Picture) }}" method="POST" class="absolute top-1 right-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 text-white p-1 rounded-full text-xs">❌</button>
                </form>
            </div>
        @endforeach
    </div>
</div>
@endsection
