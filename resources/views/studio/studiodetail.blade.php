@extends('layouts/navbaruser')
@section('title', 'รายละเอียดห้องครัว')
@section('content')

<body class="bg-gray-100 p-6">
<div class="container mx-auto">
    <h1 class="text-3xl text-white font-bold text-center mb-6">{{ $kitchen->roomname }}</h1>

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
        <p class="text-sm text-gray-600">🏢 Studio: {{ $kitchen->studio->name }}</p>

        <!-- อุปกรณ์ทั้งหมด -->
        <p class="text-sm font-semibold mt-2">🔪 อุปกรณ์ที่มี:</p>
        <ul class="text-sm text-gray-700">
            @foreach ($kitchen->equipments as $equipment)
                <li>- {{ $equipment->name }} (ขนาด {{ $equipment->size }})</li>
            @endforeach
        </ul>

        <!-- ราคา -->
        <p class="text-sm text-gray-600 mt-2">💰 ราคา:</p>
        <ul class="text-sm text-gray-700">
            <li>1/2 วัน (4 ชั่วโมง) ราคา {{ number_format($kitchen->halfdayprice) }} บาท</li>
            <li>1 วัน (8 ชั่วโมง) ราคา {{ number_format($kitchen->fulldayprice) }} บาท</li>
        </ul>

        <!-- ปุ่มย้อนกลับและปุ่มเช่าสตูดิโอ -->
        <div class="mt-6 flex justify-between">
            <!-- ปุ่มย้อนกลับ -->
            <a href="{{ route('studio.index') }}" 
               class="bg-gray-500 text-white px-4 py-2 rounded-lg shadow-md text-sm font-semibold">
                ⬅ กลับสู่หน้าหลัก
            </a>

            <!-- ปุ่มเช่าสตูดิโอ -->
            <a href="{{ route('studio.rent', $kitchen->idStudio_Kitchen) }}" 
               class="bg-red-500 text-white px-6 py-2 rounded-lg shadow-md text-sm font-semibold">
                📅 เช่าสตูดิโอ
            </a>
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

</body>
@endsection
