@php

$user = Auth::user();

$listchef = DB::table('Chef')
    ->leftJoin('Account', 'Chef.idAdmin', '=', 'Account.idAccount')
    ->where('Chef.idAccount', $user->idAccount)
    ->select(
        'Chef.idChef',
        'Chef.name',
        'Chef.pic_idcard',
        'Chef.pic_certificate',
        'Chef.status',
        'Chef.description_status',
        'Account.username as admin_name'
    )
    ->get();
    

$listshop = DB::table('Shop')
    ->leftJoin('Account', 'Shop.idAdmin', '=', 'Account.idAccount')
    ->where('Shop.idAccount', $user->idAccount)
    ->select(
        'Shop.idShop',
        'Shop.name',
        'Shop.logo',
        'Shop.pic_idcard',
        'Shop.pic_dbd',
        'Shop.status',
        'Shop.description_status',
        'Account.username as admin_name'
    )
    ->get();

$liststudio = DB::table('Studio')
    ->leftJoin('Account', 'Studio.idAdmin', '=', 'Account.idAccount')
    ->where('Studio.idAccount', $user->idAccount)
    ->select(
        'Studio.idtable1',
        'Studio.name',
        'Studio.pic_idcard',
        'Studio.pic_dbd',
        'Studio.status',
        'Studio.description_status',
        'Account.username as admin_name'
    )
    ->get();
@endphp

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ตรวจสอบสถานะการสมัคร</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: url("{{ asset('storage/uploads/main.jpg') }}") no-repeat center center fixed;
            background-size: cover;
    font-family: 'Arial', sans-serif;
    background-color: #ecf4fb;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    padding: 20px;
}

