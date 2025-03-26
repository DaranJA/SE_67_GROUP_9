<?php
 $user = Auth::user();
 $shopuser = DB::table('Shop')
 ->where('idAccount', $user->idAccount)
->where('status', 'complete')
 ->first();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - User Course</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs" defer></script>
</head>

<body class="bg-gray-100">

<div class="max-w-3xl mx-auto my-10 bg-white p-6 rounded-lg shadow-xl">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <button onclick="window.location.href='{{ route('course.main') }}'" 
            class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 flex items-center">
            🔙 กลับ
        </button>
        <div x-data="{ open: false }" class="relative">
            @if(trim(session('role')) === 'user')
            <button @click="open = !open" 
                class="bg-red-600 text-white px-5 py-2 rounded-lg font-bold flex items-center gap-2 hover:bg-red-700">
                📌 สมัครบทบาท
            </button>
            @endif
        
            <!-- เมนู Dropdown -->
            <div x-show="open" @click.away="open = false"
                class="absolute right-0 mt-2 w-48 bg-red-700 rounded-lg shadow-lg overflow-hidden z-10">
        
                @if (!in_array('chef', session('user_roles', [])))
                <a href="{{ route('user.formchef') }}" class="block px-4 py-3 text-white hover:bg-red-800">👨‍🍳 เชฟ</a>
                @endif
                
                @if (!in_array('shop', session('user_roles', [])))
                <a href="{{ route('user.formshop') }}" class="block px-4 py-3 text-white hover:bg-red-800">🏪 ร้านค้า</a>
                @endif
                
                @if (!in_array('studio', session('user_roles', [])))
                <a href="{{ route('user.formstudio') }}" class="block px-4 py-3 text-white hover:bg-red-800">🎥 สตู</a>
                @endif
            </div>
        </div>
    </div>

    <!-- Profile Section -->
    <div class="flex flex-col items-center text-center mt-8">
        <!-- รูปโปรไฟล์ -->
        <div class="relative">
            <img src="{{ asset(auth()->user()->picture) }}" 
                alt="User Picture" 
                class="w-32 h-32 rounded-full border-4 border-gray-300 shadow-lg">
        </div>

        <!-- ข้อมูลผู้ใช้ -->
        <div class="mt-4">
            <h2 class="text-2xl font-semibold text-gray-800">
                {{ Auth::user()->fname }} {{ Auth::user()->lname }}
            </h2>
            <h2 class="text-2xl font-semibold text-gray-800">ชื่อผู้ใช้: {{ Auth::user()->username }}</h2>
            <p class="text-gray-600 mt-1">📧 {{ Auth::user()->email }}</p>
            <p class="text-gray-600 mt-1">📞 {{ Auth::user()->phonenumber ?? 'ไม่ระบุ' }}</p>
            <p class="text-gray-600 mt-1">📝 {{ Auth::user()->description ?? 'ไม่มีข้อมูล' }}</p>

            <button onclick="window.location.href='{{ route('user.formeditprofile') }}'"
                class="mt-4 bg-blue-500 text-white px-5 py-2 rounded-lg hover:bg-blue-600 transition-all">
                ✏️ แก้ไขโปรไฟล์
            </button>
        </div>
    </div>

    <!-- Options Section -->
    <div class="grid grid-cols-2 gap-6 mt-8">
        <div onclick="window.location.href='{{ route('course.registered') }}'" class="bg-white p-6 rounded-lg shadow-md flex flex-col items-center hover:bg-gray-100 transition-all cursor-pointer">
            <span class="text-4xl">📚</span>
            <p class="text-lg font-semibold mt-2">คอร์สที่กำลังสมัคร</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-md flex flex-col items-center hover:bg-gray-100 transition-all cursor-pointer" 
            onclick="window.location.href='/cart';">
            <span class="text-4xl">🛒</span>
            <p class="text-lg font-semibold mt-2">ตะกร้า</p>
        </div>
        <div onclick="window.location='{{ route('user.checkrole') }}'" class="bg-white p-6 rounded-lg shadow-md flex flex-col items-center hover:bg-gray-100 transition-all cursor-pointer" 
            <span class="text-4xl">🔍</span>
            <p class="text-lg font-semibold mt-2">ดูสถานะการขอบทบาท</p>
        </div>
        <div onclick="window.location='{{ route('user.address') }}'" class="bg-white p-6 rounded-lg shadow-md flex flex-col items-center hover:bg-gray-100 transition-all cursor-pointer" 
            <span class="text-4xl">🏠</span>
            <p class="text-lg font-semibold mt-2">ที่อยู่สำหรับการจัดส่ง</p>
        </div>
        
    </div>
</div>

</body>
</html>
