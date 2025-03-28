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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gray-100" x-data="{ sidebarOpen: false }">
    
    <!-- Navbar -->
    <div class="bg-gradient-to-r from-red-900 to-red-800 text-white fixed top-0 left-0 right-0 p-4 flex justify-between items-center z-50 space-x-4 shadow-lg">
        
        <!-- ปุ่มเปิด Sidebar -->
        <button @click="sidebarOpen = !sidebarOpen" 
                class="text-white text-xl px-3 py-1 rounded-lg hover:bg-red-700 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-red-400 flex items-center justify-center">
            <i class="fas fa-bars"></i>
        </button>
        
        <!-- ช่องค้นหา -->
        <div class="flex-1 flex justify-center">
            <div class="relative w-1/2">
                <input 
                    type="text" 
                    id="search-ingredient"
                    placeholder="ค้นหา..." 
                    class="pl-10 pr-4 py-2 rounded-full text-black w-full shadow-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-red-500 transition-all duration-300">
                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500"></i>
            </div>
        </div>

        @if (Request::is('shop/main') || Request::is('shopfrontMain*') || Request::is('shopfrontProduct*'))
        <a href="/cart" class="cursor-pointer bg-red-700 hover:bg-red-600 transition-all duration-300 p-2 rounded-full">
            <i class="fas fa-shopping-cart text-white text-xl"></i>
        </a>
        @endif
        
        <!-- Dropdown บทบาท -->
        <div class="relative" x-data="{ open: false, selectedRole: '{{ session('role', 'เลือกบทบาท') }}', roleCount: {{ count(session('user_roles', [])) }} }">
            <button @click="roleCount > 1 ? open = !open : null"
                    :disabled="roleCount === 1"
                    class="bg-white text-red-900 px-4 py-2 rounded-lg flex items-center space-x-2 shadow-md hover:bg-gray-100 transition-all duration-300 font-medium"
                    :class="{ 'cursor-not-allowed opacity-80': roleCount === 1 }">
                <i class="fas fa-user-tag mr-2"></i>
                <span x-text="selectedRole"></span>
                <span x-show="roleCount > 1" class="ml-2">
                    <i class="fas fa-chevron-down text-xs"></i>
                </span>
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

        <!-- ไอคอนโปรไฟล์ -->
        <a href="/user/profile" class="rounded-full bg-white p-1 flex items-center justify-center cursor-pointer shadow-md overflow-hidden hover:shadow-lg transition-all duration-300">
            <img src="{{ asset(auth()->user()->picture) }}" 
                 alt="User Picture" 
                 class="w-9 h-9 rounded-full object-cover">
        </a>
    </div>
    
    <div class="flex pt-20">
        <!-- Sidebar -->
        <div x-show="sidebarOpen" x-transition:enter="transition ease-out duration-300" 
             x-transition:enter-start="opacity-0 transform -translate-x-full" 
             x-transition:enter-end="opacity-100 transform translate-x-0"
             x-transition:leave="transition ease-in duration-300"
             x-transition:leave-start="opacity-100 transform translate-x-0"
             x-transition:leave-end="opacity-0 transform -translate-x-full"
             style="margin-top: 3.5%"
             class="fixed inset-y-0 left-0 w-64 bg-gradient-to-b from-red-900 to-red-800 text-white p-6 space-y-3 z-40 shadow-xl transform overflow-y-auto custom-scrollbar">
            
            <!-- เมนูหลัก -->
            @if(trim(session('role')) === 'user' || trim(session('role')) === 'chef')
                <a href="{{ url('/course/all') }}" class="block py-3 px-4 rounded-lg hover:bg-red-700 transition-all text-white hover:bg-opacity-70 font-medium flex items-center">
                    <i class="fas fa-book mr-3 w-5 text-center"></i> คอร์สเรียนทั้งหมด
                </a>
            @endif
            @if(trim(session('role')) === 'shop' || trim(session('role')) === 'user' || trim(session('role')) === 'chef')
                <a href="{{ route('shop.main') }}" class="block py-3 px-4 rounded-lg hover:bg-red-700 transition-all text-white hover:bg-opacity-70 font-medium flex items-center">
                    <i class="fas fa-store mr-3 w-5 text-center"></i> ร้านค้า
                </a>
            @endif

            <!-- Dropdown สมัครบทบาท -->
            <div x-data="{ open: false }" class="relative">
                @if(trim(session('role')) === 'user')
                <button @click="open = !open" 
                    class="w-full text-left py-3 px-4 rounded-lg bg-red-800 text-white hover:bg-red-700 transition-all flex items-center justify-between">
                    <span class="flex items-center">
                        <i class="fas fa-user-plus mr-3 w-5 text-center"></i> สมัครบทบาท
                    </span>
                    <i :class="open ? 'fa-chevron-up' : 'fa-chevron-down'" class="fas transition-transform duration-300"></i>
                </button>
                @endif
            
                <!-- เมนู Dropdown -->
                <div x-show="open" x-transition 
                    @click.away="open = false"
                    class="absolute left-0 w-full bg-red-700 rounded-lg mt-1 shadow-lg overflow-hidden border border-red-600">
                    
                    @if (!in_array('chef', session('user_roles', [])))
                    <a href="{{ route('user.formchef') }}" class="block px-4 py-3 text-white hover:bg-red-600 transition-all flex items-center">
                        <i class="fas fa-utensils mr-3 w-5 text-center"></i> เชฟ
                    </a>
                    @endif
                
                    @if (!in_array('shop', session('user_roles', [])))
