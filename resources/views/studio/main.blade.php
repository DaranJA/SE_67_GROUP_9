@extends('layouts/navbarstudio')
@section('title', 'หน้าหลักของสตูดิโอ')
@section('content')
<body class="bg-gray-100 p-6">
    <div class="container mx-auto p-6">

        <!-- ปุ่มเลือกสตูดิโอ -->
        <div class="flex justify-center gap-4 mb-6">
            <button class="bg-red-500 text-white px-4 py-2 rounded-lg shadow-md text-sm font-semibold cursor-default">
                สตูดิโอทั้งหมด
            </button>

            <a href="{{ route('studio.myKitchens') }}" 
            class="bg-gray-400 text-white px-4 py-2 rounded-lg shadow-md text-sm font-semibold hover:bg-gray-500">
                สตูดิโอของฉัน
            </a>
        </div>

        <!-- Layout แบบแนวนอน -->
        <div class="space-y-6">
            @foreach ($studios as $studio)
                @foreach ($studio->kitchens as $kitchen)
                    <div class="bg-white rounded-lg shadow-md flex overflow-hidden">
                        <!-- รูปภาพ Swiper (ซ้าย) -->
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

                        <!-- ปุ่มควบคุม -->
                        @if($kitchen->pictures->count() > 1)
                            <div class="swiper-button-prev prev-{{ $kitchen->idStudio_Kitchen }}"></div>
                            <div class="swiper-button-next next-{{ $kitchen->idStudio_Kitchen }}"></div>
                        @endif
                    </div>
                        <!-- ข้อมูลห้องครัว (ขวา) -->
                        <div class="w-2/3 flex flex-col p-4">
                            <h2 class="text-lg font-semibold">{{ $kitchen->roomname }}</h2>
                            <p class="text-sm text-gray-600">📍 ที่ตั้ง: {{ $kitchen->location }}</p>
                            <p class="text-sm text-gray-600">👥 ความจุ: <span class="font-semibold">{{ $kitchen->capacity }} คน</span></p>
                            <p class="text-sm text-gray-600">🏢 Studio: {{ $studio->name }}</p>

                            <!-- อุปกรณ์ -->
                            <p class="text-sm font-semibold mt-2">🔪 อุปกรณ์ :</p>
                            <ul class="text-sm text-gray-700">
                                @php
                                    $displayEquipments = $kitchen->equipments->take(3);
                                @endphp
                                @if ($displayEquipments->isEmpty())
                                    <li class="text-gray-500">- ไม่มีข้อมูล -</li>
                                @else
                                    @foreach ($displayEquipments as $equipment)
                                        <li>- {{ $equipment->name }}</li>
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

                            <!-- ปุ่มดูรายละเอียด (อยู่ขวาล่าง) -->
                            <div class="mt-auto text-right">
                                <a href="{{ route('studiodetail', $kitchen->idStudio_Kitchen) }}" 
                                class="bg-red-500 text-white px-4 py-2 rounded-lg text-sm font-semibold">
                                    ดูรายละเอียด
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endforeach
        </div>
    </div>


</body>
<!-- CSS ปรับปุ่ม Swiper -->

        <style>
         .swiper-button-prev,
        .swiper-button-next {
            background-color: rgba(0, 0, 0, 0.5);
            color: white !important;
            border-radius: 50%;
            width: 50px; /* ปรับให้เล็กลง */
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

        .swiper-button-prev {
            left: 10px !important;
        }

        .swiper-button-next {
            right: 10px !important;
        }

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
