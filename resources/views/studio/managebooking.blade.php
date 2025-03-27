@extends('layouts/navbaruser')
@section('title', 'จัดการการจอง')
@section('content')
<body class="bg-gray-100 p-6">
<div class="container mx-auto">
    <h1 class="text-3xl text-white font-bold text-center mb-6">📅 จัดการการจอง</h1>

    <div class="flex justify-center mb-6">
        <a href="{{ route('studio.manage', ['status' => 'pending']) }}" 
        class="px-4 py-2 {{ isset($status) && $status == 'pending' ? 'bg-blue-700' : 'bg-blue-500' }} text-white rounded-lg mx-2">
        ⏳ คำขอใหม่
        </a>
        <a href="{{ route('studio.manage', ['status' => 'awaiting_confirmation']) }}" 
        class="px-4 py-2 {{ isset($status) && $status == 'awaiting_confirmation' ? 'bg-yellow-700' : 'bg-yellow-500' }} text-white rounded-lg mx-2">
        📝 รอผู้เช่ายืนยัน
        </a>
        <a href="{{ route('studio.manage', ['status' => 'complete']) }}" 
        class="px-4 py-2 {{ isset($status) && $status == 'complete' ? 'bg-green-700' : 'bg-green-500' }} text-white rounded-lg mx-2">
        ✅ ชำระเงินแล้ว
        </a>
        <a href="{{ route('studio.manage', ['status' => 'declined']) }}" 
        class="px-4 py-2 {{ isset($status) && $status == 'declined' ? 'bg-red-700' : 'bg-red-500' }} text-white rounded-lg mx-2">
        X ถูกปฏิเสธ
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
                    <th class="border p-2">ห้อง</th>
                    <th class="border p-2">วันที่</th>
                    <th class="border p-2">เวลา</th>
                    <th class="border p-2">ราคา</th>
                    <th class="border p-2">อุปกรณ์ที่ร้องขอ</th>
                    <th class="border p-2">สถานะ</th>
                    @if($status == 'pending')
                        <th class="border p-2">จัดการ</th>
                    @endif
                </tr>
            </thead>
            <tbody>
            @foreach ($bookings as $booking)
    @if ($status == $booking->status)
        <tr class="border">
            <td class="border p-2">{{ $booking->chef->account->fname }} {{ $booking->chef->account->lname }}</td>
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
            @if($status == 'pending')
                <td class="border p-2">
                    <button onclick="showEquipmentDetails({{ $booking->idBook_Studio }})" class="bg-green-500 text-white px-2 py-1 rounded hover:bg-green-700 transition">
                        ✅ อนุมัติ
                    </button>
                    <button onclick="declineBooking({{ $booking->idBook_Studio }})" class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-700 transition">
                        X ปฏิเสธ
                    </button>
                </td>
            @endif
        </tr>

        <!-- Popup อุปกรณ์ - Unique modal per booking -->
         
        <div id="equipment-modal-{{ $booking->idBook_Studio }}" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center hidden">
            <div class="bg-white rounded-lg p-6 w-full max-w-md">
                <h2 class="text-xl font-bold mb-4">รายการอุปกรณ์ที่ร้องขอ</h2>
                <div id="equipment-details-{{ $booking->idBook_Studio }}" class="space-y-4">
                    <!-- JavaScript จะเติม form และ inputs ที่นี่ -->
                </div>
            </div>
        </div>
            @endif
@endforeach

            </tbody>
        </table>
        @endif
    </div>
</div>

<!-- เพิ่ม Modal สำหรับแสดงการแจ้งเตือน -->
<div id="notification-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
    <div class="bg-white p-6 rounded-lg shadow-lg w-96 text-center">
        <p id="notification-message" class="text-lg mb-4"></p>
        <button onclick="closeNotification()" class="bg-blue-500 text-white px-4 py-2 rounded-lg">ตกลง</button>
    </div>
</div>