<<<<<<< HEAD
                    <a href="{{ route('user.formshop') }}" class="block px-4 py-3 text-white hover:bg-red-600 transition-all flex items-center">
                        <i class="fas fa-shopping-bag mr-3 w-5 text-center"></i> ร้านค้า
                    </a>
=======
                    <a href="{{ route('user.formshop') }}" class="block px-4 py-3 text-white hover:bg-red-600 transition-all">🏪 ร้านค้า</a>
>>>>>>> ccfbbe950e25d104cc967799d968a54deded0884
                    @endif
                
                    @if (!in_array('studio', session('user_roles', [])))
                    <a href="{{ route('user.formstudio') }}" class="block px-4 py-3 text-white hover:bg-red-600 transition-all flex items-center">
                        <i class="fas fa-video mr-3 w-5 text-center"></i> สตูดิโอ
                    </a>
                    @endif
                </div>
            </div>
            
            <!-- เมนูเพิ่มเติมสำหรับ Chef/Studio -->
            
                @if (trim(session('role')) === 'studio')
                    <a href="{{ url('/studio') }}" class="block py-3 px-4 rounded-lg hover:bg-red-700 transition-all text-white hover:bg-opacity-70 font-medium flex items-center">
                        <i class="fas fa-building mr-3 w-5 text-center"></i> สตูดิโอ
                    </a>
                    <a href="{{ route('studio.manage') }}" class="block py-3 px-4 rounded-lg hover:bg-red-700 transition-all text-white hover:bg-opacity-70 font-medium flex items-center">
                        <i class="fas fa-calendar-alt mr-3 w-5 text-center"></i> การเช่าสตูดิโอ
                    </a>
                @endif
                
                @if (trim(session('role')) === 'chef')
                    <a href="{{ route('studio.userindex') }}" class="block py-3 px-4 rounded-lg hover:bg-red-700 transition-all text-white hover:bg-opacity-70 font-medium flex items-center">
                        <i class="fas fa-building mr-3 w-5 text-center"></i> สตูดิโอ
                    </a>   
                    <a href="{{ route('chef.booking') }}" class="block py-3 px-4 rounded-lg hover:bg-red-700 transition-all text-white hover:bg-opacity-70 font-medium flex items-center">
                        <i class="fas fa-calendar-alt mr-3 w-5 text-center"></i> การเช่าสตูดิโอ
                    </a>
                    <a href="{{ route('chef.createCourse') }}" class="block py-3 px-4 rounded-lg hover:bg-red-700 transition-all text-white hover:bg-opacity-70 font-medium flex items-center">
                        <i class="fas fa-edit mr-3 w-5 text-center"></i> สร้างคอร์ส
                    </a>
                    <a href="{{ route('chef.mymenu') }}" class="block py-3 px-4 rounded-lg hover:bg-red-700 transition-all text-white hover:bg-opacity-70 font-medium flex items-center">
                        <i class="fas fa-utensils mr-3 w-5 text-center"></i> เมนูของฉัน
                    </a>
                @endif
            

            <!-- ปุ่มออกจากระบบ -->
            <a href="{{ route('login.logout') }}" class="block py-3 px-4 rounded-lg bg-red-700 hover:bg-red-600 transition-all text-white font-medium mt-6 flex items-center">
                <i class="fas fa-sign-out-alt mr-3 w-5 text-center"></i> ออกจากระบบ
            </a>
        </div>
        
        <!-- เนื้อหาหลัก -->
        <div class="flex-1 p-6">
            @yield('content')
        </div>
    </div>

