@extends('layouts.navbaruser')

@section('title', 'สร้างคอร์สเรียน')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-5xl">
    
    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ route('course.myCourse') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition-all duration-300 transform hover:scale-105">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            กลับไปหน้าคอร์สทั้งหมด
        </a>
    </div>


    <!-- Animated Header -->
    <div class="text-center mb-10 animate__animated animate__fadeIn">
        <h1 class="text-4xl font-extrabold text-red-800 mb-2">สร้างคอร์สเรียนใหม่</h1>
        <div class="w-24 h-1 bg-red-600 mx-auto rounded-full"></div>
        <p class="mt-4 text-gray-600 text-lg">ออกแบบประสบการณ์การเรียนรู้ที่ไม่เหมือนใคร</p>
    </div>
    
    @php
    $user = auth()->user();
    $chef = DB::table('Chef')->where('idAccount', $user->idAccount)->where('status', 'complete')->first();
    
    if ($chef) {
        $chefId = $chef->idChef;
        
        // ดึงเมนูของเชฟพร้อมรูปภาพ
        $menus = DB::table('Menu')->where('idChef', $chefId)->get();
        
        // ดึงการจองสตูดิโอที่ชำระเงินแล้ว
        $completedBookings = DB::table('Book_Studio')
            ->where('idChef', $chefId)
            ->where('status', 'complete')
            ->join('Studio_Kitchen', 'Book_Studio.idStudio_Kitchen', '=', 'Studio_Kitchen.idStudio_Kitchen')
            ->select('Book_Studio.*', 'Studio_Kitchen.roomname', 'Studio_Kitchen.location', 'Studio_Kitchen.idStudio_Kitchen', 'Studio_Kitchen.capacity')
            ->get();
            
        // ดึงรูปภาพของสตูดิโอ
        $studioImages = [];
        foreach ($completedBookings as $booking) {
            $pictures = DB::table('Studio_picture')
                ->where('idStudio_Kitchen', $booking->idStudio_Kitchen)
                ->get();
                
            if ($pictures->count() > 0) {
                $studioImages[$booking->idStudio_Kitchen] = $pictures;
            }
        }
    }
