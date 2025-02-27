<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body {
            display: flex;
            font-family: Arial, sans-serif;
            margin: 0;
        }
        .sidebar {
            width: 250px;
            background-color: #7D2D2D;
            color: white;
            display: flex;
            flex-direction: column;
            padding: 20px;
            height: 100vh;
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
        }
        .sidebar button:hover {
            background-color: #9B3B3B;
        }
        .content {
            flex-grow: 1;
            padding: 20px;
        }
        .topbar {
            background-color: #7D2D2D;
            color: white;
            padding: 10px;
            display: flex;
            align-items: center;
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
        }
        table {
            width: 100%;
            border-collapse: collapse;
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
            background-color: #7D2D2D;
            color: white;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
        }
        .action-btn:hover {
            background-color: #9B3B3B;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <button>บัญชีของฉัน</button>
        <button onclick="location.href='chefmanage'">ระบบจัดการเซฟ</button>
        <button onclick="location.href='shopmanage'">ระบบจัดการร้านค้า</button>
        <button onclick="location.href='studiomanage'">ระบบจัดการสตูดิโอ</button>
    </div>
    <div class="content">
        <div class="topbar">
            <input type="text" class="search-bar" placeholder="Search">
        </div>
        <div class="table-container">
            <table>
                <tr>
                    <th>idAccount</th>    
                    <th>username</th>
                    <th>phonenumber</th>
                    <th>email</th>
                    <th>password</th>
                    <th>fname</th>
                    <th>lname</th>
                    <th>picture</th>
                    <th>description</th>
                    <th>แก้ไข</th>
                    <th>ลบ</th>
                </tr>
                @foreach ($dataUser['Account'] as $user)
                <tr>
                    <td>{{ $user['idAccount'] }}</td>
                    <td>{{ $user['username'] }}</td>
                    <td>{{ $user['phonenumber'] }}</td>
                    <td>{{ $user['email'] }}</td>
                    <td>{{ $user['password'] }}</td>
                    <td>{{ $user['fname'] }}</td>
                    <td>{{ $user['lname'] }}</td>
                    <td>{{ $user['picture'] }}</td>
                    <td>{{ $user['description'] }}</td>
                    <td><button class="action-btn">แก้ไข</button></td>
                    <td><button class="action-btn" onclick='return confirm(\"คุณแน่ใจหรือไม่ว่าต้องการลบรายชื่อนี้?\");>ลบ</button></td>
                </tr>
                @endforeach
            </table>
        </div>
    </div>
</body>
</html>
