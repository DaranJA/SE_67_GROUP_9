<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop Management</title>
    <style>
        body {
            display: flex;
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f8f1e5;
        }
        .sidebar {
            width: 250px;
            background-color: #7D2D2D;
            color: white;
            display: flex;
            flex-direction: column;
            padding: 20px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
        }
        .sidebar h2 {
            margin-bottom: 15px;
            font-size: 20px;
        }
        .sidebar button {
            background: none;
            border: none;
            color: white;
            padding: 15px;
            text-align: left;
            font-size: 16px;
            cursor: pointer;
            width: 100%;
            display: block;
        }
        .sidebar button:hover {
            background-color: #9B3B3B;
        }
        .content {
            flex-grow: 1;
            padding: 20px;
            margin-left: 270px;
            width: calc(100% - 270px);
        }
        .topbar {
            background-color: #7D2D2D;
            color: white;
            padding: 10px;
            display: flex;
            align-items: center;
            border-radius: 8px;
        }
        .search-bar {
            flex-grow: 1;
            padding: 8px;
            margin-left: 10px;
            border: none;
            border-radius: 5px;
        }
        .table-container {
            margin-top: 20px;
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            border-radius: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #7D2D2D;
            color: white;
        }
        .action-btn {
            border: none;
            padding: 5px 10px;
            cursor: pointer;
            border-radius: 5px;
        }
        .check-btn {
            background-color: brown;
            color: white;
        }
        .approve-btn {
            background-color: green;
            color: white;
        }
        .delete-btn {
            background-color: darkred;
            color: white;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>รายชื่อคำขอเป็นร้านค้า</h2>
        <button onclick="location.href='home'">กลับหน้าหลัก</button>
    </div>
    <div class="content">
        <div class="topbar">
            <input type="text" class="search-bar" placeholder="Search">
        </div>
        <div class="table-container">
            <table>
                <tr>
                    <th>idShop</th>
                    <th>name</th>
                    <th>logo</th>
                    <th>pic_idcard</th>
                    <th>pic_dbd</th>
                    <th>status</th>
                    <th>description_status</th>
                    <th>ตรวจสอบ</th>
                    <th>ยืนยัน</th>
                    <th>ลบ</th>
                </tr>
                @foreach ($dataShop['Shop'] as $shop)
                <tr>
                    <td>{{ $shop['idShop'] }}</td>
                    <td>{{ $shop['name'] }}</td>
                    <td>{{ $shop['logo'] }}</td>
                    <td>{{ $shop['pic_idcard'] }}</td>
                    <td>{{ $shop['pic_dbd'] }}</td>
                    <td>{{ $shop['status'] }}</td>
                    <td>{{ $shop['description_status'] }}</td>
                    <td><button class="action-btn" onclick="location.href='checkstudio'">ตรวจสอบ</button></td>
                    <td><button class="action-btn">ยืนยัน</button></td>
                    <td><button class="action-btn">ลบ</button></td>
                </tr>
                @endforeach
            </table>
        </div>
    </div>
</body>
</html>
