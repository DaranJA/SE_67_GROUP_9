<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขร้านค้า</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-blue-100 to-purple-200 min-h-screen flex items-center justify-center">

    <div class="max-w-3xl w-full bg-white p-6 rounded-xl shadow-xl">
        <h2 class="text-center text-2xl font-bold text-gray-700">แก้ไขสินค้า</h2>
        
        <div class="bg-gray-100 p-6 rounded-lg shadow-md mt-4 flex gap-6">
            <div class="relative">
                <img id="storeImage" src="/images/store_image.png" alt="รูปภาพร้านค้า" class="w-44 h-44 object-cover rounded-lg border-2 border-gray-300 shadow">
                <input type="file" id="fileInput" class="hidden" accept="image/*" onchange="previewImage(event)">
                <button class="absolute bottom-2 left-1/2 transform -translate-x-1/2 bg-blue-600 text-white px-3 py-1 text-sm rounded-full shadow-md hover:bg-blue-500 transition"
                        onclick="document.getElementById('fileInput').click()">
                    ✏️ เปลี่ยนรูป
                </button>
            </div>
            
            <div class="flex-1 space-y-4">
                <div>
                    <label class="font-semibold text-gray-700">ชื่อวัตถุดิบ</label>
                    <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-300" value="{{ $productDetail->ingredients->first()->ingredient_name }}">
                </div>
                <div>
                    <label class="font-semibold text-gray-700">น้ำหนัก</label>
                    <div class="flex items-center gap-2">
                        <input type="number" id="weightInput" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-300" value="300">
                        <select id="unitSelect" class="px-3 py-2 border border-gray-300 rounded-md bg-white shadow-sm focus:ring focus:ring-blue-300 transition" onchange="convertWeight()">
                            <option value="กรัม">กรัม</option>
                            <option value="กิโลกรัม">กิโลกรัม</option>
                            <option value="มิลลิลิตร">มิลลิลิตร</option>
                            <option value="ลิตร">ลิตร</option>
                            <option value="ชิ้น">ชิ้น</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="font-semibold text-gray-700">ราคา (บาท)</label>
                    <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-300" value="20">
                </div>
                <div>
                    <label class="font-semibold text-gray-700">คงเหลือ</label>
                    <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-300" value="9">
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
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('storeImage').src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        }

        function convertWeight() {
            const weightInput = document.getElementById("weightInput");
            const unitSelect = document.getElementById("unitSelect");

            let weight = parseFloat(weightInput.value);
            if (isNaN(weight)) return;

            if (unitSelect.value === "กิโลกรัม") {
                weightInput.value = (weight / 1000).toFixed(3);
            } else {
                weightInput.value = (weight * 1000).toFixed(0);
            }
        }
    </script>

</body>
</html>