@endphp
    
    @if(!isset($chef))
        <div class="bg-gradient-to-r from-red-50 to-red-100 border-l-4 border-red-500 text-red-700 p-6 rounded-lg shadow-md animate__animated animate__fadeIn" role="alert">
            <div class="flex items-center">
                <div class="py-1">
                    <svg class="w-12 h-12 mr-4 text-red-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div>
                    <p class="font-bold text-xl mb-2">ข้อผิดพลาด!</p>
                    <p class="text-base">คุณยังไม่ได้ลงทะเบียนเป็นเชฟ กรุณาลงทะเบียนเป็นเชฟก่อน</p>
                    <a href="{{ route('user.formchef') }}" class="mt-4 inline-block bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-6 rounded-full transition-all duration-300 transform hover:scale-105 hover:shadow-lg">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                            </svg>
                            ลงทะเบียนเป็นเชฟ
                        </div>
                    </a>
                </div>
            </div>
        </div>
    @elseif($chef->status != 'complete')
        <div class="bg-gradient-to-r from-yellow-50 to-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-6 rounded-lg shadow-md animate__animated animate__fadeIn" role="alert">
            <div class="flex items-center">
                <div class="py-1">
                    <svg class="w-12 h-12 mr-4 text-yellow-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <p class="font-bold text-xl mb-2">รอการอนุมัติ!</p>
                    <p class="text-base">คุณได้ลงทะเบียนเป็นเชฟแล้ว แต่ยังไม่ได้รับการอนุมัติ กรุณารอการอนุมัติก่อนสร้างคอร์ส</p>
                </div>
            </div>
        </div>
    @else
        <form method="POST" action="{{ route('course.store') }}" class="bg-white shadow-xl rounded-2xl p-8 transition-all duration-300 hover:shadow-2xl">
            @csrf
            
            <!-- Progress Indicator -->
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div class="flex flex-col items-center">
                        <div class="w-10 h-10 bg-red-800 rounded-full flex items-center justify-center text-white font-bold">1</div>
                        <span class="text-xs mt-1">ข้อมูลพื้นฐาน</span>
                    </div>
                    <div class="flex-1 h-1 mx-2 bg-red-200">
                        <div class="h-1 bg-red-800 w-full"></div>
                    </div>
                    <div class="flex flex-col items-center">
                        <div class="w-10 h-10 bg-red-800 rounded-full flex items-center justify-center text-white font-bold">2</div>
                        <span class="text-xs mt-1">เลือกเมนู</span>
                    </div>
                    <div class="flex-1 h-1 mx-2 bg-red-200">
                        <div class="h-1 bg-red-800 w-full"></div>
                    </div>
                    <div class="flex flex-col items-center">
                        <div class="w-10 h-10 bg-red-800 rounded-full flex items-center justify-center text-white font-bold">3</div>
                        <span class="text-xs mt-1">เลือกสตูดิโอ</span>
                    </div>
                </div>
            </div>

            <!-- Section 1: Basic Information -->
            <div class="mb-10 bg-gray-50 p-6 rounded-xl">
                <h2 class="text-2xl font-bold text-red-800 mb-6 flex items-center">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    ข้อมูลคอร์ส
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="mb-4">
                        <label for="course_name" class="block text-gray-700 text-sm font-bold mb-2 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                            </svg>
                            ชื่อคอร์ส:
                        </label>
                        <input type="text" id="course_name" name="course_name" required 
                                class="shadow-sm border border-gray-300 rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all duration-300">
                    </div>

                    <div class="mb-4">
                        <label for="price" class="block text-gray-700 text-sm font-bold mb-2 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            ราคา (บาท):
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500">฿</span>
                            </div>
                            <input type="number" id="price" name="price" step="0.01" required 
                                class="pl-8 shadow-sm border border-gray-300 rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all duration-300">
                        </div>
                    </div>
                   
                    <div class="mb-4">
                        <label for="maxpeople" class="block text-gray-700 text-sm font-bold mb-2 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                            จำนวนผู้เรียนสูงสุด:
                            </label>
                            <input type="number" id="maxpeople" name="maxpeople" required min="1"
                            class="shadow-sm border border-gray-300 rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all duration-300">
                        <p id="capacity-hint" class="mt-1 text-sm text-gray-500 italic">กรุณาเลือกสตูดิโอก่อนกำหนดจำนวนผู้เรียน</p>
                    </div>
                    
                    <div class="mb-4">
                        <label for="dateclose" class="block text-gray-700 text-sm font-bold mb-2 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            วันปิดรับสมัคร:
                        </label>
                        <input type="date" id="dateclose" name="dateclose" required 
                        class="shadow-sm border border-gray-300 rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all duration-300">
                            </div>
                </div>
            </div>
            
            <!-- Section 2: Menu Selection -->
            <div class="mb-10 bg-gray-50 p-6 rounded-xl">
                <h2 class="text-2xl font-bold text-red-800 mb-6 flex items-center">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                    เลือกเมนูสำหรับคอร์สนี้
                </h2>
                
                <div class="bg-white p-4 rounded-lg border border-gray-200 shadow-inner">
                    @if(count($menus) > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 max-h-96 overflow-y-auto p-2">
                         @foreach($menus as $menu)
                        <div class="menu-item-card bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-md transition-all duration-300 hover:border-red-300 group">
                            <div class="relative h-44 overflow-hidden bg-gray-100">
                                    @if(!empty($menu->picture))
                                         <img src="{{ asset('storage/' . $menu->picture) }}" alt="{{ $menu->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" onerror="this.onerror=null; this.src='{{ asset('images/default-menu.jpg') }}';">
                                    @else
                                        <div class="flex items-center justify-center h-full bg-gray-200">
                                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                             </svg>
                                        </div>
                                    @endif
                                <div class="absolute top-2 right-2 bg-white bg-opacity-80 rounded-full p-1 shadow-md">
                                    <input type="checkbox" name="menus[]" value="{{ $menu->idMenu }}" id="menu-{{ $menu->idMenu }}" 
                                           class="form-checkbox h-5 w-5 text-red-600 rounded border-gray-300 focus:ring-red-500 transition-all duration-300">
                                    <label for="menu-{{ $menu->idMenu }}" class="sr-only">เลือกเมนูนี้</label>
                                </div>
                            </div>

                            <div class="p-4 flex flex-col h-full">
                                <h3 class="font-medium text-gray-800 group-hover:text-red-700 transition-colors duration-300">{{ $menu->name }}</h3>
                                <p class="text-sm text-gray-500 mt-1 flex-grow">{{ Str::limit($menu->description, 50) }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                        <div class="flex flex-col items-center justify-center py-8 text-center">
                            <svg class="w-16 h-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                            </svg>
                            <p class="text-red-500 font-medium">คุณยังไม่มีเมนู กรุณาสร้างเมนูก่อนสร้างคอร์ส</p>
                            <a href="{{ route('chef.mymenu') }}" class="mt-4 inline-block bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-6 rounded-full transition-all duration-300 transform hover:scale-105">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    สร้างเมนูใหม่
                                </div>
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Section 3: Studio Selection -->
            <div class="mb-10 bg-gray-50 p-6 rounded-xl">
                <h2 class="text-2xl font-bold text-red-800 mb-6 flex items-center">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                    เลือกสตูดิโอที่จองแล้ว
                </h2>
                
                <div class="bg-white p-4 rounded-lg border border-gray-200 shadow-inner">
                    @if(count($completedBookings) > 0)
                        <!-- สำหรับทั้งเมนูและสตูดิโอ -->
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 max-h-96 overflow-y-auto p-2">
                            @foreach($completedBookings as $booking)
                            <div class="studio-card bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-lg transition-all duration-300 hover:border-red-300 group">
                                <div class="relative h-44 overflow-hidden bg-gray-100">
                                    @if(isset($studioImages[$booking->idStudio_Kitchen]) && count($studioImages[$booking->idStudio_Kitchen]) > 0)
                                        <!-- ถ้ามีรูปภาพมากกว่า 1 รูป ให้แสดงเป็น Swiper -->
                                        @if(count($studioImages[$booking->idStudio_Kitchen]) > 1)
                                            <div class="swiper studioSwiper-{{ $booking->idStudio_Kitchen }} h-full">
                                                <div class="swiper-wrapper">
                                                    @foreach($studioImages[$booking->idStudio_Kitchen] as $picture)
                                                        <div class="swiper-slide flex items-center justify-center">
                                                            <img src="{{ asset('storage/' . $picture->picture) }}" 
                                                                alt="{{ $booking->roomname }}" 
                                                                class="w-full h-full object-cover">
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <div class="swiper-pagination"></div>
                                                <div class="swiper-button-prev"></div>
                                                <div class="swiper-button-next"></div>
                                            </div>
                                        @else
                                            <!-- ถ้ามีรูปภาพเพียง 1 รูป -->
                                            <img src="{{ asset('storage/' . $studioImages[$booking->idStudio_Kitchen][0]->picture) }}" 
                                                alt="{{ $booking->roomname }}" 
                                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                        @endif
                                    @else
                                        <!-- ถ้าไม่มีรูปภาพ -->
                                        <div class="flex items-center justify-center h-full bg-gray-200">
                                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                            </svg>
                                        </div>
                                    @endif
                                    
                                    <!-- ทำให้ checkbox ชัดเจนขึ้น -->
                                    <div class="absolute top-2 right-2 bg-white bg-opacity-80 rounded-full p-1 shadow-md">
                                        <input type="checkbox" name="bookings[]" value="{{ $booking->idBook_Studio }}" id="booking-{{ $booking->idBook_Studio }}" 
                                            class="form-checkbox h-5 w-5 text-red-600 rounded border-gray-300 focus:ring-red-500 transition-all duration-300">
                                        <label for="booking-{{ $booking->idBook_Studio }}" class="sr-only">เลือกสตูดิโอนี้</label>
                                    </div>
                                    
                                    <div class="absolute top-2 left-2">
                                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full font-medium">จองแล้ว</span>
                                    </div>
                                </div>
                                
                                <div class="p-4 flex flex-col h-full">
                                    <h3 class="font-bold text-gray-800 group-hover:text-red-700 transition-colors duration-300">{{ $booking->roomname }}</h3>
                                    
                                    <div class="mt-2 space-y-2 flex-grow">
                                        <div class="flex items-center text-gray-600">
                                            <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            <span>{{ \Carbon\Carbon::parse($booking->date)->format('d/m/Y') }}</span>
                                        </div>
                                        
                                        <div class="flex items-center text-gray-600">
                                            <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <span>{{ $booking->time }}</span>
                                        </div>
                                        
                                        <div class="flex items-center text-gray-600">
                                        <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            </svg>
                                            <span class="text-sm">{{ Str::limit($booking->location, 50) }}</span>
                                        </div>
                                        
                                        <!-- ใส่ข้อ 2 ตรงนี้ - แสดงข้อมูลความจุ -->
                                        <div class="flex items-center text-gray-600">
                                            <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                            </svg>
                                            <span>ความจุสูงสุด: {{ $booking->capacity }} คน</span>
                                        </div>
                                    </div>
                                    
                                    <!-- เพิ่มปุ่มเลือกที่ด้านล่างของการ์ด -->
                                    <div class="mt-auto">
                                        <label for="booking-{{ $booking->idBook_Studio }}-bottom" class="flex items-center cursor-pointer">
                                            <input type="checkbox" id="booking-{{ $booking->idBook_Studio }}-bottom" 
                                                class="form-checkbox h-5 w-5 text-red-600 rounded border-gray-300 focus:ring-red-500 transition-all duration-300 studio-checkbox-sync"
                                                data-target="booking-{{ $booking->idBook_Studio }}">
                                            <span class="ml-2 text-sm font-medium text-gray-700">เลือกสตูดิโอนี้</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="flex flex-col items-center justify-center py-8 text-center">
                            <svg class="w-16 h-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            <p class="text-red-500 font-medium">คุณยังไม่มีการจองสตูดิโอที่ชำระเงินแล้ว กรุณาจองสตูดิโอก่อนสร้างคอร์ส</p>
                            <a href="{{ route('studio.index') }}" class="mt-4 inline-block bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-6 rounded-full transition-all duration-300 transform hover:scale-105">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    จองสตูดิโอ
                                </div>
                            </a>
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- Submit Button -->
            <div class="flex items-center justify-between">
                <button type="submit" class="w-full bg-gradient-to-r from-red-700 to-red-800 hover:from-red-800 hover:to-red-900 text-white font-bold py-3 px-8 rounded-lg focus:outline-none focus:shadow-outline transition-all duration-300 transform hover:scale-105 hover:shadow-lg flex items-center justify-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    สร้างคอร์ส
                </button>
            </div>
        </form>
    @endif
</div>


<script>
    document.addEventListener('DOMContentLoaded', function() {
    // ข้อมูลความจุของสตูดิโอแต่ละแห่ง
    const studioCapacities = {};
    @foreach($completedBookings as $booking)
        studioCapacities[{{ $booking->idBook_Studio }}] = {{ $booking->capacity }};
    @endforeach
    
    const maxPeopleInput = document.getElementById('maxpeople');
    const studioCheckboxes = document.querySelectorAll('input[name="bookings[]"]');
    
    // คำนวณความจุรวมสูงสุดจากสตูดิโอที่เลือก
    function calculateTotalCapacity() {
        let totalCapacity = 0;
        studioCheckboxes.forEach(checkbox => {
            if (checkbox.checked) {
                const studioId = parseInt(checkbox.value);
                totalCapacity += studioCapacities[studioId] || 0;
            }
        });
        return totalCapacity;
    }
    
    // ตรวจสอบและปรับค่าจำนวนผู้เรียนสูงสุด
    function validateMaxPeople() {
        const totalCapacity = calculateTotalCapacity();
        
        if (totalCapacity > 0) {
            // ตั้งค่า max attribute ของ input
            maxPeopleInput.setAttribute('max', totalCapacity);
            
            // ถ้าค่าปัจจุบันเกินความจุรวม ให้ปรับลง
            if (parseInt(maxPeopleInput.value) > totalCapacity) {
                maxPeopleInput.value = totalCapacity;
            }
            
            // แสดงข้อความแนะนำ
            const capacityHint = document.getElementById('capacity-hint');
            if (capacityHint) {
                capacityHint.textContent = `จำนวนผู้เรียนสูงสุดต้องไม่เกิน ${totalCapacity} คน (ตามความจุของสตูดิโอที่เลือก)`;
            }
        }
    }
    
    // เพิ่ม event listener สำหรับ checkbox ของสตูดิโอ
    studioCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', validateMaxPeople);
    });
    
    // ตรวจสอบค่าเมื่อกรอกจำนวนผู้เรียน
    if (maxPeopleInput) {
        maxPeopleInput.addEventListener('input', function() {
            const totalCapacity = calculateTotalCapacity();
            
            if (totalCapacity > 0 && parseInt(this.value) > totalCapacity) {
                this.setCustomValidity(`จำนวนผู้เรียนสูงสุดต้องไม่เกิน ${totalCapacity} คน`);
            } else if (parseInt(this.value) <= 0) {
                this.setCustomValidity('จำนวนผู้เรียนต้องมากกว่า 0');
            } else {
                this.setCustomValidity('');
            }
        });
    }
    
    // เพิ่มการตรวจสอบในฟอร์ม
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            const totalCapacity = calculateTotalCapacity();
            
            if (totalCapacity > 0 && parseInt(maxPeopleInput.value) > totalCapacity) {
                e.preventDefault();
                alert(`จำนวนผู้เรียนสูงสุดต้องไม่เกิน ${totalCapacity} คน (ตามความจุของสตูดิโอที่เลือก)`);
                return;
            }
        });
    }
});

    document.querySelectorAll('.studio-checkbox-sync').forEach(checkbox => {
    checkbox.addEventListener('change', function() {
        const targetId = this.getAttribute('data-target');
        const targetCheckbox = document.getElementById(targetId);
        if (targetCheckbox) {
            targetCheckbox.checked = this.checked;
            
            // Trigger change event to validate closing date
            const event = new Event('change');
            targetCheckbox.dispatchEvent(event);
        }
    });
});

