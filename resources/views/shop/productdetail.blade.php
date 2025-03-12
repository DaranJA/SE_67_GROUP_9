<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขร้านค้า</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-200">
    <div class="max-w-3xl mx-auto mt-6 p-4 bg-white shadow-lg rounded-lg">
        <h2 class="text-center text-xl font-bold">แก้ไขสินค้า</h2>
        
        <div class="bg-gray-300 p-6 rounded-lg shadow mt-4 flex gap-4">
            <div class="relative">
                <img id="storeImage" src="/images/store_image.png" alt="รูปภาพร้านค้า" class="w-40 h-40 object-cover rounded-lg">
                <input type="file" id="fileInput" class="hidden" accept="image/*" onchange="previewImage(event)">
                <button class="mt-2 bg-gray-600 text-white px-3 py-1 rounded shadow flex items-center" onclick="document.getElementById('fileInput').click()">
                    ✏️ แก้ไขรูปภาพ
                </button>
            </div>
            <div class="flex-1 space-y-3">
                <div>
                    <label class="font-bold">ชื่อวัตถุดิบ</label>
                    <input type="text" class="w-full px-2 py-1 border rounded" value="หอม">
                </div>
                <div>
                    <label class="font-bold">กรัม</label>
                    <input type="text" class="w-full px-2 py-1 border rounded" value="300">
                </div>
                <div>
                    <label class="font-bold">ราคา</label>
                    <input type="text" class="w-full px-2 py-1 border rounded" value="20">
                </div>
                <div>
                    <label class="font-bold">คงเหลือ</label>
                    <input type="text" class="w-full px-2 py-1 border rounded" value="9">
                </div>
            </div>
        </div>
        <div class="flex justify-center gap-4 mt-4">
            <button class="bg-red-800 text-white px-4 py-2 rounded shadow hover:bg-red-700" onclick="location.href='/manageshop'">ยืนยัน</button>
            <button class="bg-gray-500 text-white px-4 py-2 rounded shadow hover:bg-gray-400" onclick="location.href='/manageshop'">ยกเลิก</button>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('storeImage').src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        }
    </script>
</body>
</html>
