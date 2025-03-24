@extends('layouts.navbaruser')
@section('title', 'หน้าหลักของคอร์ส')

@section('content')
<body class="bg-gray-100 p-6">
    <div class="container mx-auto p-6">
        <div class="flex justify-center gap-4 mb-6">
            <button class="bg-red-500 text-white px-4 py-2 rounded-lg shadow-md text-sm font-semibold cursor-default">
                คอร์สทั้งหมด
            </button>

            @if(session('role') == 'chef')
                <a href="{{ route('course.myCourse') }}" 
                   class="bg-gray-400 text-white px-4 py-2 rounded-lg shadow-md text-sm font-semibold hover:bg-gray-500">
                    คอร์สของฉัน
                </a>
            @endif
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
                        <!-- รูปภาพคอร์ส -->
                        <div class="w-1/3 relative flex items-center justify-center">
                            <img src="{{ asset($course->image_url) }}" 
                                 class="max-w-full max-h-64 object-contain rounded-lg">
                        </div>

                        <!-- ข้อมูลคอร์ส -->
                        <div class="w-2/3 flex flex-col p-4">
                            <h2 class="text-lg font-semibold">{{ $course->title }}</h2>
                            <p class="text-sm text-gray-600">👨‍🍳 เชฟ: {{ $course->chef }}</p>
                            <p class="text-sm text-gray-600">👥 จำนวนที่เปิดรับ: <span class="font-semibold">{{ $course->spots }} คน</span></p>

                            <!-- ราคา -->
                            <p class="text-sm text-gray-600 mt-2">💰 ราคา:</p>
                            <p class="text-lg font-bold text-red-600">{{ number_format($course->price) }} บาท</p>

                            <!-- ปุ่มดูรายละเอียด -->
                            <div class="mt-auto text-right">
                                <a href="#" 
                                   class="bg-red-500 text-white px-4 py-2 rounded-lg text-sm font-semibold">
                                    ดูรายละเอียด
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
</body>
@endsection
