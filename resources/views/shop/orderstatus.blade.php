<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายละเอียดคำสั่งซื้อ</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-200">
    <div class="max-w-4xl mx-auto mt-6 p-4 bg-white shadow-lg rounded-lg">
    <a href="manageshop" class="absolute top-4 left-4 bg-red-800 text-white px-3 py-2 text-sm font-bold rounded-full hover:bg-red-700 transition shadow-md z-50">⬅️ย้อนกลับ</a>
        
        <h2 class="text-center text-xl font-bold mt-4">ดูสถานะการสั่งซื้อ</h2>
        
        <div class="bg-gray-300 p-6 rounded-lg shadow mt-4">
            <div class="flex justify-around mb-4">
            <div class="relative flex flex-col items-center">
                    <div class="bg-green-600 text-white w-12 h-12 flex items-center justify-center rounded-full font-bold">1</div>
                    <p class="text-sm font-bold text-gray-700 mt-1">กำลังจัดเตรียม</p>
                </div>
                <div class="relative flex flex-col items-center">
                    <div class="bg-green-600 text-white w-12 h-12 flex items-center justify-center rounded-full font-bold">2</div>
                    <p class="text-sm font-bold text-gray-700 mt-1">กำลังจัดส่ง</p>
                </div>
                <div class="relative flex flex-col items-center">
                    <div class="bg-green-600 text-white w-12 h-12 flex items-center justify-center rounded-full font-bold">3</div>
                    <p class="text-sm font-bold text-gray-700 mt-1">จัดส่งแล้ว</p>
                </div>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="font-bold">Order Number: 045454554</p>
                    <p><span class="font-bold">Track Number:</span> 0135254855</p>
                    <p><span class="font-bold">ราคา:</span> 40 บาท</p>
                    <p><span class="font-bold">เลขที่คำสั่งซื้อ:</span> DE82xxxx55</p>
                    <p><span class="font-bold">รายละเอียดร้านค้า:</span> ร้านได้กุ๊กๆ</p>
                </div>
                <div class="text-right">
                    <p><span class="font-bold">วันที่สั่งซื้อ:</span> 04/02/2568 12:24:19</p>
                    <p><span class="font-bold">สถานะ:</span> จัดส่งกำลังดำเนินการ</p>
                    <p><span class="font-bold">ที่อยู่:</span> 119 ถ.สุขุมวิท แขวงคลองตัน เขตคลองเตย กรุงเทพ 12345</p>
                    <p><span class="font-bold">วันจัดส่ง:</span> 12/02/2568 07:00:00</p>
                </div>
            </div>
            
            <div class="mt-4">
                <h3 class="font-bold text-lg">รายการสินค้า</h3>
                <div class="flex items-center bg-white p-3 rounded-lg shadow mt-2">
                    <img src="/images/garlic.png" alt="หอมได้ 300 กรัม" class="w-16 h-16 object-cover rounded">
                    <div class="ml-4 flex-1">
                        <p class="font-bold">หอมได้ 300 กรัม</p>
                    </div>
                    <p class="text-center w-16">2</p>
                    <p class="text-center w-16">40</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
