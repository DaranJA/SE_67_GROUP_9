@extends('layouts/navbarstudio')
@section('title', 'สตูดิโอของฉัน')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-3xl font-bold text-center mb-6">สตูดิโอของฉัน</h1>

    <div class="mb-4">
        <a href="{{ route('studio.create') }}" 
           class="bg-green-500 text-white px-4 py-2 rounded-lg shadow-md text-sm font-semibold">
            ➕ เพิ่มสตูดิโอ
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-2 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($studios as $studio)
            <div class="bg-white rounded-lg shadow-md p-4">
                <h2 class="text-lg font-semibold">{{ $studio->name }}</h2>
                <p class="text-sm text-gray-600">ที่ตั้ง: {{ $studio->location }}</p>

                <div class="mt-4 flex justify-between">
                    <!-- ปุ่มแก้ไข -->
                    <a href="{{ route('studio.edit', $studio->idtable1) }}" 
                       class="bg-blue-500 text-white px-4 py-2 rounded-lg shadow-md text-sm font-semibold">
                        ✏️ แก้ไข
                    </a>

                    <!-- ปุ่มลบ -->
                    <form action="{{ route('studio.delete', $studio->idtable1) }}" method="POST" 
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
