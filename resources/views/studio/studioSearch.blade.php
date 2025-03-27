@extends('layouts/navbaruser')
@section('title', 'ผลการค้นหา')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-3xl font-bold text-white text-center mb-6">ผลการค้นหา: "{{ $query }}"</h1>

    <!-- ปุ่มกลับไปหน้าหลัก -->
    <div class="flex justify-center gap-4 mb-6">
        @php
            $userRole = session('role'); // ดึงบทบาทจาก Session
        @endphp

        @if($userRole === 'studio')
            <a href="{{ url('/studio') }}" 
            class="bg-gray-400 text-white px-4 py-2 rounded-lg shadow-md text-sm font-semibold hover:bg-gray-500">
                กลับไปหน้าสตูดิโอทั้งหมด
            </a>
        @else
            <a href="{{ route('studio.userindex') }}" 
            class="bg-gray-400 text-white px-4 py-2 rounded-lg shadow-md text-sm font-semibold hover:bg-gray-500">
                กลับไปหน้าสตูดิโอทั้งหมด
            </a>
        @endif
    </div>

    @if($kitchens->isEmpty())
        <p class="text-center text-gray-500">ไม่พบข้อมูลที่ตรงกับ "{{ $query }}"</p>
    @else
        <!-- ฟิลเตอร์กรองตามความจุ -->
        <div class="mb-4 flex justify-center">
            <label for="capacityFilter" class="mr-2 text-white text-sm font-semibold">กรองตามความจุขั้นต่ำ:</label>
            <input type="number" id="capacityFilter" class="border px-3 py-1 rounded w-24" 
                   placeholder="กรอกจำนวน" min="1">
        </div>

        <!-- รายการสตูดิโอ -->
        <div class="space-y-6">
            @foreach ($kitchens as $kitchen)
                <div class="bg-white rounded-lg shadow-md flex overflow-hidden kitchen-item"
                     data-capacity="{{ $kitchen->capacity }}">

                    <!-- รูปภาพ Swiper -->
                    <div class="w-1/3 relative flex items-center justify-center">
                        <div class="swiper kitchenSwiper-{{ $kitchen->idStudio_Kitchen }} w-full">
                            <div class="swiper-wrapper">
                                @foreach ($kitchen->pictures as $picture)
                                    <div class="swiper-slide flex items-center justify-center">
                                        <img src="{{ asset('storage/' . $picture->picture) }}" 
                                             class="max-w-full max-h-64 object-contain rounded-lg">
                                    </div>
                                @endforeach
                            </div>
                            <div class="swiper-pagination"></div>
                        </div>

                        <!-- ปุ่มควบคุม Swiper -->
                        @if($kitchen->pictures->count() > 1)
                            <div class="swiper-button-prev prev-{{ $kitchen->idStudio_Kitchen }}"></div>
                            <div class="swiper-button-next next-{{ $kitchen->idStudio_Kitchen }}"></div>
                        @endif
                    </div>

                    <!-- รายละเอียดห้องครัว -->
                    <div class="w-2/3 flex flex-col p-4">
                        <h2 class="text-lg font-semibold">{{ $kitchen->roomname }}</h2>
                        <p class="text-sm text-gray-600">📍 ที่ตั้ง: {{ $kitchen->location }}</p>
                        <p class="text-sm text-gray-600">👥 ความจุ: {{ $kitchen->capacity }} คน</p>
                        <p class="text-sm text-gray-600">🏢 Studio: {{ $kitchen->studio->name }}</p>

                        <!-- อุปกรณ์ -->
                        <p class="text-sm font-semibold mt-2">🔪 อุปกรณ์ :</p>
                        <ul class="text-sm text-gray-700">
                            @foreach ($kitchen->equipments->take(3) as $equipment)
                                <li>- {{ $equipment->name }}</li>
                            @endforeach
                            @if($kitchen->equipments->count() > 3)
                                <li class="text-gray-500">+ อื่นๆ</li>
                            @endif
                        </ul>

                        <!-- ราคา -->
                        <p class="text-sm font-semibold mt-2">💰 ราคาเช่า:</p>
                        <ul class="text-sm text-gray-700">
                            <li>📅 ครึ่งวัน: {{ number_format($kitchen->halfdayprice) }} บาท</li>
                            <li>📆 เต็มวัน: {{ number_format($kitchen->fulldayprice) }} บาท</li>
                        </ul>

                        <!-- ปุ่มดูรายละเอียด -->
                        <div class="mt-auto text-right">
                            <a href="{{ route('studiodetail', $kitchen->idStudio_Kitchen) }}" 
                               class="bg-red-500 text-white px-4 py-2 rounded-lg text-sm font-semibold">
                                ดูรายละเอียด
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- ✅ Paginator -->
        <div class="mt-6 flex justify-center">
            {{ $kitchens->appends(['q' => request('q'), 'capacity' => request('capacity')])->links() }}
        </div>
    @endif
</div>

<!-- CSS ปรับปุ่ม Swiper -->
<style>
    .swiper-button-prev,
    .swiper-button-next {
        background-color: rgba(0, 0, 0, 0.5);
        color: white !important;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        transition: background 0.3s, transform 0.2s;
        z-index: 10;
        cursor: pointer;    
        opacity: 0.8;
    }

    .swiper-button-prev:hover,
    .swiper-button-next:hover {
        background-color: black !important;
        color: white !important;
        transform: scale(1.1);
    }

    .swiper-button-prev { left: 10px !important; }
    .swiper-button-next { right: 10px !important; }

    .bg-white {
        border: 1px solid #ddd;
        transition: box-shadow 0.3s ease-in-out;
    }

    .bg-white:hover {
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
    }

    .swiper-slide {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100%;
        background-color: white;
    }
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

<!-- JavaScript -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        setTimeout(() => {
            document.querySelectorAll(".swiper").forEach((swiperElement) => {
                let nextBtn = swiperElement.parentElement.querySelector(".swiper-button-next");
                let prevBtn = swiperElement.parentElement.querySelector(".swiper-button-prev");

                if (swiperElement && nextBtn && prevBtn) {
                    new Swiper(swiperElement, {
                        slidesPerView: 1,
                        spaceBetween: 10,
                        loop: true,
                        autoplay: { delay: 5000, disableOnInteraction: false },
                        navigation: { nextEl: nextBtn, prevEl: prevBtn },
                        pagination: { el: swiperElement.querySelector(".swiper-pagination"), clickable: true },
                    });
                }
            });
        }, 100);
    });

    document.addEventListener("DOMContentLoaded", function () {
        const capacityFilter = document.getElementById("capacityFilter");
        const kitchenItems = document.querySelectorAll(".kitchen-item");

        capacityFilter.addEventListener("input", function () {
            let selectedCapacity = parseInt(this.value, 10);

            kitchenItems.forEach(item => {
                const itemCapacity = parseInt(item.getAttribute("data-capacity"), 10);
                item.style.display = (isNaN(selectedCapacity) || itemCapacity >= selectedCapacity) ? "flex" : "none";
            });
        });
    });
</script>
@endsection
