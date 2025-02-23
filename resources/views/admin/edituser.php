<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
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
        }
        .profile-pic {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 2px solid #7D2D2D;
            display: block;
            margin: 0 auto 20px;
        }
        .form-group {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 15px;
        }
        .form-group label {
            width: 150px;
            text-align: right;
            margin-right: 10px;
            font-weight: bold;
        }
        .form-group input, .form-group textarea {
            width: 300px;
            padding: 10px;
            border: none;
            border-radius: 10px;
            background-color: #e0e0e0;
        }
        .btn-group {
            margin-top: 20px;
        }
        .btn {
            background-color: #7D2D2D;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            margin: 10px;
        }
        .btn:hover {
            background-color: #9B3B3B;
        }
    </style>
</head>
<body>
    <div class="topbar">
        <input type="text" class="search-bar" placeholder="Search">
    </div>
    <div class="container">
        <h2>แก้ไขโปรไฟล์</h2>
        <img src="profile-placeholder.png" alt="Profile Picture" class="profile-pic">
        <div class="form-group">
            <label>ชื่อผู้ใช้</label>
            <input type="text" value="เชฟเอ">
        </div>
        <div class="form-group">
            <label>เบอร์โทรศัพท์</label>
            <input type="text" value="0812345678">
        </div>
        <div class="form-group">
            <label>คำอธิบาย</label>
            <textarea rows="3">สุดยอดเชฟไฟน์ไดนิงที่มีประสบการณ์กว่า 10 ปี</textarea>
        </div>
        <div class="btn-group">
            <button class="btn" onclick="location.href='home'">ยกเลิก</button>
            <button class="btn" onclick="location.href='home'">ยืนยัน</button>
        </div>
    </div>
</body>
</html>
