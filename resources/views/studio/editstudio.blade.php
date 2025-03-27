@extends('layouts/navbaruser')
@section('title', 'แก้ไขสตูดิโอ')

@section('content')
<div class="container mx-auto p-6">
<div class="mb-4">
            <a href="{{ route('studio.myKitchens') }}" 
               class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-4 rounded-lg shadow inline-flex items-center transition-all">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                กลับไปหน้าสตูดิโอของฉัน
            </a>
        </div>
    <h1 class="text-3xl text-white font-bold text-center mb-6">แก้ไขสตูดิโอ</h1>

        <form action="{{ route('studio.update', $kitchen->idStudio_Kitchen) }}" method="POST" class="bg-white p-6 rounded-lg shadow-md">
        @csrf
        <input type="hidden" name="_method" value="POST"> <!-- Laravel ไม่รองรับ PUT โดยตรงใน Form -->

        <!-- ชื่อห้อง -->
        <label class="block mb-2">ชื่อห้อง:</label>
        <input type="text" name="roomname" value="{{ old('roomname', $kitchen->roomname ?? '') }}" required class="w-full border p-2 rounded mb-4">

        <!-- ที่ตั้ง -->
        <label class="block mb-2">ที่ตั้ง:</label>
        <input type="text" name="location" value="{{ old('location', $kitchen->location ?? '') }}" required class="w-full border p-2 rounded mb-4">

        <!-- ความจุ -->
        <label class="block mb-2">ความจุ (จำนวนคน):</label>
        <input type="number" name="capacity" value="{{ old('capacity', $kitchen->capacity ?? '') }}" required class="w-full border p-2 rounded mb-4">

        <!-- ราคา -->
        <label class="block mb-2">ราคา (ครึ่งวัน - 4 ชั่วโมง):</label>
        <input type="number" name="halfdayprice" value="{{ old('halfdayprice', $kitchen->halfdayprice ?? '') }}" required class="w-full border p-2 rounded mb-4">

        <label class="block mb-2">ราคา (เต็มวัน - 8 ชั่วโมง):</label>
        <input type="number" name="fulldayprice" value="{{ old('fulldayprice', $kitchen->fulldayprice ?? '') }}" required class="w-full border p-2 rounded mb-4">

        <!-- ค้นหาและเลือกอุปกรณ์ -->
        <label class="block mb-2 mt-4">เลือกอุปกรณ์:</label>
        <input type="text" id="search-equipment" placeholder="ค้นหาอุปกรณ์..." class="w-full border p-2 rounded mb-4">

        <div id="equipment-list" class="grid grid-cols-2 md:grid-cols-3 gap-2">
            @foreach ($allEquipments as $equipment)
                <label class="flex items-center space-x-2">
                    <input type="checkbox" name="equipments[]" value="{{ $equipment->idEquipment }}"
                        @if($kitchen->equipments && $kitchen->equipments->contains($equipment->idEquipment)) checked @endif>
                    <span>{{ $equipment->name }} ({{ $equipment->size ?? 'ไม่มีข้อมูลขนาด' }})</span>
                </label>
            @endforeach
        </div>

        <!-- เพิ่มอุปกรณ์ใหม่ -->
        <div class="mt-4">
            <input type="text" id="new-equipment-name" placeholder="ชื่ออุปกรณ์ใหม่" class="border p-2 rounded">
            <input type="text" id="new-equipment-size" placeholder="ขนาด (ถ้ามี)" class="border p-2 rounded">
            <button type="button" id="add-equipment-btn" class="bg-blue-500 text-white px-4 py-2 rounded-lg">
                ➕ เพิ่มอุปกรณ์ใหม่
            </button>
        </div>

        <!-- ปุ่มบันทึก -->
        <button type="submit" class="mt-6 bg-blue-500 text-white px-4 py-2 rounded-lg shadow-md">
            💾 บันทึกการแก้ไข
        </button>
</form>
    </form>

    <!-- ฟอร์มอัปโหลดรูปภาพ -->
    <form action="{{ route('studio.uploadPicture', $kitchen->idStudio_Kitchen) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-lg shadow-md mt-4">
    @csrf
    <label class="block mb-2">อัปโหลดรูปภาพใหม่ (เลือกได้หลายรูป):</label>
    <input type="file" name="images[]" id="image-upload" multiple class="w-full border p-2 rounded mb-4" onchange="previewImages()">
    
    <!-- แสดงตัวอย่างรูปภาพที่เลือก -->
    <div id="image-preview" class="grid grid-cols-3 gap-4 "></div>
        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded-lg shadow-md">
            📤 อัปโหลดรูปภาพ
        </button>
    </form>
    <div class="bg-white p-6 rounded-lg shadow-md mt-4">
    <p class="font-semibold mt-4 ">รูปภาพที่มีอยู่:</p>
    <div class="flex flex-wrap gap-4">
        @foreach ($kitchen->pictures as $picture)
            @if(isset($picture->idStudio_picture) && !empty($picture->idStudio_picture)) <!-- แก้ id -->
                <div class="relative w-32 h-32 border">
                    <img src="{{ asset('storage/' . $picture->picture) }}" class="w-full h-full object-cover rounded-lg">
                    <form action="{{ route('studio.picture.delete', ['id' => $picture->idStudio_picture]) }}" method="POST" class="absolute top-1 right-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 text-white w-8 h-8 flex items-center justify-center rounded-full">
                            <span class="w-4 border-t-2 border-white"></span>
                        </button>
                    </form>
                </div>
            @else
                <p class="text-red-500 text-xs">❌ ไม่มี ID ของรูป</p>
            @endif
        @endforeach
    </div>
 </div>
