@extends('layouts/navbarstudio')
@section('title', 'รายละเอียดห้องครัว')
@section('content')

<body class="bg-gray-100 p-6">
<div class="container mx-auto">
    <h1 class="text-3xl font-bold text-center mb-6">{{ $kitchen->roomname }}</h1>

    <div class="bg-white rounded-lg shadow-md p-6">
        <!-- รูปภาพ Swiper -->
        <div class="w-full h-auto overflow-hidden rounded-lg mb-4">
            <div class="swiper kitchenSwiper-{{ $kitchen->idStudio_Kitchen }}">
                <div class="swiper-wrapper">
                    @foreach ($kitchen->pictures as $picture)
                        <div class="swiper-slide">
                            <img src="{{ asset('storage/' . $picture->picture) }}" class="w-full h-full object-cover rounded-lg">
                        </div>
                    @endforeach
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </div>

        <!-- รายละเอียดห้องครัว -->
        <h2 class="text-lg font-semibold">รายละเอียด</h2>
        <p class="text-sm text-gray-600">📍 ที่ตั้ง: {{ $kitchen->location }}</p>
        <p class="text-sm text-gray-600">👥 ความจุ: {{ $kitchen->capacity }} คน</p>
        <p class="text-sm text-gray-600">🏢 Studio: {{ $kitchen->studio->name }}</p>

        <!-- อุปกรณ์ทั้งหมด -->
        <p class="text-sm font-semibold mt-2">🔧 อุปกรณ์ที่มี:</p>
        <ul class="text-sm text-gray-700">
            @foreach ($kitchen->equipments as $equipment)
                <li>🛠️ {{ $equipment->name }} (ขนาด {{ $equipment->size }})</li>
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