.form-container {
    background: rgba(255, 255, 255, 0.8); /* ใส 80% */
    backdrop-filter: blur(10px);          /* เบลอพื้นหลังเล็กน้อย */
    border-radius: 20px;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
    padding: 30px;
    width: 100%;
    max-width: 1000px;
    text-align: center;
    position: relative;
    border: 1px solid rgba(255,255,255,0.3);
}
.table-container {
    background: rgba(255, 255, 255, 0.8); /* ใส 80% */
    backdrop-filter: blur(10px);     
    background: white;
    border-radius: 16px;
    box-shadow: 0px 6px 16px rgba(0, 0, 0, 0.08);
    overflow-x: auto;
    margin-top: 20px;
}
        .role-buttons { display: flex; justify-content: center; gap: 15px; margin-bottom: 20px; }
        .role-btn {
            background: #2563EB;
            color: white;
            padding: 12px 20px;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            border: 2px solid #1E40AF;
            transition: all 0.3s ease;
        }
        .role-btn:hover, .role-btn.active {
            background: #1E40AF;
            transform: scale(1.05);
        }
        .filter-container {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 20px;
        }
        .filter-dropdown {
            border: 2px solid #2563EB;
            padding: 8px 12px;
            font-size: 16px;
            border-radius: 6px;
        
       
        }
        .table {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
            font-size: 16px;
        }
        thead tr { background-color: #2563EB; color: white; }
        tbody tr:hover { background-color: #E3F2FD; }
        th, td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        .status {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 20px;
            font-weight: bold;
            text-transform: capitalize;
        }
        .status-pending { background-color: #facc15; color: #fff; }
        .status-complete { background-color: #10b981; color: #fff; }
        .status-decline { background-color: #ef4444; color: #fff; }
        .hidden { display: none !important; }
        .check-btn {
            background-color: #2563EB;
            color: white;
            padding: 10px 16px;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        .check-btn:hover { background-color: #1D4ED8; }
        #requestModal {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.6);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }
        #requestModal.show { display: flex; }
        .modal-content {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(8px);
    border-radius: 16px;
    padding: 30px;
    max-width: 800px;
    width: 100%;
    box-shadow: 0 0 30px rgba(0,0,0,0.25);
    position: relative;
    border: 1px solid rgba(255,255,255,0.3);
}
        .modal-content table {
    width: 100%; /* 👈 เต็มขอบ modal */
    border-collapse: collapse;
    border-radius: 12px;
    overflow: hidden; /* 👈 ป้องกันส่วนเกินล้นมุมมน */
}
.modal-content th,
.modal-content td {
    border: 1px solid #ddd;
    padding: 12px;
    text-align: center;
}

.modal-content thead {
    background-color: #2563EB;
    color: white;
}

.modal-content tbody {
    background-color: #fff;
}
        .close-btn {
            position: absolute;
            top: 15px;
            right: 15px;
            font-size: 24px;
            cursor: pointer;
            color: #888;
        }
        .close-btn:hover { color: red; }
        .image-gallery {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
        }
        .image-item {
            text-align: center;
            max-width: 200px;
        }
        .image-item img {
            max-width: 100%;
            max-height: 250px;
            object-fit: contain;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .image-gallery {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 30px;
    margin-top: 20px;
}

.form-container {
    position: relative; /* ✅ เพิ่มเพื่อให้ absolute ภายในทำงาน */
}

.image-item {
    text-align: center;
    max-width: 200px;
    flex: 1 1 200px;
}

.image-item img {
    width: 100%;
    height: auto;
    max-height: 250px;
    object-fit: contain;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    border: 1px solid #ddd;
}
.back-button {
    position: absolute;
    top: 16px;
    left: 16px;
    padding: 10px 20px;
    font-size: 16px;
    font-weight: bold;
    background-color: #1f2937;
    color: white;
    border-radius: 9999px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    cursor: pointer;
}

    </style>

<script>
    function showTable(role) {
        document.querySelectorAll('.table-container').forEach(el => el.classList.add('hidden'));
        document.getElementById(`table-${role}`).classList.remove('hidden');
        document.querySelectorAll('.role-btn').forEach(btn => btn.classList.remove('active'));
        document.querySelector(`[onclick="showTable('${role}')"]`).classList.add('active');
        document.getElementById("statusFilter").value = "all";
        filterStatus();
    }
    
    function filterStatus() {
        let status = document.getElementById("statusFilter").value;
        document.querySelectorAll(".table-container:not(.hidden) .request-row").forEach(row => {
            let rowStatus = row.getAttribute("data-status");
            row.style.display = (status === "all" || rowStatus === status) ? "" : "none";
        });
    }
    
    function showRequestModal(data) {
        document.getElementById('modal-id').textContent = data.id;
        document.getElementById('modal-name').textContent = data.name;
        document.getElementById('modal-status').textContent = data.status;
        document.getElementById('modal-desc').textContent = data.desc;
        document.getElementById('modal-admin').textContent = data.admin;
    
        document.getElementById('modal-pic-idcard').src = data.idcard || '';
        document.getElementById('modal-pic-cert').src = data.cert || '';
        document.getElementById('modal-pic-logo').src = data.logo || '';
    
        // ✅ เฉพาะ shop ที่มี logo เท่านั้น
        const logoWrapper = document.getElementById('logo-wrapper');
        const logoImage = document.getElementById('modal-pic-logo');
    
        if (data.logo) {
            logoImage.src = data.logo;
            logoWrapper.classList.remove('hidden');
        } else {
            logoWrapper.classList.add('hidden');
        }
    
        const modal = document.getElementById('requestModal');
    modal.classList.remove('hidden');
    modal.classList.add('show');
    }
    
    function closeRequestModal() {
        document.getElementById('requestModal').classList.remove('show');
    }
    </script>
</head>
<body>
<div class="form-container">
    <button onclick="window.location.href='{{ route('user.index') }}'" 
    class="back-button">
    🔙 กลับ
</button>


            <h1 class="text-3xl font-bold mb-6 text-gray-800">🔍 ตรวจสอบสถานะการสมัคร</h1>
           
            <div class="role-buttons">
                <button class="role-btn active" onclick="showTable('chef')">Chef</button>
                <button class="role-btn" onclick="showTable('shop')">Shop</button>
                <button class="role-btn" onclick="showTable('studio')">Studio</button>
            </div>

            <div class="filter-container">
                <label class="mr-2 font-semibold text-lg">กรองสถานะ:</label>
                <select id="statusFilter" class="filter-dropdown" onchange="filterStatus()">
                    <option value="all">ทั้งหมด</option>
                    <option value="pending">Pending</option>
                    <option value="complete">Complete</option>
                    <option value="decline">Decline</option>
                </select>
            </div>

            
            <div id="table-shop" class="table-container hidden">
                <h2>Shop</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>id</th>
                    <th>ชื่อ</th>
                    <th>สถานะ</th>
                    <th>คำอธิบาย</th>
                    <th>ตรวจสอบ</th>
                </tr>
            </thead>
            <tbody id="shop-body">
                @foreach ($listshop as $shop)
                    <tr class="request-row" data-status="{{ strtolower($shop->status) }}">
                        <td>{{ $shop->idShop }}</td>
                        <td>{{ $shop->name }}</td>
                        <td>
                            <span class="status status-{{ strtolower($shop->status) }}">
                                {{ ucfirst($shop->status) }}
                            </span>
                        </td>
                        <td>{{ $shop->description_status }}</td>
                        <td>
                            @php
                                $data = [
                                    'id' => $shop->idShop,
                                    'name' => $shop->name,
                                    'status' => $shop->status,
                                    'desc' => $shop->description_status,
                                    'admin' => $shop->admin_name ?? '-',
                                    'idcard' => asset($shop->pic_idcard),
                                    'cert' => asset($shop->pic_dbd),
                                    'logo' => asset($shop->logo)
                                ];
                            @endphp

                            <button class="check-btn"
                                onclick="showRequestModal({!! htmlspecialchars(json_encode($data), ENT_QUOTES, 'UTF-8') !!})">
                                🔍 ตรวจสอบ
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>


        <div id="table-chef" class="table-container ">
            <h2>Chef</h2>
            <table class="table">
                <thead>
                    <tr>
                        <th>id</th>
                        <th>ชื่อ</th>
                        <th>สถานะ</th>
                        <th>คำอธิบาย</th>
                        <th>ตรวจสอบ</th>
                    </tr>
                </thead>
                <tbody id="chef-body">

                    @foreach ($listchef as $chef)
                        <tr class="request-row" data-status="{{ strtolower($chef->status) }}">
                            <td>{{ $chef->idChef }}</td>
                            <td>{{ $chef->name }}</td>
                            <td>
                                <span class="status status-{{ strtolower($chef->status) }}">
                                    {{ ucfirst($chef->status) }}
                                </span>
                            </td>
                            <td>{{ $chef->description_status }}</td>
                            <td>
                                @php
                                    $data = [
                                        "id" => $chef->idChef,
                                        "name" => $chef->name,
                                        "status" => $chef->status,
                                        "desc" => $chef->description_status,
                                        "admin" => $chef->admin_name ?? "-",
                                        "idcard" => asset($chef->pic_idcard),
                                        "cert" => asset($chef->pic_certificate)
                                    ];
                                @endphp

                                <button class="check-btn"
                                    onclick="showRequestModal({!! htmlspecialchars(json_encode($data), ENT_QUOTES, 'UTF-8') !!})">
                                    🔍 ตรวจสอบ
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>


            <div id="table-studio" class="table-container hidden">
                <h2>Studio</h2>
                <table class="table">
                    <thead>
                        <tr><th>id</th><th>ชื่อ</th><th>สถานะ</th><th>คำอธิบาย</th><th>ตรวจสอบ</th></tr>
                    </thead>
                    <tbody id="studio-body">
                        @foreach ($liststudio as $studio)
                        <tr class="request-row" data-status="{{ strtolower($studio->status) }}">
                            <td>{{ $studio->idtable1 }}</td>
                            <td>{{ $studio->name }}</td>
                            <td><span class="status status-{{ strtolower($studio->status) }}">{{ ucfirst($studio->status) }}</span></td>
                            <td>{{ $studio->description_status }}</td>
                            <td>
                                @php
                                $data = [
                                    "id" => $studio->idtable1,
                                    "name" => $studio->name,
                                    "status" => $studio->status,
                                    "desc" => $studio->description_status,
                                    "admin" => $studio->admin_name ?? "-",
                                    "idcard" => asset($studio->pic_idcard),
                                    "cert" => asset($studio->pic_dbd),
                                
                                ];
                            @endphp
                            
                            <button class="check-btn"
                                onclick="showRequestModal({!! htmlspecialchars(json_encode($data), ENT_QUOTES, 'UTF-8') !!})">
                                🔍 ตรวจสอบ
                            </button>
                            
                                
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                
            </div>

            <!-- ✅ MODAL รายละเอียดคำขอ -->
        <div id="requestModal" class="hidden">
            <div class="modal-content">
                <span class="close-btn" onclick="closeRequestModal()">&times;</span>

                <h2 class="text-2xl font-bold mb-6 text-center">📋 รายละเอียดคำขอ</h2>

                <table class="w-full text-base mb-6 border border-gray-300 rounded-lg overflow-hidden">
                    <thead class="bg-blue-600 text-white">
                        <tr>
                            <th class="p-3 border">รหัสคำขอ</th>
                            <th class="p-3 border">ชื่อ</th>
                            <th class="p-3 border">สถานะ</th>
                            <th class="p-3 border">คำอธิบาย</th>
                            <th class="p-3 border">ยืนยันโดย</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="text-center">
                            <td id="modal-id" class="p-3 border bg-white"></td>
                            <td id="modal-name" class="p-3 border bg-white"></td>
                            <td id="modal-status" class="p-3 border bg-white text-green-600 font-bold capitalize"></td>
                            <td id="modal-desc" class="p-3 border bg-white"></td>
                            <td id="modal-admin" class="p-3 border bg-white text-blue-700 font-semibold"></td>
                        </tr>
                    </tbody>
                </table>

                <div class="image-gallery">
                    <!-- ✅ โลโก้ (เฉพาะร้านค้าเท่านั้น) -->
                    <div id="logo-wrapper" class="image-item hidden">
                        <img id="modal-pic-logo" src="" alt="โลโก้ร้าน">
                        <p class="mt-2 text-sm font-medium">โลโก้ร้าน</p>
                    </div>

                    <!-- บัตรประชาชน -->
                    <div class="image-item">
                        <img id="modal-pic-idcard" src="" alt="บัตรประชาชน">
                        <p class="mt-2 text-sm font-medium">บัตรประชาชน</p>
                    </div>

                    <!-- ใบรับรอง -->
                    <div class="image-item">
                        <img id="modal-pic-cert" src="" alt="ใบรับรอง">
                        <p class="mt-2 text-sm font-medium">ใบรับรอง</p>
                    </div>
                </div>
    
       
            </div>
            

</div>

{{-- <button onclick="window.location.href='{{ route('user.index') }}'" 
class="fixed bottom-6 right-6 bg-gray-700 hover:bg-gray-800 text-white  rounded-full shadow-lg flex items-center gap-2 text-base z-50" style="margin-top: 2% ; margin-left: 90%; height: fit-content ; width: fit-content;; ">
🔙 <span>กลับ</span>
</button> --}}

<!-- ปุ่มกลับ (ขวาล่าง, ใหญ่, สวย) -->









</div>





</body>
</html>
