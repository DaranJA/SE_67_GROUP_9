<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&family=Mitr:wght@300;400;500;600&family=Sriracha&display=swap" rel="stylesheet">
    <title>เข้าสู่ระบบ | Thai Recipe Community</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Prompt', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: url("{{ asset('storage/uploads/logg.jpg') }}") no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            position: relative;
        }
        
        body::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.7) 0%, rgba(153, 27, 27, 0.5) 100%);
            z-index: 0;
        }

        .login-container {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(15px);
            padding: 70px;
            border-radius: 24px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4), 0 5px 15px rgba(0, 0, 0, 0.2);
            text-align: center;
            max-width: 600px;
            width: 100%;
            transition: all 0.3s ease-in-out;
            color: #f9fafb;
            font-size: 18px;
            position: relative;
            z-index: 1;
            border: 1px solid rgba(255, 255, 255, 0.2);
            overflow: hidden;
        }
        
        .login-container::before {
            content: "";
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
            z-index: -1;
        }

        .site-title {
            font-family: 'Sriracha', cursive;
            font-size: 42px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 10px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5), 0 0 30px rgba(255, 0, 0, 0.3);
            letter-spacing: 1px;
            background: linear-gradient(45deg, #fff, #ffcc80);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            position: relative;
            display: inline-block;
        }
        
        .site-title::after {
            content: "";
            position: absolute;
            bottom: -5px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: linear-gradient(90deg, rgba(255,255,255,0), rgba(255,255,255,0.8), rgba(255,255,255,0));
        }
        
        .site-subtitle {
            font-family: 'Mitr', sans-serif;
            font-size: 16px;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 40px;
            font-weight: 300;
            letter-spacing: 0.5px;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
        }

        .login-container h2 {
            margin-bottom: 30px;
            font-size: 32px;
            color: #fefefe;
            font-weight: 600;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            position: relative;
            display: inline-block;
        }
        
        .login-container h2::after {
            content: "";
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, rgba(255,255,255,0), rgba(255,255,255,0.8), rgba(255,255,255,0));
        }

        .input-group {
            margin-bottom: 25px;
            text-align: left;
            position: relative;
        }

        .input-group label {
            display: block;
            font-weight: 500;
            margin-bottom: 10px;
            color: #f3f4f6;
            font-size: 16px;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
        }

        .input-group input {
            width: 100%;
            padding: 15px 20px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 12px;
            font-size: 16px;
            background-color: rgba(255, 255, 255, 0.9);
            color: #111;
            transition: all 0.3s;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        
        .input-group input:focus {
            outline: none;
            border-color: #991b1b;
            box-shadow: 0 0 0 3px rgba(153, 27, 27, 0.3);
            transform: translateY(-2px);
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 45px;
            cursor: pointer;
            color: #6b7280;
            background: none;
            border: none;
            z-index: 10;
            font-size: 1.2rem;
            transition: color 0.3s;
        }
        
        .password-toggle:hover {
            color: #991b1b;
        }

        .button-group {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-top: 30px;
        }

        .button-group button {
            flex: 1;
            padding: 16px 0;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-size: 18px;
            font-weight: 600;
            white-space: nowrap;
            transition: all 0.3s;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            position: relative;
            overflow: hidden;
        }
        
        .button-group button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: all 0.5s;
        }
        
        .button-group button:hover::before {
            left: 100%;
        }

        .cancel-btn {
            background: rgba(243, 244, 246, 0.9);
            color: #991b1b;
        }

        .cancel-btn:hover {
            background: #e5e7eb;
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.25);
        }

        .login-btn {
            background: linear-gradient(135deg, #991b1b, #7f1d1d);
            color: white;
        }

        .login-btn:hover {
            background: linear-gradient(135deg, #7f1d1d, #991b1b);
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.25);
        }

        .register-link {
            margin-top: 30px;
            font-size: 16px;
            color: #e5e7eb;
        }

        .register-link a {
            text-decoration: none;
            font-weight: bold;
            color: #facc15;
            transition: all 0.3s;
            padding-bottom: 2px;
            border-bottom: 1px dashed rgba(250, 204, 21, 0.5);
            position: relative;
        }
        
        .register-link a:hover {
            color: #fde68a;
            border-bottom: 1px solid rgba(250, 204, 21, 0.8);
        }
        
        .register-link a::after {
            content: '';
            position: absolute;
            width: 100%;
            transform: scaleX(0);
            height: 2px;
            bottom: -2px;
            left: 0;
            background-color: #fde68a;
            transform-origin: bottom right;
            transition: transform 0.3s ease-out;
        }
        
        .register-link a:hover::after {
            transform: scaleX(1);
            transform-origin: bottom left;
        }
        
        /* เพิ่ม animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes shimmer {
            0% { background-position: -100% 0; }
            100% { background-position: 100% 0; }
        }
        
        .login-container {
            animation: fadeIn 0.8s ease-out forwards;
        }
        
        /* เพิ่ม responsive design */
        @media (max-width: 768px) {
            .login-container {
                padding: 40px 30px;
                max-width: 90%;
            }
            
            .button-group {
                flex-direction: column;
            }
            
            .button-group button {
                width: 100%;
            }
            
            .site-title {
                font-size: 32px;
            }
        }
    </style>
</head>
<body>
    <form method="POST" action="{{ route('login.login') }}">
        @csrf
        <div class="login-container">
            <div class="site-title">Thai Recipe Community</div>
            <div class="site-subtitle">แหล่งรวมสูตรอาหารไทยและการเรียนรู้การทำอาหาร</div>
            
            <h2>เข้าสู่ระบบ</h2>
            <div class="input-group">
                <label for="username">ชื่อผู้ใช้ หรือ อีเมล</label>
                <input type="text" id="username" name="username" placeholder="กรอก ชื่อผู้ใช้ หรือ อีเมล">
            </div>
            <div class="input-group">
                <label for="password">รหัสผ่าน</label>
                <div class="relative">
                    <input type="password" id="password" name="password" placeholder="กรอก รหัสผ่าน">
                    <button type="button" class="password-toggle" onclick="togglePasswordVisibility()">
                        <i id="passwordToggleIcon" class="fas fa-eye-slash"></i>
                    </button>
                </div>
            </div>
            <div class="button-group">
                <button type="button" class="cancel-btn" onclick="window.location.href='/'">ยกเลิก</button>
                <button type="submit" class="login-btn">เข้าสู่ระบบ</button>
            </div>
            <p class="register-link">หากคุณยังไม่มีบัญชีผู้ใช้ <a href="form_register">สร้างบัญชี</a></p>
        </div>
    </form>

    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const passwordToggleIcon = document.getElementById('passwordToggleIcon');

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

        // Rest of the existing login submission script remains the same
        document.addEventListener("DOMContentLoaded", function () {
            let form = document.querySelector("form");

            form.addEventListener("submit", function (event) {
                event.preventDefault();

                let formData = new FormData(form);

                fetch(form.action, {
                    method: form.method,
                    body: formData,
                    headers: {
                        "X-CSRF-TOKEN": document.querySelector('input[name="_token"]').value,
                        "Accept": "application/json"
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === "success") {
                        Swal.fire({
                            title: 'กำลังเข้าสู่ระบบ...',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            didOpen: () => {
                                const scrollY = window.scrollY;
                                document.documentElement.style.position = 'fixed';
                                document.documentElement.style.top = `-${scrollY}px`;
                                document.documentElement.style.width = '100%';

                                document.body.style.position = 'fixed';
                                document.body.style.top = `-${scrollY}px`;
                                document.body.style.width = '100%';

                                document.body.dataset.scrollY = scrollY;
                                Swal.showLoading();
                            },
                            willClose: () => {
                                const scrollY = parseInt(document.body.dataset.scrollY || '0');
                                document.documentElement.style.position = '';
                                document.documentElement.style.top = '';
                                document.documentElement.style.width = '';

                                document.body.style.position = '';
                                document.body.style.top = '';
                                document.body.style.width = '';

                                window.scrollTo(0, scrollY);
                            }
                        });

                        setTimeout(() => {
                            window.location.href = data.redirect;
                        }, 1000);
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'เข้าสู่ระบบไม่สำเร็จ',
                            text: 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง',
                            confirmButtonText: 'ลองใหม่',
                            confirmButtonColor: '#ef4444'
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'เกิดข้อผิดพลาด',
                        text: 'ไม่สามารถเข้าสู่ระบบได้ในขณะนี้'
                    });
                    console.error("❌ Error:", error);
                });
            });
        });
    </script>
</body>
</html>
