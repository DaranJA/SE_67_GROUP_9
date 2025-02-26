<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web App</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs" defer></script>
</head>
<body class="bg-gray-100">
    
    <!-- แถบด้านบน (Top Bar) -->
    <div class="bg-red-900 text-white fixed top-0 left-0 right-0 p-4 flex justify-between items-center z-50">
        <button @click="sidebarOpen = !sidebarOpen" class="text-white text-2xl">☰</button>
        <input type="text" placeholder="🔍 Search" class="px-4 py-1 rounded-lg text-black w-1/2">
        <div class="rounded-full bg-gray-300 w-8 h-8"></div> <!-- ไอคอนโปรไฟล์ -->
    </div>
    
    <div class="flex pt-16" x-data="{ sidebarOpen: false }">
        <!-- แถบด้านข้าง (Sidebar) -->
        <div x-show="sidebarOpen" class="fixed inset-y-0 left-0 w-64 bg-red-800 text-white p-4 space-y-2 z-40">
            <a href="#" class="block py-2 hover:bg-red-700">คอร์สเรียน</a>
            <a href="#" class="block py-2 hover:bg-red-700">ร้านค้า</a>
            <a href="#" class="block py-2 hover:bg-red-700">สตูดิโอ</a>
            <a href="#" class="block py-2 hover:bg-red-700">สมัครบทบาท</a>
            <a href="#" class="block py-2 hover:bg-red-700">เติมเงิน / ถอน</a>
            <a href="#" class="block py-2 hover:bg-red-700">การเข้าสตูดิโอ</a>
            <a href="#" class="block py-2 hover:bg-red-700">ออกจากระบบ</a>
        </div>
        
        <!-- เนื้อหาหลัก -->
        <div class="flex-1 p-6">
            <h1 class="text-2xl font-bold">หน้าหลักของ Web App</h1>
            <p>เนื้อหาเว็บไซต์อยู่ที่นี่...</p>
        </div>
    </div>
</body>
</html>
