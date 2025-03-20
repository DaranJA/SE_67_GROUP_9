@extends('layouts/navbaruser')
@section('title', 'เช่าสตูดิโอ')
@section('content')

<body class="bg-gray-100 p-6">
<div class="container mx-auto">
    <h1 class="text-3xl font-bold text-center mb-6">{{ $kitchen->roomname }}</h1>

    <div class="bg-white rounded-lg shadow-md p-6">
        <!-- รูปภาพ Swiper -->
        <div class="w-full h-96 overflow-hidden rounded-lg mb-4 relative bg-gray-200 flex items-center justify-center">
            <div class="swiper kitchenSwiper-{{ $kitchen->idStudio_Kitchen }} w-full h-full">
                <div class="swiper-wrapper">
                    @foreach ($kitchen->pictures as $picture)
                        <div class="swiper-slide flex items-center justify-center">
                            <img src="{{ asset('storage/' . $picture->picture) }}" 
                                class="max-w-full max-h-96 object-contain rounded-lg">
                        </div>
                    @endforeach
                </div>
                <div class="swiper-pagination"></div>

                <!-- ปุ่มควบคุม Swiper -->
                @if($kitchen->pictures->count() > 1)
                    <div class="swiper-button-prev prev-{{ $kitchen->idStudio_Kitchen }}"></div>
                    <div class="swiper-button-next next-{{ $kitchen->idStudio_Kitchen }}"></div>
                @endif
            </div>
        </div>

        <!-- รายละเอียดห้องครัว -->
        <h2 class="text-lg font-semibold">รายละเอียด</h2>
        <p class="text-sm text-gray-600">📍 ที่ตั้ง: {{ $kitchen->location }}</p>
        <p class="text-sm text-gray-600">👥 ความจุ: {{ $kitchen->capacity }} คน</p>
        <p class="text-sm text-gray-600">💰 ราคา:</p>
        <ul class="text-sm text-gray-700">
            <li>1/2 วัน (4 ชั่วโมง) ราคา {{ number_format($kitchen->halfdayprice) }} บาท</li>
            <li>1 วัน (8 ชั่วโมง) ราคา {{ number_format($kitchen->fulldayprice) }} บาท</li>
        </ul>

        <!-- ฟอร์มการจอง -->
        <form action="{{ route('studio.rent.store', $kitchen->idStudio_Kitchen) }}" method="POST" id="booking-form" onsubmit="return validateBooking(event)">
            @csrf
            <div class="mt-4">
                <label class="block text-sm font-semibold">📅 วันที่เช่า</label>
                <input type="date" name="date" id="booking-date" class="w-full p-2 border rounded-lg mt-1" required>
            </div>

            <div class="mt-4">
                <label class="block text-sm font-semibold">🕒 เลือกช่วงเวลา</label>
                <select name="time" id="booking-time" class="w-full p-2 border rounded-lg mt-1" required>
                    <option value="08.00-12.00">ครึ่งวันเช้า (08.00-12.00)</option>
                    <option value="13.00-17.00">ครึ่งวันบ่าย (13.00-17.00)</option>
                    <option value="08.00-17.00">เต็มวัน (08.00-17.00)</option>
                </select>
            </div>

            <!-- อุปกรณ์ที่มี -->
            <div class="mt-4">
                <label class="block text-sm font-semibold">🔪 อุปกรณ์ที่มี:</label>
                <ul class="text-sm text-gray-700">
                    @foreach ($kitchen->equipments as $equipment)
                        <li>- {{ $equipment->name }} (ขนาด {{ $equipment->size }})</li>
                    @endforeach
                </ul>
            </div>

            <!-- Request อุปกรณ์เพิ่มเติม -->
            <div class="mt-4">
                <label class="block text-sm font-semibold">⚙️ อุปกรณ์เพิ่มเติมที่ต้องการ</label>
                <div id="equipment-list">
                <select name="requested_equipments[]" class="w-full p-2 border rounded-lg mt-1">
                    <option value="">-- เลือกอุปกรณ์ --</option>
                    @foreach ($missingEquipments as $equipment)
                        <option value="{{ $equipment->idEquipment }}">{{ $equipment->name }} ({{ $equipment->size }})</option>
                    @endforeach
                </select>
                </div>
                <button type="button" onclick="addEquipment()" class="mt-2 bg-blue-500 text-white px-4 py-2 rounded-lg">
                    ➕ เพิ่มอุปกรณ์
                </button>
            </div>

            <!-- ปุ่มเช่า -->
            <div class="mt-6 flex justify-between">
                <a href="{{ route('studio.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg">
                    ⬅ กลับสู่หน้าหลัก
                </a>
                <button type="submit" class="bg-red-500 text-white px-6 py-2 rounded-lg">📅 เช่าสตูดิโอ</button>
            </div>
        </form>
    </div>
</div>

<!-- Popup สรุปการจอง -->
<div id="summary-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
    <div class="bg-white p-6 rounded-lg shadow-lg w-96">
        <h2 class="text-lg font-semibold">📋 สรุปการจอง</h2>
        <p id="summary-text" class="text-sm text-gray-600 mt-2"></p>
        <div class="mt-4 flex justify-between">
            <button onclick="closeSummary()" class="bg-gray-500 text-white px-4 py-2 rounded-lg">❌ ยกเลิก</button>
            <button onclick="submitForm()" class="bg-green-500 text-white px-6 py-2 rounded-lg">✅ ยืนยัน</button>
        </div>
    </div>
