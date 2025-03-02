@extends('layouts/navbarstudio')
@section('title', 'ห้องครัวของฉัน')
    
@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-3xl font-bold text-center mb-6">ห้องครัวของฉัน</h1>

    <!-- ปุ่มเพิ่มห้องครัว -->
    <div class="mb-6 text-right">
        <a href="{{ route('studio.create') }}" 
           class="bg-green-500 text-white px-4 py-2 rounded-lg shadow-md text-sm font-semibold">
            ➕ เพิ่มห้องครัว
        </a>
    </div>

    <!-- แจ้งเตือนเมื่อมีการอัปเดต -->
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-2 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- รายการห้องครัว -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($kitchens as $kitchen)
            <div class="bg-white rounded-lg shadow-md p-4 flex flex-col">
                <!-- รูปภาพ Swiper -->
                <div class="relative w-full h-64 rounded-lg overflow-hidden">
                <div class="swiper kitchenSwiper-{{ $kitchen->idStudio_Kitchen }}">
                    <div class="swiper-wrapper">
                        @foreach ($kitchen->pictures as $picture)
                            <div class="swiper-slide flex justify-center items-center">
                                <img src="{{ asset('storage/' . $picture->picture) }}" 
                                    class="w-full h-64 object-cover rounded-lg aspect-[16/9]">
                            </div>
                        @endforeach
                    </div>
                    
                    <div class="swiper-pagination"></div>
                </div>

                <!-- ปุ่มควบคุมการเลื่อน -->
                @if($kitchen->pictures->count() > 1)
                    <div class="swiper-button-prev prev-{{ $kitchen->idStudio_Kitchen }}"></div>
                    <div class="swiper-button-next next-{{ $kitchen->idStudio_Kitchen }}"></div>
                @endif
    </div>
                <!-- รายละเอียดห้องครัว -->
                <div class="mt-4 flex-grow">
                    <h2 class="text-lg font-semibold">{{ $kitchen->roomname }}</h2>
                    <p class="text-sm text-gray-600">📍 ที่ตั้ง: {{ $kitchen->location }}</p>
                    <p class="text-sm text-gray-600">👥 ความจุ: {{ $kitchen->capacity }} คน</p>

                    <!-- ข้อมูล Studio ที่เกี่ยวข้อง -->
                    <p class="text-sm font-semibold mt-2">🏢 Studio: {{ $kitchen->studio->name }}</p>

                    <!-- ราคา -->
                    <p class="text-sm font-semibold mt-2">💰 ราคาเช่า:</p>
                    <ul class="text-sm text-gray-700">
                        <li>📅 ครึ่งวัน: {{ number_format($kitchen->halfdayprice) }} บาท</li>
                        <li>📆 เต็มวัน: {{ number_format($kitchen->fulldayprice) }} บาท</li>
                    </ul>

                    <!-- รายการอุปกรณ์ -->
                    <p class="text-sm font-semibold mt-2">🔧 อุปกรณ์ที่มี:</p>
                    <ul class="text-sm text-gray-700">
                        @foreach ($kitchen->equipments->take(3) as $equipment)
                            <li>🛠️ {{ $equipment->name }} ({{ $equipment->size ?? 'ไม่ระบุขนาด' }})</li>
                        @endforeach
                        @if($kitchen->equipments->count() > 3)
                            <li class="text-gray-500">+ อื่นๆ</li>
                        @endif
                    </ul>
                </div>

                <!-- ปุ่มแก้ไขและลบ -->
                <div class="mt-4 flex justify-between items-center gap-2">
                    <a href="{{ route('studio.edit', $kitchen->idStudio_Kitchen) }}" 
                        class="bg-blue-500 text-white px-4 py-2 rounded-lg shadow-md text-sm font-semibold w-full text-center">
                        ✏️ แก้ไข
                    </a>

                    <form action="{{ route('studio.delete', $kitchen->idStudio_Kitchen) }}" method="POST" 
                        onsubmit="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                            class="bg-red-500 text-white px-4 py-2 rounded-lg shadow-md text-sm font-semibold w-full text-center">
                            🗑️ ลบ
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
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
<!-- JavaScript สำหรับ Swiper -->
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
