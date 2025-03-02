@extends('layouts/navbarstudio')
@section('title', 'หน้าหลักของสตูดิโอ')
@section('content')
<body class="bg-gray-100 p-6">

<div class="container mx-auto">
    <h1 class="text-3xl font-bold text-center mb-6">รายการห้องครัวในสตูดิโอ</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($studios as $studio)
            @foreach ($studio->kitchens as $kitchen)
                <div class="bg-white rounded-lg shadow-md p-4">
                    <!-- รูปภาพ Swiper -->
                    <div class="w-full h-auto overflow-hidden rounded-lg relative">
                    <div class="swiper kitchenSwiper-{{ $kitchen->idStudio_Kitchen }}">
                        <div class="swiper-wrapper">
                            @foreach ($kitchen->pictures as $picture)
                                <div class="swiper-slide flex justify-center items-center">
                                    <img src="{{ asset('storage/' . $picture->picture) }}" 
                                        class="w-full h-64 object-cover rounded-lg">
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="swiper-pagination"></div>

                        <!-- แสดงปุ่มเลื่อนเฉพาะเมื่อมีมากกว่า 1 รูป -->
                        @if($kitchen->pictures->count() > 1)
                            <div class="swiper-button-prev prev-{{ $kitchen->idStudio_Kitchen }}"></div>
                            <div class="swiper-button-next next-{{ $kitchen->idStudio_Kitchen }}"></div>
                        @endif
                    </div>
                </div>

                    <!-- รายละเอียดห้องครัว -->
                    <h2 class="text-lg font-semibold">{{ $kitchen->roomname }}</h2>
                    <p class="text-sm text-gray-600">📍 ที่ตั้ง: {{ $kitchen->location }}</p>
                    <p class="text-sm text-gray-600">👥 ความจุ: <span class="font-semibold">{{ $kitchen->capacity }} คน</span></p>
                    <p class="text-sm text-gray-600">🏢 Studio: {{ $studio->name }}</p>

                     <!-- อุปกรณ์แบบย่อ (แสดงแค่ 3 ชิ้น) -->
                     <p class="text-sm font-semibold mt-2">🔧 อุปกรณ์ (บางส่วน):</p>
                    <ul class="text-sm text-gray-700">
                    @php
                        $displayEquipments = $kitchen->equipments->take(5); // ดึงแค่ 3 รายการ
                    @endphp

                    @if ($displayEquipments->isEmpty())
                        <li class="text-gray-500">- ไม่มีข้อมูล -</li>
                    @else
                        @foreach ($displayEquipments as $equipment)
                            <li>🛠️ {{ $equipment->name }}</li>
                        @endforeach
                    @endif

                    @if($kitchen->equipments->count() > 3)
                        <li class="text-gray-500">+ อื่นๆ</li>
                    @endif
                    </ul>

                    <!-- ราคา -->
                    <p class="text-sm text-gray-600 mt-2">💰 ราคา:</p>
                    <ul class="text-sm text-gray-700">
                        <li>1/2 วัน (4 ชั่วโมง) ราคา {{ number_format($kitchen->halfdayprice) }} บาท</li>
                        <li>1 วัน (8 ชั่วโมง) ราคา {{ number_format($kitchen->fulldayprice) }} บาท</li>
                    </ul>

                    <!-- ปุ่มดูรายละเอียด -->
                    <div class="mt-4">
                        <a href="{{ route('studiodetail', $kitchen->idStudio_Kitchen) }}" 
                           class="bg-red-500 text-white px-4 py-2 rounded-lg text-sm font-semibold">
                            ดูรายละเอียดห้องนี้
                        </a>
                    </div>
                </div>

                <script>
                    document.addEventListener("DOMContentLoaded", function () {
                        new Swiper(".kitchenSwiper-{{ $kitchen->idStudio_Kitchen }}", {
                            slidesPerView: 1,
                            spaceBetween: 10,
                            pagination: {
                                el: ".swiper-pagination",
                                clickable: true,
                            },
                        });
                    });
                </script>
            @endforeach
        @endforeach
    </div>
</div>

</body>
<!-- CSS ปรับปุ่ม Swiper -->

        <style>
            .swiper-button-prev,
        .swiper-button-next {
            background-color: rgba(0, 0, 0, 0.5); /* สีพื้นหลังโปร่งแสง */
            color: white !important; /* สีของลูกศร */
            border-radius: 50%; /* ทำให้เป็นวงกลม */
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            transition: background 0.3s;
        }

        .swiper-button-prev:hover,
        .swiper-button-next:hover {
            background-color: rgba(0, 0, 0, 0.8); /* เปลี่ยนสีเมื่อ hover */
        }

        /* ป้องกันปุ่มเลื่อนถูกบัง */
        .swiper-button-prev {
            left: 10px !important;
        }

        .swiper-button-next {
            right: 10px !important;
        }
        </style>
<script>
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

</script>

@endsection
