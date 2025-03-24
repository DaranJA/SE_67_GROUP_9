<?php
 $user = Auth::user();
$location_user = DB::table('Location')
    ->where('idAccount', $user->idAccount)
    ->get();
    ?>

<div class="container">
    <h2 class="title">📍 ที่อยู่จัดส่งของคุณ</h2>

    <!-- แสดงข้อความแจ้งเตือน -->
    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <form action method="POST">
        @csrf

        <!-- แสดงที่อยู่ที่มีอยู่ -->
        <h3 class="subtitle">ที่อยู่ที่บันทึกไว้แล้ว</h3>
        <div class="address-list">
            @if($location_user->isEmpty())
            <!-- ถ้าไม่มีที่อยู่แสดง Icon + เพิ่มที่อยู่ -->
            <p style="text-align: center">ยังไม่มีที่อยู่</p>
            <div class="add-address-icon" onclick="openModal()">
                <img src="{{ asset('storage/uploads/add.png') }}" alt="เพิ่มที่อยู่" class="plus-icon">
            </div>
        @else
            <!-- แสดงที่อยู่ที่มีอยู่ -->
            @foreach($location_user as $address)
                <div class="address-item">
                    <p><strong>ที่อยู่:</strong> {{ $address->location }}</p>
                    <p><strong>ชื่อผู้รับ:</strong> {{ $address->name }}</p>
                    <p><strong>เบอร์โทรผู้รับ:</strong> {{ $address->phonenumber }}</p>
                    {{-- <button type="button" class="edit-btn" onclick="window.location.href='{{ route('user.editAddress', $address->idLocation) }}'">แก้ไข</button> --}}
                </div>
            @endforeach
        @endif
        </div>
        @if($location_user->isNotEmpty())
        <!-- ปุ่มบันทึก -->
        <!-- ปุ่มเพิ่มที่อยู่ -->
        <button type="button" class="btn btn-primary mt-3"   onclick="openModal()">+ เพิ่มที่อยู่</button>
        @endif
        <!-- ปุ่มย้อนกลับไปหน้าโปรไฟล์ -->
        <a href="/user/profile" class="back-btn mt-3" style="margin-top: 20%">🔙 ย้อนกลับไปโปรไฟล์</a>


    </form>

    <!-- Modal สำหรับเพิ่มที่อยู่ -->
    <div id="addAddressModal" class="fixed inset-0 bg-gray-500 bg-opacity-50 flex justify-center items-center hidden">
        <div class="bg-white p-6 rounded-lg shadow-lg w-96">
            <h2 class="text-xl font-semibold mb-4" style="margin-top: 5%">📝 เพิ่มที่อยู่ใหม่</h2>

            <form action="{{ route('user.add_address')}}" method="POST">
                @csrf
                <!-- ที่อยู่ -->
                <label for="location">🏠 ที่อยู่:</label>
                <input type="text" name="location" id="location" class="input-field" required placeholder="กรอกที่อยู่ของคุณ">

                <!-- ชื่อ -->
                <label for="name">👤 ชื่อผู้รับ:</label>
                <input type="text" name="name" id="name" class="input-field" required placeholder="กรอกชื่อของคุณ">

                <!-- เบอร์โทรศัพท์ -->
                <label for="phone">📞 เบอร์โทรศัพท์ผู้รับ:</label>
                <input type="text" name="phone" id="phone" class="input-field" required placeholder="กรอกเบอร์โทรศัพท์ของคุณ">

                
                <button type="submit" class="save-btn">💾 บันทึกการเพิ่มที่อยู่</button>
            
            </form>

            <!-- ปุ่มปิด Modal -->
            <button type="button" class="back-btn mt-3" onclick="closeModal()">❌ ปิด</button>
        </div>
    </div>
</div>

<style>
   /* ตั้งค่าพื้นฐาน */
