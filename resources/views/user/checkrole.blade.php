@php


    
$user = Auth::user();

$listchef = DB::table('Chef')
    ->where('idAccount', $user->idAccount)
    ->select('idChef', 'name', 'pic_idcard', 'pic_certificate', 'status', 'description_status')
    ->get();

$listshop = DB::table('Shop')
    ->where('idAccount', $user->idAccount)
    ->select('idShop', 'name', 'logo', 'pic_idcard', 'pic_dbd', 'status', 'description_status')
    ->get();

$liststudio = DB::table('Studio')
    ->where('idAccount', $user->idAccount)
    ->select('idtable1', 'name', 'pic_idcard', 'pic_dbd', 'status', 'description_status')
    ->get();
@endphp

<style>
/* ปรับให้ทุกอย่างอยู่ตรงกลาง */
.container {
    max-width: 1100px;
    margin: auto;
    padding: 20px;
    text-align: center;
}

/* ปรับแต่งปุ่ม Role */
.role-btn {
    background: #2563EB;
    color: white;
    padding: 12px 20px;
    border-radius: 6px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    border: 2px solid #1E40AF;
    transition: background 0.3s ease;
}

.role-btn:hover, .role-btn.active {
    background: #1E40AF;
}

/* ฟิลเตอร์สถานะ */
.filter-container {
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: 16px;
}

.filter-dropdown {
    border: 2px solid #2563EB;
    padding: 8px 12px;
    font-size: 16px;
    border-radius: 6px;
}

/* ซ่อนตารางที่ไม่ได้เลือก */
.hidden {
    display: none !important;
}

/* ป้ายสถานะ */
.status {
    display: inline-block;
    padding: 8px 14px;
    border-radius: 20px;
    font-weight: bold;
    text-transform: capitalize;
    font-size: 16px;
    min-width: 120px;
    text-align: center;
}

/* สีพื้นหลังของสถานะ */
.status-pending {
    background-color: #facc15;
    color: #fff;
}

.status-approved {
    background-color: #10b981;
    color: #fff;
}

.status-rejected {
    background-color: #ef4444;
    color: #fff;
}

/* ปรับแต่งตาราง */
.table-container {
    background: white;
    border-radius: 12px;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
    padding: 0;  /* เอา padding ออก เพื่อให้พอดีกับตาราง */
    margin: 20px auto;
    overflow-x: auto;
    display: inline-block; /* ให้ขนาดปรับตามตาราง */
}

.table {
    width: 100%;
    border-collapse: collapse;
    border-radius: 8px;
    overflow: hidden;
    margin: 5%
}

/* หัวตาราง */
thead tr {
    background-color: #2563EB;
    color: white;
    font-weight: bold;
    font-size: 18px;
}

/* ขอบมนสำหรับหัวตาราง */
thead th:first-child {
    border-top-left-radius: 8px;
}
thead th:last-child {
    border-top-right-radius: 8px;
}

/* กำหนดสีของตาราง */
tbody tr {
    background-color: #f9fafb;
    transition: background-color 0.3s ease;
    font-size: 16px;
}

/* แสดงสีแตกต่างเมื่อ hover */
tbody tr:hover {
    background-color: #E3F2FD;
}

/* ขอบตาราง */
th, td {
    padding: 16px 20px;
    border-bottom: 1px solid #ddd;
    text-align: center;
}

/* ปุ่มตรวจสอบ */
.check-btn {
    background-color: #2563EB;
    color: white;
    padding: 10px 16px;
    border-radius: 6px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    border: 2px solid #1D4ED8;
    transition: background 0.3s ease;
}

.check-btn:hover {
    background-color: #1D4ED8;
}


    </style>

