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
                    <div class="w-full h-40 overflow-hidden rounded-lg">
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
@endsection
