

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>สมัครสมาชิก</title>
  
</head>
<style>
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f1f5f9;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}
.container {
    background: white;
    padding: 40px 50px;
    border-radius: 16px;
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
    width: 100%;
    max-width: 600px;
    text-align: center;
}
h2 {
    font-size: 28px;
    margin-bottom: 30px;
    color: #111827;
}
.input-group {
    display: flex;
    gap: 16px;
    margin-bottom: 20px;
}
.input-group input {
    flex: 1;
    padding: 14px;
    border: 1px solid #ccc;
    border-radius: 10px;
    font-size: 16px;
}
input {
    width: 100%;
    padding: 14px;
    border: 1px solid #ccc;
    border-radius: 10px;
    font-size: 16px;
    margin-bottom: 16px;
}
.note {
    font-size: 14px;
    text-align: left;
    margin-top: 10px;
    margin-bottom: 20px;
    color: #334155;
}
.note ul {
    padding-left: 20px;
}
.note li {
    margin-bottom: 6px;
}
.buttons {
    display: flex;
    justify-content: space-between;
    gap: 20px;
}
button {
    flex: 1;
    padding: 14px;
    font-size: 16px;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    background-color: #991b1b;
    color: white;
    transition: background 0.3s, transform 0.2s;
}
button:hover {
    background-color: #7f1d1d;
    transform: scale(1.03);
}
.cancel-btn {
    background-color: #ef4444;
}
.cancel-btn:hover {
    background-color: #dc2626;
}

/* Alerts */
.alert-success,
.alert-danger {
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 15px;
    font-size: 15px;
}
.alert-success {
    background-color: #d1fae5;
    color: #065f46;
    border: 1px solid #10b981;
}
.alert-danger {
    background-color: #fee2e2;
    color: #991b1b;
    border: 1px solid #f87171;
}
input.is-invalid {
    border: 2px solid red;
    background-color: #fef2f2;
}


</style>
<body>
    

    <div class="container">

        <h2>สร้างบัญชี</h2>
        <form action="{{ Route('login.register')}}" method="POST" enctype="multipart/form-data">
            @csrf
        <div class="input-group">
            <input type="text" id="fname" name="fname" placeholder="ชื่อ" required >
            <input type="text" id="lname"  name="lname" placeholder="นามสกุล" required>
            
        </div>
        <div class="input-group">
            <input type="text" id="username"  name="username" placeholder="ชื่อผู้ใช้"required >
            <input type="email" id="email" name="email" placeholder="อีเมล" required>
        </div>
        <div class="input-group">
            <input type="password" id="password"  name="password" placeholder="รหัสผ่าน" required>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="ยืนยันรหัสผ่าน" required>
        </div>
        <div class="input-group">
            <input type="tel" id="phonenumber" name="phonenumber" placeholder="เบอร์โทร" required>
        </div>
        <div class="note">
            <p><u>หมายเหตุ</u></p>
            <ul>
                <li>• รหัสผ่านต้องมีความยาวอย่างน้อย <b>8-16</b> ตัวอักษร</li>
                <li>• มีตัวพิมพ์ใหญ่อย่างน้อย <b>1</b> ตัวอักษร</li>
                <li>• อักขระพิเศษอย่างน้อย <b>1</b> ตัวอักษร</li>
            </ul>
        </div>
       
        <div class="buttons">
    <button type="button" onclick="goToLogin()" class="cancel-btn">ยกเลิก</button>
    <button type="submit" onclick="return validatePasswords()">สร้างบัญชี</button>
</div>


        
        @if ($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

@if (session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif
    </form>
    </div>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-image: url('background.jpg'); /* ใส่ภาพพื้นหลัง */
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
            text-align: center;
            width: 450px;
        }
        .input-group {
            display: flex;
            justify-content: space-between;
        }
        .input-group input {
            width: 48%;
            margin: 1%;
            margin-bottom: 3%;
        }
        input {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .buttons {
            display: flex;
            justify-content: space-between;
        }
        button {
            background-color: brown;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
    <script>

        function goToLogin() {
            window.location.href = '/';
        }

        function validatePasswords() {
    const password = document.getElementById("password").value;
    const confirmPassword = document.getElementById("password_confirmation").value;

    if (password !== confirmPassword) {
        alert("❌ รหัสผ่านไม่ตรงกัน");
        return false;
    }
    return true;
}



    </script>

</body>
</html>