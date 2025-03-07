@php
    $user = Auth::user();
@endphp

<link rel="stylesheet" href="{{ asset('css/style.css') }}">

<style>
    /* ตั้งค่าพื้นฐานของหน้า */
body {
    font-family: 'Arial', sans-serif;
    background-color: #f4f7f6;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    margin: 0;
}

/* กล่องฟอร์ม */
.form-container {
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    width: 400px;
    text-align: center;
}

/* หัวข้อ */
.form-container h2 {
    margin-bottom: 20px;
    color: #333;
    font-size: 24px;
    font-weight: bold;
}

/* ช่องกรอกข้อมูล */
.input-group {
    text-align: left;
    margin-bottom: 15px;
}

.input-group label {
    display: block;
    font-weight: bold;
    margin-bottom: 5px;
    color: #555;
}

.input-group input[type="text"],
.input-group input[type="file"] {
    width: 100%;
    padding: 10px;
    border: 2px solid #ddd;
    border-radius: 5px;
    font-size: 16px;
    transition: border-color 0.3s;
}

.input-group input:focus {
    border-color: #007bff;
    outline: none;
}

/* ปุ่มอัปโหลดไฟล์ */
.input-group input[type="file"] {
    padding: 5px;
    background: #f9f9f9;
    cursor: pointer;
}

/* ปุ่มส่ง */
.submit-btn {
    background: linear-gradient(45deg, #007bff, #0056b3);
    color: white;
    font-size: 18px;
    padding: 12px;
    border: none;
    border-radius: 8px;
    width: 100%;
    cursor: pointer;
    transition: 0.3s;
}

.submit-btn:hover {
    background: linear-gradient(45deg, #0056b3, #003580);
}
.back-btn {
    background: linear-gradient(45deg, #6c757d, #495057);
    color: white;
    font-size: 16px;
    padding: 10px;
    border: none;
    border-radius: 8px;
    width: 100%;
    cursor: pointer;
    transition: 0.3s;
    display: block;
    text-align: center;
    margin-top: 10px;
    text-decoration: none;
}

/* จัดปุ่มให้เท่ากัน */
.btn-group {
    display: flex;
    justify-content: center; /* จัดให้อยู่ตรงกลาง */
    gap: 15px; /* ระยะห่างระหว่างปุ่ม */
    margin-top: 15px;
    width: 100%;
}

/* ปรับขนาดปุ่มให้เท่ากัน */
.btn-group button {
    flex: 1; /* ทำให้ปุ่มขยายเท่ากัน */
    padding: 12px 0; /* ปรับความสูงของปุ่มให้สม่ำเสมอ */
    font-size: 16px;
    font-weight: bold;
    text-align: center;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
}

/* ปุ่มย้อนกลับ */
.back-btn {
    background: linear-gradient(45deg, #6c757d, #495057);
    color: white;
}

.back-btn:hover {
    background: linear-gradient(45deg, #495057, #343a40);
}

/* ปุ่มส่ง */
.submit-btn {
    background: linear-gradient(45deg, #007bff, #0056b3);
    color: white;
}

.submit-btn:hover {
    background: linear-gradient(45deg, #0056b3, #003580);
}

/* Responsive Design */
@media (max-width: 500px) {
    .form-container {
        width: 90%;
    }
}
</style>

<div class="form-container">
    <h2>📜 ส่งคำขอเป็น ร้านค้า</h2>
    
    <form action="{{ route('user.shop') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- ชื่อจริง -->
        <div class="input-group">
            <label for="first_name">👤 ชื่อจริง</label>
            <input type="text" name="first_name" id="first_name" value="{{ $user->fname }}" readonly>
        </div>

        <!-- นามสกุล -->
        <div class="input-group">
            <label for="last_name">👤 นามสกุล</label>
            <input type="text" name="last_name" id="last_name" value="{{ $user->lname }}" readonly>
        </div>

        <!-- ชื่อเชฟ -->
        <div class="input-group">
            <label for="chef_name">ชื่อร้าน</label>
            <input type="text" name="shop_name" id="shop_name" required>
        </div>

        <!-- อัปโหลดบัตรประชาชน -->
        <div class="input-group">
            <label for="id_card">📄 อัปโหลดรูปบัตรประชาชน</label>
            <input type="file" name="id_card" id="id_card" required>
        </div>

        <!-- อัปโหลดเอกสารการศึกษา -->
        <div class="input-group">
            <label for="education_cert">🎓 อัปโหลดรูปเอกสารการศึกษา</label>
            <input type="file" name="education_cert" id="education_cert" required>
        </div>

        <div class="input-group">
            <label for="education_cert"> อัปโหลดรูปโลโก้ร้าน</label>
            <input type="file" name="logo" id="logo" required>
        </div>

        <!-- ปุ่มส่ง -->
        <div class="btn-group">
            <!-- ปุ่มย้อนกลับ -->
            <button type="button" class="back-btn" onclick="window.location.href='{{ route('course.main') }}'">
                🔙 ย้อนกลับ
            </button>
            
        
            <!-- ปุ่มส่งคำขอ -->
            <button type="submit" class="submit-btn">✅ ส่งคำขอ</button>
        </div>
        
    </form>
</div>