<script>
    function searchFunction() {
    let query = document.querySelector('input[placeholder="ค้นหา..."]').value.trim();
    if (query) {
        let currentUrl = window.location.href;
        let userRole = '{{ session('role') }}';
        
        // ถ้าอยู่ในหน้า course/mycourse หรือ /course/all หรือ /course/all
        if (currentUrl.includes('/course/mycourse') || currentUrl.includes('/allcourse') || currentUrl.includes('/course/main')) {
            if (currentUrl.includes('/course/mycourse')) {
                window.location.href = "{{ route('course.myCourseSearch') }}?search=" + encodeURIComponent(query);
            } else if (currentUrl.includes('/course/all') || currentUrl.includes('/course/main')) {
                window.location.href = "{{ route('course.mainSearch') }}?search=" + encodeURIComponent(query);
            }
            return;
        }
        
        // เพิ่มเงื่อนไขที่เหลือของบทบาทต่างๆ
        @if (in_array('studio', session('user_roles', []))){
            if (currentUrl.includes('/studio/manage')) {
                let searchParams = new URLSearchParams();
                searchParams.append('search', query);
                window.location.href = "{{ route('studio.manage') }}?" + searchParams.toString();
            } else if (currentUrl.includes('/studio/mystudios')) {
                window.location.href = "{{ route('mystudio.search') }}?q=" + encodeURIComponent(query);
            } else if (currentUrl.includes('/studio')) {
                window.location.href = "{{ route('studio.search') }}?q=" + encodeURIComponent(query);
            }
        }
            
        @elseif (in_array('chef', session('user_roles', []))) {
            if (currentUrl.includes('/studio/mybooking')) {
                let searchParams = new URLSearchParams();
                searchParams.append('search', query);
                window.location.href = "/studio/mybooking?" + searchParams.toString();
            } else if (currentUrl.includes('/studio')) {
                window.location.href = "{{ route('studio.search') }}?q=" + encodeURIComponent(query);
            } else if (currentUrl.includes('/course/mycourse')) {
                window.location.href = "{{ route('course.myCourseSearch') }}?search=" + encodeURIComponent(query);
            } else if (currentUrl.includes('/course/main')) {
                window.location.href = "{{ route('course.mainSearch') }}?search=" + encodeURIComponent(query);
            }
        } @elseif (in_array('user', session('user_roles', []))) {
            // ถ้าอยู่ในหน้า course
            if (currentUrl.includes('/course/mycourse') || currentUrl.includes('/allcourse') || currentUrl.includes('/course/main')) {
                if (currentUrl.includes('/course/mycourse')) {
                    window.location.href = "{{ route('course.myCourseSearch') }}?search=" + encodeURIComponent(query);
                } else {
                    window.location.href = "{{ route('course.mainSearch') }}?search=" + encodeURIComponent(query);
                }
            } else if (currentUrl.includes('/studio')) {
                window.location.href = "{{ route('studio.search') }}?q=" + encodeURIComponent(query);
            }
        }
        @endif
    }
}

        // เพิ่ม event listener สำหรับปุ่ม Enter
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.querySelector('input[placeholder="ค้นหา..."]');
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
                    backButton.innerHTML = '<i class="fas fa-arrow-left mr-2"></i> กลับ';
                    backButton.className = 'back-button fixed bottom-4 right-4 bg-red-600 text-white px-4 py-2 rounded-lg shadow-lg hover:bg-red-700 transition-all z-50';
                    backButton.onclick = () => window.history.back();
                    document.body.appendChild(backButton);
                }
            }
        });
    </script>
</body>
</html>

