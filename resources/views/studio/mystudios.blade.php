@extends('layouts/navbarstudio')
@section('title', 'ห้องครัวของฉัน')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-3xl font-bold text-center mb-6">ห้องครัวของฉัน</h1>

    <div class="mb-4">
        <a href="{{ route('studio.create') }}" 
           class="bg-green-500 text-white px-4 py-2 rounded-lg shadow-md text-sm font-semibold">
            ➕ เพิ่มห้องครัว
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-2 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($kitchens as $kitchen)
            <div class="bg-white rounded-lg shadow-md p-4">
                <!-- ชื่อห้องครัว -->
                <h2 class="text-lg font-semibold">{{ $kitchen->roomname }}</h2>
                <p class="text-sm text-gray-600">📍 ที่ตั้ง: {{ $kitchen->location }}</p>
                <p class="text-sm text-gray-600">👥 ความจุ: {{ $kitchen->capacity }} คน</p>

                <!-- ข้อมูล Studio ที่เกี่ยวข้อง -->
                <p class="text-sm font-semibold mt-2">🏢 Studio: {{ $kitchen->studio->name }}</p>

                <!-- ปุ่มแก้ไข, ลบ, และดูรายละเอียด -->
                <div class="mt-4 flex justify-between">
                    <!-- ปุ่มแก้ไข -->
                    <a href="{{ route('studio.edit', $kitchen->idStudio_Kitchen) }}" 
                       class="bg-blue-500 text-white px-4 py-2 rounded-lg shadow-md text-sm font-semibold">
                        ✏️ แก้ไข
                    </a>

                    <!-- ปุ่มลบ -->
                    <form action="{{ route('studio.delete', $kitchen->idStudio_Kitchen) }}" method="POST" 
                          onsubmit="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg shadow-md text-sm font-semibold">
                            🗑️ ลบ
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
