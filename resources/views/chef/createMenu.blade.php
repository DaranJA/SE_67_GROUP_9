@extends('layouts/navbaruser')

@section('title','เพิ่มเมนู')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-semibold mb-4">เพิ่มเมนูใหม่</h1>

    <form action="{{ route('chef.menu.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label for="name" class="block font-medium">ชื่อเมนู</label>
            <input type="text" name="name" id="name" class="w-full border px-3 py-2 rounded" required>
        </div>

        <div class="mb-4">
            <label for="description" class="block font-medium">รายละเอียด</label>
            <textarea name="description" id="description" class="w-full border px-3 py-2 rounded" required></textarea>
        </div>

        <div class="flex space-x-2">
            <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">✅ บันทึก</button>
            <a href="{{ route('chef.mymenu') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">🔙 กลับ</a>
        </div>
    </form>
</div>
@endsection
