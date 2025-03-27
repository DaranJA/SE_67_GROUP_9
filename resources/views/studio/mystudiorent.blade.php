@extends('layouts/navbaruser')
@section('title', 'การเช่าสตูดิโอของฉัน')
@section('content')

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body class="bg-gray-100 p-6">
<div class="container mx-auto">
    <h1 class="text-3xl text-white font-bold text-center mb-6">📅 การเช่าสตูดิโอของฉัน</h1>

    <!-- เมนูสถานะ -->
    <div class="flex justify-center mb-6">
        <a href="{{ route('chef.booking', ['status' => 'pending']) }}" 
           class="px-4 py-2 {{ $status == 'pending' ? 'bg-blue-700' : 'bg-blue-500' }} text-white rounded-lg mx-2">
           ⏳ รอการอนุมัติ
        </a>
        <a href="{{ route('chef.booking', ['status' => 'awaiting_confirmation']) }}" 
           class="px-4 py-2 {{ $status == 'awaiting_confirmation' ? 'bg-yellow-700' : 'bg-yellow-500' }} text-white rounded-lg mx-2">
           📝 รอการยืนยัน
        </a>
        <a href="{{ route('chef.booking', ['status' => 'complete']) }}" 
           class="px-4 py-2 {{ $status == 'complete' ? 'bg-green-700' : 'bg-green-500' }} text-white rounded-lg mx-2">
           ✅ ชำระเงินแล้ว
        </a>
        <a href="{{ route('chef.booking', ['status' => 'declined']) }}" 
          class="px-4 py-2 {{ isset($status) && $status == 'declined' ? 'bg-red-700' : 'bg-red-500' }} text-white rounded-lg mx-2">
           X ถูกปฏิเสธ
        </a>
    </div>

    <!-- ตารางแสดงข้อมูล -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        @if ($bookings->isEmpty())
            <p class="text-center text-gray-600">ไม่มีการจองในสถานะนี้</p>
        @else
            <table class="w-full border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="border p-2">ชื่อสตูดิโอ</th>
                        <th class="border p-2">ห้อง</th>
                        <th class="border p-2">วันที่</th>
                        <th class="border p-2">เวลา</th>
                        <th class="border p-2">ราคา</th>
                        <th class="border p-2">อุปกรณ์ที่ร้องขอ</th>
                        <th class="border p-2">สถานะ</th>
                        @if($status == 'awaiting_confirmation')
                            <th class="border p-2">การจัดการ</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bookings as $booking)
                        <tr class="border">
                            <td class="border p-2">{{ $booking->studioKitchen->studio->name }}</td>
                            <td class="border p-2">
                                {{ $booking->studioKitchen ? $booking->studioKitchen->roomname : 'ข้อมูลห้องไม่พบ' }}
                            </td>
                            <td class="border p-2">{{ $booking->date }}</td>
                            <td class="border p-2">{{ $booking->time }}</td>
                            <td class="border p-2">{{ number_format($booking->amount) }} บาท</td>
                            <td class="border p-2">
                                @foreach ($booking->requirementEquipments as $equipment)
                                    <div class="mb-2">
                                        <span class="font-medium">{{ $equipment->equipment->name }}</span>
                                        @if ($status != 'pending' && $equipment->status)    
                                            <span class="ml-2">
                                                @if($equipment->status == 'approved')
                                                    <span class="text-green-600">✅ อนุมัติ</span>
                                                @elseif($equipment->status == 'declined')
                                                    <span class="text-red-600">❌ ปฏิเสธ</span>
                                                    @if($equipment->description)
                                                        <span class="text-gray-600 ml-2">(เหตุผล: {{ $equipment->description }})</span>
                                                    @endif
                                                @endif
                                            </span>
                                        @endif
                                    </div>
                                @endforeach
                            </td>
                            <td class="border p-2">
                                @php
                                    $statusMap = [
                                        'pending' => '⏳ รอการอนุมัติ',
                                        'awaiting_confirmation' => '📝 รอผู้เช่ายืนยัน',
                                        'confirmed' => '✅ ยืนยันแล้ว',
                                        'declined' => $booking->description_status === "ยกเลิกการจอง" ? '❌ ยกเลิกการจอง' : '❌ ถูกปฏิเสธ',
                                        'complete' => '✅ ชำระเงินแล้ว'
                                    ];
                                @endphp
                                {{ $statusMap[$booking->status] ?? ucfirst($booking->status) }}
                                @if ($booking->status == 'declined' && $booking->description_status && $booking->description_status !== "ยกเลิกการจอง")
                                    <div class="text-sm text-red-600 mt-1">
                                        เหตุผล: {{ $booking->description_status }}
                                    </div>
                                @endif
                            </td>
                            @if($status == 'awaiting_confirmation')
                                <td class="border p-2">
                                    <button onclick="showPaymentSummary({{ $booking->idBook_Studio }}, '{{ $booking->studioKitchen->studio->name }}', '{{ $booking->studioKitchen->roomname }}', '{{ $booking->date }}', '{{ $booking->time }}', {{ $booking->amount }})" class="bg-green-500 text-white px-2 py-1 rounded hover:bg-green-700 transition">
                                        💰 จ่ายเงิน
                                    </button>
                                    <button onclick="cancelBooking({{ $booking->idBook_Studio }})" class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-700 transition">
                                        <span class="text-white">X</span> ยกเลิกการจอง
                                    </button>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>

