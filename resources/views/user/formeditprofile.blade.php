<?php
 $user = Auth::user();
 $shopuser = DB::table('Shop')
 ->where('idAccount', $user->idAccount)
->where('status', 'complete')
 ->first();
?>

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

/* หัวข้อ */
.title {
    font-size: 22px;
    font-weight: bold;
    margin-bottom: 15px;
}

/* กล่องแจ้งเตือน */
.alert-success {
    background-color: #d4edda;
    color: #155724;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 5px;
}

/* รูปโปรไฟล์ */
.profile-picture {
    display: flex;
    flex-direction: column;
    align-items: center;
    margin-bottom: 15px;
}

.profile-picture img {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    border: 3px solid #ddd;
    margin-bottom: 10px;
}

.profile-picture input {
    margin-top: 10px;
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


</style>
<div class="container">
    <h2 class="title">✏️ แก้ไขโปรไฟล์</h2>

    <!-- แสดงข้อความแจ้งเตือน -->
    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('user.editprofile') }} " method="POST" enctype="multipart/form-data">
        @csrf

        <!-- รูปโปรไฟล์ -->
        <div class="profile-picture">
            <img src="{{ asset(auth()->user()->picture)  }}" 
            class="w-32 h-32 rounded-full border-2 border-gray-300 shadow-lg my-3" 
            alt="Profile Picture">
   
       <input type="file" name="picture" id="picture" value="{{ old('picture', asset(auth()->user()->picture) ) }}" 
              class="mt-2 block w-full text-sm text-gray-500
                     file:mr-4 file:py-2 file:px-4
                     file:rounded-lg file:border-0
                     file:text-sm file:font-semibold
                     file:bg-blue-50 file:text-blue-700  
                     hover:file:bg-blue-100"
                     >
        </div>

        <!-- ชื่อผู้ใช้ -->
        <label for="username">👤 ชื่อผู้ใช้:</label>
        <input type="text" name="username" id="username" value="{{ old('username', Auth::user()->username) }}" required>

        <label for="username">👤 firstname:</label>
        <input type="text" name="fname" id="fname" value="{{ old('fname', Auth::user()->fname) }}" required>

        <label for="username">👤 lastname:</label>
        <input type="text" name="lname" id="lname" value="{{ old('lname', Auth::user()->lname) }}" required>

        <!-- อีเมล -->
        <label for="email">📧 อีเมล:</label>
        <input type="email" name="email" id="email" value="{{ old('email', Auth::user()->email) }}" required>

        <!-- เบอร์โทร -->
        <label for="phonenumber">📞 เบอร์โทรศัพท์:</label>
        <input type="text" name="phonenumber" id="phonenumber" value="{{ old('phonenumber', Auth::user()->phonenumber) }}">

        <label for="phonenumber"> คำบรรยาย:</label>
        <input type="text" name="description" id="description" value="{{ old('description', Auth::user()->description) }}">

        <!-- ปุ่มบันทึก -->
        <button type="submit" class="save-btn">💾 บันทึกการเปลี่ยนแปลง</button>

        <!-- ปุ่มย้อนกลับ -->
        <a href="{{ route('user.index') }}" class="back-btn">🔙 ย้อนกลับ</a>
    </form>
</div>
