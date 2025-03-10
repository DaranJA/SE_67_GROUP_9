<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - User Course</title>
    <script src="https://cdn.tailwindcss.com"></script>
 
    <script src="https://unpkg.com/alpinejs" defer></script>
    {{-- <link rel="stylesheet" href="{{ asset('css/style.css') }}"> --}}
</head>

<style>
    /* ตั้งค่าพื้นฐาน */
body {
    font-family: Arial, sans-serif;
    background: #f8f9fa;
    margin: 0;
    padding: 0;
}

/* Container หลัก */
.container {
    max-width: 800px;
    margin: 20px auto;
    padding: 20px;
    background: white;
    border-radius: 10px;
    box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.1);
}

/* Header */
.header-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 0;
}

/* ปุ่ม */
.back-btn, .role-btn {
    padding: 10px 15px;
    font-size: 16px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.back-btn {
    background: #6c757d;
    color: white;
}

.role-btn {
    background: #d9534f;
    color: white;
}

.back-btn:hover {
    background: #5a6268;
}

.role-btn:hover {
    background: #c9302c;
}

/* Profile Section */
.profile-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    margin-top: 20px;
}

/* รูปโปรไฟล์ */
.profile-picture img {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    border: 3px solid #ddd;
    margin-bottom: 15px;
}

/* ข้อมูลผู้ใช้ */
.profile-info h2 {
    margin: 5px 0;
    font-size: 22px;
}

.profile-info p {
    color: #555;
    font-size: 16px;
    margin: 5px 0;
}

/* ปุ่มแก้ไขโปรไฟล์ */
.edit-btn {
    background: #007bff;
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    margin-top: 10px;
}

.edit-btn:hover {
    background: #0056b3;
}

/* ส่วนของเมนู Option */
.options {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
    margin-top: 20px;
}

.option {
    background: white;
    padding: 15px;
    border-radius: 10px;
    box-shadow: 0 3px 5px rgba(0, 0, 0, 0.1);
    text-align: center;
    font-size: 18px;
    cursor: pointer;
    transition: 0.3s;
}

.option:hover {
    background: #e9ecef;
}

.option span {
    font-size: 24px;
    display: block;
    margin-bottom: 5px;
}

/* ปุ่มสมัครบทบาท */
.role-btn {
    background: #ff4757;
    color: white;
    border: none;
    padding: 12px 20px;
    font-size: 16px;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
}

.role-btn:hover {
    background: #e84118;
}

/* เมนู Dropdown */
.dropdown-menu {
    width: 180px;
    background: #ff4757;
    border-radius: 8px;
    box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.2);
    overflow: hidden;
    opacity: 1;
    transition: 0.3s ease-in-out;
}

/* รายการใน Dropdown */
.dropdown-item {
    display: block;
    padding: 12px 15px;
    color: white;
    font-size: 16px;
    text-decoration: none;
    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    transition: background 0.3s ease-in-out;
}

.dropdown-item:last-child {
    border-bottom: none;
}

.dropdown-item:hover {
    background: #e84118;
}


</style>
<body>
<div class="container">
    <!-- Header -->
    <div class="header-container">
        <button onclick="window.location.href='{{ route('course.main') }}'" class="back-btn">
            🔙 กลับ
        </button>
        <div x-data="{ open: false }" class="relative">
            @if(trim(session('role')) === 'user')
            <button @click="open = !open" 
                class="role-btn px-5 py-2 rounded-lg font-bold flex items-center gap-2">
                📌 สมัครบทบาท
            </button>
            @endif
        
            <!-- เมนู Dropdown -->
            <div x-show="open" @click.away="open = false"
                class="dropdown-menu absolute right-0 mt-2 w-48 bg-red-700 rounded-lg shadow-lg overflow-hidden z-10">
        
                @if (!in_array('chef', session('user_roles', [])))
                <a href="{{ route('user.formchef') }}" class="dropdown-item">👨‍🍳 เชฟ</a>
                @endif
                
                @if (!in_array('shop', session('user_roles', [])))
                <a href="{{ route('user.formshop') }}" class="dropdown-item">🏪 ร้านค้า</a>
                @endif
                
                @if (!in_array('studio', session('user_roles', [])))
                <a href="{{ route('user.formstudio') }}" class="dropdown-item">🎥 สตู</a>
                @endif
            </div>
        </div>
    </div>

    <!-- Profile Section -->
    <div class="profile-container">
        <!-- รูปโปรไฟล์ -->
        <div class="profile-picture">
            {{-- <img src="https://via.placeholder.com/120" alt="Profile Picture"> --}}
        </div>

        <!-- ข้อมูลผู้ใช้ -->
        <div class="profile-info">
            <h2>{{ Auth::user()->username }}</h2>
            <p>📧 {{ Auth::user()->email }}</p>
            <p>📞 {{ Auth::user()->phonenumber ?? 'ไม่ระบุ' }}</p>
            <p>📝 คำอธิบาย: {{ Auth::user()->description ?? 'ไม่มีข้อมูล' }}</p>

            <button onclick="window.location.href='{{ route('user.formeditprofile') }}'" class="edit-btn">✏️ แก้ไขโปรไฟล์</button>
        </div>
    </div>

    <!-- Options Section -->
    <div class="options">
        <div class="option">
            <span>📚</span>
            <p>คอร์สที่กำลังสมัคร</p>
        </div>
        <div class="option cursor-pointer" onclick="window.location.href='/cart';">
            <span>🛒</span>
            <p>ตะกร้า</p>
        </div>
        <div class="option">
            <span>🔍</span>
            <p>ดูสถานะการขอบทบาท</p>
        </div>
       
    </div>
</div>
</body>
</html>
