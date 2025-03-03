<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs" defer></script>
</head>
<body class="bg-gray-100" x-data="{ sidebarOpen: false }">
    
    <!-- แถบด้านบน (Top Bar) -->
    <div class="bg-red-900 text-white fixed top-0 left-0 right-0 p-4 flex justify-between items-center z-50">
        <button @click="sidebarOpen = !sidebarOpen" class="text-white text-2xl">☰</button>
        <input type="text" placeholder="🔍︎ Search" class="px-4 py-1 rounded-lg text-black w-1/2">
        <div class="rounded-full bg-gray-300 w-8 h-8"></div>
    </div>
    
    <div class="flex pt-16">
        <!-- แถบด้านข้าง (Sidebar) -->
        <div x-show="sidebarOpen" 
            class="fixed inset-y-0 left-0 w-64 bg-red-800 text-white p-4 space-y-4 z-40 transition-transform transform" 
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
            <h2 class="text-xl font-bold mb-4">รายชื่อร้านค้า</h2>
            <button onclick="location.href='/admin/shopmanage'" 
                class="w-full text-left py-3 px-4 bg-red-700 hover:bg-red-600 rounded-lg shadow-md transition">
                กลับหน้าระบบจัดการร้านค้า
            </button>
            <button onclick="location.href='/admin/home'" 
                class="w-full text-left py-3 px-4 bg-red-700 hover:bg-red-600 rounded-lg shadow-md transition">
                กลับหน้าหลัก
            </button>
        </div>


        <!-- เนื้อหาหลัก -->
        <div class="flex-1 p-6">
            <div class="bg-white p-6 rounded-lg shadow">
                @if(session('success'))
                <div class="bg-green-500 text-white p-3 rounded-md mb-4">
                    {{ session('success') }}
                </div>
                @endif
                <h2 class="text-2xl font-semibold mb-4">รายชื่อร้านค้า</h2>
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse bg-white border border-gray-300 rounded-lg">
                        <thead>
                            <tr class="bg-red-800 text-white">
                                <th class="p-3 border">idShop</th>
                                <th class="p-3 border">name</th>
                                <th class="p-3 border">logo</th>
                                <th class="p-3 border">pic_idcard</th>
                                <th class="p-3 border">pic_dbd</th>
                                <th class="p-3 border">status</th>
                                <th class="p-3 border">description_status</th>
                                <th class="p-3 border">ตรวจสอบ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dataShop as $shop)
                            <tr class="border">
                                <td class="p-3 border">{{ $shop->idShop }}</td>
                                <td class="p-3 border">{{ $shop->name }}</td>
                                <td class="p-3 border">
                                    <img src="{{ asset('uploads/'.$shop->logo) }}" alt="LOGO" class="h-12">
                                </td>
                                <td class="p-3 border">
                                    <img src="{{ asset('uploads/'.$shop->pic_idcard) }}" alt="ID Card" class="h-12">
                                </td>
                                <td class="p-3 border">
                                    <img src="{{ asset('uploads/'.$shop->pic_dbd) }}" alt="DBD Registered" class="h-12">
                                </td>
                                <td class="p-3 border">{{ $shop->description_status }}</td>
                                <td class="p-3 border">
                                    <span class="px-3 py-1 rounded-lg 
                                    {{ $shop->status == 'pending' ? 'bg-blue-500' : 'bg-red-500' }}">
                                        {{ $shop->status }}
                                    </span>
                                </td>
                                <td class="p-3 border">
                                    <a href="{{ route('admin.checkshop', ['idShop' => $shop->idShop, 'idAccount' => $shop->idAccount]) }}" 
                                       class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 transition">ตรวจสอบ</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>