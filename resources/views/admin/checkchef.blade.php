<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            background-color: #fefaf6;
            color: #333;
        }

        .topbar {
            background-color: #7D2D2D;
            color: white;
            padding: 15px 0;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .container {
            max-width: 800px;
            margin: 30px auto;
            background-color: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        .back-btn {
            font-size: 16px;
            margin-bottom: 20px;
            cursor: pointer;
            display: inline-block;
            color: #7D2D2D;
            font-weight: bold;
            transition: color 0.3s ease;
        }

        .back-btn:hover {
            color: #a63a3a;
        }

        .profile-section {
            display: flex;
            gap: 20px;
            margin-bottom: 25px;
        }

        .profile-pic {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #7D2D2D;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }

        .info-box {
            background-color: #f1f1f1;
            padding: 10px 15px;
            border-radius: 8px;
            display: inline-block;
            min-width: 200px;
        }

        .image-section {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 25px;
            justify-content: center;
        }

        .image-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 180px;
        }

        .image-label {
            font-weight: bold;
            margin-bottom: 8px;
        }

        .image-item img {
            width: 180px;
            height: 180px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            border: 2px solid #ccc;
        }

        .image-box {
            width: 180px;
            height: 180px;
            background-color: #e4dcdc;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-weight: bold;
            box-shadow: inset 0 0 8px rgba(0,0,0,0.1);
        }

        textarea {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            resize: none;
            font-family: inherit;
            box-shadow: inset 0 1px 4px rgba(0,0,0,0.05);
        }

        select {
            padding: 10px 15px;
            font-size: 16px;
            border-radius: 8px;
            border: 1px solid #ccc;
            background-color: #fff;
            margin-top: 10px;
        }

        .btn-group {
            margin-top: 30px;
            display: flex;
            justify-content: center;
            gap: 20px;
        }

        .btn {
            padding: 12px 25px;
            border-radius: 10px;
            font-size: 16px;
            border: none;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.2s ease;
        }

        .approve-btn {
            background-color: #2e8b57;
            color: white;
        }

        .approve-btn:hover {
            background-color: #276e49;
            transform: scale(1.03);
        }

        .delete-btn {
            background-color: #b22222;
            color: white;
        }

        .delete-btn:hover {
            background-color: #8b1a1a;
            transform: scale(1.03);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="back-btn" onclick="location.href='/admin/confirmchef'">← ย้อนกลับ</div>

        <div class="profile-section">
            <img src="{{ asset($dataUser->picture) }}" alt="Profile" class="profile-pic">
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

        <div class="image-section">
        <div class="image-item">
                <div class="image-label">ID Card</div>
                <img src="{{ asset($dataChef->pic_idcard) }}" alt="ID Card">
            </div>
            <div class="image-item">
                <div class="image-label">Certificate</div>
                <img src="{{ asset($dataChef->pic_certificate) }}" alt="Certificate">
            </div>
        </div>

        <form action="{{ route('admin.updateChefStatus', ['idChef' => $dataChef->idChef, 'idAccount' => $dataUser->idAccount]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group" style="margin-top: 30px;">
                <label>คำอธิบาย</label>
                <textarea name="description_status" rows="3"></textarea>
            </div> 

            <div class="form-group">
                <label>เลือกสถานะ</label><br>
                <select id="status" name="status">
                    <option value="complete">ผ่านการตรวจสอบ</option>
                    <option value="decline">ไม่ผ่าน</option>
                </select>
            </div>

            <div class="form-group">
                <input type="hidden" name="idAdmin" value="{{ auth()->id() }}" class="form-control">           
            </div>

            <div class="btn-group">
                <button type="submit" class="btn approve-btn">ยืนยัน</button>
            </div>
        </form>
    </div>
</body>
</html>
