@extends('layouts.navbaruser')
@section('title', 'ค้นหาคอร์สเรียน')

@section('content')
<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<div class="container mx-auto p-6 background-color: bg-white">
    <h1 class="text-2xl xt-white font-bold mb-6">ผลการค้นหา: "{{ $search }}"</h1>

    <!-- ปุ่มกลับไปหน้าหลักคอร์ส -->
    <div class="mb-4">
        <a href="{{ route('course.main') }}" 
           class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-4 rounded-lg shadow inline-flex items-center transition-all">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            กลับไปหน้าคอร์สทั้งหมด
        </a>
    </div>

    @if($message)
        <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-4" role="alert">
            <p>{{ $message }}</p>
        </div>
    @endif

    <div class="space-y-6">
        @foreach($courses as $course)
            <div class="bg-white rounded-lg shadow-md flex overflow-hidden course-item" data-price="{{ $course->price }}">
                <!-- รูปภาพ -->
                <div class="w-1/3 relative p-4">
                    @php
                        $pictures = is_array($course->menu_pictures) ? $course->menu_pictures : explode(',', $course->menu_pictures);
                        $pictures = array_filter($pictures);
                    @endphp
                    @if(count($pictures) > 1)
                        <div class="swiper courseSwiper h-full border-2 border-gray-200 rounded-lg overflow-hidden">
                            <div class="swiper-wrapper">
                                @foreach($pictures as $picture)
                                    <div class="swiper-slide">
                                        <img src="{{ asset('storage/' . trim($picture)) }}" class="w-full h-full object-cover" />
                                    </div>
                                @endforeach
                            </div>
                            <div class="swiper-pagination"></div>
                            <div class="swiper-button-next"></div>
                            <div class="swiper-button-prev"></div>
                        </div>
                    @elseif(count($pictures) == 1)
                        <img src="{{ asset('storage/' . trim($pictures[0])) }}" class="w-full h-full object-cover rounded-lg border" />
                    @else
                        <div class="h-full bg-gray-100 flex items-center justify-center border rounded-lg text-gray-400">ไม่มีรูปภาพ</div>
                    @endif
                </div>

                <!-- ข้อมูลคอร์ส -->
                <div class="w-2/3 flex flex-col p-4">
                    <div class="flex justify-between items-start">
                        <h2 class="text-lg font-semibold">{{ is_array($course->menu_names) ? implode(', ', $course->menu_names) : implode(', ', explode(',', $course->menu_names)) }}</h2>
                        <div class="bg-gray-100 px-3 py-1 rounded-full text-sm">
                            สมัครแล้ว: <span class="text-green-600 font-semibold">{{ $course->current_students ?? 0 }}</span> / {{ $course->spots }}
                        </div>
                    </div>
                    <p class="text-sm text-gray-600">👨‍🍳 เชฟ: {{ $course->chef }}</p>

                    <div class="mt-2 text-sm text-gray-600 space-y-1">
                        @php
                            $locations = is_array($course->locations) ? $course->locations : explode(',', $course->locations);
                            $dates = is_array($course->course_dates) ? $course->course_dates : explode(',', $course->course_dates);
                            $uniqueLocations = array_unique(array_filter($locations));
                            $uniqueDates = array_unique(array_filter($dates));
                        @endphp

                        @if(count($uniqueLocations) > 0)
                            <p>📍 สถานที่เรียน:
                                @foreach($uniqueLocations as $loc)
                                    <span class="block ml-4">{{ $loc }}</span>
                                @endforeach
                            </p>
                        @endif

                        @if(count($uniqueDates) > 0)
                            <p>📅 วันที่เรียน:
                                @foreach($uniqueDates as $date)
                                    <span class="block ml-4">{{ \Carbon\Carbon::parse($date)->locale('th')->isoFormat('D MMMM YYYY') }}</span>
                                @endforeach
                            </p>
                        @endif

                        <p>⏰ ปิดรับสมัคร: <span class="font-semibold">{{ \Carbon\Carbon::parse($course->deadline)->locale('th')->isoFormat('D MMMM YYYY') }}</span></p>
                    </div>

                    <p class="text-lg font-bold text-red-600 mt-2">💰 {{ number_format($course->price) }} บาท</p>

                    <div class="mt-auto text-right">
                        <a href="{{ route('course.detail', $course->id) }}"
                           class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition duration-300">
                            ดูรายละเอียด
                        </a>
                    </div>
                </div>
            </div>
        @endforeach

        <!-- Pagination -->
        <div class="mt-6 flex justify-center">
            {{ $courses->links() }}
        </div>
    </div>
</div>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const swipers = document.querySelectorAll('.courseSwiper');
        swipers.forEach(function (el) {
            new Swiper(el, {
                slidesPerView: 1,
                loop: true,
                pagination: {
                    el: el.querySelector('.swiper-pagination'),
                    clickable: true,
                },
                navigation: {
                    nextEl: el.querySelector('.swiper-button-next'),
                    prevEl: el.querySelector('.swiper-button-prev'),
                },
                autoplay: {
                    delay: 3000,
                },
            });
        });

        // เพิ่ม event listener สำหรับการค้นหาในหน้า search
        const searchInput = document.querySelector('input[placeholder="🔍︎ ค้นหา..."]');
        if (searchInput) {
            searchInput.addEventListener('keydown', function(event) {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    const query = this.value.trim();
                    if (query) {
                        window.location.href = "{{ route('course.mainSearch') }}?search=" + encodeURIComponent(query);
                    }
                }
            });
        }
    });
</script>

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
    .swiper-slide img {
        object-fit: cover;
        width: 100%;
        height: 100%;
    }

    .swiper-button-prev, .swiper-button-next {
        background: rgba(0, 0, 0, 0.5);
        color: white;
        border-radius: 50%;
        width: 36px;
        height: 36px;
    }

    .swiper-button-prev:hover, .swiper-button-next:hover {
        background: rgba(0, 0, 0, 0.8);
    }
</style>
@endsection