<div class="container">
    <h1 class="text-3xl font-bold mb-6 text-center text-gray-800">🔍 ตรวจสอบสถานะการสมัคร</h1>

    {{-- 🔹 ปุ่มเลือก Role --}}
    <div class="flex justify-center gap-4 mb-4">
        <button class="role-btn active" onclick="showTable('chef')">Chef</button>
        <button class="role-btn" onclick="showTable('shop')">Shop</button>
        <button class="role-btn" onclick="showTable('studio')">Studio</button>
    </div>

    {{-- 🔹 ฟิลเตอร์สถานะ --}}
    <div class="filter-container">
        <label class="mr-2 font-semibold text-lg">กรองสถานะ:</label>
        <select id="statusFilter" class="filter-dropdown" onchange="filterStatus()">
            <option value="all">ทั้งหมด</option>
            <option value="pending">Pending</option>
            <option value="approved">Complete</option>
            <option value="rejected">Decline</option>
        </select>
    </div>

    {{-- 🔹 ตาราง Chef --}}
    <div id="table-chef" class="table-container">
        <h2>Chef</h2>
        <table class="w-full">
            <thead>
                <tr>
                    <th>id</th>
                    <th>ชื่อ</th>
                    <th>สถานะ</th>
                    <th>คำอธิบาย</th>
                    <th>ตรวจสอบ</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($listchef as $chef)
                    <tr class="request-row" data-status="{{ strtolower($chef->status) }}">
                        <td>{{ $chef->idChef }}</td>
                        <td>{{ $chef->name }}</td>
                        <td><span class="status status-{{ strtolower($chef->status) }}">{{ ucfirst($chef->status) }}</span></td>
                        <td>{{ $chef->description_status }}</td>
                        <td><button class="check-btn">🔍 ตรวจสอบ</button></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- 🔹 ตาราง Shop --}}
    <div id="table-shop" class="table-container hidden">
        <h2>Shop</h2>
        <table class="w-full">
            <thead>
                <tr>
                    <th>id</th>
                    <th>ชื่อ</th>
                    <th>สถานะ</th>
                    <th>คำอธิบาย</th>
                    <th>ตรวจสอบ</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($listshop as $shop)
                    <tr class="request-row" data-status="{{ strtolower($shop->status) }}">
                        <td>{{ $shop->idShop }}</td>
                        <td>{{ $shop->name }}</td>
                        <td><span class="status status-{{ strtolower($shop->status) }}">{{ ucfirst($shop->status) }}</span></td>
                        <td>{{ $shop->description_status }}</td>
                        <td><button class="check-btn">🔍 ตรวจสอบ</button></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- 🔹 ตาราง Studio --}}
    <div id="table-studio" class="table-container hidden">
        <h2>Studio</h2>
        <table class="w-full">
            <thead>
                <tr>
                    <th>id</th>
                    <th>ชื่อ</th>
                    <th>สถานะ</th>
                    <th>คำอธิบาย</th>
                    <th>ตรวจสอบ</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($liststudio as $studio)
                    <tr class="request-row" data-status="{{ strtolower($studio->status) }}">
                        <td>{{ $studio->idtable1 }}</td>
                        <td>{{ $studio->name }}</td>
                        <td><span class="status status-{{ strtolower($studio->status) }}">{{ ucfirst($studio->status) }}</span></td>
                        <td>{{ $studio->description_status }}</td>
                        <td><button class="check-btn">🔍 ตรวจสอบ</button></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>



{{-- 🔹 JavaScript ควบคุมการแสดงตาราง --}}
<script>
 function showTable(role) {
    // ซ่อนทุกตาราง
    document.getElementById('table-chef').classList.add('hidden');
    document.getElementById('table-shop').classList.add('hidden');
    document.getElementById('table-studio').classList.add('hidden');

    // แสดงตารางที่เลือก
    document.getElementById(`table-${role}`).classList.remove('hidden');

    // เปลี่ยนสถานะปุ่มที่เลือก
    document.querySelectorAll('.role-btn').forEach(btn => btn.classList.remove('active'));
    document.querySelector(`[onclick="showTable('${role}')"]`).classList.add('active');

    // รีเซ็ตฟิลเตอร์สถานะ
    document.getElementById("statusFilter").value = "all";

    // กรองสถานะใหม่
    filterStatus();
}

function filterStatus() {
    let status = document.getElementById("statusFilter").value;

    // ตรวจสอบว่าตารางไหนกำลังแสดงอยู่ (Role ไหนกำลังเปิด)
    let visibleTable = document.querySelector(".table-container:not(.hidden)");

    if (visibleTable) {
        visibleTable.querySelectorAll(".request-row").forEach(row => {
            let rowStatus = row.getAttribute("data-status");

            if (status === "all" || rowStatus === status) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        });
    }
}


</script>
