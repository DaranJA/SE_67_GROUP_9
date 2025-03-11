<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ร้านค้าของฉัน</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white">
    <div class="w-full p-4 bg-white shadow rounded-lg">
        <button class="bg-red-800 text-white px-4 py-2 rounded-lg text-lg font-bold hover:bg-red-700 transition flex items-center" onclick="window.location.href='/shop/main';">
            ⬅️ ย้อนกลับ
        </button>
        
        <div class="flex gap-4 mt-4">
            <div class="w-1/4 border-4 border-blue-300 p-4 rounded-lg shadow flex flex-col items-center">
                <img src="/images/store_logo.png" alt="โลโก้ร้าน" class="w-24 h-24 object-cover rounded-full mb-2">
                <h2 class="font-bold text-xl">ร้านได้กุ๊กๆ</h2>
                <button class="mt-2 w-full bg-white text-blue-700 font-semibold px-2 py-1 rounded shadow" onclick="window.location.href='/addproduct';">เพิ่มสินค้า</button>
                <button class="mt-2 w-full bg-white text-gray-700 font-semibold px-2 py-1 rounded shadow">สถานะการสั่งสินค้า</button>
            </div>
            
            <div class="w-3/4 bg-gray-200 p-4 rounded-lg shadow">
                <div class="space-y-4">
                    <div class="flex items-center bg-white p-3 rounded-lg shadow">
                        <img src="/images/garlic.png" alt="กระเทียม" class="w-16 h-16 object-cover rounded">
                        <div class="ml-4 flex-1">
                            <p class="font-bold">ชื่อวัตถุดิบ: หอมได้ 300 ก.</p>
                            <p>ราคา: 20 บาท</p>
                            <p>คงเหลือ: 9 กก.</p>
                        </div>
                        <button class="text-gray-500 hover:text-black">✏️</button>
                    </div>
                    
                    <div class="flex items-center bg-white p-3 rounded-lg shadow">
                        <img src="/images/pork.png" alt="หมูบด" class="w-16 h-16 object-cover rounded">
                        <div class="ml-4 flex-1">
                            <p class="font-bold">ชื่อวัตถุดิบ: สันนอกหมู 1 กก.</p>
                            <p>ราคา: 136 บาท</p>
                            <p>คงเหลือ: 10 กก.</p>
                        </div>
                        <button class="text-gray-500 hover:text-black">✏️</button>
                    </div>
                    
                    <div class="flex items-center bg-white p-3 rounded-lg shadow">
                        <img src="/images/beef.png" alt="เนื้อวัว" class="w-16 h-16 object-cover rounded">
                        <div class="ml-4 flex-1">
                            <p class="font-bold">ชื่อวัตถุดิบ: เนื้อสันคอวัว 500 ก.</p>
                            <p>ราคา: 145 บาท</p>
                            <p>คงเหลือ: 10 กก.</p>
                        </div>
                        <button class="text-gray-500 hover:text-black">✏️</button>
                    </div>
                    
                    <div class="flex items-center bg-white p-3 rounded-lg shadow">
                        <img src="/images/cabbage.png" alt="ผักกาดขาว" class="w-16 h-16 object-cover rounded">
                        <div class="ml-4 flex-1">
                            <p class="font-bold">ชื่อวัตถุดิบ: ผักกาดขาวปี๊ 1 กก.</p>
                            <p>ราคา: 40 บาท</p>
                            <p>คงเหลือ: 5 กก.</p>
                        </div>
                        <button class="text-gray-500 hover:text-black">✏️</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
