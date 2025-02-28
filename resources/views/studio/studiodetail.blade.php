@extends('layouts/navbarstudio')
@section('title', 'รายละเอียดสตูดิโอ')
@section('content')
<body class="bg-gray-100 p-6">

<div class="container mx-auto">
    <h1 class="text-3xl font-bold text-center mb-6">{{ $studio->name }}</h1>

    <div class="bg-white rounded-lg shadow-md p-4 relative">
        <!-- รูปภาพ Swiper -->
        <div class="w-full h-64 overflow-hidden rounded-lg mb-4">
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
        <div>
            <h2 class="text-lg font-semibold">รายละเอียด</h2>
            <p class="text-sm text-gray-600">ความจุ: <span class="font-semibold">{{ $studio->capacity }} คน</span></p>
            <p class="text-sm text-gray-600">ที่ตั้ง: {{ $studio->location }}</p>
            <p class="text-sm text-gray-600">ราคา:</p>
            <ul class="text-sm text-gray-700">
                <li>1/2 วัน (4 ชั่วโมง) ราคา {{ number_format($studio->half_day_price) }} บาท</li>
                <li>1 วัน (8 ชั่วโมง) ราคา {{ number_format($studio->full_day_price) }} บาท</li>
            </ul>
        </div>

        <!-- ปุ่มย้อนกลับและปุ่มเช่าสตูดิโอ -->
        <div class="mt-6 flex justify-between">
            <!-- ปุ่มย้อนกลับ -->
            <a href="{{ url('/studio') }}" 
               class="bg-gray-500 text-white px-4 py-2 rounded-lg shadow-md text-sm font-semibold">
                ⬅ ย้อนกลับ
            </a>

            <!-- ปุ่มเช่าสตูดิโอ -->
            <a href="#" 
               class="bg-red-500 text-white px-6 py-2 rounded-lg shadow-md text-sm font-semibold">
                📅 เช่าสตูดิโอ
            </a>
        </div>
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

</body>
@endsection
