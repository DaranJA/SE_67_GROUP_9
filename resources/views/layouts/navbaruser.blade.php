<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs" defer></script>
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
</head>

<style>
    .font{
        font-size: 29px;
    }
</style>

<body class="bg-gray-100" x-data="{ sidebarOpen: false }">
    
    <!-- แถบด้านบน (Top Bar) -->
    <div class="bg-red-900 text-white fixed top-0 left-0 right-0 p-4 flex justify-between items-center z-50">
        <!-- ปุ่มเปิด Sidebar -->
        <button @click="sidebarOpen = !sidebarOpen" class="text-white text-2xl">☰</button>
        
        <!-- ช่องค้นหา -->
        <div class="flex-1 flex justify-center">
            <input 
                type="text" 
                placeholder="🔍︎ Search" 
                class="px-4 py-1 rounded-lg text-black w-1/2"
                onkeydown="if(event.key === 'Enter') searchFunction()">
        </div>

        <!-- Dropdown เลือกบทบาท -->
        <div class="relative" x-data="{ open: false, selectedRole: '{{ session('role', 'เลือกบทบาท') }}' }">
            <button @click="open = !open" class="bg-gray-300 text-black px-4 py-2 rounded-lg flex items-center space-x-2">
                <span x-text="selectedRole"></span> ▼
            </button>

            <!-- รายการบทบาทจาก Database -->
            <div x-show="open" @click.away="open = false"
                class="absolute right-0 mt-2 w-48 bg-white text-black rounded-lg shadow-lg overflow-hidden border border-gray-300">
                @foreach(session('user_roles', []) as $role)
                <form method="POST" action="{{ route('login.changerole') }}">
                    @csrf
                    <input type="hidden" name="role" value="{{ $role }}">
                    <button type="submit" class="block w-full text-left px-4 py-2 hover:bg-gray-200">
                        {{ $role }}
                    </button>
                </form>
                @endforeach
            </div>
        </div>

        <!-- ไอคอนโปรไฟล์ -->
        <a href="/user/profile" class="rounded-full bg-gray-300 w-8 h-8 flex items-center justify-center cursor-pointer">
            👤
        </a>
    </div>
    
    <div class="flex pt-16">
        <!-- Sidebar -->
        <div style="margin-top: 3%" x-show="sidebarOpen" x-transition
            class="fixed inset-y-0 left-0 w-64 bg-red-800 text-white p-4 space-y-2 z-40">
            
            <!-- เมนูหลัก -->
            <a href="{{ route('course.main') }}" class="block py-2 hover:bg-red-700">คอร์ส</a>
            <a href="{{ route('shop.main') }}" class="block py-2 hover:bg-red-700">ร้านค้า</a>

            <!-- Dropdown สมัครบทบาท -->
            <div x-data="{ open: false }">

                @if(trim(session('role')) === 'user')
                <button @click="open = !open" class="w-full text-left py-2 hover:bg-red-700">สมัครบทบาท</button>
                @endif
               
                <div x-show="open" class="bg-red-700 rounded mt-1">
                    @if (!in_array('chef', session('user_roles', [])))
                    <a href="{{ route('user.formchef') }}" class="block px-4 py-2 text-white hover:bg-red-600">เชฟ</a>
                @endif
                
                @if (!in_array('shop', session('user_roles', [])))
                    <a href="{{ route('user.formshop') }}" class="block px-4 py-2 text-white hover:bg-red-600">ร้านค้า</a>
                @endif
                
                @if (!in_array('studio', session('user_roles', [])))
                    <a href="{{ route('user.formstudio') }}" class="block px-4 py-2 text-white hover:bg-red-600">สตู</a>
                @endif
                
                </div>
            </div>

            <!-- เมนูเพิ่มเติมเฉพาะเชฟ/สตู -->
            @if(trim(session('role')) === 'chef' || trim(session('role')) === 'studio')
            @php
                $userRole = session('role'); // ดึงบทบาทจาก Session
            @endphp

            @if($userRole === 'studio')
                <a href="{{ url('/studio') }}" class="block py-2 hover:bg-red-700">สตูดิโอ</a>
                <a href="{{ route('studio.manage') }}" class="block py-2 hover:bg-red-700">การเช่าสตูดิโอ</a>
            @else
                <a href="{{ route('studio.userindex') }}" class="block py-2 hover:bg-red-700">สตูดิโอ</a>
                <a href="{{ view('studio.mystudiorent') }}" class="block py-2 hover:bg-red-700">การเช่าสตูดิโอ</a>
            @endif
            
         
            
            @endif

            <!-- ปุ่มออกจากระบบ -->
            <a href="{{ route('login.logout') }}" class="block py-2 hover:bg-red-700">ออกจากระบบ</a>
        </div>
        
        <!-- เนื้อหาหลัก -->
        <div class="flex-1 p-6">
            @yield('content')
        </div>
    </div>
</body>
<script>
    function searchFunction() {
        let query = document.querySelector('input[placeholder="🔍︎ Search"]').value.trim();
        if (query) {
            let currentUrl = window.location.href;

            // ตรวจสอบว่าผู้ใช้กำลังอยู่ในหน้า MyStudio หรือ Studio Index
            if (currentUrl.includes('/studio/mystudios')) {
                window.location.href = "{{ route('mystudio.search') }}?q=" + encodeURIComponent(query);
            } else {
                window.location.href = "{{ route('studio.search') }}?q=" + encodeURIComponent(query);
            }
        }
    }
</script>
</html>