<!-- Popup สรุปข้อมูลการชำระเงิน -->
<div id="payment-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
    <div class="bg-white p-6 rounded-lg shadow-lg w-96">
        <h2 class="text-lg font-semibold mb-4">📋 สรุปข้อมูลการชำระเงิน</h2>
        <div class="space-y-2">
            <p><strong>สตูดิโอ:</strong> <span id="studio-name"></span></p>
            <p><strong>ห้อง:</strong> <span id="room-name"></span></p>
            <p><strong>วันที่:</strong> <span id="booking-date"></span></p>
            <p><strong>เวลา:</strong> <span id="booking-time"></span></p>
            <p class="text-xl font-bold text-green-600">ราคารวม: <span id="total-amount"></span> บาท</p>
        </div>
        <div class="mt-6 flex justify-end space-x-2">
            <button onclick="closePaymentModal()" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-700 transition">
                <span class="text-white">X</span> ยกเลิก
            </button>
            <button onclick="confirmPayment()" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-700 transition">
                💰 ยืนยันการชำระเงิน
            </button>
        </div>
    </div>
</div>

<!-- เพิ่ม Modal สำหรับยืนยันการชำระเงิน -->
<div id="confirm-payment-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded-lg shadow-lg w-96 text-center">
        <h3 class="text-xl font-bold mb-4">ยืนยันการชำระเงิน</h3>
        <p class="mb-6">คุณยืนยันการชำระเงินใช่หรือไม่?</p>
        <div class="flex justify-center space-x-4">
            <button onclick="closeConfirmPaymentModal()" class="bg-gray-500 text-white px-4 py-2 rounded-lg">ยกเลิก</button>
            <button onclick="processPayment()" class="bg-green-500 text-white px-4 py-2 rounded-lg">ยืนยัน</button>
        </div>
    </div>
</div>

<!-- เพิ่ม Modal สำหรับแสดงผลการชำระเงิน -->
<div id="notification-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded-lg shadow-lg w-96 text-center">
        <p id="notification-message" class="text-xl mb-6"></p>
        <button onclick="closeNotificationModal()" class="bg-green-500 text-white px-6 py-2 rounded-lg hover:bg-green-600 transition">
            ตกลง
        </button>
    </div>
</div>

<!-- เพิ่ม Modal สำหรับยืนยันการยกเลิกการจอง -->
<div id="confirm-cancel-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded-lg shadow-lg w-96 text-center">
        <h3 class="text-xl font-bold mb-4">ยืนยันการยกเลิกการจอง</h3>
        <p class="mb-6">คุณต้องการยกเลิกการจองนี้หรือไม่?</p>
        <div class="flex justify-center space-x-4">
            <button onclick="closeConfirmCancelModal()" class="bg-gray-500 text-white px-4 py-2 rounded-lg">ยกเลิก</button>
            <button onclick="processCancelBooking()" class="bg-red-500 text-white px-4 py-2 rounded-lg">ยืนยัน</button>
        </div>
    </div>
