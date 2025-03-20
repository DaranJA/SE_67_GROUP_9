@extends('layouts/navbaruser')
@section('title', 'จัดการการจอง')
@section('content')
<body class="bg-gray-100 p-6">
<div class="container mx-auto">
    <h1 class="text-3xl font-bold text-center mb-6">📅 จัดการการจอง</h1>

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
                        ❌ ปฏิเสธ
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


<script>
// แก้ไขฟังก์ชัน showEquipmentDetails เพื่อให้สร้าง modal ถูกต้อง
function showEquipmentDetails(bookingId) {
    console.log(`Loading equipment details for booking ${bookingId}`);
    
    fetch(`/studio/manage/equipment/${bookingId}`)
        .then(response => response.json())
        .then(data => {
            console.log("Equipment data received:", data);
            
            if (!data || !Array.isArray(data) || data.length === 0) {
                alert("ไม่มีอุปกรณ์ที่ร้องขอ");
                return;
            }

            let detailsHtml = '';
            
            // Add form with inline submit handler
            detailsHtml += `
                <form id="equipment-form-${bookingId}" 
                    data-booking-id="${bookingId}" 
                    method="POST" 
                    action="/studio/manage/equipment/confirm"
                    onsubmit="return handleFormSubmit(event, ${bookingId})">
                    @csrf
                    <input type="hidden" name="booking_id" value="${bookingId}">
            `;
            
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

            // Add form buttons
            detailsHtml += `
                <div class="mt-4 flex justify-end space-x-2">
                    <button type="button" onclick="document.getElementById('equipment-modal-${bookingId}').classList.add('hidden')" class="bg-gray-500 text-white px-4 py-2 rounded">ยกเลิก</button>
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">ยืนยัน</button>
                </div>
                </form>
            `;

            const detailsElement = document.getElementById(`equipment-details-${bookingId}`);
            if (!detailsElement) {
                console.error(`Element equipment-details-${bookingId} not found!`);
                return;
            }

            // Update the DOM
            detailsElement.innerHTML = detailsHtml;

            // Show modal
            const modal = document.getElementById(`equipment-modal-${bookingId}`);
            modal.classList.remove("hidden");

            console.log("Modal and form setup completed");
        })
        .catch(error => {
            console.error("❌ Error loading equipment details:", error);
            alert("❌ โหลดอุปกรณ์ล้มเหลว! กรุณาลองใหม่");
        });
}

// Handle form submission
function handleFormSubmit(event, bookingId) {
    event.preventDefault();
    
    const form = event.target;
    const equipmentInputs = form.querySelectorAll('input[name="equipment_ids[]"]');
    const equipmentIds = Array.from(equipmentInputs).map(input => input.value);
    
    console.log("Form submission details:");
    console.log("- Form ID:", form.id);
    console.log("- Equipment inputs found:", equipmentInputs.length);
    console.log("- Equipment IDs:", equipmentIds);
    
    if (equipmentIds.length === 0) {
        console.error("No equipment IDs found in the form!");
        alert("❌ ไม่พบข้อมูลอุปกรณ์ในฟอร์ม");
        return false;
    }

    const formData = new FormData(form);
    
    // Debug form data
    console.log("FormData contents:");
    for (let [key, value] of formData.entries()) {
        console.log(`${key}: ${value}`);
    }
    
    let missingReason = false;
    equipmentIds.forEach(id => {
        const status = form.querySelector(`select[name="status[${id}]"]`).value;
        const description = form.querySelector(`input[name="description[${id}]"]`)?.value || '';
        
        if (status === 'declined' && (!description || description.trim() === '')) {
            missingReason = true;
        }
    });
    
    if (missingReason) {
        alert("⚠️ กรุณากรอกเหตุผลเมื่อเลือกสถานะ 'ไม่ได้'");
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
            alert("✅ ยืนยันการจองสำเร็จ! รอผู้เช่าชำระเงิน");
            location.reload();
        } else {
            alert("⚠️ ไม่สามารถยืนยันได้: " + (data.message || "เกิดข้อผิดพลาด"));
        }
    })
    .catch(error => {
        console.error("❌ Error submitting form:", error);
        alert("❌ ไม่สามารถยืนยันการจองได้! กรุณาลองใหม่อีกครั้ง");
    });

    return false;
}

// ฟังก์ชันสำหรับปฏิเสธการจอง
function declineBooking(bookingId) {
    if (confirm("คุณต้องการปฏิเสธการจองนี้ใช่หรือไม่?")) {
        fetch(`/studio/manage/decline/${bookingId}`, {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
                "Content-Type": "application/json"
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert("✅ ปฏิเสธการจองเรียบร้อยแล้ว");
                location.reload();
            } else {
                alert("⚠️ ไม่สามารถปฏิเสธการจองได้: " + (data.message || "เกิดข้อผิดพลาด"));
            }
        })
        .catch(error => {
            console.error("❌ Error declining booking:", error);
            alert("❌ ไม่สามารถปฏิเสธการจองได้! กรุณาลองใหม่อีกครั้ง");
        });
    }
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
</script>
</body>
@endsection
