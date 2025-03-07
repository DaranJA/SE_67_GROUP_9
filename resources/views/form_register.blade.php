

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>สมัครสมาชิก</title>
  
</head>
<style>
    /* ✅ Success Message */
.alert-success {
    background-color: #d4edda;
    color: #155724;
    padding: 10px;
    border-radius: 5px;
    margin-bottom: 10px;
    border: 1px solid #c3e6cb;
}

/* ❌ Error Message */
.alert-danger {
    background-color: #f8d7da;
    color: #721c24;
    padding: 10px;
    border-radius: 5px;
    margin-bottom: 10px;
    border: 1px solid #f5c6cb;
}

/* ❌ ข้อความ Error ใต้ช่อง Input */
.error-message {
    color: red;
    font-size: 14px;
    margin-top: 5px;
}

/* ช่อง Input ที่มี Error */
input.is-invalid {
    border: 2px solid red;
    background-color: #f8d7da;
}
.note {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #444;
            font-weight: bold;
        }

        .note ul {
            list-style-type: none;
            padding-left: 0;
        }

        .note li {
            margin-bottom: 5px;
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
            <button onclick="goToLogin()">ยกเลิก</button>
            <button onclick="return validatePasswords()">สร้างบัญชี</button>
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
        function validatePasswords() {
            var ans=true;

            // var inputs = document.querySelectorAll("input");
            // for (var i = 0; i < inputs.length; i++) {
            //     if (inputs[i].value.trim() === "") {
            //         alert("กรุณากรอกข้อมูลให้ครบทุกช่อง");
            //         ans=false;
            //         return ans;c
            //     }
            // }
            var password = document.getElementById("password").value;
            var confirmPassword = document.getElementById("confirmPassword").value;
            if (password !== confirmPassword) {
                alert("รหัสผ่านและยืนยันรหัสผ่านไม่ตรงกัน");
                ans=false;
                return ans;
            }
            return ans;
        }

        function goToLogin() {
            window.location.href = '/login.form_login';
        }
    </script>

</body>
</html>