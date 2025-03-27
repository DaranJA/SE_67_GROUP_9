<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <title>เข้าสู่ระบบ</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: url("{{ asset('storage/uploads/logg.jpg') }}") no-repeat left center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-container {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            padding: 70px;
            border-radius: 20px;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.3);
            text-align: center;
            max-width: 600px;
            width: 100%;
            transition: all 0.3s ease-in-out;
            color: #f9fafb;
            font-size: 18px;
        }

        .login-container h2 {
            margin-bottom: 30px;
            font-size: 32px;
            color: #fefefe;
        }

        .input-group {
            margin-bottom: 20px;
            text-align: left;
            position: relative;
        }

        .input-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #f3f4f6;
            font-size: 15px;
        }

        .input-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
            background-color: rgba(255, 255, 255, 0.9);
            color: #111;
        }

        .password-toggle {
            position: absolute;
            right: 10px;
            top: 40px;
            cursor: pointer;
            color: #6b7280;
            background: none;
            border: none;
            z-index: 10;
            font-size: 1.2rem; /* <-- ขยายขนาดไอคอน */
        }

        .button-group {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-top: 25px;
        }

        .button-group button {
            flex: 1;
            padding: 16px 0;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 18px;
            font-weight: 600;
            white-space: nowrap;
            transition: background 0.3s, transform 0.2s;
        }

        .cancel-btn {
            background: #f3f4f6;
            color: #991b1b;
        }

        .cancel-btn:hover {
            background: #e5e7eb;
            transform: scale(1.03);
        }

        .login-btn {
            background: #991b1b;
            color: white;
        }

        .login-btn:hover {
            background: #7f1d1d;
            transform: scale(1.03);
        }

        .register-link {
            margin-top: 25px;
            font-size: 15px;
            color: #e5e7eb;
        }

        .register-link a {
            text-decoration: none;
            font-weight: bold;
            color: #facc15;
        }
    </style>
</head>
<body>
    <form method="POST" action="{{ route('login.login') }}">
        @csrf
        <div class="login-container">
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