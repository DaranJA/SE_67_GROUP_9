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
            font-family: Arial, sans-serif;
        }
        body {
            background: url('background.jpg') no-repeat center center/cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-container {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 500px;
            width: 100%;
        }
        .login-container h2 {
            margin-bottom: 25px;
            font-size: 24px;
        }
        .input-group {
            margin-bottom: 20px;
            text-align: left;
        }
        .input-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .input-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }
        .button-group {
            display: flex;
            justify-content: space-between;
            margin-top: 25px;
        }
        .button-group button {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
        }
        .cancel-btn {
            background: #a00;
            color: white;
            margin-left: auto;
        }
        .login-btn {
            background: #800000;
            color: white;
        }
        .register-link {
            margin-top: 20px;
            font-size: 16px;
        }
        .register-link a {
            text-decoration: none;
            font-weight: bold;
            color: #800000;
        }
        /* Popup Modal */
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
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            width: 300px;
            position: relative;
        }
        .close {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 24px;
            font-weight: bold;
            cursor: pointer;
        }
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
