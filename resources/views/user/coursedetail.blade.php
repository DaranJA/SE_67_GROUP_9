@extends('layouts.navbaruser')
@section('title', 'รายละเอียดคอร์ส')

@section('content')
<body class="bg-gray-100 p-6">
    <!-- แสดง popup เมื่อสมัครสำเร็จ -->
    @if(isset($registration_success) && $registration_success)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white p-8 rounded-lg shadow-xl max-w-2xl w-full mx-4">
                <div class="text-center mb-6">
                    <svg class="w-16 h-16 text-green-500 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">สมัครคอร์สสำเร็จ!</h3>
                    <p class="text-gray-600">กรุณาชำระเงินเพื่อยืนยันการสมัคร</p>
                </div>

                <!-- สรุปรายละเอียดการชำระเงิน -->
                <div class="bg-gray-50 p-6 rounded-lg mb-6">
                    <h4 class="text-lg font-semibold text-gray-800 mb-4">สรุปรายละเอียดการชำระเงิน</h4>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">รายการ</span>
                            <span class="font-medium">{{ implode(', ', explode(',', $course->menu_names)) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">จำนวนเงิน</span>
                            <span class="text-xl font-bold text-red-600">{{ number_format($course->price) }} บาท</span>
                        </div>
                        <div class="border-t border-gray-200 pt-3 mt-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600">ยอดรวมทั้งหมด</span>
                                <span class="text-2xl font-bold text-red-600">{{ number_format($course->price) }} บาท</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ปุ่มชำระเงิน -->
                <div class="flex justify-center space-x-4">
                    <button onclick="window.location.href='{{ route('course.main') }}'" 
                            class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600 transition duration-300">
                        ยกเลิก
                    </button>
                    <button onclick="window.location.href='{{ route('course.main') }}'" 
                            class="bg-red-500 text-white px-6 py-3 rounded-lg hover:bg-red-600 transition duration-300">
                        ชำระเงิน
                    </button>
                </div>
            </div>
        </div>
    @endif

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
                <h2 class="text-2xl font-semibold text-gray-800 mb-4">{{ is_array($course->menu_names) ? implode(', ', $course->menu_names) : implode(', ', explode(',', $course->menu_names)) }}</h2>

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
                                $menuNames = is_array($course->menu_names) ? $course->menu_names : explode(',', $course->menu_names);
                                $menuDescriptions = is_array($course->menu_descriptions) ? $course->menu_descriptions : explode(',', $course->menu_descriptions);
                                $menuPictures = is_array($course->menu_pictures) ? $course->menu_pictures : explode(',', $course->menu_pictures);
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
                        // แยกข้อมูลออกมาเป็นชุด
                        $locations = explode(',', $course->locations);
                        $dates = explode(',', $course->course_dates);
                        $times = explode(',', $course->course_times);
            
                        // สร้างอาร์เรย์เก็บข้อมูลสตูดิโอแต่ละชุด
                        $studioSessions = [];
                        for ($i = 0; $i < count($dates); $i++) {
                            if (isset($dates[$i]) && !empty($dates[$i])) {
                                $studioSessions[] = [
                                'location' => $locations[$i] ?? '',
                                'date' => $dates[$i],
                                'time' => $times[$i] ?? '',
                                'timestamp' => strtotime($dates[$i]) // เพื่อใช้ในการเรียงลำดับ
                                ];
                            }
                        }
            
                        // เรียงลำดับตามวันที่ จากวันที่ใกล้ที่สุดไปไกลที่สุด
                        usort($studioSessions, function($a, $b) {
                         return $a['timestamp'] - $b['timestamp'];
                        });
                 @endphp
        
                @if(count($studioSessions) > 0)
                    <div class="space-y-4">
                        @foreach($studioSessions as $index => $session)
                            <div class="border border-gray-200 rounded-lg p-4 bg-white shadow-sm hover:shadow-md transition-shadow duration-300">
                                <div class="flex items-center justify-between mb-3">
                                    <h4 class="font-semibold text-lg text-gray-800">
                                        ครั้งที่ {{ $index + 1 }}
                                    </h4>
                                    <span class="text-sm bg-red-100 text-red-800 px-2 py-1 rounded-full">
                                        {{ \Carbon\Carbon::createFromTimestamp($session['timestamp'])->diffForHumans() }}
                                    </span>
                                </div>
                                
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div class="flex flex-col">
                                        <span class="text-gray-500 text-sm">📍 สถานที่</span>
                                        <span class="font-medium">{{ $session['location'] }}</span>
                                    </div>
                                    
                                    <div class="flex flex-col">
                                        <span class="text-gray-500 text-sm">📅 วันที่</span>
                                        <span class="font-medium">{{ \Carbon\Carbon::parse($session['date'])->locale('th')->isoFormat('D MMMM YYYY') }}</span>
                                    </div>
                                    
                                    <div class="flex flex-col">
                                        <span class="text-gray-500 text-sm">⏰ เวลา</span>
                                        <span class="font-medium">{{ str_replace('.', ':', $session['time']) }} น.</span>
                                    </div>
                                </div>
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
                    @php
                        $deadline = \Carbon\Carbon::parse($course->deadline);
                        $canRegister = now()->lessThan($deadline);
                    @endphp
                    <div class="mt-6 text-right">
                        @if($course->user_registered)
                            <button disabled 
                                    class="bg-gray-400 text-white px-6 py-3 rounded-lg cursor-not-allowed inline-flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                                คุณได้สมัครคอร์สนี้ไปแล้ว
                            </button>
                        @elseif($canRegister)
                            <form action="{{ route('course.register', $course->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" 
                                        class="bg-red-500 text-white px-6 py-3 rounded-lg hover:bg-red-600 transition duration-300 inline-flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                    </svg>
                                    สมัครคอร์ส
                                </button>
                            </form>
                        @else
                            <button disabled 
                                    class="bg-gray-400 text-white px-6 py-3 rounded-lg cursor-not-allowed inline-flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                                หมดเวลารับสมัคร
                            </button>
                        @endif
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

    <!-- เพิ่มส่วนแสดงรายชื่อผู้สมัคร -->
    @if(auth()->check() && (session('role') == 'chef' || session('isAdmin') == '1'))
    <div class="mb-6">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">👥 รายชื่อผู้สมัคร ({{ count($students) }} คน)</h3>
        
        @if(count($students) > 0)
        <div class="bg-white overflow-hidden shadow-md rounded-lg">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                ผู้สมัคร
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                ชื่อผู้ใช้
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                อีเมล
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                เบอร์โทรศัพท์
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                วันที่สมัคร
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($students as $student)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        @if($student->picture)
                                        <img class="h-10 w-10 rounded-full object-cover" 
                                            src="{{ asset('storage/' . $student->picture) }}" 
                                            alt="{{ $student->fname }} {{ $student->lname }}">
                                        @else
                                        <div class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center">
                                            <span class="text-gray-500 text-sm">{{ substr($student->fname, 0, 1) }}</span>
                                        </div>
                                        @endif
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $student->fname }} {{ $student->lname }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $student->username }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $student->email }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $student->phonenumber }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                @if($student->registration_time)
                                    {{ \Carbon\Carbon::parse($student->registration_time)->locale('th')->isoFormat('D MMM YYYY, HH:mm') }} น.
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @else
        <div class="bg-gray-50 p-4 rounded-lg text-center">
            <p class="text-gray-500">ยังไม่มีผู้สมัครคอร์สนี้</p>
        </div>
        @endif
    </div>
    @endif


    <script>
    </script>
</body>
@endif
@endsection
