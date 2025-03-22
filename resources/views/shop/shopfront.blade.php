<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน้าร้านค้า</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
@extends('layouts/navbaruser')
    <div class="w-full h-16 bg-red-800 flex items-center px-6">
        <button class="text-white text-xl font-bold">&#x2630;</button>
        <input type="text" placeholder="search" class="ml-4 px-4 py-1 w-1/2 rounded-lg focus:outline-none">
        <button class="ml-auto text-white text-2xl">&#128722;</button>
    </div>
    
    <div class="container mx-auto mt-6 p-6 bg-white rounded-lg shadow-lg">
        <!-- ส่วนหัวร้านค้า -->
        <div class="flex items-center bg-gray-900 text-white p-4 rounded-lg">
            <img src="https://placehold.co/80x80" alt="Logo ร้านค้า" class="w-20 h-20 rounded-full bg-blue-400 p-2" onerror="this.src='https://placehold.co/80x80/CCCCCC/666666?text=No+Image'">
            <div class="ml-4">
                <p class="font-bold text-lg">ร้านไก่กุ๊กๆ</p>
                <p>เบอร์โทรร้านค้า : 081xxxxxx82</p>
            </div>
        </div>
        
        <!-- เมนู -->
        <div class="flex justify-center space-x-4 mt-6">
            <button class="bg-gray-300 px-6 py-2 rounded-lg shadow-md hover:bg-gray-400">หน้าแรก</button>
            <button class="bg-gray-300 px-6 py-2 rounded-lg shadow-md hover:bg-gray-400">สินค้าทั้งหมด</button>
        </div>
        
        <!-- รายการสินค้า -->
        <div class="grid grid-cols-3 gap-6 mt-6">
            <!-- สินค้า 1 -->
            <div class="bg-white p-4 rounded-lg shadow-lg">
                <img src="https://placehold.co/150x150" alt="น่องไก่" class="w-full h-32 object-cover rounded" onerror="this.src='https://placehold.co/150x150/CCCCCC/666666?text=No+Image'">
                <p class="font-bold mt-2">สินค้า : น่องไก่</p>
                <p>ราคา : 20 บาท / 300 กรัม</p>
                <p>เหลือในสต็อก : 62 หน่วย</p>
                <div class="flex items-center mt-2">
                    <button class="px-3 py-1 bg-gray-300 rounded-lg hover:bg-gray-400" onclick="decreaseQuantity(this)">-</button>
                    <input type="text" value="1" class="w-12 text-center border mx-2 quantity bg-gray-100" readonly>
                    <button class="px-3 py-1 bg-gray-300 rounded-lg hover:bg-gray-400" onclick="increaseQuantity(this)">+</button>
                </div>
                <button class="w-full mt-2 bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">เพิ่มลงตะกร้า</button>
            </div>
            <!-- สินค้า 2 -->
            <div class="bg-white p-4 rounded-lg shadow-lg">
                <img src="https://placehold.co/150x150" alt="สะโพกไก่" class="w-full h-32 object-cover rounded" onerror="this.src='https://placehold.co/150x150/CCCCCC/666666?text=No+Image'">
                <p class="font-bold mt-2">สินค้า : สะโพกไก่</p>
                <p>ราคา : 50 บาท / 500 กรัม</p>
                <p>เหลือในสต็อก : 5 หน่วย</p>
                <div class="flex items-center mt-2">
                    <button class="px-3 py-1 bg-gray-300 rounded-lg hover:bg-gray-400" onclick="decreaseQuantity(this)">-</button>
                    <input type="text" value="1" class="w-12 text-center border mx-2 quantity bg-gray-100" readonly>
                    <button class="px-3 py-1 bg-gray-300 rounded-lg hover:bg-gray-400" onclick="increaseQuantity(this)">+</button>
                </div>
                <button class="w-full mt-2 bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">เพิ่มลงตะกร้า</button>
            </div>
            <!-- สินค้า 3 -->
            <div class="bg-white p-4 rounded-lg shadow-lg">
                <img src="https://placehold.co/150x150" alt="ปีกไก่" class="w-full h-32 object-cover rounded" onerror="this.src='https://placehold.co/150x150/CCCCCC/666666?text=No+Image'">
                <p class="font-bold mt-2">สินค้า : ปีกไก่</p>
                <p>ราคา : 30 บาท / 300 กรัม</p>
                <p>เหลือในสต็อก : 8 หน่วย</p>
                <div class="flex items-center mt-2">
                    <button class="px-3 py-1 bg-gray-300 rounded-lg hover:bg-gray-400" onclick="decreaseQuantity(this)">-</button>
                    <input type="text" value="1" class="w-12 text-center border mx-2 quantity bg-gray-100" readonly>
                    <button class="px-3 py-1 bg-gray-300 rounded-lg hover:bg-gray-400" onclick="increaseQuantity(this)">+</button>
                </div>
                <button class="w-full mt-2 bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">เพิ่มลงตะกร้า</button>
            </div>
        </div>
    </div>

    <script>
        function increaseQuantity(button) {
            let input = button.previousElementSibling;
            let value = parseInt(input.value, 10);
            input.value = value + 1;
        }
        
        function decreaseQuantity(button) {
            let input = button.nextElementSibling;
            let value = parseInt(input.value, 10);
            if (value > 1) {
                input.value = value - 1;
            }
        }
    </script>
</body>
</html>
