@extends('layouts.navbaruser')
@section('title', 'คอร์สที่สมัครแล้ว')

@section('content')
<body class="bg-gray-100 p-6">
    <!-- เพิ่ม Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    
    <div class="container mx-auto p-6 bg-white rounded-lg shadow-md">
        <!-- ปุ่มย้อนกลับ -->
        <div class="mb-4">
            <a href="{{ route('course.main') }}" 
               class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-4 rounded-lg shadow inline-flex items-center transition-all">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                กลับไปหน้าคอร์สทั้งหมด
            </a>
        </div>
        <h3 class="text-grey-500 text-2xl font-bold mb-2">คอร์สที่สมัครแล้ว</h3>
        <!-- แสดงคอร์สที่สมัครแล้ว -->
        <div class="space-y-6">
            @if($courses->isEmpty())
                <div class="text-center text-gray-500 py-8">
                    <p>{{ $message }}</p>
                </div>
            @else
                @foreach($courses as $course)
                    <div class="bg-white rounded-lg shadow-md flex overflow-hidden course-item" data-price="{{ $course->price }}">
                        <!-- รูปภาพเมนู -->
                        <div class="w-1/3 relative p-4">
                            @php
                                $pictures = explode(',', $course->menu_pictures);
                                $pictures = array_filter($pictures); // ลบค่า null หรือ empty
                            @endphp
                            @if(count($pictures) > 0)
                                @if(count($pictures) == 1)
                                    <!-- แสดงรูปภาพเดียว -->
                                    <div class="h-full border-2 border-gray-200 rounded-lg overflow-hidden">
                                        <img src="{{ asset('storage/' . trim($pictures[0])) }}" 
                                             alt="รูปภาพเมนู"
                                             class="w-full h-full object-cover">
                                    </div>
                                @else
                                    <!-- ใช้ Swiper สำหรับหลายรูปภาพ -->
                                    <div class="swiper courseSwiper h-full border-2 border-gray-200 rounded-lg overflow-hidden">
                                        <div class="swiper-wrapper">
                                            @foreach($pictures as $picture)
                                                <div class="swiper-slide">
                                                    <img src="{{ asset('storage/' . trim($picture)) }}" 
                                                         alt="รูปภาพเมนู"
                                                         class="w-full h-full object-cover">
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="swiper-pagination"></div>
                                        <div class="swiper-button-next"></div>
                                        <div class="swiper-button-prev"></div>
                                    </div>
                                @endif
                            @else
                                <!-- แสดงข้อความเมื่อไม่มีรูปภาพ -->
                                <div class="h-full border-2 border-gray-200 rounded-lg overflow-hidden bg-gray-100 flex items-center justify-center">
                                    <span class="text-gray-400">ไม่มีรูปภาพ</span>
                                </div>
                            @endif
                        </div>

                        <!-- ข้อมูลคอร์ส -->
                        <div class="w-2/3 flex flex-col p-4">
                            <div class="flex justify-between items-start">
                                <h2 class="text-lg font-semibold">{{ implode(', ', explode(',', $course->menu_names)) }}</h2>
                                <div class="bg-gray-100 px-3 py-1 rounded-full text-sm flex items-center gap-1">
                                    <span class="text-gray-600">สมัครแล้ว:</span>
                                    <span class="text-green-600 font-semibold">{{ $course->current_students ?? 0 }}</span>
                                    <span class="text-gray-600">/</span>
                                    <span class="font-semibold">{{ $course->spots }}</span>
                                </div>
                            </div>
                            <p class="text-sm text-gray-600">👨‍🍳 เชฟ: {{ $course->chef }}</p>
                            
                            <!-- ข้อมูลที่อยู่และจำนวนคน -->
                            <div class="mt-2 space-y-2">
                                @php
                                    $locations = explode(',', $course->locations);
                                    $dates = explode(',', $course->course_dates);
                                    $uniqueLocations = array_unique(array_filter($locations));
                                    $uniqueDates = array_unique(array_filter($dates));
                                @endphp
                                
                                @if(count($uniqueLocations) > 0)
                                    <p class="text-sm text-gray-600">
                                        <span class="font-semibold">📍 สถานที่เรียน:</span> 
                                        <div class="ml-4 mt-1">
                                            @foreach($uniqueLocations as $index => $location)
                                                <div class="flex items-center mb-1">
                                                    <span class="w-6 h-6 bg-gray-100 rounded-full flex items-center justify-center text-sm mr-2">{{ $index + 1 }}</span>
                                                    <span>{{ $location }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </p>
                                @endif

                                @if(count($uniqueDates) > 0)
                                    <p class="text-sm text-gray-600">
                                        <span class="font-semibold">📅 วันที่เรียน:</span> 
                                        @foreach($uniqueDates as $date)
                                            <span class="block">{{ \Carbon\Carbon::parse($date)->locale('th')->isoFormat('D MMMM YYYY') }}</span>
                                        @endforeach
                                    </p>
                                @endif

                                <p class="text-sm text-gray-600">
                                    <span class="font-semibold">⏰ วันที่ปิดรับสมัคร:</span> 
                                    <span class="font-semibold">{{ \Carbon\Carbon::parse($course->deadline)->locale('th')->isoFormat('D MMMM YYYY') }}</span>
                                </p>
                            </div>

                            <!-- ราคา -->
                            <p class="text-sm text-gray-600 mt-2">💰 ราคา:</p>
                            <p class="text-lg font-bold text-red-600">{{ number_format($course->price) }} บาท</p>

                            <!-- ปุ่มดูรายละเอียด -->
                            <div class="mt-auto text-right">
                                <a href="{{ route('course.detail', $course->id) }}" 
                                   class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition duration-300">
                                    ดูรายละเอียด
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>

    <style>
        .swiper-slide {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
            background-color: white;
            padding: 4px;
            min-height: 200px; /* เพิ่มความสูงขั้นต่ำ */
        }

        .swiper-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 4px;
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

    <!-- เพิ่ม Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // เริ่มต้น Swiper เฉพาะเมื่อมีเมนูมากกว่า 1 เมนู
            const swipers = document.querySelectorAll('.courseSwiper');
            if (swipers.length > 0) {
                swipers.forEach(function(swiperElement) {
                    new Swiper(swiperElement, {
                        slidesPerView: 1,
                        spaceBetween: 0,
                        loop: true,
                        pagination: {
                            el: swiperElement.querySelector('.swiper-pagination'),
                            clickable: true,
                        },
                        navigation: {
                            nextEl: swiperElement.querySelector('.swiper-button-next'),
                            prevEl: swiperElement.querySelector('.swiper-button-prev'),
                        },
                        autoplay: {
                            delay: 3000,
                            disableOnInteraction: false,
                        },
                    });
                });
            }
        });
    </script>
</body>
@endsection