</div>
<style>
        .swiper-slide {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100%;
        background-color: white;
        }

        .swiper-slide img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            border-radius: 8px;
        }

        /* ปรับแต่งปุ่ม Swiper */
        .swiper-button-prev,
        .swiper-button-next {
            background-color: rgba(0, 0, 0, 0.5);
            color: white !important;
            border-radius: 50%;
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            transition: background 0.3s, transform 0.2s;
            z-index: 10;
            cursor: pointer;
        }

        .swiper-button-prev:hover,
        .swiper-button-next:hover {
            background-color: rgba(0, 0, 0, 0.8);
            transform: scale(1.1);
        }
        
</style>
<script>
    function addEquipment() {
    let equipmentList = document.getElementById('equipment-list');

    // ตรวจสอบว่ามี <select> ที่ไม่ได้เลือกอุปกรณ์อยู่หรือไม่
    let selects = equipmentList.querySelectorAll("select");
    for (let select of selects) {
        if (select.value === "") {
            alert("กรุณาเลือกอุปกรณ์ก่อนเพิ่มรายการใหม่");
            return;
        }
    }

    // เพิ่ม dropdown อุปกรณ์ใหม่
    let newSelect = selects[0].cloneNode(true);
    newSelect.value = ""; // รีเซ็ตค่า
    equipmentList.appendChild(newSelect);
}

    function validateBooking(event) {
        event.preventDefault();
        
        // ตรวจสอบวันที่
        const date = document.getElementById('booking-date').value;
        if (!date) {
            alert('กรุณาเลือกวันที่');
            return false;
        }

        // ตรวจสอบเวลา
        const time = document.getElementById('booking-time').value;
        if (!time) {
            alert('กรุณาเลือกเวลา');
            return false;
        }

        // แสดงสรุปการจอง
        showSummary();
        return false;
    }

    function submitForm() {
        document.getElementById('booking-form').submit();
    }

    function showSummary() {
        let date = document.getElementById('booking-date').value;
        let time = document.getElementById('booking-time').value;
        let equipment = [...document.querySelectorAll('select[name="requested_equipments[]"]')]
            .map(e => e.options[e.selectedIndex].text)
            .filter(e => e !== "-- เลือกอุปกรณ์ --")
            .join(", ");

        let price = (time === "08.00-17.00") ? "{{ $kitchen->fulldayprice }}" : "{{ $kitchen->halfdayprice }}";
        
        let summaryText = `📅 วันที่: ${date}\n🕒 เวลา: ${time}\n💰 ราคา: ${price} บาท\n⚙️ อุปกรณ์เพิ่มเติม: ${equipment || "ไม่มี"}`;
        
        document.getElementById("summary-text").innerText = summaryText;
        document.getElementById("summary-modal").classList.remove("hidden");
    }

    function closeSummary() {
        document.getElementById("summary-modal").classList.add("hidden");
    }

    document.addEventListener("DOMContentLoaded", function () {
    setTimeout(() => {
        document.querySelectorAll(".swiper").forEach((swiperElement) => {
            let nextBtn = swiperElement.parentElement.querySelector(".swiper-button-next");
            let prevBtn = swiperElement.parentElement.querySelector(".swiper-button-prev");

            console.log("Checking Swiper for:", swiperElement, nextBtn, prevBtn);

            if (swiperElement && nextBtn && prevBtn) {
                new Swiper(swiperElement, {
                    slidesPerView: 1,
                    spaceBetween: 10,
                    loop: true,
                    autoplay: {
                        delay: 5000,
                        disableOnInteraction: false
                    },
                    navigation: {
                        nextEl: nextBtn,
                        prevEl: prevBtn,
                    },
                    pagination: {
                        el: swiperElement.querySelector(".swiper-pagination"),
                        clickable: true,
                    },
                });

                console.log("Swiper initialized successfully!");
            } else {
                console.error("Swiper elements missing for:", swiperElement);
            }
        });
    }, 100);
});
document.addEventListener("DOMContentLoaded", function () {
        let bookedDates = @json($bookedDates);
        let bookedTimes = @json($bookedTimes);

        let dateInput = document.getElementById("booking-date");
        let timeSelect = document.getElementById("booking-time");

        // ปิดวันที่ที่ถูกจองแล้ว
        dateInput.addEventListener("input", function () {
            let selectedDate = this.value;
            timeSelect.innerHTML = `
                <option value="08.00-12.00">ครึ่งวันเช้า (08.00-12.00)</option>
                <option value="13.00-17.00">ครึ่งวันบ่าย (13.00-17.00)</option>
                <option value="08.00-17.00">เต็มวัน (08.00-17.00)</option>
            `;

            if (bookedDates.includes(selectedDate)) {
                let booked = bookedTimes[selectedDate].map(bt => bt.time);

                booked.forEach(time => {
                    let option = timeSelect.querySelector(`option[value="${time}"]`);
                    if (option) {
                        option.disabled = true;
                        option.textContent += " (ไม่ว่าง)";
                    }
                });
            }
        });

        // กำหนดให้เลือกวันที่ที่ไม่ถูกจอง
        let today = new Date().toISOString().split("T")[0];
        dateInput.setAttribute("min", today);
    });
</script>

</body>
@endsection
