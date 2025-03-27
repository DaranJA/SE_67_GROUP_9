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
        
        <form action="{{ route('shop.destroyProduct', $productDetail->ingredients->first()->pivot->idShop_Ingredient) }}" method="POST" onsubmit="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบสินค้านี้?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-red-500 text-white px-4 py-1 rounded-full shadow hover:bg-red-400 transition text-sm font-semibold">
                🗑️ ลบสินค้า
            </button>
        </form>
        <form action="{{ route('shop.updateProduct') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <!-- ปุ่มลบสินค้า -->
            <div class="bg-gray-100 p-6 rounded-lg shadow-md mt-4 flex gap-6">
            <div class="relative">
                <!-- แสดงรูปภาพจากฐานข้อมูลก่อน -->
                <img id="imagePreview" 
                    src="{{ asset('storage/' .$productDetail->ingredients->first()->pivot->picture) }}" 
                    alt="รูปภาพสินค้า" 
                    class="w-44 h-44 object-cover rounded-lg border-2 border-gray-300 shadow">
                
                <!-- Input file (ซ่อน) -->
                <input type="file" id="fileInput" name="picture" class="hidden" accept="image/*" onchange="previewImage(event)">

                <!-- ปุ่มเปลี่ยนรูป -->
                <button type="button" 
                        class="absolute bottom-2 left-1/2 transform -translate-x-1/2 bg-blue-600 text-white px-3 py-1 text-sm rounded-full shadow-md hover:bg-blue-500 transition"
                        onclick="document.getElementById('fileInput').click()">
                    ✏️ เปลี่ยนรูป
                </button>

                <!-- แสดงชื่อไฟล์ที่เลือก -->
                <!-- <p id="fileName" class="mt-2 text-gray-600 text-sm text-center"></p> -->
            </div>

            <input type="hidden" name="idShop" value="{{ $productDetail->idShop }}">
            <input type="hidden" name="idShop_Ingredient" value="{{ $productDetail->ingredients->first()->pivot->idShop_Ingredient }}">

            <div class="flex-1 space-y-4">
                <div>
                    <label class="font-semibold text-gray-700">ชื่อวัตถุดิบ</label>
                    <span class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm ">
                        {{ $productDetail->ingredients->first()->ingredient_name }}
                    </span>

                </div>
                <div>
                    <label class="font-semibold text-gray-700">น้ำหนัก</label>
                    <div class="flex items-center gap-2">
                        <input type="number" id="weightInput" name="weightperunit" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-300" value="{{ $productDetail->ingredients->first()->pivot->weightperunit }}">

                        @php
                            $selectedUnit = $productDetail->ingredients->first()->pivot->unitname ?? 'กรัม'; // ค่าเริ่มต้นจากฐานข้อมูล หรือให้เป็น 'กรัม' ถ้ายังไม่มี
                        @endphp
                        <select id="unitSelect" name="unitname" class="px-3 py-2 border border-gray-300 rounded-md bg-white shadow-sm focus:ring focus:ring-blue-300 transition" onchange="convertWeight()">
                        <option value="กรัม" {{ $selectedUnit == 'กรัม' ? 'selected' : '' }}>กรัม</option>
                        <option value="กิโลกรัม" {{ $selectedUnit == 'กิโลกรัม' ? 'selected' : '' }}>กิโลกรัม</option>
                        <option value="มิลลิลิตร" {{ $selectedUnit == 'มิลลิลิตร' ? 'selected' : '' }}>มิลลิลิตร</option>
                        <option value="ลิตร" {{ $selectedUnit == 'ลิตร' ? 'selected' : '' }}>ลิตร</option>
                        <option value="ชิ้น" {{ $selectedUnit == 'ชิ้น' ? 'selected' : '' }}>ชิ้น</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="font-semibold text-gray-700">ราคา (บาท)</label>
                    <input type="text" name="priceperunit" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-300" value="{{ $productDetail->ingredients->first()->pivot->priceperunit }}">
                </div>
                <div>
                    <label class="font-semibold text-gray-700">คงเหลือ</label>
                    <input type="text" name="count" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-300" value="{{ $productDetail->ingredients->first()->pivot->count }}">
                </div>
                <div>
                    <label class="font-semibold text-gray-700">รายละเอียด</label>
                    <textarea name="description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-300">{{ $productDetail->ingredients->first()->pivot->descriptionIngredient }}</textarea>
                </div>
            </div>
        </div>
        
        <div class="flex justify-center gap-4 mt-6">
            <button class="bg-red-500 text-white px-6 py-2 rounded-full shadow-lg hover:bg-red-400 transition transform hover:scale-105" type="button" onclick="location.href='/manageshop'">
                ❌ ยกเลิก
            </button>
            <button class="bg-green-600 text-white px-6 py-2 rounded-full shadow-lg hover:bg-green-500 transition transform hover:scale-105" type="submit">
                ✅ ยืนยัน
            </button>
        </div>
        </form>
    </div>

    <script>
        function previewImage(event) {
            const input = event.target;
            const reader = new FileReader();
            const imagePreview = document.getElementById("imagePreview");
            const placeholderText = document.getElementById("placeholderText");
            const fileNameDisplay = document.getElementById("fileName");

            if (input.files && input.files[0]) {
                console.log("ไฟล์ที่เลือก:", input.files[0]); // ตรวจสอบไฟล์ที่เลือก

                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    imagePreview.classList.remove("hidden");
                    placeholderText.classList.add("hidden");
                };

                reader.readAsDataURL(input.files[0]);

                // แสดงชื่อไฟล์
                fileNameDisplay.textContent = "📂 " + input.files[0].name;
            }
        }

        function convertWeight() {
            const weightInput = document.getElementById("weightInput");
            const unitSelect = document.getElementById("unitSelect");

            let weight = parseFloat(weightInput.value);
            if (isNaN(weight)) return;

            if (unitSelect.value === "กิโลกรัม") {
                weightInput.value = (weight / 1000).toFixed(3);
            }
            else if (unitSelect.value === "ลิตร") {
                weightInput.value = (weight / 1000).toFixed(3);
            }
            else if (unitSelect.value !== "ชิ้น"){
                weightInput.value = (weight * 1000).toFixed(0);
            }
        }
    </script>

</body>
</html>
