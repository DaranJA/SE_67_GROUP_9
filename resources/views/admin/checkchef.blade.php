<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ตรวจสอบโปรไฟล์เชฟ</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f8f1e5;
            text-align: center;
        }
        .topbar {
            background-color: #7D2D2D;
            color: white;
            padding: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .search-bar {
            padding: 8px;
            width: 300px;
            border: none;
            border-radius: 20px;
        }
        .container {
            margin-top: 20px;
            width: 60%;
            margin-left: auto;
            margin-right: auto;
            text-align: left;
        }
        .back-btn {
            display: flex;
            align-items: center;
            cursor: pointer;
            color: black;
            font-size: 16px;
            margin-bottom: 10px;
        }
        .profile-section {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 20px;
        }
        .profile-pic {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 2px solid #7D2D2D;
            display: block;
            object-fit: cover;
            object-position: center;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            font-weight: bold;
        }
        .info-box {
            background-color: #e0e0e0;
            padding: 10px;
            border-radius: 10px;
            display: inline-block;
            margin-left: 10px;
        }
        .image-box {
            width: 150px;
            height: 150px;
            background-color: #d9d9d9;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-weight: bold;
            margin-top: 15px;
        }
        .btn-group {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            gap: 20px;
        }
        .btn {
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 10px;
            font-size: 16px;
        }
        .approve-btn {
            background-color: green;
            color: white;
        }
        .delete-btn {
            background-color: darkred;
            color: white;
        }
        .status-dropdown {
            margin-top: 20px;
            text-align: center;
        }
        .status-dropdown select {
            padding: 10px;
            font-size: 16px;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="back-btn" onclick="location.href='/admin/confirmchef'">← ย้อนกลับ</div>

        <div class="profile-section">
            <img src="profile-placeholder.png" alt="Profile Picture" class="profile-pic">
            <div>
                <div class="form-group">
                    <label>ชื่อ</label>
                    <span class="info-box">{{ $dataUser->fname }}</span>
                </div>
                <div class="form-group">
                    <label>นามสกุล</label>
                    <span class="info-box">{{ $dataUser->lname }}</span>
                </div>
                <div class="form-group">
                    <label>อีเมล</label>
                    <span class="info-box">{{ $dataUser->email }}</span>
                </div>
                <div class="form-group">
                    <label>เบอร์โทร</label>
                    <span class="info-box">{{ $dataUser->phonenumber }}</span>
                </div>
                <div class="form-group">
                    <label>นามปากกา</label>
                    <span class="info-box">{{ $dataChef->name }}</span>
                </div>
            </div>
        </div>

        <div class="form-group">
            <div class="image-box">{{ $dataChef->pic_idcard }}</div>
            <div class="image-box">{{ $dataChef->pic_certificate }}</div>           
        </div>

        <form action="{{ route('admin.updateChefStatus', ['idChef' => $dataChef->idChef, 'idAccount' => $dataUser->idAccount]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>คำอธิบาย</label>
                <textarea name="description_status" rows="3" class="form-control"></textarea>
            </div> 
            <div class="status-dropdown">
                <label for="status">เลือกสถานะ: </label>
                <select id="status" name="status">
                    <option value="complete">Complete</option>
                    <option value="decline">Decline</option>
                </select>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn approve-btn">Confirm</button>
            </div>
        </form>
    </div>
</body>
</html>
