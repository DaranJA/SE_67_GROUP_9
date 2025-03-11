<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มสินค้า</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-red-900 min-h-screen flex flex-col items-center">
    
    <div class="w-full bg-red-800 text-white py-3 px-6 text-lg font-bold" onclick="window.location.href='/manageshop';">ย้อนกลับ</div>
    
    <div class="bg-white p-6 rounded-lg shadow-lg w-[800px] mt-6">
        <h2 class="text-xl font-bold mb-4">เพิ่มสินค้า</h2>
        
        <div class="bg-gray-200 p-6 rounded-lg flex">
            <!-- อัพโหลดรูปภาพ -->
            <div class="w-1/4 flex flex-col items-center">
                <div class="bg-white border-2 border-gray-400 w-32 h-32 flex items-center justify-center rounded-lg relative overflow-hidden">
                    <input type="file" id="imageUpload" accept="image/*" class="hidden" onchange="previewImage(event)">
                    <img id="imagePreview" src="" alt="ใส่ภาพประกอบ" class="w-full h-full object-cover hidden">
                    <span id="placeholderText" class="text-gray-500">ใส่ภาพประกอบ</span>
                    <button onclick="document.getElementById('imageUpload').click();" class="absolute top-0 right-0 bg-gray-300 p-1 rounded-full">✎</button>
                </div>
            </div>
            
            <!-- รายละเอียดสินค้า -->
            <div class="w-3/4 ml-6">
                <label class="block font-bold">ชื่อสินค้า</label>
                <input type="text" class="w-full bg-gray-300 p-2 rounded mt-1" placeholder="กรอกชื่อสินค้า">
                
                <div class="flex mt-4 space-x-4">
                    <div class="flex-1">
                        <label class="block font-bold">ราคา (บาท)</label>
                        <input type="text" class="w-full bg-gray-300 p-2 rounded mt-1" placeholder="ราคาสินค้า">
                    </div>
                    <div class="flex-1">
                        <label class="block font-bold">ปริมาณที่ขาย</label>
                        <input type="text" class="w-full bg-gray-300 p-2 rounded mt-1" placeholder="จำนวนสินค้าที่ขาย">
                    </div>
                    <div class="flex-1">
                        <label class="block font-bold">หน่วย</label>
                        <input type="text" class="w-full bg-gray-300 p-2 rounded mt-1" placeholder="หน่วยของสินค้า">
                    </div>
                </div>
                
                <label class="block font-bold mt-4">ปริมาณหน่วยย่อยทั้งหมดที่มีขาย</label>
                <input type="text" class="w-full bg-gray-300 p-2 rounded mt-1" placeholder="ปริมาณหน่วยย่อยทั้งหมดที่มีขาย">
            </div>
        </div>
        
        <div class="flex justify-end mt-6 space-x-4">
            <button class="bg-red-500 text-white px-6 py-2 rounded-lg hover:bg-red-600">ยกเลิก</button>
            <button class="bg-red-800 text-white px-6 py-2 rounded-lg hover:bg-red-900">ยืนยัน</button>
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
    </script>
</body>
</html>
