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
<body class="bg-gray-100" x-data="{ sidebarOpen: false }">
    
    <!-- แถบด้านบน (Top Bar) -->
    <div class="bg-red-900 text-white fixed top-0 left-0 right-0 p-4 flex justify-between items-center z-50">
        <button @click="sidebarOpen = !sidebarOpen" class="text-white text-2xl">☰</button>
        
        <!-- ช่องค้นหา -->
        <div class="flex-1 flex justify-center">
            <input 
                type="text" 
                id="search-input" 
                placeholder="🔍︎ ค้นหาสตูดิโอ..." 
                class="px-4 py-1 rounded-lg text-black w-1/2"  
                onkeydown="if(event.key === 'Enter') searchFunction()">
        </div>

        <!-- เมนูบทบาท -->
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
        <div class="rounded-full bg-gray-300 w-8 h-8"></div>
    </div>
    
    <div class="flex pt-16">
        <!-- แถบด้านข้าง (Sidebar) -->
        <div x-show="sidebarOpen" class="fixed inset-y-0 left-0 w-64 bg-red-800 text-white p-4 space-y-2 z-40">
            <a href="#" class="block py-2 hover:bg-red-700">คอร์สเรียน</a>
            <a href="#" class="block py-2 hover:bg-red-700">ร้านค้า</a>
            <a href="{{ url('/studio') }}" class="block py-2 hover:bg-red-700">สตูดิโอ</a>
            <a href="#" class="block py-2 hover:bg-red-700">การเช่าสตูดิโอ</a>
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
        let query = document.getElementById('search-input').value.trim();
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
