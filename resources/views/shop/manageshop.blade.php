<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ร้านค้าของฉัน</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-blue-100 to-purple-200 min-h-screen flex items-center justify-center">

    <div class="max-w-7xl w-full bg-white p-8 rounded-xl shadow-2xl relative min-h-screen">
        <!-- ปุ่มย้อนกลับ -->
        <a href="shop/main" class="absolute top-4 left-4 bg-red-600 text-white px-6 py-3 text-sm font-bold rounded-full hover:bg-red-500 transition shadow-md z-50 flex items-center">
            ⬅️ ย้อนกลับ
        </a>

        <h2 class="text-center text-3xl font-bold text-gray-700">ร้านค้าของฉัน</h2>
        @if(session('success'))
            <div class="alert alert-success text-center text-3xl font-bold text-green-500">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger text-center text-3xl font-bold text-red-500">
                {{ session('error') }}
            </div>
        @endif
        <div class="flex gap-8 mt-8 h-[calc(100vh-150px)]">
            <!-- เมนูร้านค้า -->
            <div class="w-1/5 bg-gray-100 p-6 rounded-lg shadow-md flex flex-col items-center">
                <img src="{{ asset($shop->logo) }}" alt="โลโก้ร้าน" class="w-28 h-28 object-cover rounded-full border-4 border-gray-300 shadow">
                <h2 class="font-bold text-xl text-gray-700 mt-2">{{ $shop->name }}</h2>

                <button class="mt-4 w-full bg-blue-600 text-white font-semibold px-6 py-3 rounded-full shadow-md hover:bg-blue-500 transition"
                        onclick="location.href='/addproduct'">
                    ➕ เพิ่มสินค้า
                </button>

                <!-- <button class="mt-4 w-full bg-gray-600 text-white font-semibold px-6 py-3 rounded-full shadow-md hover:bg-gray-500 transition"
                        onclick="location.href='/orderstatus'">
                    📦 สถานะการสั่งซื้อ
                </button> -->

                <button class="mt-4 w-full bg-gray-600 text-white font-semibold px-6 py-3 rounded-full shadow-md hover:bg-gray-500 transition"
                        onclick="location.href='/orderhistory'">
                    📜 ประวัติคำสั่งซื้อ
                </button>
            </div>

            <!-- รายการสินค้า (Container ยืดหยุ่น) -->
            <div class="w-4/5 bg-gray-100 p-6 rounded-lg shadow-md overflow-y-auto h-full">
                <h3 class="text-2xl font-bold text-gray-700 mb-4">📋 รายการสินค้า</h3>

                <div class="flex flex-col gap-4">
                    <!-- Template ของสินค้า (แนวนอนเรียงลงล่าง) -->
                    @foreach ($ShopIngredients as $ingredients)
                        <div class="flex items-center bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
                            <img src="{{ asset('storage/' .$ingredients->pivot->picture) }}" alt="picture" class="w-20 h-20 object-cover rounded-lg border border-gray-300 shadow-sm">
                            <div class="ml-4 flex-1">
                                <p class="font-bold text-gray-700">ชื่อวัตถุดิบ: {{ $ingredients->name }} {{ $ingredients->pivot->weightperunit }} {{ $ingredients->pivot->unitname }}</p>
                                <p class="font-bold text-gray-600">คำอธิบาย: {{ $ingredients->pivot->descriptionIngredient }}</p>
                                <p class="text-gray-600">💰 ราคา: {{ $ingredients->pivot->priceperunit }} บาท</p>
                                <p class="text-gray-600">📦 คงเหลือ: {{ $ingredients->pivot->count }} หน่วย</p>
                            </div>
                            <button class="text-gray-500 hover:text-black text-2xl" onclick="window.location.href='/productdetail/{{ $shop->idShop }}/{{ $ingredients->pivot->idShop_Ingredient}}';">✏️</button>
                        </div>
                    @endforeach

                    
                    
                    <!-- ปุ่มแบ่งหน้า -->
                    <div>
                        {{ $ShopIngredients->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>