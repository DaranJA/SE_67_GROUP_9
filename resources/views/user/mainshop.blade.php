<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ร้านค้า</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">

    <div style="margin-top: 4%" class="max-w-3xl mx-auto bg-white p-4 rounded-lg shadow-md">
       
            @extends('layouts/navbaruser')
            @section('title','หน้าหลักของสตูดิโอ') 

    <!-- Navbar -->
    <div class="flex justify-center space-x-4 p-4">
        <button class="bg-red-700 text-white px-4 py-2 rounded-lg">ร้านค้าทั้งหมด</button>
        @if (in_array('shop', session('user_roles', [])))
            <button class="bg-red-600 text-white px-4 py-2 rounded-lg" onclick="window.location.href='/manageshop';">ร้านค้าของฉัน</button>
        @endif
        <button class="bg-red-500 text-white px-4 py-2 rounded-lg">สถานะคำสั่งซื้อ</button>
    </div>

    <!-- รายการสินค้า -->
    <div class="grid grid-cols-3 gap-6 p-6">
        <!-- สินค้า 1 -->
        <div class="bg-white p-4 rounded-lg shadow-lg">
    
    <img src="https://placehold.co/150x150" alt="สินค้า" class="w-full h-32 object-cover rounded" onerror="this.src='https://placehold.co/150x150/CCCCCC/666666?text=No+Image'">
    <h2 class="text-lg font-semibold mt-2">ชื่อวัตถุดิบ: น่องไก่</h2>
    <p>ราคา: 20 บาท</p>
    <p>ปริมาณ 1 หน่วย: 300 กรัม</p>
    <a href="/shopfront">
        <div class="bg-blue-100 text-blue-700 p-2 mt-2 rounded">ร้านค้า: ร้านไก่กุ๊กๆ</div>
    </a>
    <p>เบอร์โทรศัพท์: 0101001000</p>
    <p>จำนวนสินค้าคงเหลือ: 50 หน่วย</p>
    <div class="flex justify-between items-center mt-4">
        <button class="bg-gray-300 px-3 py-1 rounded">-</button>
        <span>1</span>
        <button class="bg-gray-300 px-3 py-1 rounded">+</button>
        <button class="bg-gray-800 text-white px-3 py-1 rounded">🛒</button>
    </div>
</div>


        <!-- สินค้า 2 -->
        <div class="bg-white p-4 rounded-lg shadow-lg">
            <img src="https://placehold.co/150x150" alt="สินค้า" class="w-full h-32 object-cover rounded" onerror="this.src='https://placehold.co/150x150/CCCCCC/666666?text=No+Image'">
            <h2 class="text-lg font-semibold mt-2">ชื่อวัตถุดิบ: สันคอหมู</h2>
            <p>ราคา: 136 บาท</p>
            <p>ปริมาณ 1 หน่วย: 1.0 กิโลกรัม</p>
            <div class="bg-green-100 text-green-700 p-2 mt-2 rounded">ร้านค้า: ร้านหมูสด</div>
            <p>เบอร์โทรศัพท์: 082900X882</p>
            <p>จำนวนสินค้าคงเหลือ: 50 หน่วย</p>
            <div class="flex justify-between items-center mt-4">
                <button class="bg-gray-300 px-3 py-1 rounded">-</button>
                <span>1</span>
                <button class="bg-gray-300 px-3 py-1 rounded">+</button>
                <button class="bg-gray-800 text-white px-3 py-1 rounded">🛒</button>
            </div>
        </div>

        <!-- สินค้า 3 -->
        <div class="bg-white p-4 rounded-lg shadow-lg">
            <img src="https://placehold.co/150x150" alt="สินค้า" class="w-full h-32 object-cover rounded" onerror="this.src='https://placehold.co/150x150/CCCCCC/666666?text=No+Image'">
            <h2 class="text-lg font-semibold mt-2">ชื่อวัตถุดิบ: ผักกาดขาวปลี</h2>
            <p>ราคา: 40 บาท</p>
            <p>ปริมาณ 1 หน่วย: 1.0 กิโลกรัม</p>
            <div class="bg-yellow-100 text-yellow-700 p-2 mt-2 rounded">ร้านค้า: ร้านผักสด</div>
            <p>เบอร์โทรศัพท์: 128X128X128</p>
            <p>จำนวนสินค้าคงเหลือ: 50 หน่วย</p>
            <div class="flex justify-between items-center mt-4">
                <button class="bg-gray-300 px-3 py-1 rounded">-</button>
                <span>1</span>
                <button class="bg-gray-300 px-3 py-1 rounded">+</button>
                <button class="bg-gray-800 text-white px-3 py-1 rounded">🛒</button>
            </div>
        </div>
    </div>
</body>
</html>
