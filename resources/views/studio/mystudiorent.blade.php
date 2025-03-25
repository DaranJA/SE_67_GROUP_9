@extends('layouts/navbaruser')
@section('title', 'การเช่าสตูดิโอของฉัน')
@section('content')

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body class="bg-gray-100 p-6">
<div class="container mx-auto">
    <h1 class="text-3xl font-bold text-center mb-6">📅 การเช่าสตูดิโอของฉัน</h1>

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
                                        'declined' => '❌ ถูกปฏิเสธ',
                                        'complete' => '✅ ชำระเงินแล้ว'
                                    ];
                                @endphp
                                {{ $statusMap[$booking->status] ?? ucfirst($booking->status) }}
                                @if ($booking->status == 'declined' && $booking->description_status)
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

<script>
    let currentBookingId = null;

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
        if (confirm("คุณยืนยันการชำระเงินใช่หรือไม่?")) {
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
                    alert("✅ การชำระเงินสำเร็จแล้ว");
                    location.reload();
                } else {
                    alert("⚠️ ไม่สามารถชำระเงินได้: " + (data.message || "เกิดข้อผิดพลาด"));
                }
            })
            .catch(error => {
                console.error("❌ Error:", error);
                alert("ไม่สามารถชำระเงินได้");
            });
        }
    }

    // ฟังก์ชันยกเลิกการจอง
    function cancelBooking(bookingId) {
        if (confirm("คุณต้องการยกเลิกการจองนี้หรือไม่?")) {
            fetch(`/studio/manage/reject/${bookingId}`, {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({ reason: "ยกเลิกการจอง" })
            })
            .then(response => response.json())
            .then(data => {
                alert("การจองถูกยกเลิกแล้ว");
                location.reload();
            })
            .catch(error => {
                console.error("❌ Error:", error);
                alert("ไม่สามารถยกเลิกการจองได้");
            });
        }
    }
</script>

</body>
@endsection
