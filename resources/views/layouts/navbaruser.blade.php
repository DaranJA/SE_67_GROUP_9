<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs" defer></script>
</head>

<style>
    .font{
        font-size: 29px;
    }

    </style>
<body class="bg-gray-100" x-data="{ sidebarOpen: false }">
    
    <!-- แถบด้านบน (Top Bar) -->
    <div class="bg-red-900 text-white fixed top-0 left-0 right-0 p-4 flex justify-between items-center z-50">
        <button @click="sidebarOpen = !sidebarOpen" class="text-white text-2xl">☰</button>
        <input style="align-items: center" type="text" placeholder="🔍︎ Search" class="px-4 py-1 rounded-lg text-black w-1/2">

        <div style="margin-left: 35%" class="relative" x-data="{ open: false, selectedRole: '{{ session('role', 'เลือกบทบาท') }}' }">
            <!-- ปุ่มหลักที่กดเพื่อแสดง Dropdown -->
            <button @click="open = !open"  class="bg-gray-300 text-black px-4 py-2 rounded-lg flex items-center space-x-2">
                <span style="margin-left: 5%" x-text="selectedRole"></span>  ▼
            </button>
    
            <!-- รายการบทบาทจาก Database -->
            <div x-show="open" @click.away="open = false"
                class="absolute right-0 mt-2 w-48 bg-white text-black rounded-lg shadow-lg overflow-hidden border border-gray-300">
                
                @foreach(session('allrole' ,[]) as $role)
                <form method="POST" action="{{ route('login.changerole') }}">
                    @csrf
                    <input type="hidden" name="role" value="{{ $role['name'] }}">
                    <button type="submit" class="block w-full text-left px-4 py-2 hover:bg-gray-200">
                        {{ $role['name'] }}
                    </button>
                </form>
                @endforeach
            </div>
        </div>
        <a href="/user/profile" style="margin-right: 2%" class="rounded-full bg-gray-300 w-8 h-8 flex items-center justify-center cursor-pointer">
            👤
        </a>
       
    </div>
    
    <div class="flex pt-16">
        <!-- แถบด้านข้าง (Sidebar) -->
        <div x-show="sidebarOpen"style="margin-top: 3%"  class="fixed inset-y-0 left-0 w-64 bg-red-800 text-white p-4 space-y-2 z-40">
            {{-- <a href="#" class="block py-2 hover:bg-red-700">คอร์ส</a> --}}
            <a href="{{ route('course.main') }}" class="btn btn-success block py-2 hover:bg-red-700">คอร์ส</a>
            <a href="#" class="block py-2 hover:bg-red-700">ร้านค้า</a>
            <a href="#" class="block py-2 hover:bg-red-700">สมัครบทบาท</a>
            @if(trim(session('role')) === 'Chef' || trim(session('role')) === 'Studio')
            <a  href="#" class="block py-2 hover:bg-red-700">การเช่าสตูดิโอ</a>
            <a href="{{ route('studio.index') }}" class="btn btn-success block py-2 hover:bg-red-700">สตูดิโอ</a>
            @endif
            <a href="{{ route('login.logout') }}" class="btn btn-success block py-2 hover:bg-red-700">ออกจากระบบ</a>
        </div>
        
        <!-- เนื้อหาหลัก -->
        <div class="flex-1 p-6">
            @yield('content')
        </div>
    </div>
</body>
</html>