<!-- เพิ่ม Modal สำหรับการปฏิเสธการจอง -->
<div id="decline-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
    <div class="bg-white p-6 rounded-lg shadow-lg w-96">
        <h3 class="text-xl font-bold mb-4 text-center">ปฏิเสธการจอง</h3>
        <p class="mb-4 text-center">คุณต้องการปฏิเสธการจองนี้ใช่หรือไม่?</p>
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">เหตุผลที่ปฏิเสธ:</label>
            <textarea id="decline-reason" class="w-full p-2 border rounded-lg" rows="3" placeholder="กรุณาระบุเหตุผล..."></textarea>
        </div>
        <div class="flex justify-end space-x-2">
            <button onclick="closeDeclineModal()" class="bg-gray-500 text-white px-4 py-2 rounded-lg">ยกเลิก</button>
            <button onclick="confirmDecline()" class="bg-red-500 text-white px-4 py-2 rounded-lg">ปฏิเสธ</button>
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
// แก้ไขฟังก์ชัน showEquipmentDetails เพื่อให้สร้าง modal ถูกต้อง
function showEquipmentDetails(bookingId) {
    fetch(`/studio/manage/equipment/${bookingId}`)
        .then(response => response.json())
        .then(data => {
            let detailsHtml = '';
            
            detailsHtml += `
                <form id="equipment-form-${bookingId}" 
                    data-booking-id="${bookingId}" 
                    method="POST" 
                    action="/studio/manage/equipment/confirm"
                    onsubmit="return handleFormSubmit(event, ${bookingId})">
                    @csrf
                    <input type="hidden" name="booking_id" value="${bookingId}">
            `;
            
            if (!data || !Array.isArray(data) || data.length === 0) {
                detailsHtml += `
                    <div class="text-center mb-4">
                        <p class="text-gray-600">ไม่มีอุปกรณ์ที่ร้องขอ</p>
                    </div>
                `;
            } else {
                data.forEach(eq => {
                    const equipmentId = eq.idRequirement_Equipment;
                    detailsHtml += `
                        <div class="border p-2 rounded-lg mb-2" data-equipment-id="${equipmentId}">
                            <p><strong>${eq.equipment.name}</strong> (${eq.equipment.size})</p>
                            <input type="hidden" name="equipment_ids[]" value="${equipmentId}">
                            <select name="status[${equipmentId}]" class="w-full p-2 border rounded-lg mt-1" onchange="toggleDescriptionField(this)">
                                <option value="approved" selected>✅ ได้</option>
                                <option value="declined">❌ ไม่ได้</option>
                            </select>
                            <div class="mt-2 description-field hidden">
                                <input type="text" name="description[${equipmentId}]" placeholder="เหตุผล (กรณีไม่อนุมัติ)" class="w-full p-2 border rounded-lg">
                            </div>
                        </div>
                    `;
                });
            }

            detailsHtml += `
                <div class="mt-4 flex justify-end space-x-2">
                    <button type="button" onclick="document.getElementById('equipment-modal-${bookingId}').classList.add('hidden')" class="bg-gray-500 text-white px-4 py-2 rounded">ยกเลิก</button>
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">ยืนยัน</button>
                </div>
                </form>
            `;

            const detailsElement = document.getElementById(`equipment-details-${bookingId}`);
            if (!detailsElement) {
                return;
            }

            detailsElement.innerHTML = detailsHtml;

            const modal = document.getElementById(`equipment-modal-${bookingId}`);
            modal.classList.remove("hidden");
        })
        .catch(error => {
            showNotification("❌ โหลดอุปกรณ์ล้มเหลว! กรุณาลองใหม่");
        });
}

// ฟังก์ชันสำหรับแสดงการแจ้งเตือน
function showNotification(message) {
    document.getElementById('notification-message').textContent = message;
    document.getElementById('notification-modal').classList.remove('hidden');
}

// ฟังก์ชันสำหรับปิดการแจ้งเตือน
function closeNotification() {
    document.getElementById('notification-modal').classList.add('hidden');
}