</div>
<style>
    body {
        background: url("{{ asset('storage/uploads/main.jpg') }}") no-repeat center center fixed;
        background-size: cover;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .course-item {
        background-color: rgba(255, 255, 255, 0.85);
      
        border-radius: 0.75rem;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .course-item:hover {
        transform: scale(1.02);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.3);
    }

    .course-item h2,
    .course-item p,
    .course-item span {
        color: #1f2937; /* text-gray-800 */
    }

    .btn-detail {
        background-color: #dc2626; /* red-600 */
        color: white;
        padding: 10px 16px;
        border-radius: 0.5rem;
        font-weight: bold;
        transition: all 0.3s ease-in-out;
        box-shadow: 0 4px 10px rgba(220, 38, 38, 0.4);
    }

    .btn-detail:hover {
        background-color: #b91c1c;
        transform: scale(1.05);
    }

    /* ใส่ overlay ทับพื้นหลังให้ดูมืดนิดนึง */
    body::before {
        content: "";
        position: fixed;
        top: 0; left: 0;
        width: 100vw;
        height: 100vh;
        background: rgba(0, 0, 0, 0.2);
        z-index: -1;
    }
</style>
<script>
    let currentBookingId = null;
    let currentCancelBookingId = null;

    // ฟังก์ชันแสดงหน้าต่างสรุปข้อมูลการชำระเงิน
    function showPaymentSummary(bookingId, studioName, roomName, date, time, amount) {
        currentBookingId = bookingId;
        document.getElementById('studio-name').textContent = studioName;
        document.getElementById('room-name').textContent = roomName;
        document.getElementById('booking-date').textContent = date;
        document.getElementById('booking-time').textContent = time;
        document.getElementById('total-amount').textContent = amount.toLocaleString();
        document.getElementById('payment-modal').classList.remove('hidden');
    }

    // ฟังก์ชันปิดหน้าต่างสรุปข้อมูล
    function closePaymentModal() {
        document.getElementById('payment-modal').classList.add('hidden');
        currentBookingId = null;
    }

    // ฟังก์ชันยืนยันการชำระเงิน
    function confirmPayment() {
        document.getElementById('confirm-payment-modal').classList.remove('hidden');
    }

    // ฟังก์ชันปิด Modal ยืนยันการชำระเงิน
    function closeConfirmPaymentModal() {
        document.getElementById('confirm-payment-modal').classList.add('hidden');
    }

    // ฟังก์ชันแสดง Modal แจ้งเตือน
    function showNotification(message) {
        document.getElementById('notification-message').textContent = message;
        document.getElementById('notification-modal').classList.remove('hidden');
    }

    // ฟังก์ชันปิด Modal แจ้งเตือน
    function closeNotificationModal() {
        document.getElementById('notification-modal').classList.add('hidden');
    }

    // ฟังก์ชันประมวลผลการชำระเงิน
    function processPayment() {
        fetch(`/studio/payment/complete/${currentBookingId}`, {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
                "Content-Type": "application/json"
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification("✅ การชำระเงินสำเร็จแล้ว");
                setTimeout(() => {
                    location.reload();
                }, 2000);
            } else {
                showNotification("⚠️ ไม่สามารถชำระเงินได้: " + (data.message || "เกิดข้อผิดพลาด"));
            }
        })
        .catch(error => {
            console.error("❌ Error:", error);
            showNotification("ไม่สามารถชำระเงินได้");
        });
        
        closeConfirmPaymentModal();
    }

    // ฟังก์ชันยกเลิกการจอง
    function cancelBooking(bookingId) {
        currentCancelBookingId = bookingId;
        document.getElementById('confirm-cancel-modal').classList.remove('hidden');
    }

    // ฟังก์ชันปิด Modal ยืนยันการยกเลิก
    function closeConfirmCancelModal() {
        document.getElementById('confirm-cancel-modal').classList.add('hidden');
        currentCancelBookingId = null;
    }

    // ฟังก์ชันประมวลผลการยกเลิกการจอง
    function processCancelBooking() {
        fetch(`/studio/manage/reject/${currentCancelBookingId}`, {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
                "Content-Type": "application/json"
            },
            body: JSON.stringify({ reason: "ยกเลิกการจอง" })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification("✅ การจองถูกยกเลิกแล้ว");
                setTimeout(() => {
                    location.reload();
                }, 2000);
            } else {
                showNotification("⚠️ ไม่สามารถยกเลิกการจองได้: " + (data.message || "เกิดข้อผิดพลาด"));
            }
        })
        .catch(error => {
            console.error("❌ Error:", error);
            showNotification("ไม่สามารถยกเลิกการจองได้");
        });
        
        closeConfirmCancelModal();
    }
</script>

</body>
@endsection