.container {
    max-width: 600px;
    margin: 20px auto;
    padding: 20px;
    background: white;
    border-radius: 10px;
    box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.1);
    text-align: center;
}
.add-address-icon {
    position: fixed; /* Fix it to the top of the screen */
    top: 22%; /* Set the distance from the top of the page (adjust this value as needed) */
    left: 50%; /* Center it horizontally */
    transform: translateX(-50%); /* Adjust position to truly center it */
    cursor: pointer; /* Change the cursor to a pointer */
    transition: transform 0.3s ease-in-out; /* Smooth transition for scale effect */
}

.plus-icon {
    width: 45px; /* Set the size of the icon */
    height: 45px; /* Ensure the icon maintains aspect ratio */
    transition: all 0.3s ease; /* Apply transition for smooth hover scaling */
    object-fit: contain; /* Maintain aspect ratio and prevent distortion */
}

/* ขยายขนาดไอคอนเมื่อเอาเมาส์ไปโดน */
.add-address-icon:hover .plus-icon {
    transform: scale(1.5); /* ขยายขนาดไอคอนเมื่อโดนเมาส์ */
}

.title {
    font-size: 22px;
    font-weight: bold;
    margin-bottom: 15px;
}

.subtitle {
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 10px;
}

/* กล่องแจ้งเตือน */
.alert-success {
    background-color: #d4edda;
    color: #155724;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 5px;
}

/* ที่อยู่ที่มีอยู่ */
.address-list {
    margin-bottom: 20px;
    text-align: left;
}

.address-item {
    background-color: #f9f9f9;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 10px;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.05);
}

.address-item p {
    margin: 5px 0;
}

/* ช่องกรอกข้อมูล */
label {
    font-weight: bold;
    display: block;
    margin: 10px 0 5px;
    text-align: left;
}

input {
    width: 100%;
    padding: 10px;
    border: 2px solid #ddd;
    border-radius: 5px;
    font-size: 16px;
    transition: border-color 0.3s;
}

input:focus {
    border-color: #007bff;
    outline: none;
}

/* ปุ่มบันทึก */
.save-btn {
    background: #007bff;
    color: white;
    padding: 12px;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    width: 100%;
    margin-top: 15px;
    cursor: pointer;
    transition: 0.3s;
}

.save-btn:hover {
    background: #0056b3;
}

/* ปุ่มย้อนกลับ */
.back-btn {
    display: block;
    background: #6c757d;
    color: white;
    padding: 12px;
    border-radius: 8px;
    font-size: 16px;
    text-decoration: none;
    text-align: center;
    margin-top: 10px;
}

.back-btn:hover {
    background: #5a6268;
}

/* ปุ่มเพิ่มที่อยู่ใหม่ */
.add-btn {
    background: #28a745;
    color: white;
    padding: 12px;
    border-radius: 8px;
    font-size: 16px;
    width: 100%;
    cursor: pointer;
    transition: 0.3s;
}

.add-btn:hover {
    background: #218838;
}

/* Modal */
.fixed {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    background-color: rgba(0, 0, 0, 0.6); /* สีพื้นหลังมืด */
}

.hidden {
    display: none;
}

.fixed {
    position: fixed;
}

.justify-center {
    justify-content: center;
}

.items-center {
    align-items: center;
}

.bg-gray-500 {
    background-color: rgba(0, 0, 0, 0.5);
}

.bg-opacity-50 {
    background-opacity: 0.5;
}

.bg-white {
    background-color: #fff;
    width: 80%;  /* ขนาดของ Modal กว้าง 80% ของหน้าจอ */
    max-width: 500px;  /* ขีดจำกัดของขนาด */
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease-in-out; /* เพิ่มการเคลื่อนไหว */
}

</style>

<script>
    // ฟังก์ชันเปิด modal
    function openModal() {
    document.getElementById('addAddressModal').classList.remove('hidden');
}

// ฟังก์ชันปิด modal
function closeModal() {
    document.getElementById('addAddressModal').classList.add('hidden');
}
</script>
