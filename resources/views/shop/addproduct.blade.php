<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มสินค้า</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
    <!-- jQuery (จำเป็นสำหรับ Select2) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>

</head>
<body class="bg-gradient-to-r from-blue-100 to-purple-200 min-h-screen flex items-center justify-center">

    <div class="max-w-3xl w-full bg-white p-6 rounded-xl shadow-xl">
        <h2 class="text-center text-2xl font-bold text-gray-700">เพิ่มสินค้า</h2>

        <form action="{{ route('shop.storeProduct') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="bg-gray-100 p-6 rounded-lg shadow-md mt-4 flex gap-6">
            <!-- อัพโหลดรูปภาพ -->
            <!-- กรอบรูป + ชื่อไฟล์ -->
            <div class="flex flex-col items-center">
                <!-- กรอบอัพโหลดรูป -->
                <div class="relative w-32 h-32 border-2 border-gray-400 rounded-lg flex items-center justify-center overflow-hidden shadow-md">
                    <input type="file" id="imageUpload" name="picture" accept="image/*" class="hidden" onchange="previewImage(event)">

                    <!-- แสดงตัวอย่างรูปภาพ -->
                    <img id="imagePreview" src="" alt="เลือกภาพ" class="w-full h-full object-cover hidden">

                    <!-- ข้อความ placeholder -->
                    <span id="placeholderText" class="text-gray-500">ใส่ภาพ</span>

                    <!-- ปุ่มอัพโหลด -->
                    <button type="button" onclick="document.getElementById('imageUpload').click();" 
                        class="absolute top-2 right-2 bg-blue-600 text-white text-xs px-2 py-1 rounded-full shadow-md hover:bg-blue-500 transition">
                        ✏️
                    </button>
                </div>

                <!-- แสดงชื่อไฟล์อยู่ใต้รูป -->
                <!-- <p id="fileName" class="mt-2 text-gray-600 text-sm text-center"></p> -->
            </div>
            <!-- รายละเอียดสินค้า -->
            <div class="w-3/4 space-y-4">
                <div>
                    <label class="font-semibold text-gray-700">ชื่อสินค้า</label>
                    <select id="ingredientSelect" name="ingredient_name" class="select2 w-full px-3 py-2 border border-gray-300 rounded-md bg-white shadow-sm focus:ring focus:ring-blue-300 transition" multiple">
                        <option value="">-- กรุณาเลือกสินค้า --</option>
                        @foreach ($ingredients as $ingredient)
                            <option value="{{ $ingredient->name }}" data-type="{{ $ingredient->type }}">
                                {{ $ingredient->idIngredeint }} {{ $ingredient->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-4">
                    <div class="flex-1">
                        <label class="font-semibold text-gray-700">ประเภทสินค้า</label>
                        <select id="categorySelect" name="type" class="w-full px-3 py-2 border border-gray-300 rounded-md bg-white shadow-sm focus:ring focus:ring-blue-300">
                            <option value="" disabled selected>เลือกประเภทสินค้า</option>
                            <option value="Meat">เนื้อสัตว์</option>
                            <option value="Fruit/Vegetable">ผัก/ผลไม้</option>
                            <option value="Seasoning">เครื่องปรุง</option>
                            <option value="Seafood">อาหารทะเล</option>
                            <option value="Dairy">ผลิตภัณฑ์จากนม</option>
                            <option value="Egg">ไข่</option>
                            <option value="Grain/Flour">แป้ง/ธัญพืช</option>
                            <option value="Oils/Fats">น้ำมัน/ไขมัน</option>
                            <option value="Processed Foods">อาหารแปรรูป</option>
                        </select>
                    </div>
                </div>

                <div class="flex gap-4">
                    <div class="flex-1">
                        <label class="font-semibold text-gray-700">ราคา (บาท)</label>
                        <input type="text" id="priceInput" name="priceperunit" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-300" placeholder="ราคาสินค้า">
                    </div>
                    <div class="flex-1">
                        <label class="font-semibold text-gray-700">ปริมาณที่ขาย</label>
                        <input type="text" id="amountInput" name="weightperunit" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-300" placeholder="จำนวนสินค้าที่ขาย">
                    </div>
                    <div class="flex-1">
                        <label class="font-semibold text-gray-700">หน่วย</label>
                        <select id="unitSelect" name="unitname" class="px-3 py-2 border border-gray-300 rounded-md bg-white shadow-sm focus:ring focus:ring-blue-300 transition" onchange="convertWeight()">
                            <option value="กรัม">กรัม/ชิ้น</option>
                            <option value="กิโลกรัม">กิโลกรัม/ชิ้น</option>
                            <option value="มิลลิลิตร">มิลลิลิตร/ชิ้น</option>
                            <option value="ลิตร">ลิตร/ชิ้น</option>
                            <option value="ชิ้น">ชิ้น</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="font-semibold text-gray-700">ปริมาณหน่วยย่อยทั้งหมดที่มีขาย</label>
                    <input type="text" name="count" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-300" placeholder="ปริมาณหน่วยย่อยทั้งหมด">
                </div>
                <div>
                    <label class="font-semibold text-gray-700">รายละเอียด</label>
                    <textarea name="description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-300" placeholder="ใส่คำอธิบาย"></textarea>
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
        $(document).ready(function() {
            // ใช้งาน Select2 พร้อมให้พิมพ์เพิ่มข้อมูลใหม่
            $('#ingredientSelect').select2({
                placeholder: "เลือกหรือเพิ่มสินค้าใหม่...",
                tags: true,
                tokenSeparators: [','],
                allowClear: true
            });

            // เมื่อเลือกชื่อสินค้า -> เปลี่ยนประเภทอัตโนมัติ
            $('#ingredientSelect').on('change', function() {
                let selectedOption = $(this).find('option:selected');
                let productType = selectedOption.data('type') || "";

                if (productType) {
                    $('#categorySelect').val(productType).change();
                } else {
                    $('#categorySelect').val("").change();
                }
            });
        });
    </script>


    <script>
        function previewImage(event) {
            const input = event.target;
            const reader = new FileReader();
            const imagePreview = document.getElementById("imagePreview");
            const placeholderText = document.getElementById("placeholderText");
            // const fileNameDisplay = document.getElementById("fileName");

            if (input.files && input.files[0]) {
                console.log("ไฟล์ที่เลือก:", input.files[0]); // ตรวจสอบไฟล์ที่เลือก

                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    imagePreview.classList.remove("hidden");
                    placeholderText.classList.add("hidden");
                };

                reader.readAsDataURL(input.files[0]);

                // แสดงชื่อไฟล์
                // fileNameDisplay.textContent = "📂 " + input.files[0].name;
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
