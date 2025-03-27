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
        
        <!-- เพิ่มปุ่มสร้างคอร์สใหม่ -->
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-semibold text-white">กรองตามสถานะ:</h3>
            <a href="{{ route('chef.createCourse') }}" 
               class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow-md transition-all duration-300 transform hover:scale-105 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                สร้างคอร์สใหม่
            </a>
        </div>

        <!-- เพิ่มปุ่มกรองตามสถานะ -->
        <div class="mb-6">
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('course.myCourse', ['status' => 'all']) }}" 
                   class="px-4 py-2 rounded-lg text-sm font-medium transition-all duration-300 
                   {{ !request()->has('status') || request('status') == 'all' ? 'bg-red-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                    ทั้งหมด
                </a>
                <a href="{{ route('course.myCourse', ['status' => 'closing']) }}" 
                   class="px-4 py-2 rounded-lg text-sm font-medium transition-all duration-300 
                   {{ request('status') == 'closing' ? 'bg-yellow-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                    กำลังปิดคอร์ส
                </a>
                <a href="{{ route('course.myCourse', ['status' => 'openning']) }}" 
                   class="px-4 py-2 rounded-lg text-sm font-medium transition-all duration-300 
                   {{ request('status') == 'openning' ? 'bg-green-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                    กำลังเปิดคอร์ส
                </a>
                <a href="{{ route('course.myCourse', ['status' => 'closed']) }}" 
                   class="px-4 py-2 rounded-lg text-sm font-medium transition-all duration-300 
                   {{ request('status') == 'closed' ? 'bg-red-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                    ปิดรับสมัคร
                </a>
                <a href="{{ route('course.myCourse', ['status' => 'complete']) }}" 
                   class="px-4 py-2 rounded-lg text-sm font-medium transition-all duration-300 
                   {{ request('status') == 'complete' ? 'bg-gray-700 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                    การสอนเสร็จสิ้น
                </a>
            </div>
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
                                $pictures = is_array($course->menu_pictures) ? $course->menu_pictures : explode(',', $course->menu_pictures);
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
                                <h2 class="text-lg font-semibold">{{ is_array($course->menu_names) ? implode(', ', $course->menu_names) : implode(', ', explode(',', $course->menu_names)) }}</h2>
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
                                    $locations = is_array($course->locations) ? $course->locations : explode(',', $course->locations);
                                    $dates = is_array($course->course_dates) ? $course->course_dates : explode(',', $course->course_dates);
                                    $uniqueLocations = array_unique(array_filter($locations));
                                    $uniqueDates = array_unique(array_filter($dates));
                                @endphp
                                
                                @if(count($uniqueLocations) > 0)
                                    <div class="text-sm text-gray-600">
                                        <span class="font-semibold">📍 สถานที่เรียน:</span> 
                                        <div class="ml-4 mt-1">
                                            @foreach($uniqueLocations as $index => $location)
                                                <div class="flex items-center mb-1">
                                                    <span class="w-6 h-6 bg-gray-100 rounded-full flex items-center justify-center text-sm mr-2">{{ $index + 1 }}</span>
                                                    <span>{{ $location }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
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
                            
                            <!-- เพิ่มส่วนแสดงสถานะและปุ่มเปิด/ปิดคอร์ส -->
                            <div class="mt-2 flex flex-col">
                                <div class="flex items-center mb-2">
                                    <span class="text-sm mr-2 font-semibold">สถานะ:</span>
                                    @if(isset($course->status))
                                        @if($course->status == 'closing')
                                            <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-sm rounded-full font-medium">ปิดการมองเห็น</span>
                                        @elseif($course->status == 'openning')
                                            <span class="px-3 py-1 bg-green-100 text-green-800 text-sm rounded-full font-medium">เปิดให้ลงทะเบียน</span>
                                        @elseif($course->status == 'closed')
                                            <span class="px-3 py-1 bg-red-100 text-red-800 text-sm rounded-full font-medium">ปิดการลงทะเบียน</span>
                                        @elseif($course->status == 'complete')
                                            <span class="px-3 py-1 bg-gray-100 text-gray-800 text-sm rounded-full font-medium">เสร็จสิ้น</span>
                                        @endif
                                    @else
                                        <span class="px-3 py-1 bg-gray-100 text-gray-800 text-sm rounded-full font-medium">ไม่ระบุ</span>
                                    @endif
                                </div>
                                
                                @if(isset($course->status))
                                    @if($course->status == 'closing')
                                        <form action="{{ route('chef.courses.open', $course->id) }}" method="POST" class="mb-3">
                                            @csrf
                                            <button type="submit" class="w-full bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition duration-300 flex items-center justify-center font-medium">
                                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                                เปิดคอร์สให้ผู้ใช้ทั่วไปมองเห็น
                                            </button>
                                        </form>
                                    @elseif($course->status == 'openning')
                                        <form action="{{ route('chef.courses.close', $course->id) }}" method="POST" class="mb-3">
                                            @csrf
                                            <button type="submit" class="w-full bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition duration-300 flex items-center justify-center font-medium">
                                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path>
                                                </svg>
                                                ปิดการรับสมัครคอร์สนี้
                                            </button>
                                        </form>
                                        
                                        <!-- แสดงข้อมูลเพิ่มเติมเกี่ยวกับการปิดคอร์สอัตโนมัติ -->
                                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 mb-3 text-sm">
                                            <p class="font-medium text-blue-800 mb-1">การปิดคอร์สอัตโนมัติ:</p>
                                            <ul class="list-disc list-inside text-blue-700 space-y-1">
                                                <li>คอร์สจะปิดรับสมัครอัตโนมัติเมื่อมีผู้สมัครครบ {{ $course->spots }} คน</li>
                                                <li>คอร์สจะปิดรับสมัครอัตโนมัติเมื่อถึงวันที่ {{ \Carbon\Carbon::parse($course->deadline)->locale('th')->isoFormat('D MMMM YYYY') }}</li>
                                            </ul>
                                        </div>
                                    @elseif($course->status == 'closed')
                                        <!-- เพิ่มปุ่มการสอนเสร็จสิ้น -->
                                        <form action="{{ route('chef.courses.complete', $course->id) }}" method="POST" class="mb-3">
                                            @csrf
                                            <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-300 flex items-center justify-center font-medium">
                                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                ยืนยันการสอนเสร็จสิ้น
                                            </button>
                                        </form>
                                        
                                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 mb-3 text-sm">
                                            <p class="font-medium text-blue-800 mb-1">หมายเหตุ:</p>
                                            <p class="text-blue-700">กดปุ่ม "ยืนยันการสอนเสร็จสิ้น" เมื่อคุณได้ทำการสอนคอร์สนี้เสร็จสิ้นแล้ว การกระทำนี้ไม่สามารถย้อนกลับได้</p>
                                        </div>
                                    @elseif($course->status == 'complete')
                                        <!-- เพิ่มส่วนนี้: แสดงข้อมูลเพิ่มเติมสำหรับคอร์สที่เสร็จสิ้นแล้ว -->
                                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 mb-3 text-sm">
                                            <p class="font-medium text-gray-800 mb-1">คอร์สนี้เสร็จสิ้นแล้ว</p>
                                            <p class="text-gray-600">คอร์สนี้ได้ดำเนินการเสร็จสิ้นแล้ว ขอบคุณที่ใช้บริการของเรา</p>
                                            
                                            @php
                                                $studentCount = $course->current_students ?? 0;
                                                $maxStudents = $course->spots;
                                                $fillRate = $maxStudents > 0 ? ($studentCount / $maxStudents) * 100 : 0;
                                            @endphp
                                            
                                            <div class="mt-2">
                                                <p class="text-sm text-gray-700 mb-1">อัตราการเข้าร่วม: {{ number_format($fillRate, 0) }}%</p>
                                                <div class="w-full bg-gray-200 rounded-full h-2.5">
                                                    <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ $fillRate }}%"></div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endif
                            </div>

                            <!-- ปุ่มดูรายละเอียด แก้ไข และลบ (แสดงเพียงครั้งเดียว) -->
                            <div class="mt-auto text-right flex justify-end gap-2">
                                <a href="{{ route('course.detail', $course->id) }}" 
                                    class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition duration-300">
                                    ดูรายละเอียด
                                </a>
                                
                                @if(!isset($course->status) || $course->status == 'closing')
                                    <a href="{{ route('chef.courses.edit', $course->id) }}" 
                                        class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition duration-300 flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                        แก้ไข
                                    </a>
                                    
                                    @if(($course->current_students ?? 0) == 0)
                                        <button 
                                            type="button"
                                            onclick="showDeleteConfirm({{ $course->id }})"
                                            class="bg-gray-700 text-white px-4 py-2 rounded-lg hover:bg-gray-800 transition duration-300 flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                            ลบคอร์ส
                                        </button>
                                    @else
                                        <button 
                                            disabled
                                            class="bg-gray-400 text-white px-4 py-2 rounded-lg cursor-not-allowed flex items-center opacity-50" 
                                            title="ไม่สามารถลบคอร์สที่มีผู้สมัครแล้ว">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                            ลบคอร์ส
                                        </button>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach

                <!-- Paginator -->
                <div class="mt-6 flex justify-center">
                    @if(request()->has('status'))
                        {{ $courses->appends(['status' => request('status')])->links() }}
                    @else
                        {{ $courses->links() }}
                    @endif
                </div>
            @else
                <div class="text-center text-gray-500 py-8">
                    ไม่พบข้อมูลคอร์ส
                </div>
            @endif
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

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }

        .animate-fadeIn {
            animation: fadeIn 0.2s ease-out forwards;
        }

        #deleteConfirmModal {
            transition: all 0.3s ease;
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
    <script>
        let courseIdToDelete = null;
        
        function showDeleteConfirm(courseId) {
            courseIdToDelete = courseId;
            const modal = document.getElementById('deleteConfirmModal');
            modal.classList.remove('hidden');
            
            // Add animation
            const modalContent = modal.querySelector('div');
            modalContent.classList.add('animate-fadeIn');
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('deleteConfirmModal');
            const cancelBtn = document.getElementById('cancelDelete');
            const confirmBtn = document.getElementById('confirmDelete');
            const deleteForm = document.getElementById('deleteForm');
            
            // Close modal when cancel is clicked
            cancelBtn.addEventListener('click', function() {
                modal.classList.add('hidden');
                courseIdToDelete = null;
            });
            
            // Handle delete confirmation
            confirmBtn.addEventListener('click', function() {
                if (courseIdToDelete) {
                    deleteForm.action = `/chef/courses/${courseIdToDelete}/delete`;
                    deleteForm.submit();
                }
            });
            
            // Close modal when clicking outside
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    modal.classList.add('hidden');
                    courseIdToDelete = null;
                }
            });
        });
    </script>
    

<!-- Delete Confirmation Modal -->
<div id="deleteConfirmModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg shadow-xl p-6 max-w-md w-full">
        <div class="text-center">
            <svg class="mx-auto mb-4 text-red-600 w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
            </svg>
            <h3 class="text-xl font-bold text-gray-900 mb-2">ยืนยันการลบคอร์ส</h3>
            <p class="text-gray-600 mb-6">คุณแน่ใจหรือไม่ว่าต้องการลบคอร์สนี้? การดำเนินการนี้ไม่สามารถย้อนกลับได้</p>
        </div>
        <div class="flex justify-center gap-4">
            <button id="cancelDelete" class="px-4 py-2 bg-gray-300 text-gray-800 rounded-lg hover:bg-gray-400 transition duration-300">
                ยกเลิก
            </button>
            <button id="confirmDelete" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition duration-300">
                ยืนยันการลบ
            </button>
        </div>
    </div>
</div>

<form id="deleteForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

</body>
@endsection

