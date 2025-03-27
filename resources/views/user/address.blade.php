
<?php
$user = Auth::user();
$location_user = DB::table('Location')
   ->where('idAccount', $user->idAccount)
   ->get();
   ?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ที่อยู่จัดส่งของคุณ</title>
    <style>
        body {
            background: url("{{ asset('storage/uploads/main.jpg') }}") no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding-top: 50px;
            margin: 0;
        }

        .container {
            max-width: 600px;
            margin: 20px auto;
            padding: 30px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.25);
            text-align: center;
            color: #fff;
        }

        .title {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .subtitle {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        .address-list {
            margin-bottom: 20px;
            text-align: left;
        }

        .address-item {
            background-color: rgba(255, 255, 255, 0.3);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            color: #000;
            position: relative;
        }

        .address-item p {
            margin: 5px 0;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .edit-btn, .delete-btn {
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            color: white;
        }

        .edit-btn {
            background-color: #facc15;
            color: #000;
        }

        .delete-btn {
            background-color: #dc2626;
        }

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

        .save-btn {
            background: #facc15;
            color: #111;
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
            background: #eab308;
        }

        .back-btn {
            display: block;
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 12px;
            border-radius: 8px;
            font-size: 16px;
            text-decoration: none;
            text-align: center;
            margin-top: 20px;
            border: 1px solid white;
        }

        .back-btn:hover {
            background: rgba(255,255,255,0.3);
        }

        .add-btn {
            background: #28a745;
            color: white;
            padding: 12px;
            border-radius: 8px;
            font-size: 16px;
            width: 100%;
            cursor: pointer;
            transition: 0.3s;
        }

        .add-btn:hover {
            background: #218838;
        }

        .fixed {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: rgba(0, 0, 0, 0.6);
        }

        .hidden {
            display: none;
        }

        .bg-white {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            color: white;
            width: 80%;
            max-width: 500px;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

       .modal-form {
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(10px);
    border-radius: 10px;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
    width: 100%;
    max-width: 500px;
    color: #fff;
    padding: 20px 70px; /* เพิ่ม padding ซ้าย-ขวาให้ชัดเจน */
}
.modal-form input {
    background-color: rgba(255, 255, 255, 0.8);
    color: #111;
}

    </style>
</head>
<body>
<div class="container">
    <h2 class="title">📍 ที่อยู่จัดส่งของคุณ</h2>
    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif
    <form method="POST">
        @csrf
        <h3 class="subtitle">ที่อยู่ที่บันทึกไว้แล้ว</h3>
        <div class="address-list">
            @foreach($location_user as $address)
                <div class="address-item">
                    <p><strong>ที่อยู่:</strong> {{ $address->location }}</p>
                    <p><strong>ชื่อผู้รับ:</strong> {{ $address->name }}</p>
                    <p><strong>เบอร์โทรผู้รับ:</strong> {{ $address->phonenumber }}</p>
                    <div class="action-buttons">
                        <button type="button" class="edit-btn"
                        onclick="openEditModal(
                            '{{ $address->idLocation }}',
                            '{{ $address->location }}',
                            '{{ $address->name }}',
                            '{{ $address->phonenumber }}'
                        )">
                        แก้ไข
                    </button>
                    
                        <button type="button" class="delete-btn" onclick="if(confirm('คุณแน่ใจว่าต้องการลบที่อยู่นี้?')) window.location.href='{{ route('user.deleteAddress', $address->idLocation) }}'">ลบ</button>
                    </div>
                </div>
            @endforeach
        </div>
        <button type="button" class="add-btn" onclick="openModal()">+ เพิ่มที่อยู่</button>
        <a href="/user/profile" class="back-btn">🔙 ย้อนกลับไปโปรไฟล์</a>
    </form>
</div>

<!-- Modal for add -->
<div id="addAddressModal" class="fixed hidden">
    <div class="modal-form">
        <h2 style="margin-top: 5%">📝 เพิ่มที่อยู่ใหม่</h2>
        <form action="{{ route('user.add_address') }}" method="POST">
            @csrf
            <label for="location">🏠 ที่อยู่:</label>
            <input type="text" name="location" id="location" required placeholder="กรอกที่อยู่ของคุณ">

            <label for="name">👤 ชื่อผู้รับ:</label>
            <input type="text" name="name" id="name" required placeholder="กรอกชื่อของคุณ">

            <label for="phone">📞 เบอร์โทรศัพท์ผู้รับ:</label>
            <input type="text" name="phone" id="phone" required placeholder="กรอกเบอร์โทรศัพท์ของคุณ">

            <button type="submit" class="save-btn">💾 บันทึกการเพิ่มที่อยู่</button>
        </form>
        <button type="button" class="back-btn" onclick="closeModal()">❌ ปิด</button>
    </div>
</div>
<!-- Modal for edit -->
<div id="editAddressModal" class="fixed hidden">
    <div class="modal-form">
        <h2 style="margin-top: 5%">✏️ แก้ไขที่อยู่</h2>
        <form action="{{ route('user.edit_address') }}" method="POST">
            @csrf
            <input type="hidden" name="idLocation" id="edit_idLocation">

            <label for="edit_location">🏠 ที่อยู่:</label>
            <input type="text" name="location" id="edit_location" required placeholder="กรอกที่อยู่ของคุณ">

            <label for="edit_name">👤 ชื่อผู้รับ:</label>
            <input type="text" name="name" id="edit_name" required placeholder="กรอกชื่อของคุณ">

            <label for="edit_phone">📞 เบอร์โทรศัพท์ผู้รับ:</label>
            <input type="text" name="phonenumber" id="edit_phone" required placeholder="กรอกเบอร์โทรศัพท์ของคุณ">

            <button type="submit" class="save-btn">💾 บันทึกการแก้ไขที่อยู่</button>
        </form>
        <button type="button" class="back-btn" onclick="closeEditModal()">❌ ย้อนกลับ</button>
    </div>
</div>


<script>
    function openModal() {
        document.getElementById('addAddressModal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('addAddressModal').classList.add('hidden');
    }




    function openEditModal(id, location, name, phone) {
        // ใส่ข้อมูลเดิมลงในฟอร์มแก้ไข
        document.getElementById('edit_idLocation').value = id;
        document.getElementById('edit_location').value = location;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_phone').value = phone;

        // แสดง Modal
        document.getElementById('editAddressModal').classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('editAddressModal').classList.add('hidden');
    }

    function clearAddForm() {
        document.getElementById('location').value = location;
        document.getElementById('name').value = name;
        document.getElementById('phonenumber').value = phonenumber;
    }
</script>
</body>
</html>
