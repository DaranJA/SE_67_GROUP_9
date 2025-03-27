
@extends('layouts.navbaruser')
@section('title', 'สรุปการสมัครคอร์ส')

@section('content')
<body class="bg-gray-100 p-6">
    <div class="container mx-auto p-6">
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

        <!-- สรุปการสมัครคอร์ส -->
        <div class="bg-white p-6 rounded shadow-md">
            <div class="text-center mb-6">
                <h3 class="text-2xl font-bold text-gray-800 mb-2">สรุปการสมัครคอร์ส</h3>
                <p class="text-gray-600">กรุณาตรวจสอบรายละเอียดก่อนชำระเงิน</p>
            </div>

            <!-- รายละเอียดคอร์ส -->
            <div class="mb-6">
                <h4 class="text-lg font-semibold text-gray-800 mb-4">รายละเอียดคอร์ส</h4>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-gray-600">
                                <span class="font-semibold">👨‍🍳 เชฟ:</span> {{ $course->chef }}
                            </p>
                        </div>
                        <div>
                            <p class="text-gray-600">
                                <span class="font-semibold">👥 จำนวนที่เปิดรับ:</span> {{ $course->spots }} คน
                            </p>
                        </div>
                        <div>
                            <p class="text-gray-600">
                                <span class="font-semibold">✅ สมัครแล้ว:</span> {{ $course->current_students ?? 0 }} คน
                            </p>
                        </div>
                        <div>
                            <p class="text-gray-600">
                                <span class="font-semibold">⏰ วันที่ปิดรับสมัคร:</span>
                                {{ \Carbon\Carbon::parse($course->deadline)->locale('th')->isoFormat('D MMMM YYYY') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- รายการเมนู -->
            <div class="mb-6">
                <h4 class="text-lg font-semibold text-gray-800 mb-4">🍳 รายการเมนูที่จะได้เรียน</h4>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="grid grid-cols-1 gap-4">
                        @php
                            $menuNames = is_array($course->menu_names) ? $course->menu_names : explode(',', $course->menu_names);
                            $menuDescriptions = is_array($course->menu_descriptions) ? $course->menu_descriptions : explode(',', $course->menu_descriptions);
                            $menuPictures = is_array($course->menu_pictures) ? $course->menu_pictures : explode(',', $course->menu_pictures);
                            $menuNames = array_filter(array_map('trim', $menuNames));
                            $menuDescriptions = array_filter(array_map('trim', $menuDescriptions));
                            $menuPictures = array_filter(array_map('trim', $menuPictures));
                        @endphp
                        @foreach($menuNames as $index => $menuName)
                            <div class="p-4 bg-white rounded-lg shadow-sm">
                                <div class="flex gap-4">
                                    <div class="w-1/4">
                                        @if(isset($menuPictures[$index]))
                                            <img src="{{ asset('storage/' . $menuPictures[$index]) }}" 
                                                 alt="{{ $menuName }}"
                                                 class="w-full h-32 object-cover rounded-lg">
                                        @else
                                            <div class="w-full h-32 bg-gray-100 rounded-lg flex items-center justify-center">
                                                <span class="text-gray-400">ไม่มีรูปภาพ</span>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="w-3/4">
                                        <h5 class="font-semibold text-lg mb-2">{{ $menuName }}</h5>
                                        @if(isset($menuDescriptions[$index]))
                                            <p class="text-gray-600">{{ $menuDescriptions[$index] }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- ข้อมูลสถานที่เรียนและวันที่เรียน -->
            <div class="mb-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">📅 ตารางเรียน</h3>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        @if(count($course->locations) > 0)
                            <div class="space-y-4">
                                @foreach($course->locations as $location)
                                    <div class="border-b border-gray-200 pb-4 last:border-b-0">
                                        <h4 class="font-semibold text-lg text-gray-700 mb-2">📍 {{ $location }}</h4>
                                        <div class="ml-4">
                                            @foreach($course->schedule[$location]['dates'] as $index => $date)
                                                <div class="mb-4 p-3 bg-white rounded-lg shadow-sm">
                                                    <div class="flex items-center mb-2">
                                                        <span class="inline-block w-24 text-gray-600">📅 วันที่:</span>
                                                        <span class="font-medium">{{ \Carbon\Carbon::parse($date)->locale('th')->isoFormat('D MMMM YYYY') }}</span>
                                                    </div>
                                                    @if(isset($course->schedule[$location]['times'][$index]) && !empty($course->schedule[$location]['times'][$index]))
                                                        <div class="flex items-center">
                                                            <span class="inline-block w-24 text-gray-600">⏰ เวลา:</span>
                                                            <span class="font-medium">
                                                                @php
                                                                    $time = $course->schedule[$location]['times'][$index];
                                                                    $time = str_replace('.', ':', $time);
                                                                    echo $time . ' น.';
                                                                @endphp
                                                            </span>
                                                        </div>
                                                    @elseif(isset($course->schedule[$location]['times']) && count($course->schedule[$location]['times']) > 0)
                                                        <div class="flex items-center">
                                                            <span class="inline-block w-24 text-gray-600">⏰ เวลา:</span>
                                                            <span class="font-medium">
                                                                @php
                                                                    $time = $course->schedule[$location]['times'][0];
                                                                    $time = str_replace('.', ':', $time);
                                                                    echo $time . ' น.';
                                                                @endphp
                                                            </span>
                                                        </div>
                                                    @else
                                                        <div class="flex items-center">
                                                            <span class="inline-block w-24 text-gray-600">⏰ เวลา:</span>
                                                            <span class="font-medium">ยังไม่กำหนดเวลา</span>
                                                        </div>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500">ยังไม่มีข้อมูลตารางเรียน</p>
                        @endif
                    </div>
                </div>

            <!-- สรุปราคา -->
            <div class="mb-6">
                <h4 class="text-lg font-semibold text-gray-800 mb-4">💰 สรุปราคา</h4>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">ราคาคอร์ส</span>
                            <span class="font-medium">{{ number_format($course->price) }} บาท</span>
                        </div>
                        <div class="border-t border-gray-200 pt-3 mt-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600">ยอดรวมทั้งหมด</span>
                                <span class="text-2xl font-bold text-red-600">{{ number_format($course->price) }} บาท</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ปุ่มดำเนินการ -->
            <div class="flex justify-center space-x-4">
                <button onclick="window.location.href='{{ route('course.main') }}'" 
                   class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600 transition duration-300">
                    ยกเลิก
                </button>
                <form action="{{ route('course.payment', $course->id) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" 
                            class="bg-green-500 text-white px-6 py-3 rounded-lg hover:bg-green-600 transition duration-300">
                        ชำระเงิน
                    </button>
                </form>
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
</style>
</body>
@endsection