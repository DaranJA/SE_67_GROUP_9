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

        <div class="flex gap-8 mt-8 h-[calc(100vh-150px)]">
            <!-- เมนูร้านค้า -->
            <div class="w-1/5 bg-gray-100 p-6 rounded-lg shadow-md flex flex-col items-center">
                <img src="/images/store_logo.png" alt="โลโก้ร้าน" class="w-28 h-28 object-cover rounded-full border-4 border-gray-300 shadow">
                <h2 class="font-bold text-xl text-gray-700 mt-2">ร้านได้กุ๊กๆ</h2>

                <button class="mt-4 w-full bg-blue-600 text-white font-semibold px-6 py-3 rounded-full shadow-md hover:bg-blue-500 transition"
                        onclick="location.href='/addproduct'">
                    ➕ เพิ่มสินค้า
                </button>

                <button class="mt-4 w-full bg-gray-600 text-white font-semibold px-6 py-3 rounded-full shadow-md hover:bg-gray-500 transition"
                        onclick="location.href='/orderstatus'">
                    📦 สถานะการสั่งซื้อ
                </button>

                <button class="mt-4 w-full bg-gray-600 text-white font-semibold px-6 py-3 rounded-full shadow-md hover:bg-gray-500 transition"
                        onclick="location.href='/orderhistory'">
                    📜 ประวัติคำสั่งซื้อ
                </button>
            </div>

            <!-- รายการสินค้า (Container ยืดหยุ่น) -->
            <div class="w-4/5 bg-gray-100 p-6 rounded-lg shadow-md overflow-y-auto h-full">
                <h3 class="text-2xl font-bold text-gray-700 mb-4">📋 รายการสินค้า</h3>

                <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    <!-- Template ของสินค้า (แสดงผลแบบ Grid) -->
                    <div class="flex items-center bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
                        <img src="/images/garlic.png" alt="กระเทียม" class="w-20 h-20 object-cover rounded-lg border border-gray-300 shadow-sm">
                        <div class="ml-4 flex-1">
                            <p class="font-bold text-gray-700">ชื่อวัตถุดิบ: หอม 300 ก.</p>
                            <p class="text-gray-600">💰 ราคา: 20 บาท</p>
                            <p class="text-gray-600">📦 คงเหลือ: 9 กก.</p>
                        </div>
                        <button class="text-gray-500 hover:text-black text-2xl" onclick="location.href='/productdetail'">✏️</button>
                    </div>

                    <div class="flex items-center bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
                        <img src="/images/pork.png" alt="หมูบด" class="w-20 h-20 object-cover rounded-lg border border-gray-300 shadow-sm">
                        <div class="ml-4 flex-1">
                            <p class="font-bold text-gray-700">ชื่อวัตถุดิบ: สันนอกหมู 1 กก.</p>
                            <p class="text-gray-600">💰 ราคา: 136 บาท</p>
                            <p class="text-gray-600">📦 คงเหลือ: 10 กก.</p>
                        </div>
                        <button class="text-gray-500 hover:text-black text-2xl">✏️</button>
                    </div>

                    <div class="flex items-center bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
                        <img src="/images/beef.png" alt="เนื้อวัว" class="w-20 h-20 object-cover rounded-lg border border-gray-300 shadow-sm">
                        <div class="ml-4 flex-1">
                            <p class="font-bold text-gray-700">ชื่อวัตถุดิบ: เนื้อสันคอวัว 500 ก.</p>
                            <p class="text-gray-600">💰 ราคา: 145 บาท</p>
                            <p class="text-gray-600">📦 คงเหลือ: 10 กก.</p>
                        </div>
                        <button class="text-gray-500 hover:text-black text-2xl">✏️</button>
                    </div>

                    <div class="flex items-center bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
                        <img src="/images/cabbage.png" alt="ผักกาดขาว" class="w-20 h-20 object-cover rounded-lg border border-gray-300 shadow-sm">
                        <div class="ml-4 flex-1">
                            <p class="font-bold text-gray-700">ชื่อวัตถุดิบ: ผักกาดขาว 1 กก.</p>
                            <p class="text-gray-600">💰 ราคา: 40 บาท</p>
                            <p class="text-gray-600">📦 คงเหลือ: 5 กก.</p>
                        </div>
                        <button class="text-gray-500 hover:text-black text-2xl">✏️</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
