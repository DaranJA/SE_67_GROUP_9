@extends('layouts.navbaruser')
@section('title', 'คอร์สของฉัน')

@section('content')
<body class="bg-gray-100 p-6">
    <!-- เพิ่ม Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    
    <div class="container mx-auto p-6">
        <div class="flex justify-center gap-4 mb-6">
            <a href="{{ route('course.main') }}" 
               class="bg-gray-400 text-white px-4 py-2 rounded-lg shadow-md text-sm font-semibold hover:bg-gray-500">
                คอร์สทั้งหมด
            </a>
            <button class="bg-red-500 text-white px-4 py-2 rounded-lg shadow-md text-sm font-semibold cursor-default">
                คอร์สของฉัน
            </button>
        </div>

        <!-- แสดงข้อความแจ้งเตือน -->
        @if(isset($message) && $message)
            <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-4" role="alert">
                <p>{{ $message }}</p>
            </div>
        @endif

        <!-- Layout แบบแนวนอน -->
        <div class="space-y-6">
            @if(isset($courses) && $courses->count() > 0)
                @foreach ($courses as $course)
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
                                        @foreach($uniqueLocations as $location)
                                            <span class="block">{{ $location }}</span>
                                        @endforeach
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

                            <!-- ปุ่มดูรายละเอียดและแก้ไข -->
                            <div class="mt-auto text-right flex justify-end gap-2">
                                <a href="{{ route('course.detail', $course->id) }}" 
                                    class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition duration-300">
                                    ดูรายละเอียด
                                </a>
                                <a href="{{ route('chef.courses.edit', $course->id) }}" 
                                    class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition duration-300 flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    แก้ไข
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach

                <!-- Paginator -->
                <div class="mt-6 flex justify-center">
                    {{ $courses->links() }}
                </div>
            @else
                <div class="text-center text-gray-500 py-8">
                    ไม่พบข้อมูลคอร์ส
                </div>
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
            min-height: 200px;
        }

        .swiper-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 4px;
        }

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
    <!-- เพิ่ม Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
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
    <script>
        // เพิ่มฟังก์ชันสำหรับการค้นหาแบบ real-time
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.querySelector('input[placeholder="🔍︎ ค้นหา..."]');
            const courseItems = document.querySelectorAll('.course-item');

            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase().trim();
                
                courseItems.forEach(item => {
                    const menuNames = item.querySelector('h2').textContent.toLowerCase();
                    const chefName = item.querySelector('p').textContent.toLowerCase();
                    const location = item.querySelector('span:has-text("📍")')?.nextElementSibling?.textContent.toLowerCase() || '';
                    
                    if (menuNames.includes(searchTerm) || 
                        chefName.includes(searchTerm) || 
                        location.includes(searchTerm)) {
                        item.style.display = 'flex';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });
    </script>
</body>
@endsection
