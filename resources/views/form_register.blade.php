<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <title>สมัครสมาชิก</title>
    <style>
        body {
            font-family: 'Kanit', sans-serif;
            background: url("{{ asset('storage/uploads/logg.jpg') }}") no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
        }

        .container {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 600px;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.3);
            color: #f9fafb;
            transition: all 0.3s ease;
            margin: 20px auto;
        }

        h2 {
            font-size: 28px;
            font-weight: bold;
            color: #ffffff;
            margin-bottom: 25px;
            text-align: center;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        .form-row {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
        }

        .input-group {
            flex: 1;
            position: relative;
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #f3f4f6;
            font-size: 15px;
        }

        .input-group input {
            width: 100%;
            padding: 14px;
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 10px;
            font-size: 16px;
            color: #111;
            transition: all 0.3s ease;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            box-sizing: border-box;
        }

        .input-group input:focus {
            outline: none;
            border-color: #991b1b;
            box-shadow: 0 0 0 3px rgba(153, 27, 27, 0.2);
        }

        .input-group input::placeholder {
            color: #6b7280;
        }

        .password-container {
            position: relative;
            width: 100%;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6b7280;
            background: none;
            border: none;
            padding: 0;
            font-size: 1.2rem;
            transition: color 0.3s;
            z-index: 10;
        }

        .password-toggle:hover {
            color: #991b1b;
        }

        .note {
            font-size: 14px;
            color: #e5e7eb;
            margin: 20px 0;
            text-align: left;
            background: rgba(0, 0, 0, 0.2);
            padding: 15px;
            border-radius: 10px;
            border-left: 4px solid #991b1b;
        }

        .note p {
            margin-top: 0;
            font-weight: 600;
        }

        .note ul {
            padding-left: 20px;
            margin-bottom: 0;
        }

        .note li {
            margin-bottom: 6px;
            line-height: 1.4;
        }

        .buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            gap: 15px;
        }

        button {
            flex: 1;
            padding: 14px 20px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .cancel-btn {
            background-color: #f3f4f6;
            color: #991b1b;
        }

        .cancel-btn:hover {
            background-color: #e5e7eb;
            transform: translateY(-2px);
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.15);
        }

        button[type="submit"] {
            background-color: #991b1b;
            color: #fff;
        }

        button[type="submit"]:hover {
            background-color: #7f1d1d;
            transform: translateY(-2px);
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.15);
        }

        .alert-danger {
            background-color: rgba(254, 226, 226, 0.9);
            color: #991b1b;
            border-left: 4px solid #f87171;
            padding: 15px;
            margin-top: 20px;
            border-radius: 10px;
            font-size: 14px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .alert-danger ul {
            margin: 0;
            padding-left: 20px;
        }

        .alert-danger li {
            margin-bottom: 5px;
        }

        /* เพิ่ม animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .container {
            animation: fadeIn 0.6s ease-out forwards;
        }

        /* เพิ่ม responsive design */
        @media (max-width: 768px) {
            .container {
                padding: 30px;
                margin: 10px;
            }
            
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            
            h2 {
                font-size: 24px;
            }
            
            .buttons {
                flex-direction: column;
            }
        }

        /* เพิ่ม overlay ทับพื้นหลังให้ดูมืดนิดนึง */
        body::before {
            content: "";
            position: fixed;
            top: 0; left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.4);
            z-index: -1;
        }
        
        /* เพิ่มเอฟเฟกต์ hover ให้กับ input */
        .input-group input:hover {
            border-color: rgba(153, 27, 27, 0.5);
        }
        
        /* ปรับปรุงส่วนหัว */
        .header-icon {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .header-icon i {
            font-size: 48px;
            color: #fff;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
            background: rgba(153, 27, 27, 0.2);
            width: 80px;
            height: 80px;
            line-height: 80px;
            border-radius: 50%;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        }
        
        /* เพิ่ม animation สำหรับปุ่ม */
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        button[type="submit"]:focus {
            animation: pulse 1s infinite;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-icon">
            <i class="fas fa-user-plus"></i>
        </div>
        <h2>สมัครสมาชิก</h2>
        
        <form action="{{ Route('login.register')}}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="form-row">
                <div class="input-group">
                    <label for="fname">ชื่อ</label>
                    <input type="text" id="fname" name="fname" placeholder="กรอกชื่อจริง" required>
                </div>
                
                <div class="input-group">
                    <label for="lname">นามสกุล</label>
                    <input type="text" id="lname" name="lname" placeholder="กรอกนามสกุล" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="input-group">
                    <label for="username">ชื่อผู้ใช้</label>
                    <input type="text" id="username" name="username" placeholder="กรอกชื่อผู้ใช้" required>
                </div>
                
                <div class="input-group">
                    <label for="email">อีเมล</label>
                    <input type="email" id="email" name="email" placeholder="กรอกอีเมล" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="input-group">
                    <label for="password">รหัสผ่าน</label>
                    <div class="password-container">
                        <input type="password" id="password" name="password" placeholder="กรอกรหัสผ่าน" required>
                        <button type="button" class="password-toggle" onclick="togglePasswordVisibility('password')">
                            <i id="passwordToggleIcon" class="fas fa-eye-slash"></i>
                        </button>
                    </div>
                </div>
                
                <div class="input-group">
                    <label for="password_confirmation">ยืนยันรหัสผ่าน</label>
                    <div class="password-container">
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="กรอกรหัสผ่านอีกครั้ง" required>
                        <button type="button" class="password-toggle" onclick="togglePasswordVisibility('password_confirmation')">
                            <i id="passwordConfirmToggleIcon" class="fas fa-eye-slash"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="input-group">
                <label for="phonenumber">เบอร์โทรศัพท์</label>
                <input type="tel" id="phonenumber" name="phonenumber" placeholder="กรอกเบอร์โทรศัพท์" required>
            </div>
            
            <div class="note">
                <p><u>หมายเหตุ</u></p>
                <ul>
                    <li>รหัสผ่านต้องมีความยาวอย่างน้อย <b>8-16</b> ตัวอักษร</li>
                    <li>มีตัวพิมพ์ใหญ่อย่างน้อย <b>1</b> ตัวอักษร</li>
                    <li>อักขระพิเศษอย่างน้อย <b>1</b> ตัวอักษร</li>
                    <li>ตัวอย่างอักขระพิเศษ <b>@$!%*#?&_</b></li>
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
                Swal.fire({
                    icon: 'error',
                    title: 'รหัสผ่านไม่ตรงกัน',
                    text: 'กรุณากรอกรหัสผ่านให้ตรงกันทั้งสองช่อง',
                    confirmButtonText: 'ตกลง',
                    confirmButtonColor: '#991b1b'
                });
                return false;
            }
            
            // ตรวจสอบความซับซ้อนของรหัสผ่าน
            const hasUpperCase = /[A-Z]/.test(password);
            const hasSpecialChar = /[@$!%*#?&_]/.test(password);
            const hasMinLength = password.length >= 8;
            
            if (!hasUpperCase || !hasSpecialChar || !hasMinLength) {
                let errorMsg = 'รหัสผ่านไม่ตรงตามเงื่อนไข:';
                if (!hasMinLength) errorMsg += '\n- ต้องมีความยาวอย่างน้อย 8 ตัวอักษร';
                if (!hasUpperCase) errorMsg += '\n- ต้องมีตัวพิมพ์ใหญ่อย่างน้อย 1 ตัว';
                if (!hasSpecialChar) errorMsg += '\n- ต้องมีอักขระพิเศษอย่างน้อย 1 ตัว';
                
                Swal.fire({
                    icon: 'warning',
                    title: 'รหัสผ่านไม่ปลอดภัย',
                    text: errorMsg,
                    confirmButtonText: 'ตกลง',
                    confirmButtonColor: '#991b1b'
                });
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
        
        // เพิ่ม animation เมื่อโหลดหน้า
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('input');
            inputs.forEach((input, index) => {
                input.style.opacity = '0';
                input.style.transform = 'translateY(20px)';
                input.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                
                setTimeout(() => {
                    input.style.opacity = '1';
                    input.style.transform = 'translateY(0)';
                }, 100 + (index * 100));
            });
            
            // Format phone number as user types
            const phoneInput = document.getElementById('phonenumber');
            if (phoneInput) {
                phoneInput.addEventListener('input', function(e) {
                    this.value = this.value.replace(/[^0-9]/g, '').substring(0, 10);
                });
            }
        });
    </script>
</body>
</html>
