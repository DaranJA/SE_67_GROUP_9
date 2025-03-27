<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        /* Custom scrollbar for sidebar */
        .custom-scrollbar::-webkit-scrollbar {
            width: 8px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.1);
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.3);
            border-radius: 4px;
        }
    </style>
</head>

<body class="bg-gray-100" x-data="{ sidebarOpen: false }">
    
    <!-- 🔥 Navbar -->
    <div class="bg-red-900 text-white fixed top-0 left-0 right-0 p-4 flex justify-between items-center z-50 space-x-4 shadow-md">
        
        <!-- 📌 ปุ่มเปิด Sidebar -->
        <button @click="sidebarOpen = !sidebarOpen" 
                class="text-white text-2xl px-3 py-1 rounded-lg hover:bg-red-800 transition-all focus:outline-none focus:ring-2 focus:ring-red-500">
            ☰
        </button>
        
        <!-- 🔍 ช่องค้นหา -->
        <div class="flex-1 flex justify-center">
            <input 
                type="text" 
                id="search-ingredient"
                placeholder="🔍︎ ค้นหา..." 
                class="px-4 py-2 rounded-full text-black w-1/2 shadow-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-red-500">
        </div>

        <!-- 🔽 Dropdown บทบาท -->
        <div class="relative" x-data="{ open: false, selectedRole: '{{ session('role', 'เลือกบทบาท') }}', roleCount: {{ count(session('user_roles', [])) }} }">
            <button @click="roleCount > 1 ? open = !open : null"
                    :disabled="roleCount === 1"
                    class="bg-gray-300 text-black px-4 py-2 rounded-lg flex items-center space-x-2 shadow-md hover:bg-gray-400 transition-all"
                    :class="{ 'cursor-not-allowed': roleCount === 1 }">
                <span x-text="selectedRole"></span>
                <span x-show="roleCount > 1" class="ml-2">▼</span>
            </button>
        
            <div x-show="open" @click.away="open = false"
                class="absolute right-0 mt-2 w-48 bg-white text-black rounded-lg shadow-lg border border-gray-300 overflow-hidden z-50">
                <!-- เพิ่ม user role เสมอ -->
                @if(session('role') !== 'user')
                <form method="POST" action="{{ route('login.changerole') }}">
                    @csrf
                    <input type="hidden" name="role" value="user">
                </form>
                @endif
                
                @foreach(session('user_roles', []) as $role)
                    <form method="POST" action="{{ route('login.changerole') }}">
                        @csrf
                        @if($role != session('role'))
                            <input type="hidden" name="role" value="{{ $role }}">
                            <button type="submit" class="block w-full text-left px-4 py-2 hover:bg-gray-200 transition-all">
                                {{ $role }}
                            </button>
                        @endif
                    </form>
                @endforeach
            </div>
        </div>

        <!-- 🔥 ไอคอนโปรไฟล์ -->
        <a href="/user/profile" class="rounded-full bg-gray-300 w-10 h-10 flex items-center justify-center cursor-pointer shadow-md overflow-hidden">
            <img src="{{ asset(auth()->user()->picture) }}" 
                 alt="User Picture" 
                 class="w-10 h-10 rounded-full object-cover">
        </a>
    </div>
    
    <div class="flex pt-20">
        <!-- 🌟 Sidebar -->
        <div x-show="sidebarOpen" x-transition style="margin-top: 3.5%"
            class="fixed inset-y-0 left-0 w-64 bg-gradient-to-b from-red-900 to-red-800 text-white p-6 space-y-3 z-40 shadow-xl transform transition-transform duration-300 overflow-y-auto custom-scrollbar"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
            
            <!-- เมนูหลัก -->
            @if(trim(session('role')) === 'user' || trim(session('role')) === 'chef')
                <a href="{{ url('/course/all') }}" class="block py-3 px-4 rounded-lg hover:bg-red-700 transition-all text-white hover:bg-opacity-50 font-medium">📚 คอร์สเรียนทั้งหมด</a>
            @endif
            @if(trim(session('role')) === 'shop' || trim(session('role')) === 'user' || trim(session('role')) === 'chef')
                <a href="{{ route('shop.main') }}" class="block py-3 px-4 rounded-lg hover:bg-red-700 transition-all text-white hover:bg-opacity-50 font-medium">🛍️ ร้านค้า</a>
            @endif

            <!-- Dropdown สมัครบทบาท -->
            <div x-data="{ open: false }" class="relative">
                @if(trim(session('role')) === 'user')
                <button @click="open = !open" 
                    class="w-full text-left py-3 px-4 rounded-lg bg-red-800 text-white hover:bg-red-700 transition-all flex items-center justify-between">
                    📌 สมัครบทบาท
                    <span :class="open ? 'rotate-180' : 'rotate-0'" class="transition-transform">▼</span>
                </button>
                @endif
            
                <!-- เมนู Dropdown -->
                <div x-show="open" x-transition 
                    @click.away="open = false"
                    class="absolute left-0 w-full bg-red-700 rounded-lg mt-1 shadow-lg overflow-hidden border border-red-600 marginright:10px;">
                    
                    @if (!in_array('chef', session('user_roles', [])))
                    <a href="{{ route('user.formchef') }}" class="block px-4 py-3 text-white hover:bg-red-600 transition-all">👨‍🍳 เชฟ</a>
                    @endif
                
                    @if (!in_array('shops', session('user_roles', [])))
                    <a href="{{ route('user.formshop') }}" class="block px-4 py-3 text-white hover:bg-red-600 transition-all">🏪 ร้านค้า</a>
                    @endif
                
                    @if (!in_array('studio', session('user_roles', [])))
                    <a href="{{ route('user.formstudio') }}" class="block px-4 py-3 text-white hover:bg-red-600 transition-all">🎥 สตูดิโอ</a>
                    @endif
                </div>
            </div>
            
            <!-- เมนูเพิ่มเติมสำหรับ Chef/Studio -->
            @if(trim(session('role')) === 'chef' || trim(session('role')) === 'studio')
                @if (in_array('studio', session('user_roles', [])))
                    <a href="{{ url('/studio') }}" class="block py-3 px-4 rounded-lg hover:bg-red-700 transition-all text-white hover:bg-opacity-50 font-medium">🏢 สตูดิโอ</a>
                    <a href="{{ route('studio.manage') }}" class="block py-3 px-4 rounded-lg hover:bg-red-700 transition-all text-white hover:bg-opacity-50 font-medium">📅 การเช่าสตูดิโอ</a>
                @endif
                
                @if (in_array('chef', session('user_roles', [])))
                    <a href="{{ route('chef.createCourse') }}" class="block py-3 px-4 rounded-lg hover:bg-red-700 transition-all text-white hover:bg-opacity-50 font-medium">✏️ สร้างคอร์ส</a>
                    <a href="{{ route('chef.mymenu') }}" class="block py-3 px-4 rounded-lg hover:bg-red-700 transition-all text-white hover:bg-opacity-50 font-medium">🍽 เมนูของฉัน</a>
                @endif
            @endif

            <!-- ปุ่มออกจากระบบ -->
            <a href="{{ route('login.logout') }}" class="block py-3 px-4 rounded-lg hover:bg-red-700 transition-all text-white hover:bg-opacity-50 font-medium">🚪 ออกจากระบบ</a>
        </div>
        
        <!-- 🏠 เนื้อหาหลัก -->
        <div class="flex-1 p-6">
            @yield('content')
        </div>
    </div>

    <script>
        function searchFunction() {
            let query = document.querySelector('input[placeholder="🔍︎ ค้นหา..."]').value.trim();
            if (query) {
                let currentUrl = window.location.href;
                let userRole = '{{ session('role') }}';
                
                // ถ้าอยู่ในหน้า course ให้ไปที่หน้า search
                if (currentUrl.includes('/course/mycourse') || currentUrl.includes('/allcourse') || currentUrl.includes('/course/all')) {
                    if (currentUrl.includes('/course/mycourse')) {
                        window.location.href = "{{ route('course.myCourseSearch') }}?search=" + encodeURIComponent(query);
                    } else {
                        window.location.href = "{{ route('course.mainSearch') }}?search=" + encodeURIComponent(query);
                    }
                    return;
                }
                
                // ถ้าไม่ใช่หน้า course ให้ค้นหาตามบทบาท
                @if (in_array('studio', session('user_roles', [])))
                    if (currentUrl.includes('/studio/manage')) {
                        let searchParams = new URLSearchParams();
                        if (currentStatus) searchParams.append('status', currentStatus);
                        searchParams.append('search', query);
                        window.location.href = "{{ route('studio.manage') }}?" + searchParams.toString();
                    } else if (currentUrl.includes('/studio/mystudios')) {
                        window.location.href = "{{ route('mystudio.search') }}?q=" + encodeURIComponent(query);
                    } else if (currentUrl.includes('/studio')) {
                        window.location.href = "{{ route('studio.search') }}?q=" + encodeURIComponent(query);
                    }
                @elseif (in_array('chef', session('user_roles', [])))
                    if (currentUrl.includes('/studio/mybooking')) {
                        let searchParams = new URLSearchParams();
                        if (currentStatus) searchParams.append('status', currentStatus);
                        searchParams.append('search', query);
                        window.location.href = "/studio/mybooking?" + searchParams.toString();
                    } else if (currentUrl.includes('/studio')) {
                        window.location.href = "{{ route('studio.search') }}?q=" + encodeURIComponent(query);
                    } else if (currentUrl.includes('/course/mycourse')) {
                        window.location.href = "{{ route('course.myCourseSearch') }}?search=" + encodeURIComponent(query);
                    }
                @elseif (in_array('user', session('user_roles', [])))
                    // ถ้าอยู่ในหน้า course ให้ไปที่หน้า search
                    if (currentUrl.includes('/course/mycourse') || currentUrl.includes('/allcourse') || currentUrl.includes('/course/all')) {
                        if (currentUrl.includes('/course/mycourse')) {
                            window.location.href = "{{ route('course.myCourseSearch') }}?search=" + encodeURIComponent(query);
                        } else {
                            window.location.href = "{{ route('course.mainSearch') }}?search=" + encodeURIComponent(query);
                        }
                    } else if (currentUrl.includes('/studio')) {
                        window.location.href = "{{ route('studio.search') }}?q=" + encodeURIComponent(query);
                    }
                @endif
            }
        }

        // เพิ่ม event listener สำหรับปุ่ม Enter
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.querySelector('input[placeholder="🔍︎ ค้นหา..."]');
            if (searchInput) {
                searchInput.addEventListener('keydown', function(event) {
                    if (event.key === 'Enter') {
                        event.preventDefault(); // ป้องกันการ submit form
                        searchFunction();
                    }
                });
            }
        });

        // เพิ่มปุ่มกลับถ้ามีการค้นหาใน URL
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('q') || urlParams.has('search')) {
                const existingBackButton = document.querySelector('.back-button');
                if (!existingBackButton) {
                    const backButton = document.createElement('button');
                    backButton.innerHTML = '← กลับ';
                    backButton.className = 'back-button fixed bottom-4 right-4 bg-red-600 text-white px-4 py-2 rounded-lg shadow-lg hover:bg-red-700 transition-all z-50';
                    backButton.onclick = () => window.history.back();
                    document.body.appendChild(backButton);
                }
            }
        });
    </script>
</body>
</html>