let currentBookingId = null;

// ฟังก์ชันสำหรับแสดง modal ปฏิเสธการจอง
function declineBooking(bookingId) {
    currentBookingId = bookingId;
    document.getElementById('decline-modal').classList.remove('hidden');
}

// ฟังก์ชันสำหรับปิด modal ปฏิเสธการจอง
function closeDeclineModal() {
    document.getElementById('decline-modal').classList.add('hidden');
    document.getElementById('decline-reason').value = '';
    currentBookingId = null;
}

// ฟังก์ชันสำหรับยืนยันการปฏิเสธ
function confirmDecline() {
    const reason = document.getElementById('decline-reason').value.trim();
    
    if (!reason) {
        showNotification("⚠️ กรุณาระบุเหตุผลที่ปฏิเสธ");
        return;
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute("content");

    fetch(`/studio/manage/decline/${currentBookingId}`, {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": csrfToken,
            "Accept": "application/json"
        },
        body: JSON.stringify({
            _token: csrfToken,
            reason: reason
        })
    })
    .then(response => {
        if (!response.ok) {
            return response.text().then(text => {
                console.error("Server response:", text);
                throw new Error('Network response was not ok');
            });
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            showNotification("✅ ปฏิเสธการจองเรียบร้อยแล้ว");
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            showNotification("⚠️ ไม่สามารถปฏิเสธการจองได้: " + (data.message || "เกิดข้อผิดพลาด"));
        }
    })
    .catch(error => {
        console.error("❌ Error declining booking:", error);
        showNotification("❌ ไม่สามารถปฏิเสธการจองได้! กรุณาลองใหม่อีกครั้ง");
    });

    closeDeclineModal();
}

// ฟังก์ชันเปิด/ปิดช่องกรอกเหตุผล
function toggleDescriptionField(selectElement) {
    const descriptionField = selectElement.closest('div').querySelector('.description-field');
    
    if (selectElement.value === 'declined') {
        descriptionField.classList.remove('hidden');
    } else {
        descriptionField.classList.add('hidden');
        // ล้างข้อมูลในช่องเหตุผลเมื่อเลือก approved
        const inputField = descriptionField.querySelector('input');
        if (inputField) {
            inputField.value = '';
        }
    }
}

// แสดงเหตุผลที่ถูกปฏิเสธ
function showReason(equipmentName, reason) {
    alert(`เหตุผลที่ปฏิเสธ ${equipmentName}:\n${reason}`);
}

// อัพเดทฟังก์ชัน handleFormSubmit
function handleFormSubmit(event, bookingId) {
    event.preventDefault();
    
    const form = event.target;
    const equipmentInputs = form.querySelectorAll('input[name="equipment_ids[]"]');
    const equipmentIds = Array.from(equipmentInputs).map(input => input.value);
    
    const formData = new FormData(form);
    
    let missingReason = false;
    equipmentIds.forEach(id => {
        const status = form.querySelector(`select[name="status[${id}]"]`).value;
        const description = form.querySelector(`input[name="description[${id}]"]`)?.value || '';
        
        if (status === 'declined' && (!description || description.trim() === '')) {
            missingReason = true;
        }
    });
    
    if (missingReason) {
        showNotification("⚠️ กรุณากรอกเหตุผลเมื่อเลือกสถานะ 'ไม่ได้'");
        return false;
    }

    fetch("/studio/manage/equipment/confirm", {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content")
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification("✅ ยืนยันการจองสำเร็จ! รอผู้เช่าชำระเงิน");
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            showNotification("⚠️ ไม่สามารถยืนยันได้: " + (data.message || "เกิดข้อผิดพลาด"));
        }
    })
    .catch(error => {
        console.error("❌ Error submitting form:", error);
        showNotification("❌ ไม่สามารถยืนยันการจองได้! กรุณาลองใหม่อีกครั้ง");
    });

    return false;
}
</script>
</body>
@endsection
