@extends('layouts/navbarstudio')
@section('title','หน้าหลักของสตูดิโอ')  
@section('content')
<body class="bg-gray-100 p-6">

<div class="container mx-auto">
    <h1 class="text-3xl font-bold text-center mb-6">รายการ Studio</h1>

    <div class="space-y-6">
        @foreach ($studios as $studio)
            <div class="bg-white rounded-lg shadow-md p-4 flex gap-4 items-start">
                <!-- รูปภาพ Swiper -->
                <div class="w-40 h-32 overflow-hidden rounded-lg">
                    <div class="swiper studioSwiper-{{ $studio->idtable1 }}">
                        <div class="swiper-wrapper">
                            @php
                                $images = json_decode($studio->pic_idcard, true) ?? [];
                            @endphp
                            @foreach ($images as $image)
                                <div class="swiper-slide">
                                    <img src="{{ asset('storage/' . $image) }}" class="w-full h-full object-cover rounded-lg">
                                </div>
                            @endforeach
                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>

                <!-- รายละเอียด -->
                <div class="flex-1">
                    <h2 class="text-lg font-semibold">{{ $studio->name }}</h2>
                    <p class="text-sm text-gray-600">ความจุ: <span class="font-semibold">{{ $studio-> capacity }} คน</span></p>
                    <p class="text-sm text-gray-600">ที่ตั้ง: {{ $studio->location }}</p>
                    <p class="text-sm text-gray-600">ราคา:</p>
                    <ul class="text-sm text-gray-700">
                        <li>1/2 วัน (4 ชั่วโมง) ราคา {{ number_format($studio->half_day_price) }} บาท</li>
                        <li>1 วัน (8 ชั่วโมง) ราคา {{ number_format($studio->full_day_price) }} บาท</li>
                    </ul>
                </div>

                <!-- ปุ่มดูรายละเอียด -->
                <div class="flex-shrink-0">
                    <a href="{{ route('studiodetail', $studio->idtable1) }}" class="bg-red-500 text-white px-4 py-2 rounded-lg text-sm font-semibold">
                        ดูรายละเอียด
                    </a>
                </div>
            </div>

            <script>
                document.addEventListener("DOMContentLoaded", function () {
                    new Swiper(".studioSwiper-{{ $studio->idtable1 }}", {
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
    </div>
</div>

</body>
@endsection