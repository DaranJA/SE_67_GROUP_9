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

        <div style="margin-left: 35%" class="relative" x-data="{ open: false, selectedRole: 'เลือกบทบาท' }">
            <!-- ปุ่มหลักที่กดเพื่อแสดง Dropdown -->
            <button @click="open = !open" class="bg-gray-300 text-black px-4 py-2 rounded-lg flex items-center space-x-2">
                <span x-text="selectedRole"></span> ▼
            </button>
    
            <!-- รายการบทบาทจาก Database -->
            <div x-show="open" @click.away="open = false"
                class="absolute right-0 mt-2 w-48 bg-white text-black rounded-lg shadow-lg overflow-hidden border border-gray-300">
                
                @foreach($roles as $role)
                    <button @click="selectedRole = '{{ $role['name'] }}'; open = false"
                        class="block w-full text-left px-4 py-2 hover:bg-gray-200">
                        {{ $role['name'] }}
                    </button>
                @endforeach
            </div>
        </div>
        <div style="margin-right: 2%" class="rounded-full bg-gray-300 w-8 h-8"></div> <!-- ไอคอนโปรไฟล์ -->
       
    </div>
    
    <div class="flex pt-16">
        <!-- แถบด้านข้าง (Sidebar) -->
        <div x-show="sidebarOpen"style="margin-top: 3%"  class="fixed inset-y-0 left-0 w-64 bg-red-800 text-white p-4 space-y-2 z-40">
            <a href="#" class="block py-2 hover:bg-red-700"><p class="font" >คอร์ส</p></a>
            <a class="font" href="#" class="block py-2 hover:bg-red-700">ร้านค้า</a>
            <a class="font" href="#" class="block py-2 hover:bg-red-700">สมัครบทบาท</a>
            @if(session('role') == ["chef","studio"])
            <a class="font" href="#" class="block py-2 hover:bg-red-700">การเช่าสตูดิโอ</a>
            <a class="font" href="#" class="block py-2 hover:bg-red-700">สตูดิโอ</a>
            @endif
            <a class="font" href="#" class="block py-2 hover:bg-red-700">ออกจากระบบ</a>
        </div>
        
        <!-- เนื้อหาหลัก -->
        <div class="flex-1 p-6">
            @yield('content')
        </div>
    </div>
</body>
</html>