// ซิงค์จาก checkbox หลักไปยัง checkbox ล่าง
document.querySelectorAll('input[name="bookings[]"]').forEach(checkbox => {
    checkbox.addEventListener('change', function() {
        const bottomCheckboxId = this.id + '-bottom';
        const bottomCheckbox = document.getElementById(bottomCheckboxId);
        if (bottomCheckbox) {
            bottomCheckbox.checked = this.checked;
        }
    });
});
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Swiper for studio images
        document.querySelectorAll('[class^="studioSwiper-"]').forEach(function(swiperElement) {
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
        
        // Get all studio bookings
        const studioBookings = [];
        @foreach($completedBookings as $booking)
            studioBookings.push({
                id: {{ $booking->idBook_Studio }},
                date: "{{ $booking->date }}",
                checkbox: document.querySelector('input[name="bookings[]"][value="{{ $booking->idBook_Studio }}"]')
            });
        @endforeach
        
        // Validate date to ensure it's at least 3 days before the earliest studio booking
        const dateCloseInput = document.getElementById('dateclose');
        if (dateCloseInput) {
            dateCloseInput.addEventListener('change', function() {
                validateClosingDate();
            });
            
            // Also validate when studio checkboxes are clicked
            document.querySelectorAll('input[name="bookings[]"]').forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    if (dateCloseInput.value) {
                        validateClosingDate();
                    }
                });
            });
            
            function validateClosingDate() {
                const selectedDate = new Date(dateCloseInput.value);
                const today = new Date();
                today.setHours(0, 0, 0, 0);
                
                // First check if date is in the future
                if (selectedDate < today) {
                    alert('กรุณาเลือกวันที่ในอนาคต');
                    dateCloseInput.value = '';
                    return;
                }
                
                // Get all selected studio bookings
                const selectedBookings = studioBookings.filter(booking => booking.checkbox.checked);
                
                if (selectedBookings.length > 0) {
                    // Find the earliest booking date
                    let earliestBookingDate = null;
                    
                    selectedBookings.forEach(booking => {
                        const bookingDate = new Date(booking.date);
                        bookingDate.setHours(0, 0, 0, 0); // Reset time part
                        
                        if (earliestBookingDate === null || bookingDate < earliestBookingDate) {
                            earliestBookingDate = bookingDate;
                        }
                    });
                    
                    // Calculate the minimum required days between closing date and earliest booking
                    const minDays = 3;
                    
                    // Check if selected closing date is valid (must be at least 3 days before earliest booking)
                    const timeDiff = earliestBookingDate.getTime() - selectedDate.getTime();
                    const daysDiff = Math.floor(timeDiff / (1000 * 3600 * 24));
                    
                    if (daysDiff < minDays) {
                        alert(`วันปิดรับสมัครต้องเป็นวันก่อนวันที่เช่าสตูดิโออย่างน้อย ${minDays} วัน`);
                        dateCloseInput.value = '';
                    }
                }
            }
        }
                // Validate price to ensure it's positive
                const priceInput = document.getElementById('price');
        if (priceInput) {
            priceInput.addEventListener('input', function() {
                if (parseFloat(this.value) <= 0) {
                    this.setCustomValidity('ราคาต้องมากกว่า 0');
                } else {
                    this.setCustomValidity('');
                }
            });
        }
        
        // Validate max people to ensure it's positive
        const maxPeopleInput = document.getElementById('maxpeople');
        if (maxPeopleInput) {
            maxPeopleInput.addEventListener('input', function() {
                if (parseInt(this.value) <= 0) {
                    this.setCustomValidity('จำนวนผู้เรียนต้องมากกว่า 0');
                } else {
                    this.setCustomValidity('');
                }
            });
        }
        
        // Add hover effect to menu and studio cards
        const menuCards = document.querySelectorAll('.menu-item-card');
        menuCards.forEach(card => {
            card.addEventListener('click', function(e) {
                // Don't toggle if clicking on the checkbox directly
                if (e.target.type !== 'checkbox') {
                    const checkbox = this.querySelector('input[type="checkbox"]');
                    checkbox.checked = !checkbox.checked;
                }
            });
        });
        
        const studioCards = document.querySelectorAll('.studio-card');
        studioCards.forEach(card => {
            card.addEventListener('click', function(e) {
                // Don't toggle if clicking on the checkbox directly or on swiper elements
                if (e.target.type !== 'checkbox' && 
                    !e.target.classList.contains('swiper-button-next') && 
                    !e.target.classList.contains('swiper-button-prev') && 
                    !e.target.classList.contains('swiper-pagination-bullet')) {
                    const checkbox = this.querySelector('input[type="checkbox"]');
                    checkbox.checked = !checkbox.checked;
                    
                    // Trigger change event to validate closing date
                    if (dateCloseInput.value) {
                        validateClosingDate();
                    }
                }
            });
        });
        
        // Add form validation before submit
        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                // Check if at least one menu is selected
                const selectedMenus = document.querySelectorAll('input[name="menus[]"]:checked');
                if (selectedMenus.length === 0) {
                    e.preventDefault();
                    alert('กรุณาเลือกเมนูอย่างน้อย 1 รายการ');
                    return;
                }
                
                // Check if at least one studio is selected
                const selectedStudios = document.querySelectorAll('input[name="bookings[]"]:checked');
                if (selectedStudios.length === 0) {
                    e.preventDefault();
                    alert('กรุณาเลือกสตูดิโออย่างน้อย 1 รายการ');
                    return;
                }
                
                // Validate closing date one more time
                if (dateCloseInput.value) {
                    const selectedDate = new Date(dateCloseInput.value);
                    const selectedBookings = studioBookings.filter(booking => booking.checkbox.checked);
                    
                    if (selectedBookings.length > 0) {
                        let earliestBookingDate = null;
                        
                        selectedBookings.forEach(booking => {
                            const bookingDate = new Date(booking.date);
                            bookingDate.setHours(0, 0, 0, 0);
                            
                            if (earliestBookingDate === null || bookingDate < earliestBookingDate) {
                                earliestBookingDate = bookingDate;
                            }
                        });
                        
                        const timeDiff = earliestBookingDate.getTime() - selectedDate.getTime();
                        const daysDiff = Math.floor(timeDiff / (1000 * 3600 * 24));
                        
                        if (daysDiff < 3) {
                            e.preventDefault();
                            alert('วันปิดรับสมัครต้องเป็นวันก่อนวันที่เช่าสตูดิโออย่างน้อย 3 วัน');
                            return;
                        }
                    }
                }
            });
        }
    });
