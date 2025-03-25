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
        @foreach ($shops as $shop)
            @foreach ($shop->ingredients as $ingredients)
            <div class="bg-white p-4 rounded-lg shadow-lg">
            
                <img src="{{ asset('storage/'.$ingredients->pivot->picture) }}" alt="สินค้า" class="w-full h-32 object-cover rounded" onerror="this.src='https://placehold.co/150x150/CCCCCC/666666?text=No+Image'">
                <h2 class="text-lg font-semibold mt-2">ชื่อวัตถุดิบ: {{ $ingredients->name }}</h2>
                <p>ราคา: {{ $ingredients->pivot->priceperunit}} บาท</p>
                <p>ปริมาณ 1 หน่วย: {{ $ingredients->pivot->weightperunit }} {{ $ingredients->pivot->unitname}}</p>
                <a href="{{ route('shop.shopfrontMain', ['id' => $shop->idShop]) }}">
                    <div class="bg-blue-100 text-blue-700 p-2 mt-2 rounded">ร้านค้า: {{ $shop->name }}</div>
                </a>
                <p>เบอร์โทรศัพท์: {{ $shop->accounts->phonenumber }}</p>
                <p>จำนวนสินค้าคงเหลือ: {{ $ingredients->pivot->count}} หน่วย</p>
                <div class="flex justify-between items-center mt-4">
                    <button class="bg-gray-300 px-3 py-1 rounded">-</button>
                    <span>1</span>
                    <button class="bg-gray-300 px-3 py-1 rounded">+</button>
                    <button class="bg-gray-800 text-white px-3 py-1 rounded">🛒</button>
                </div>
            </div>
            @endforeach
        @endforeach

        
    </div>
</body>
</html>
