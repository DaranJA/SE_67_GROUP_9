@extends('layouts/navbaruser')
@section('title', 'จัดการการจอง')
@section('content')
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-gray-100 p-6">
<div class="container mx-auto">
    <h1 class="text-3xl font-bold text-center mb-6">📅 จัดการการจอง</h1>

    <div class="flex justify-center mb-6">
        <a href="{{ route('studio.manage', ['status' => 'pending']) }}" 
        class="px-4 py-2 {{ isset($status) && $status == 'pending' ? 'bg-blue-700' : 'bg-blue-500' }} text-white rounded-lg mx-2">
        คำขอใหม่
        </a>
        <a href="{{ route('studio.manage', ['status' => 'awaiting_confirmation']) }}" 
        class="px-4 py-2 {{ isset($status) && $status == 'awaiting_confirmation' ? 'bg-yellow-700' : 'bg-yellow-500' }} text-white rounded-lg mx-2">
        รอผู้เช่ายืนยัน
        </a>
        <a href="{{ route('studio.manage', ['status' => 'confirmed']) }}" 
        class="px-4 py-2 {{ isset($status) && $status == 'confirmed' ? 'bg-green-700' : 'bg-green-500' }} text-white rounded-lg mx-2">
        ยืนยันแล้ว
        </a>
        <a href="{{ route('studio.manage', ['status' => 'declined']) }}" 
        class="px-4 py-2 {{ isset($status) && $status == 'declined' ? 'bg-red-700' : 'bg-red-500' }} text-white rounded-lg mx-2">
        ❌ ถูกปฏิเสธ
        </a>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-md">
        @if ($bookings->isEmpty())
            <p class="text-center text-gray-600">ไม่มีคำขอจองในสถานะนี้</p>
        @else
            <table class="w-full border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="border p-2">ชื่อผู้จอง</th>
                        <th class="border p-2">วันที่</th>
                        <th class="border p-2">เวลา</th>
                        <th class="border p-2">ราคา</th>
                        <th class="border p-2">อุปกรณ์ที่ร้องขอ</th>
                        <th class="border p-2">สถานะ</th>
                        <th class="border p-2">จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                        @foreach ($bookings as $booking)
                            @if ($status == $booking->status)  <!-- ✅ แสดงเฉพาะสถานะที่กำลังดู -->
                                <tr class="border">
                                    <td class="border p-2">{{ $booking->chef->account->fname }} {{ $booking->chef->account->lname }}</td>
                                    <td class="border p-2">{{ $booking->date }}</td>
                                    <td class="border p-2">{{ $booking->time }}</td>
                                    <td class="border p-2">{{ number_format($booking->amount) }} บาท</td>
                                    <td class="border p-2">
                                        <button onclick="showEquipmentDetails({{ $booking->idBook_Studio }})"
                                            class="bg-blue-500 text-white px-2 py-1 rounded hover:bg-blue-700 transition">
                                            🔍 ดูอุปกรณ์ที่ร้องขอ
                                        </button>
                                    </td>
                                    <td class="border p-2">
                                        {{ ucfirst($booking->status) }}
                                        @if ($status == 'declined' && $booking->description_status)
                                            <p class="text-red-500 text-xs mt-1">📌 เหตุผล: {{ $booking->description_status }}</p>
                                        @endif
                                    </td>
                                    <td class="border p-2">
                                        @if ($booking->status == 'pending')
                                            <button onclick="showEquipmentDetails({{ $booking->idBook_Studio }})"
                                                    class="bg-green-500 text-white px-2 py-1 rounded hover:bg-green-700 transition">
                                                ✅ อนุมัติ
                                            </button>
                                            <button onclick="declineBooking({{ $booking->idBook_Studio }})"
                                                    class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-700 transition">
                                                ❌ ปฏิเสธ
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
            </table>
        @endif
    </div>
</div>

<!-- Popup อุปกรณ์ -->
<div id="equipment-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
    <div class="bg-white p-6 rounded-lg shadow-lg w-96">
        <h2 class="text-lg font-semibold">🔍 รายละเอียดอุปกรณ์ที่ร้องขอ</h2>
        <form id="equipment-form" method="POST" action="/studio/manage/equipment/confirm">
            @csrf
            <div id="equipment-details" class="text-sm text-gray-600 mt-2">
                <!-- ✅ ควรสร้าง input hidden เพื่อเก็บ ID -->
            </div>
            <div class="mt-4 flex justify-center">
                <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded-lg">✅ ยืนยัน</button>
                <button type="button" onclick="closeEquipmentModal()" class="bg-gray-500 text-white px-4 py-2 rounded-lg">❌ ปิด</button>
            </div>
        </form>
    </div>
</div>
<script>
    function showEquipmentDetails(bookingId) {
    fetch(`/studio/manage/equipment/${bookingId}`)
        .then(response => response.json())
        .then(data => {
            let details = data.map(eq => `
                <div class="border p-2 rounded-lg mb-2">
                    @foreach ($equipments as $equipment)
                        <input type="hidden" name="equipments[{{ $equipment->idRequirement_Equipment }}][id]" 
                            value="{{ $equipment->idRequirement_Equipment }}">
                    @endforeach
                    <p><strong>${eq.equipment.name}</strong></p>
                    <select name="equipments[${eq.idRequirement_Equipment}][status]" class="w-full p-2 border rounded-lg mt-1">
                        <option value="approved">✅ ได้</option>
                        <option value="declined">❌ ไม่ได้</option>
                    </select>
                    <input type="text" name="equipments[${eq.idRequirement_Equipment}][description]" placeholder="เหตุผล (ถ้าไม่ได้)" class="w-full p-2 border rounded-lg mt-1">
                </div>
            `).join("");
            document.getElementById("equipment-details").innerHTML = details;
            document.getElementById("equipment-modal").classList.remove("hidden");
        })
        .catch(error => {
            console.error("❌ Error loading equipment details:", error);
            alert("❌ โหลดอุปกรณ์ล้มเหลว! กรุณาลองใหม่");
        });
}
        function closeEquipmentModal() {
                    console.log("Closing Equipment Modal..."); // ✅ ตรวจสอบว่าโค้ดทำงานหรือไม่
                    document.getElementById("equipment-modal").classList.add("hidden");
                }
        function declineBooking(bookingId) {
            let csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
            
            if (!csrfTokenMeta) {
                alert("❌ CSRF Token ไม่พบ! ตรวจสอบว่า `meta` ถูกเพิ่มใน `<head>` หรือไม่");
                return;
            }

            let csrfToken = csrfTokenMeta.getAttribute("content");

            let reason = prompt("⚠️ กรุณาใส่เหตุผลที่ปฏิเสธการจอง:");

            if (!reason || reason.trim() === "") {
                alert("⚠️ กรุณากรอกเหตุผลก่อนกดปฏิเสธ!");
                return;
            }

            fetch(`/studio/manage/reject/${bookingId}`, {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": csrfToken,
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({ reason: reason }) 
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert("✅ ปฏิเสธการจองเรียบร้อยแล้ว!");
                    location.reload();
                } else {
                    alert("⚠️ ปฏิเสธไม่สำเร็จ กรุณาลองใหม่!");
                }
            })
            .catch(error => {
                console.error("❌ Error declining booking:", error);
                alert("❌ ปฏิเสธการจองล้มเหลว!");
            });
        }
</script>
</body>
@endsection
