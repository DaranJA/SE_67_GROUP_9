@extends('layouts.navbaruser')
@section('title', 'รายละเอียดคอร์ส')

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

        <!-- แสดงรายละเอียดคอร์ส -->
        @if(isset($course))
            <div class="bg-white p-6 rounded shadow-md">
                <!-- ชื่อเมนูในคอร์ส -->
                <h2 class="text-2xl font-semibold text-gray-800 mb-4">{{ implode(', ', explode(',', $course->menu_names)) }}</h2>

                <!-- ข้อมูลเชฟ -->
                <div class="mb-4">
                    <p class="text-gray-600">
                        <span class="font-semibold">👨‍🍳 เชฟ:</span> {{ $course->chef }}
                    </p>
                </div>

                <!-- รายการเมนู -->
                <div class="mb-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">🍳 รายการเมนูที่จะได้เรียน</h3>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="grid grid-cols-1 gap-6">
                            @php
                                $menuNames = explode(',', $course->menu_names);
                                $menuDescriptions = explode(',', $course->menu_descriptions);
                                $menuPictures = explode(',', $course->menu_pictures);
                                $menuNames = array_filter(array_map('trim', $menuNames));
                                $menuDescriptions = array_filter(array_map('trim', $menuDescriptions));
                                $menuPictures = array_filter(array_map('trim', $menuPictures));
                            @endphp
                            @foreach($menuNames as $index => $menuName)
                                <div class="p-6 bg-white rounded-lg shadow-sm">
                                    <div class="flex gap-8">
                                        <!-- รูปภาพเมนู -->
                                        <div class="w-2/5">
                                            @if(isset($menuPictures[$index]))
                                                <img src="{{ asset('storage/' . $menuPictures[$index]) }}" 
                                                     alt="{{ $menuName }}"
                                                     class="w-full h-64 object-cover rounded-lg shadow-sm">
                                            @else
                                                <div class="w-full h-64 bg-gray-100 rounded-lg flex items-center justify-center">
                                                    <span class="text-gray-400">ไม่มีรูปภาพ</span>
                                                </div>
                                            @endif
                                        </div>
                                        <!-- ข้อมูลเมนู -->
                                        <div class="w-3/5">
                                            <div class="flex items-center space-x-2 mb-3">
                                                <span class="text-red-500 text-xl">•</span>
                                                <span class="text-gray-800 font-medium text-xl">{{ $menuName }}</span>
                                            </div>
                                            @if(isset($menuDescriptions[$index]))
                                                <p class="text-gray-600 ml-6 text-lg">{{ $menuDescriptions[$index] }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- ข้อมูลราคาและจำนวนคน -->
                <div class="grid grid-cols-3 gap-4 mb-6">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-600">
                            <span class="font-semibold">💰 ราคา:</span>
                        </p>
                        <p class="text-xl font-bold text-red-600">{{ number_format($course->price) }} บาท</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-600">
                            <span class="font-semibold">👥 จำนวนที่เปิดรับ:</span>
                        </p>
                        <p class="text-xl font-bold text-blue-600">{{ $course->spots }} คน</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-600">
                            <span class="font-semibold">✅ สมัครแล้ว:</span>
                        </p>
                        <p class="text-xl font-bold text-green-600">{{ $course->current_students ?? 0 }} คน</p>
                    </div>
                </div>

                <!-- ข้อมูลสถานที่เรียนและวันที่เรียน -->
                <div class="mb-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">📅 ตารางเรียน</h3>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        @php
                            $locations = explode(',', $course->locations);
                            $dates = explode(',', $course->course_dates);
                            $times = explode(',', $course->course_times);
                            $uniqueLocations = array_unique(array_filter($locations));
                            $uniqueDates = array_unique(array_filter($dates));
                            $uniqueTimes = array_unique(array_filter($times));
                        @endphp
                        
                        @if(count($uniqueLocations) > 0 && count($uniqueDates) > 0)
                            <div class="space-y-4">
                                @foreach($uniqueLocations as $location)
                                    <div class="border-b border-gray-200 pb-4 last:border-b-0">
                                        <h4 class="font-semibold text-lg text-gray-700 mb-2">📍 {{ $location }}</h4>
                                        <div class="ml-4">
                                            @foreach($uniqueDates as $date)
                                                <div class="mb-4 p-3 bg-white rounded-lg shadow-sm">
                                                    <div class="flex items-center mb-2">
                                                        <span class="inline-block w-24 text-gray-600">📅 วันที่:</span>
                                                        <span class="font-medium">{{ \Carbon\Carbon::parse($date)->locale('th')->isoFormat('D MMMM YYYY') }}</span>
                                                    </div>
                                                    @if(count($uniqueTimes) > 0)
                                                        <div class="flex items-center">
                                                            <span class="inline-block w-24 text-gray-600">⏰ เวลา:</span>
                                                            <span class="font-medium">{{ str_replace('.', ':', $uniqueTimes[0]) }} น.</span>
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

                <!-- ข้อมูลวันที่ปิดรับสมัคร -->
                <div class="mb-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">⏰ วันที่ปิดรับสมัคร</h3>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-gray-600">{{ \Carbon\Carbon::parse($course->deadline)->locale('th')->isoFormat('D MMMM YYYY') }}</p>
                    </div>
                </div>

                <!-- ปุ่มสมัครคอร์ส -->
                @if(auth()->check() && session('role') == 'user')
                    <div class="mt-6 text-right">
                        <a href="{{ route('course.register', $course->id) }}" 
                           class="bg-red-500 text-white px-6 py-3 rounded-lg hover:bg-red-600 transition duration-300 inline-flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            สมัครคอร์ส
                        </a>
                    </div>
                @endif
            </div>
        @else
            <div class="bg-white p-6 rounded shadow-md text-center">
                <p class="text-red-500 text-lg">ไม่พบข้อมูลคอร์ส</p>
            </div>
        @endif
    </div>

    <script>
        console.log('Course Detail Page Loaded');
        @if(isset($course))
            console.log('Course Data:', @json($course));
        @endif
    </script>
</body>
@endsection