</script>

<style>
    /* เพิ่มเติมจาก CSS ที่มีอยู่แล้ว */
    .menu-item-card, .studio-card {
        display: flex;
        flex-direction: column;
        height: 360px; /* กำหนดความสูงที่แน่นอน */
    }
    
    .menu-item-card .relative, .studio-card .relative {
        height: 200px; /* กำหนดความสูงส่วนรูปภาพ */
    }
    
    .menu-item-card .p-4, .studio-card .p-4 {
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    
    .menu-item-card h3, .studio-card h3 {
        margin-bottom: 0.5rem;
        font-size: 1rem;
        font-weight: 600;
    }
    
    .menu-item-card p, .studio-card p {
        font-size: 0.875rem;
        color: #4b5563;
    }

    .grid {
        display: grid;
        grid-auto-rows: 1fr; /* ทำให้แต่ละแถวมีความสูงเท่ากัน */
    }

    .menu-item-card, .studio-card {
        height: 100%; /* ทำให้การ์ดเต็มความสูงของ grid cell */
        display: flex;
        flex-direction: column;
    }

    .menu-item-card .p-4, .studio-card .p-4 {
        flex: 1; /* ทำให้ส่วนเนื้อหาขยายเต็มพื้นที่ที่เหลือ */
        display: flex;
        flex-direction: column;
    }

    .menu-item-card .mt-auto, .studio-card .mt-auto {
        margin-top: auto; /* ทำให้ส่วนล่างอยู่ด้านล่างเสมอ */
    }
</style>

@endsection



