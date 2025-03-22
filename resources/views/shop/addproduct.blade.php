<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มสินค้า</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-blue-100 to-purple-200 min-h-screen flex items-center justify-center">

    <div class="max-w-3xl w-full bg-white p-6 rounded-xl shadow-xl">
        <h2 class="text-center text-2xl font-bold text-gray-700">เพิ่มสินค้า</h2>

        <div class="bg-gray-100 p-6 rounded-lg shadow-md mt-4 flex gap-6">
            <!-- อัพโหลดรูปภาพ -->
            <div class="w-1/4 flex flex-col items-center">
                <div class="relative w-32 h-32 bg-white border-2 border-gray-400 rounded-lg flex items-center justify-center overflow-hidden shadow-md">
                    <input type="file" id="imageUpload" accept="image/*" class="hidden" onchange="previewImage(event)">
                    <img id="imagePreview" src="" alt="ใส่ภาพประกอบ" class="w-full h-full object-cover hidden">
                    <span id="placeholderText" class="text-gray-500">ใส่ภาพ</span>
                    <button onclick="document.getElementById('imageUpload').click();" 
                        class="absolute top-0 right-0 bg-blue-600 text-white text-xs px-2 py-1 rounded-full shadow-md hover:bg-blue-500 transition">
                        ✏️
                    </button>
                </div>
            </div>

            <!-- รายละเอียดสินค้า -->
            <div class="w-3/4 space-y-4">
                <div>
                    <label class="font-semibold text-gray-700">ชื่อสินค้า</label>
                    <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-300" placeholder="กรอกชื่อสินค้า">
                </div>

                <div class="flex gap-4">
                    <div class="flex-1">
                        <label class="font-semibold text-gray-700">ประเภทสินค้า</label>
                        <select id="categorySelect" class="w-full px-3 py-2 border border-gray-300 rounded-md bg-white shadow-sm focus:ring focus:ring-blue-300">
                            <option value="" disabled selected>เลือกประเภทสินค้า</option>
                            <option value="อาหาร">อาหาร</option>
                            <option value="เครื่องดื่ม">เครื่องดื่ม</option>
                            <option value="ขนมหวาน">ขนมหวาน</option>
                            <option value="วัตถุดิบ">วัตถุดิบ</option>
                        </select>
                    </div>
                </div>

                <div class="flex gap-4">
                    <div class="flex-1">
                        <label class="font-semibold text-gray-700">ราคา (บาท)</label>
                        <input type="text" id="priceInput" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-300" placeholder="ราคาสินค้า">
                    </div>
                    <div class="flex-1">
                        <label class="font-semibold text-gray-700">ปริมาณที่ขาย</label>
                        <input type="text" id="amountInput" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-300" placeholder="จำนวนสินค้าที่ขาย">
                    </div>
                    <div class="flex-1">
                        <label class="font-semibold text-gray-700">หน่วย</label>
                        <select id="unitSelect" class="px-3 py-2 border border-gray-300 rounded-md bg-white shadow-sm focus:ring focus:ring-blue-300 transition" onchange="convertWeight()">
                            <option value="g">กรัม/ชิ้น</option>
                            <option value="kg">กิโลกรัม/ชิ้น</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="font-semibold text-gray-700">ปริมาณหน่วยย่อยทั้งหมดที่มีขาย</label>
                    <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-300" placeholder="ปริมาณหน่วยย่อยทั้งหมด">
                </div>
            </div>
        </div>

        <div class="flex justify-center gap-4 mt-6">
            <button class="bg-red-500 text-white px-6 py-2 rounded-full shadow-lg hover:bg-red-400 transition transform hover:scale-105"
                    onclick="location.href='/manageshop'">
                ❌ ยกเลิก
            </button>
            <button class="bg-green-600 text-white px-6 py-2 rounded-full shadow-lg hover:bg-green-500 transition transform hover:scale-105"
                    onclick="location.href='/manageshop'">
                ✅ ยืนยัน
            </button>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const input = event.target;
            const file = input.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('imagePreview').src = e.target.result;
                    document.getElementById('imagePreview').classList.remove('hidden');
                    document.getElementById('placeholderText').classList.add('hidden');
                };
                reader.readAsDataURL(file);
            }
        }

        document.getElementById('priceInput').addEventListener('input', function (e) {
            let value = this.value.replace(/[^0-9.]/g, ''); // อนุญาตเฉพาะตัวเลขและจุดทศนิยม
            if ((value.match(/\./g) || []).length > 1) {
                value = value.substring(0, value.lastIndexOf('.')); // จำกัดให้มีจุดทศนิยมได้แค่ 1 ตัว
            }
            if (value.startsWith('.')) {
                value = '0' + value; // ถ้าเริ่มต้นด้วย '.' ให้เติม 0 ข้างหน้า
            }
            this.value = value;
        });

        document.getElementById('amountInput').addEventListener('input', function (e) {
            this.value = this.value.replace(/[^0-9]/g, ''); // ลบทุกอักขระที่ไม่ใช่ตัวเลข
        });

        document.getElementById('unitInput').addEventListener('input', function (e) {
            this.value = this.value.replace(/[^ก-ฮa-zA-Z]/g, ''); // อนุญาตเฉพาะตัวอักษรไทยและอังกฤษ
        });
    </script>

</body>
</html>
