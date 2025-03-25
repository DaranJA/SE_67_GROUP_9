<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ</title>
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    body {
        background: #f1f5f9;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }
    .login-container {
        background: white;
        padding: 50px;
        border-radius: 16px;
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.1);
        text-align: center;
        max-width: 600px;
        width: 100%;
        transition: all 0.3s ease-in-out;
    }
    .login-container h2 {
        margin-bottom: 30px;
        font-size: 28px;
        color: #111827;
    }
    .input-group {
        margin-bottom: 24px;
        text-align: left;
    }
    .input-group label {
        display: block;
        font-weight: bold;
        margin-bottom: 8px;
        color: #1f2937;
        font-size: 16px;
    }
    .input-group input {
        width: 100%;
        padding: 14px;
        border: 1px solid #ccc;
        border-radius: 10px;
        font-size: 16px;
    }
    .button-group {
        display: flex;
        justify-content: space-between;
        gap: 20px;
        margin-top: 25px;
    }
    .button-group button {
        flex: 1;
        padding: 14px 20px;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-size: 16px;
        transition: background 0.3s, transform 0.2s;
    }
    .cancel-btn {
        background: #ef4444;
        color: white;
    }
    .cancel-btn:hover {
        background: #dc2626;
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
        font-size: 16px;
        color: #374151;
    }
    .register-link a {
        text-decoration: none;
        font-weight: bold;
        color: #991b1b;
    }

    /* Alert styles */
    .alert-success, .alert-danger {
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

    .error-message {
        color: red;
        font-size: 14px;
        margin-top: 5px;
    }
    input.is-invalid {
        border: 2px solid red;
        background-color: #fef2f2;
    }

    /* Modal */
    .modal {
        display: none;
        position: fixed;
        z-index: 999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        justify-content: center;
        align-items: center;
    }
    .modal-content {
        background: white;
        padding: 25px;
        border-radius: 12px;
        text-align: center;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        width: 340px;
        position: relative;
    }
    .close {
        position: absolute;
        top: 10px;
        right: 15px;
        font-size: 24px;
        font-weight: bold;
        cursor: pointer;
        color: #991b1b;
    }
</style>

    </style>
</head>
<body>
    <form method="POST" action="{{ route('login.login') }}">

       
        @csrf
        <div class="login-container">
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
            <h2>เข้าสู่ระบบ</h2>
            <div class="input-group">
                <label for="username">ชื่อผู้ใช้ หรือ อีเมล</label>
                <input type="text" id="username" name="username" placeholder="กรอก ชื่อผู้ใช้ หรือ อีเมล">
            </div>
            <div class="input-group">
                <label for="password">รหัสผ่าน</label>
                <input type="password" id="password" name="password" placeholder="กรอก รหัสผ่าน">
            </div>
            <div class="button-group">
                <button type="button" class="cancel-btn">ยกเลิก</button>
                <button type="submit" class="login-btn">เข้าสู่ระบบ</button>
            </div>
            <p class="register-link">หากคุณยังไม่มีบัญชีผู้ใช้ <a href="form_register">สร้างบัญชี</a></p>
        </div>
    </form>
    
    <!-- Popup Modal -->
    <div id="popup-modal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <p id="popup-message"></p>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let form = document.querySelector("form");
            let popupModal = document.getElementById("popup-modal");
            let popupMessage = document.getElementById("popup-message");
            let closeModal = document.querySelector(".close");
    
            form.addEventListener("submit", function(event) {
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
                    console.log("Roles: ", data.roles);
                    popupMessage.innerText = data.status === "success" 
                        ? "🎉 เข้าสู่ระบบสำเร็จ!" 
                        : "❌ ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง!";
                    popupModal.style.display = "flex";
    
                    setTimeout(() => {
                        popupModal.style.display = "none";
                        if (data.status === "success") {
                           
                            window.location.href = data.redirect;
                        }
                    }, 500);
                })
                .catch(error => {
                    console.error("❌ Error:", error);
                    popupMessage.innerText = "⚠ เกิดข้อผิดพลาด โปรดลองอีกครั้ง!";
                    popupModal.style.display = "flex";
                    setTimeout(() => {
                        popupModal.style.display = "none";
                    }, 500);
                });
            });
    
            closeModal.addEventListener("click", function() {
                popupModal.style.display = "none";
            });
    
            window.addEventListener("click", function(event) {
                if (event.target === popupModal) {
                    popupModal.style.display = "none";
                }
            });
        });
    </script>
</body>
</html>
