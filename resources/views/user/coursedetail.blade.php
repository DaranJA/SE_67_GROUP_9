@extends('layouts.navbaruser')
@section('title', 'รายละเอียดคอร์ส')

@section('content')
<body class="bg-gray-100 p-6">
    <div class="container mx-auto p-6">

        <!-- ปุ่มย้อนกลับ -->
        <div class="mb-6">
            <a href="{{ route('course.main') }}" 
               class="inline-flex items-center text-gray-600 hover:text-gray-800">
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

                <!-- ข้อมูลราคาและจำนวนคน -->
                <div class="grid grid-cols-2 gap-4 mb-6">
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
                </div>

                <!-- รูปภาพเมนู -->
                <div class="mb-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">รูปภาพเมนู</h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        @foreach(explode(',', $course->menu_pictures) as $picture)
                            <div class="aspect-w-16 aspect-h-9">
                                <img src="{{ asset($picture) }}" 
                                     alt="รูปภาพเมนู" 
                                     class="w-full h-48 object-cover rounded-lg shadow-md">
                            </div>
                        @endforeach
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
