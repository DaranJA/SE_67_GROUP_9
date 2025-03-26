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
<style>
    body {
        background: url("{{ asset('storage/uploads/main.jpg') }}") no-repeat center center fixed;
        background-size: cover;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        backdrop-filter: blur(5px);
    }
</style>


<body class="bg-gray-900 bg-opacity-50">

    <div class="max-w-3xl w-full mx-auto my-10 bg-white/60 backdrop-blur-md p-8 rounded-2xl shadow-2xl border border-gray-200">
        <!-- Header -->
        <div class="flex justify-between items-center">
            <button onclick="window.location.href='{{ route('course.main') }}'" 
                class="bg-gray-700 text-white px-4 py-2 rounded-lg hover:bg-gray-900 flex items-center font-semibold">
                🔙 กลับ
            </button>
            <div x-data="{ open: false }" class="relative">
                @if(trim(session('role')) === 'user')
                <button @click="open = !open" 
                    class="bg-red-600 text-white px-5 py-2 rounded-lg font-bold flex items-center gap-2 hover:bg-red-700">
                    📌 สมัครบทบาท
                </button>
                @endif
    
                <div x-show="open" @click.away="open = false"
                    class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg overflow-hidden z-10 border border-gray-200">
                    @if (!in_array('chef', session('user_roles', [])))
                    <a href="{{ route('user.formchef') }}" class="block px-4 py-3 text-gray-700 hover:bg-gray-100">👨‍🍳 เชฟ</a>
                    @endif
                    @if (!in_array('shop', session('user_roles', [])))
                    <a href="{{ route('user.formshop') }}" class="block px-4 py-3 text-gray-700 hover:bg-gray-100">🏪 ร้านค้า</a>
                    @endif
                    @if (!in_array('studio', session('user_roles', [])))
                    <a href="{{ route('user.formstudio') }}" class="block px-4 py-3 text-gray-700 hover:bg-gray-100">🎥 สตู</a>
                    @endif
                </div>
            </div>
        </div>
    
        <!-- Profile Section -->
        <div class="flex flex-col items-center text-center mt-8">
            <img src="{{ asset(auth()->user()->picture) }}" 
                 alt="User Picture" 
                 class="w-32 h-32 rounded-full border-4 border-white shadow-lg">
            <div class="mt-4 text-gray-800">
                <h2 class="text-2xl font-bold">{{ Auth::user()->fname }} {{ Auth::user()->lname }}</h2>
                <h3 class="text-xl font-semibold text-gray-700">ชื่อผู้ใช้: {{ Auth::user()->username }}</h3>
                <p class="text-gray-700 mt-1">📧 {{ Auth::user()->email }}</p>
                <p class="text-gray-700 mt-1">📞 {{ Auth::user()->phonenumber ?? 'ไม่ระบุ' }}</p>
                <p class="text-gray-700 mt-1">📝 {{ Auth::user()->description ?? 'ไม่มีข้อมูล' }}</p>
    
                <button onclick="window.location.href='{{ route('user.formeditprofile') }}'"
                    class="mt-4 bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition-all">
                    ✏️ แก้ไขโปรไฟล์
                </button>
            </div>
        </div>
    
        <!-- Options Section -->
        <div class="grid grid-cols-2 gap-6 mt-10 text-gray-800">
            <div onclick="window.location.href='{{ route('course.registered') }}'" class="bg-white/80 p-6 rounded-xl shadow-md flex flex-col items-center hover:bg-white/90 transition-all cursor-pointer">
                <span class="text-4xl">📚</span>
                <p class="text-lg font-semibold mt-2">คอร์สที่กำลังสมัคร</p>
            </div>
            <div onclick="window.location.href='/cart';"
                 class="bg-white/80 p-6 rounded-xl shadow-md flex flex-col items-center hover:bg-white/90 transition-all cursor-pointer">
                <span class="text-4xl">🛒</span>
                <p class="text-lg font-semibold mt-2">ตะกร้า</p>
            </div>
            <div onclick="window.location='{{ route('user.checkrole') }}'" 
                 class="bg-white/80 p-6 rounded-xl shadow-md flex flex-col items-center hover:bg-white/90 transition-all cursor-pointer">
                <span class="text-4xl">🔍</span>
                <p class="text-lg font-semibold mt-2">ดูสถานะการขอบทบาท</p>
            </div>
            <div onclick="window.location='{{ route('user.address') }}'" 
                 class="bg-white/80 p-6 rounded-xl shadow-md flex flex-col items-center hover:bg-white/90 transition-all cursor-pointer">
                <span class="text-4xl">🏠</span>
                <p class="text-lg font-semibold mt-2">ที่อยู่สำหรับการจัดส่ง</p>
            </div>
        </div>
    </div>

</body>
</html>
