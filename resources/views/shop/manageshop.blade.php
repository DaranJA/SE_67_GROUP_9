<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ร้านค้าของฉัน</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-200">
    <a href="shop/main" class="absolute top-4 left-4 bg-red-800 text-white px-3 py-2 text-sm font-bold rounded-full hover:bg-red-700 transition shadow-md z-50">⬅️ย้อนกลับ</a>
    
    <div class="w-full p-4 bg-white shadow-lg rounded-lg relative z-10">
        <div class="flex gap-4 mt-12"> 
            <div class="w-1/4 border-4 border-blue-400 p-4 rounded-lg shadow-lg flex flex-col items-center bg-white">
                <img src="{{ $shop->logo }}" alt="โลโก้ร้าน" class="w-24 h-24 object-cover rounded-full mb-2">
                <h2 class="font-bold text-xl text-black">{{ $shop->name }}</h2>
                <button class="mt-2 w-full bg-white text-blue-700 font-semibold px-2 py-1 rounded shadow" onclick="location.href='/addproduct'">เพิ่มสินค้า</button>
                <button class="mt-2 w-full bg-white text-gray-700 font-semibold px-2 py-1 rounded shadow" onclick="location.href='/orderstatus'">สถานะการสั่งสินค้า</button>
                <button class="mt-2 w-full bg-white text-gray-700 font-semibold px-2 py-1 rounded shadow" onclick="location.href='/orderhistory'">ประวัติคำสั่งซื้อ</button>
            </div>
            
            <div class="w-3/4 bg-gray-200 p-4 rounded-lg shadow-lg">
                <div class="space-y-4">

                    @foreach ($ShopIngredients as $ingredient)
                    <div class="flex items-center bg-white p-3 rounded-lg shadow-md">
                        <img src="/images/garlic.png" alt="กระเทียม" class="w-16 h-16 object-cover rounded-full">
                        <div class="ml-4 flex-1">
                            <p class="font-bold">ชื่อวัตถุดิบ: {{ $ingredient->name }}</p>
                            <p>ราคา: {{ $ingredient->pivot->priceperunit }} บาท</p>
                            <p>คงเหลือ: {{ $ingredient->pivot->count }} {{ $ingredient->pivot->unitname }}</p>
                        </div>
                        <button class="text-gray-500 hover:text-black" onclick="location.href='/productdetail'">✏️</button>
                    </div>
                    @endforeach
                    <!-- <div class="flex items-center bg-white p-3 rounded-lg shadow-md">
                        <img src="/images/pork.png" alt="หมูบด" class="w-16 h-16 object-cover rounded-full">
                        <div class="ml-4 flex-1">
                            <p class="font-bold">ชื่อวัตถุดิบ: สันนอกหมู 1 กก.</p>
                            <p>ราคา: 136 บาท</p>
                            <p>คงเหลือ: 10 กก.</p>
                        </div>
                        <button class="text-gray-500 hover:text-black">✏️</button>
                    </div>
                    
                    <div class="flex items-center bg-white p-3 rounded-lg shadow-md">
                        <img src="/images/beef.png" alt="เนื้อวัว" class="w-16 h-16 object-cover rounded-full">
                        <div class="ml-4 flex-1">
                            <p class="font-bold">ชื่อวัตถุดิบ: เนื้อสันคอวัว 500 ก.</p>
                            <p>ราคา: 145 บาท</p>
                            <p>คงเหลือ: 10 กก.</p>
                        </div>
                        <button class="text-gray-500 hover:text-black">✏️</button>
                    </div>
                    
                    <div class="flex items-center bg-white p-3 rounded-lg shadow-md">
                        <img src="/images/cabbage.png" alt="ผักกาดขาว" class="w-16 h-16 object-cover rounded-full">
                        <div class="ml-4 flex-1">
                            <p class="font-bold">ชื่อวัตถุดิบ: ผักกาดขาว 1 กก.</p>
                            <p>ราคา: 40 บาท</p>
                            <p>คงเหลือ: 5 กก.</p>
                        </div>
                        <button class="text-gray-500 hover:text-black">✏️</button>
                    </div> -->

                </div>
            </div>
        </div>
    </div>
</body>
</html>
