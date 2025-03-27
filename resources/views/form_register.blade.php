<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            font-family: 'Kanit', sans-serif;
            background: url("{{ asset('storage/uploads/regiser.png') }}") no-repeat center center fixed;
            background-size: cover;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .input-group .relative input {
    width: 100%;
    padding: 12px 40px 12px 14px; /* เว้นขวาไว้ให้ไอคอน */
    background: rgba(255,255,255,0.9);
    border: 1px solid #ccc;
    border-radius: 10px;
    font-size: 15px;
    color: #111;
}
        .container {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(12px);
            border-radius: 16px;
            padding: 40px 32px;
            width: 100%;
            max-width: 580px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.4);
            color: #f9fafb;
        }
        

        h2 {
            font-size: 28px;
            font-weight: bold;
            color: #dc2626;
            margin-bottom: 20px;
        }

        .input-group {
            display: flex;
            gap: 12px;
            margin-bottom: 16px;
            position: relative;
        }

        .input-group input {
            flex: 1;
            padding: 12px 40px 12px 50px; /* เว้นขวาไว้ให้ไอคอน */
            background: rgba(255,255,255,0.9);
            border: 1px solid #ccc;
            border-radius: 10px;
            font-size: 15px;
            color: #111;
        }

        .input-group input::placeholder {
            color: #6b7280;
        }

        .password-toggle {
            position: absolute;
            right: 5px;
          
            cursor: pointer;
            color: #6b7280;
            background: none;
            border: none;
            z-index: 10;
            font-size: 1.3rem;
        }

        .note {
            font-size: 14px;
            color: #e5e7eb;
            margin-top: 10px;
            text-align: left;
        }

        .note ul {
            padding-left: 18px;
        }

        .note li {
            margin-bottom: 6px;
        }

        .buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 22px;
            gap: 14px;
        }

        button {
            flex: 1;
            padding: 12px 16px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .cancel-btn {
            background-color: #f3f4f6;
            color: #991b1b;
        }

        .cancel-btn:hover {
            background-color: #e5e7eb;
        }

        button[type="submit"] {
            background-color: #991b1b;
            color: #fff;
        }

        button[type="submit"]:hover {
            background-color: #7f1d1d;
            transform: scale(1.03);
        }

        .alert-danger {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #f87171;
            padding: 10px;
            margin-top: 10px;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2><span style="color:#991b1b">🍳 สมัครสมาชิก</span></h2>
        <form action="{{ Route('login.register')}}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="input-group">
                <input type="text" id="fname" name="fname" placeholder="ชื่อ" required>
                <input type="text" id="lname" name="lname" placeholder="นามสกุล" required>
            </div>
            <div class="input-group">
                <input type="text" id="username" name="username" placeholder="ชื่อผู้ใช้" required>
                <input type="email" id="email" name="email" placeholder="อีเมล" required>
            </div>
            <div class="input-group">
                <div style="position: relative; flex: 1;">
                   
                    <input type="password" id="password" name="password" placeholder="รหัสผ่าน" required>
                    <button type="button" class="password-toggle" onclick="togglePasswordVisibility('password')">
                        <i id="passwordToggleIcon" class="fas fa-eye-slash"></i>
                    </button>
                </div>
                <div style="position: relative; flex: 1;">
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="ยืนยันรหัสผ่าน" required>
                    <button type="button" class="password-toggle" onclick="togglePasswordVisibility('password_confirmation')">
                        <i id="passwordConfirmToggleIcon" class="fas fa-eye-slash"></i>
                    </button>
                </div>
            </div>
            <div class="input-group">
                <input type="tel" id="phonenumber" name="phonenumber" placeholder="เบอร์โทร" required>
            </div>
            <div class="note">
                <p><u>หมายเหตุ</u></p>
                <ul>
                    <li>รหัสผ่านต้องมีความยาวอย่างน้อย <b>8-16</b> ตัวอักษร</li>
                    <li>มีตัวพิมพ์ใหญ่อย่างน้อย <b>1</b> ตัวอักษร</li>
                    <li>อักขระพิเศษอย่างน้อย <b>1</b> ตัวอักษร</li>
                    <li>ตัวอย่างอักขระพิเศษ <b></b> @$!%*#?&_</li>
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
        </form>
    </div>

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

        function togglePasswordVisibility(inputId) {
            const passwordInput = document.getElementById(inputId);
            const iconId = inputId === 'password' ? 'passwordToggleIcon' : 'passwordConfirmToggleIcon';
            const passwordToggleIcon = document.getElementById(iconId);

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                passwordToggleIcon.classList.remove('fa-eye-slash');
                passwordToggleIcon.classList.add('fa-eye');
            } else {
                passwordInput.type = 'password';
                passwordToggleIcon.classList.remove('fa-eye');
                passwordToggleIcon.classList.add('fa-eye-slash');
            }
        }
    </script>
</body>
</html>