</div>
<style>
    body {
        background: url("{{ asset('storage/uploads/main.jpg') }}") no-repeat center center fixed;
        background-size: cover;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .course-item {
        background-color: rgba(255, 255, 255, 0.85);
      
        border-radius: 0.75rem;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .course-item:hover {
        transform: scale(1.02);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.3);
    }

    .course-item h2,
    .course-item p,
    .course-item span {
        color: #1f2937; /* text-gray-800 */
    }

    .btn-detail {
        background-color: #dc2626; /* red-600 */
        color: white;
        padding: 10px 16px;
        border-radius: 0.5rem;
        font-weight: bold;
        transition: all 0.3s ease-in-out;
        box-shadow: 0 4px 10px rgba(220, 38, 38, 0.4);
    }

    .btn-detail:hover {
        background-color: #b91c1c;
        transform: scale(1.05);
    }

    /* ใส่ overlay ทับพื้นหลังให้ดูมืดนิดนึง */
    body::before {
        content: "";
        position: fixed;
        top: 0; left: 0;
        width: 100vw;
        height: 100vh;
        background: rgba(0, 0, 0, 0.2);
        z-index: -1;
    }
</style>
<script>
    // ฟิลเตอร์อุปกรณ์
    document.getElementById('search-equipment').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let items = document.querySelectorAll('#equipment-list label');

        items.forEach(item => {
            let text = item.textContent.toLowerCase();
            item.style.display = text.includes(filter) ? 'flex' : 'none';
        });
    });

    // เพิ่มอุปกรณ์ใหม่
    document.getElementById('add-equipment-btn').addEventListener('click', function() {
        let name = document.getElementById('new-equipment-name').value.trim();
        let size = document.getElementById('new-equipment-size').value.trim();

        if (name === '') {
            alert('กรุณากรอกชื่ออุปกรณ์');
            return;
        }

        fetch("{{ route('studio.addEquipment') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },
            body: JSON.stringify({ name: name, size: size })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);

                // เพิ่มอุปกรณ์ใหม่ในรายการอุปกรณ์โดยไม่ต้องรีโหลด
                let newEquipment = document.createElement("label");
                newEquipment.classList.add("flex", "items-center", "space-x-2");
                newEquipment.innerHTML = `
                    <input type="checkbox" name="equipments[]" value="${data.equipment.idEquipment}" checked>
                    <span>${data.equipment.name} (${data.equipment.size ?? 'ไม่มีข้อมูลขนาด'})</span>
                `;

                document.getElementById('equipment-list').appendChild(newEquipment);

                // ล้างค่าช่องป้อนข้อมูล
                document.getElementById('new-equipment-name').value = '';
                document.getElementById('new-equipment-size').value = '';
            } else {
                alert("เกิดข้อผิดพลาดในการเพิ่มอุปกรณ์");
            }
        })
        .catch(error => console.error('Error:', error));
    });
    let selectedFiles = [];

    function previewImages() {
        let preview = document.getElementById('image-preview');
        let fileInput = document.getElementById('image-upload');
        let newFiles = Array.from(fileInput.files);
        
        // รวมไฟล์ใหม่กับไฟล์ที่เลือกก่อนหน้านี้
        selectedFiles = [...selectedFiles, ...newFiles];

        // เคลียร์ preview แล้วอัปเดตใหม่
        preview.innerHTML = '';

        selectedFiles.forEach((file, index) => {
            let reader = new FileReader();
            reader.onload = function(e) {
                let container = document.createElement('div');
                container.classList.add("relative", "w-32", "h-32");

                let img = document.createElement('img');
                img.setAttribute('src', e.target.result);
                img.classList.add("w-full", "h-full", "object-cover", "rounded-lg", "shadow-md");

                let deleteBtn = document.createElement('button');
                deleteBtn.classList.add(
                    "absolute", "top-1", "right-1",
                    "bg-red-500", "text-white",
                    "w-6", "h-6", "flex", "items-center", "justify-center",
                    "rounded-full", "text-xs", "font-bold"
                );
                deleteBtn.innerHTML = "✖";
                deleteBtn.onclick = function () {
                    removeImage(index);
                };

                container.appendChild(img);
                container.appendChild(deleteBtn);
                preview.appendChild(container);
            };
            reader.readAsDataURL(file);
        });

        updateFileInput(); // อัปเดต input file
    }

    function removeImage(index) {
        selectedFiles.splice(index, 1); // ลบไฟล์ออกจากอาร์เรย์
        updateFileInput();
        previewImages();
    }

    function updateFileInput() {
        let fileInput = document.getElementById('image-upload');
        let dt = new DataTransfer();

        selectedFiles.forEach(file => dt.items.add(file)); // เพิ่มไฟล์ที่ยังอยู่เข้า DataTransfer

        fileInput.files = dt.files; // อัปเดตค่า input file
    }
</script>
@endsection
