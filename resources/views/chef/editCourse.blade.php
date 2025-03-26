@extends('layouts.navbaruser')
@section('title', 'แก้ไขคอร์ส')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <a href="{{ route('course.myCourse') }}" class="inline-flex items-center text-gray-700 hover:text-red-600 transition-colors duration-300">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            กลับไปหน้าจัดการคอร์ส
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-md overflow-hidden p-6 mb-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
            <svg class="w-7 h-7 mr-2 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
            </svg>
            แก้ไขคอร์ส
        </h1>

        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                <p>{{ session('success') }}</p>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                <p>{{ session('error') }}</p>
            </div>
        @endif

        <form action="{{ route('chef.courses.update', $course->idCourse) }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')
            
            <!-- Section 1: ข้อมูลพื้นฐานของคอร์ส -->
            <div class="mb-10 bg-gray-50 p-6 rounded-xl">
                <h2 class="text-2xl font-bold text-red-800 mb-6 flex items-center">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    ข้อมูลคอร์ส
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="mb-4">
                        <label for="price" class="block text-gray-700 text-sm font-bold mb-2 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            ราคาคอร์ส:
                        </label>
                        <input type="number" id="price" name="price" value="{{ $course->price }}" required min="1" step="0.01"
                            class="shadow-sm border border-gray-300 rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all duration-300">
                    </div>
                    
                    <div class="mb-4">
                        <label for="dateclose" class="block text-gray-700 text-sm font-bold mb-2 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            วันที่ปิดรับสมัคร:
                        </label>
                        <input type="date" id="dateclose" name="dateclose" value="{{ $course->dateclose }}" required
                            class="shadow-sm border border-gray-300 rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all duration-300">
                    </div>
                    
                    <div class="mb-4">
                        <label for="maxpeople" class="block text-gray-700 text-sm font-bold mb-2 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                            จำนวนผู้เรียนสูงสุด:
                        </label>
                        <input type="number" id="maxpeople" name="maxpeople" value="{{ $course->maxpeople }}" required min="1"
                            class="shadow-sm border border-gray-300 rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all duration-300">
                        <p id="capacity-hint" class="mt-1 text-sm text-gray-500 italic">จำนวนผู้เรียนสูงสุดต้องไม่เกินความจุของสตูดิโอที่เลือก</p>
                    </div>
                </div>
            </div>
            
            <!-- Section 2: เลือกเมนู -->
            <div class="mb-10 bg-gray-50 p-6 rounded-xl">
                <h2 class="text-2xl font-bold text-red-800 mb-6 flex items-center">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                    เลือกเมนูที่จะสอน
                </h2>
                
                <div class="bg-white p-4 rounded-lg border border-gray-200 shadow-inner">
                    @if(count($menus) > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 max-h-96 overflow-y-auto p-2">
                            @foreach($menus as $menu)
                                <div class="menu-item-card bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-lg transition-all duration-300 hover:border-red-300 cursor-pointer">
                                    <div class="relative h-48 overflow-hidden bg-gray-100">
                                        @if($menu->picture)
                                            <img src="{{ asset('storage/' . $menu->picture) }}" 
                                                alt="{{ $menu->name }}" 
                                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                        @else
                                            <div class="flex items-center justify-center h-full bg-gray-200">
                                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                            </div>
                                        @endif
                                        
                                        <div class="absolute top-2 right-2">
                                            <input type="checkbox" name="menus[]" value="{{ $menu->idMenu }}" id="menu-{{ $menu->idMenu }}" 
                                                   class="form-checkbox h-5 w-5 text-red-600 rounded border-gray-300 focus:ring-red-500 transition-all duration-300"
                                                   {{ in_array($menu->idMenu, $selectedMenus) ? 'checked' : '' }}>
                                        </div>
                                    </div>
                                    
                                    <div class="p-4">
                                        <h3 class="font-bold text-lg text-gray-800">{{ $menu->name }}</h3>
                                        <p class="text-gray-600 text-sm mt-1">{{ Str::limit($menu->description, 100) }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="flex flex-col items-center justify-center py-8 text-center">
                            <svg class="w-16 h-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                            <p class="text-red-500 font-medium">คุณยังไม่มีเมนูที่สร้างไว้ กรุณาสร้างเมนูก่อนสร้างคอร์ส</p>
                            <a href="{{ route('chef.menus.create') }}" class="mt-4 inline-block bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-6 rounded-full transition-all duration-300 transform hover:scale-105">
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
            
            <!-- Section 3: เลือกสตูดิโอ -->
            <div class="mb-10 bg-gray-50 p-6 rounded-xl">
                <h2 class="text-2xl font-bold text-red-800 mb-6 flex items-center">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                    เลือกสตูดิโอที่จะใช้
                </h2>
                
                <div class="bg-white p-4 rounded-lg border border-gray-200 shadow-inner">
                    <!-- แสดงสตูดิโอที่เลือกไว้แล้ว -->
                    @if(count($currentStudios) > 0)
                        <div class="mb-6">
                            <h3 class="text-lg font-semibold text-gray-700 mb-3">สตูดิโอที่เลือกไว้แล้ว</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($currentStudios as $studio)
                                    <div class="bg-red-50 border border-red-200 rounded-lg p-4 relative">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <h4 class="font-bold text-gray-800">{{ $studio->roomname }}</h4>
                                                <p class="text-gray-600 text-sm mt-1">{{ $studio->location }}</p>
                                                <div class="mt-2 space-y-1">
                                                    <div class="flex items-center text-sm">
                                                        <svg class="w-4 h-4 mr-1 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                        </svg>
                                                        <span>{{ \Carbon\Carbon::parse($studio->date)->format('d/m/Y') }}</span>
                                                    </div>
                                                    <div class="flex items-center text-sm">
                                                        <svg class="w-4 h-4 mr-1 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                        </svg>
                                                        <span>{{ $studio->time }}</span>
                                                    </div>
                                                    <div class="flex items-center text-sm">
                                                        <svg class="w-4 h-4 mr-1 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                                        </svg>
                                                        <span>ความจุ: {{ $studio->capacity }} คน</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div>
                                                <input type="checkbox" name="current_studios[]" value="{{ $studio->idBook_Studio }}" 
                                                       class="form-checkbox h-5 w-5 text-red-600 rounded border-gray-300 focus:ring-red-500 transition-all duration-300"
                                                       checked>
                                                <p class="text-xs text-gray-500 mt-1">ยกเลิกการเลือก<br>เพื่อเปลี่ยนสตูดิโอ</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    
                    <!-- แสดงสตูดิโอที่สามารถเลือกเพิ่มได้ -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-700 mb-3">สตูดิโอที่สามารถเลือกเพิ่มได้</h3>
                        
                        @if(count($availableStudios) > 0)
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-h-96 overflow-y-auto p-2">
                                @foreach($availableStudios as $studio)
                                    <div class="studio-card bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-lg transition-all duration-300 hover:border-red-300 cursor-pointer">
                                        <div class="relative h-48 overflow-hidden bg-gray-100">
                                            @if(isset($studioImages[$studio->idStudio_Kitchen]) && count($studioImages[$studio->idStudio_Kitchen]) > 0)
                                                <!-- ถ้ามีรูปภาพมากกว่า 1 รูป ให้แสดงเป็น Swiper -->
                                                @if(count($studioImages[$studio->idStudio_Kitchen]) > 1)
                                                    <div class="swiper studioSwiper-{{ $studio->idStudio_Kitchen }} h-full">
                                                        <div class="swiper-wrapper">
                                                            @foreach($studioImages[$studio->idStudio_Kitchen] as $picture)
                                                                <div class="swiper-slide flex items-center justify-center">
                                                                    <img src="{{ asset('storage/' . $picture->picture) }}" 
                                                                        alt="{{ $studio->roomname }}" 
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
                                                    <img src="{{ asset('storage/' . $studioImages[$studio->idStudio_Kitchen][0]->picture) }}" 
                                                        alt="{{ $studio->roomname }}" 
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
                                            
                                            <div class="absolute top-2 right-2 bg-white bg-opacity-80 rounded-full p-1 shadow-md z-10">
                                                <input type="checkbox" name="new_studios[]" value="{{ $studio->idBook_Studio }}" id="studio-{{ $studio->idBook_Studio }}" 
                                                    class="w-6 h-6 text-red-600 border-gray-300 rounded focus:ring-red-500">
                                                <label for="studio-{{ $studio->idBook_Studio }}" class="sr-only">เลือกสตูดิโอนี้</label>
                                            </div>
                                            
                                            <div class="absolute top-2 left-2">
                                                <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full font-medium">พร้อมใช้งาน</span>
                                            </div>
                                        </div>
                                        
                                        <div class="p-4">
                                            <h3 class="font-bold text-lg text-gray-800">{{ $studio->roomname }}</h3>
                                            
                                            <div class="mt-3 space-y-2">
                                                <div class="flex items-center text-gray-600">
                                                    <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                    </svg>
                                                    <span>{{ \Carbon\Carbon::parse($studio->date)->format('d/m/Y') }}</span>
                                                </div>
                                                
                                                <div class="flex items-center text-gray-600">
                                                    <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                    <span>{{ $studio->time }}</span>
                                                </div>
                                                
                                                <div class="flex items-center text-gray-600">
                                                    <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    </svg>
                                                    <span class="text-sm">{{ Str::limit($studio->location, 50) }}</span>
                                                </div>
                                                
                                                <div class="flex items-center text-gray-600">
                                                    <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                                    </svg>
                                                    <span>ความจุ: {{ $studio->capacity }} คน</span>
                                                </div>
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
                                <p class="text-gray-500 font-medium">ไม่มีสตูดิโอที่สามารถเลือกเพิ่มได้</p>
                                <a href="{{ route('studio.index') }}" class="mt-4 inline-block bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-6 rounded-full transition-all duration-300 transform hover:scale-105">
                                    <div class="flex items-center">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        จองสตูดิโอเพิ่ม
                                    </div>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- Section 4: สถานะคอร์ส -->
            <div class="mb-10 bg-gray-50 p-6 rounded-xl">
                <h2 class="text-2xl font-bold text-red-800 mb-6 flex items-center">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    สถานะคอร์ส
                </h2>
                
                <div class="bg-white p-4 rounded-lg border border-gray-200 shadow-inner">
                    <div class="flex flex-col space-y-4">
                        <div class="flex items-center">
                            <input type="radio" id="status_active" name="status" value="active" 
                                   class="h-5 w-5 text-red-600 focus:ring-red-500 border-gray-300"
                                   checked>
                            <label for="status_active" class="ml-2 block text-gray-700">
                                <span class="font-medium">เปิดรับสมัคร</span>
                                <p class="text-sm text-gray-500">คอร์สจะแสดงในหน้าค้นหาและผู้ใช้สามารถลงทะเบียนได้</p>
                            </label>
                        </div>
                        
                        <div class="flex items-center">
                            <input type="radio" id="status_inactive" name="status" value="inactive" 
                                   class="h-5 w-5 text-red-600 focus:ring-red-500 border-gray-300"
                                   {{ '' }}>
                            <label for="status_inactive" class="ml-2 block text-gray-700">
                                <span class="font-medium">ปิดรับสมัคร</span>
                                <p class="text-sm text-gray-500">คอร์สจะไม่แสดงในหน้าค้นหาและผู้ใช้ไม่สามารถลงทะเบียนได้</p>
                            </label>
                        </div>
                        
                        <div class="flex items-center">
                            <input type="radio" id="status_completed" name="status" value="completed" 
                                   class="h-5 w-5 text-red-600 focus:ring-red-500 border-gray-300"
                                   {{ '' }}>
                            <label for="status_completed" class="ml-2 block text-gray-700">
                                <span class="font-medium">เสร็จสิ้น</span>
                                <p class="text-sm text-gray-500">คอร์สเรียนเสร็จสิ้นแล้ว จะแสดงในประวัติคอร์สเท่านั้น</p>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Submit Button -->
            <div class="flex items-center justify-between">
                <a href="{{ route('chef.courses') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-3 px-8 rounded-lg focus:outline-none focus:shadow-outline transition-all duration-300">
                    ยกเลิก
                </a>
                <button type="submit" class="bg-gradient-to-r from-red-700 to-red-800 hover:from-red-800 hover:to-red-900 text-white font-bold py-3 px-8 rounded-lg focus:outline-none focus:shadow-outline transition-all duration-300 transform hover:scale-105 hover:shadow-lg flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    บันทึกการแก้ไข
                </button>
            </div>
        </form>
    </div>
</div>

<script>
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
        
        // ข้อมูลความจุของสตูดิโอแต่ละแห่ง
        const studioCapacities = {};
        
        // เก็บข้อมูลความจุของสตูดิโอที่เลือกไว้แล้ว
        @foreach($currentStudios as $studio)
            studioCapacities[{{ $studio->idBook_Studio }}] = {{ $studio->capacity }};
        @endforeach
        
        // เก็บข้อมูลความจุของสตูดิโอที่สามารถเลือกได้
        @foreach($availableStudios as $studio)
            studioCapacities[{{ $studio->idBook_Studio }}] = {{ $studio->capacity }};
        @endforeach
        
        const maxPeopleInput = document.getElementById('maxpeople');
        const currentStudiosCheckboxes = document.querySelectorAll('input[name="current_studios[]"]');
        const newStudiosCheckboxes = document.querySelectorAll('input[name="new_studios[]"]');
        
        // คำนวณความจุรวมสูงสุดจากสตูดิโอที่เลือก
        function calculateTotalCapacity() {
            let totalCapacity = 0;
            
            // รวมความจุของสตูดิโอที่เลือกไว้แล้วและยังไม่ได้ยกเลิก
            currentStudiosCheckboxes.forEach(checkbox => {
                if (checkbox.checked) {
                    const studioId = parseInt(checkbox.value);
                    totalCapacity += studioCapacities[studioId] || 0;
                }
            });
            
            // รวมความจุของสตูดิโอใหม่ที่เลือก
            newStudiosCheckboxes.forEach(checkbox => {
                if (checkbox.checked) {
                    const studioId = parseInt(checkbox.value);
                    totalCapacity += studioCapacities[studioId] || 0;
                }
            });
            
            return totalCapacity;
        }
        
        function canSelectStudio(studioDate) {
            const dateCloseValue = document.getElementById('dateclose').value;
            if (!dateCloseValue) return false;
            
            const closingDate = new Date(dateCloseValue);
            const studioBookingDate = new Date(studioDate);
            
            // คำนวณจำนวนวันระหว่างวันปิดรับสมัครกับวันที่ใช้สตูดิโอ
            const timeDiff = studioBookingDate.getTime() - closingDate.getTime();
            const daysDiff = Math.floor(timeDiff / (1000 * 3600 * 24));
            
            // ต้องมีระยะห่างอย่างน้อย 3 วัน
            return daysDiff >= 3;
        }
        
        function updateStudioCheckboxes() {
            const dateCloseValue = document.getElementById('dateclose').value;
            if (!dateCloseValue) return;
            
            // อัปเดต checkbox ของสตูดิโอที่มีอยู่แล้ว
            @foreach($currentStudios as $studio)
                const currentStudioCheckbox{{ $studio->idBook_Studio }} = document.querySelector('input[name="current_studios[]"][value="{{ $studio->idBook_Studio }}"]');
                if (currentStudioCheckbox{{ $studio->idBook_Studio }}) {
                    const canSelect = canSelectStudio("{{ $studio->date }}");
                    if (!canSelect && currentStudioCheckbox{{ $studio->idBook_Studio }}.checked) {
                        currentStudioCheckbox{{ $studio->idBook_Studio }}.checked = false;
                        alert('ไม่สามารถเลือกสตูดิโอ "{{ $studio->roomname }}" ได้เนื่องจากวันปิดรับสมัครต้องเป็นวันก่อนวันที่เช่าสตูดิโออย่างน้อย 3 วัน');
                    }
                    currentStudioCheckbox{{ $studio->idBook_Studio }}.disabled = !canSelect;
                }
            @endforeach
            
            // อัปเดต checkbox ของสตูดิโอที่สามารถเลือกเพิ่มได้
            @foreach($availableStudios as $studio)
                const newStudioCheckbox{{ $studio->idBook_Studio }} = document.querySelector('input[name="new_studios[]"][value="{{ $studio->idBook_Studio }}"]');
                if (newStudioCheckbox{{ $studio->idBook_Studio }}) {
                    const canSelect = canSelectStudio("{{ $studio->date }}");
                    if (!canSelect && newStudioCheckbox{{ $studio->idBook_Studio }}.checked) {
                        newStudioCheckbox{{ $studio->idBook_Studio }}.checked = false;
                        alert('ไม่สามารถเลือกสตูดิโอ "{{ $studio->roomname }}" ได้เนื่องจากวันปิดรับสมัครต้องเป็นวันก่อนวันที่เช่าสตูดิโออย่างน้อย 3 วัน');
                    }
                    newStudioCheckbox{{ $studio->idBook_Studio }}.disabled = !canSelect;
                }
            @endforeach
            
            // อัปเดตความจุรวมหลังจากที่อาจมีการยกเลิกการเลือกสตูดิโอ
            validateMaxPeople();
        }

        // ตรวจสอบและปรับค่าจำนวนผู้เรียนสูงสุด
        function validateMaxPeople() {
            const totalCapacity = calculateTotalCapacity();
            const currentStudents = {{ $course->current_students ?? 0 }};
            
            if (totalCapacity > 0) {
                // ตั้งค่า max attribute ของ input
                maxPeopleInput.setAttribute('max', totalCapacity);
                
                // ถ้าค่าปัจจุบันเกินความจุรวม ให้ปรับลง
                if (parseInt(maxPeopleInput.value) > totalCapacity) {
                    maxPeopleInput.value = totalCapacity;
                }
                
                // ตรวจสอบว่าค่าต้องไม่น้อยกว่าจำนวนนักเรียนปัจจุบัน
                if (parseInt(maxPeopleInput.value) < currentStudents) {
                    maxPeopleInput.value = currentStudents;
                }
                
                // แสดงข้อความแนะนำ
                const capacityHint = document.getElementById('capacity-hint');
                if (capacityHint) {
                    capacityHint.textContent = `จำนวนผู้เรียนสูงสุดต้องไม่เกิน ${totalCapacity} คน (ตามความจุของสตูดิโอที่เลือก) และไม่น้อยกว่า ${currentStudents} คน (จำนวนผู้เรียนปัจจุบัน)`;
                }
            }
        }
        
        // เพิ่ม event listener สำหรับ checkbox ของสตูดิโอทั้งหมด
        currentStudiosCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', validateMaxPeople);
        });
        
        newStudiosCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', validateMaxPeople);
        });
        
        // ตรวจสอบค่าเมื่อกรอกจำนวนผู้เรียน
        if (maxPeopleInput) {
            maxPeopleInput.addEventListener('input', function() {
                const totalCapacity = calculateTotalCapacity();
                const currentStudents = {{ $course->current_students ?? 0 }};
                
                if (totalCapacity > 0 && parseInt(this.value) > totalCapacity) {
                    this.setCustomValidity(`จำนวนผู้เรียนสูงสุดต้องไม่เกิน ${totalCapacity} คน`);
                } else if (parseInt(this.value) < currentStudents) {
                    this.setCustomValidity(`จำนวนผู้เรียนสูงสุดต้องไม่น้อยกว่า ${currentStudents} คน (จำนวนผู้เรียนปัจจุบัน)`);
                } else if (parseInt(this.value) <= 0) {
                    this.setCustomValidity('จำนวนผู้เรียนต้องมากกว่า 0');
                } else {
                    this.setCustomValidity('');
                }
            });
        }
        
        const dateCloseInput = document.getElementById('dateclose');
        if (dateCloseInput) {
            dateCloseInput.addEventListener('change', function() {
                updateStudioCheckboxes();
            });
        }

        // ตรวจสอบวันที่ปิดรับสมัคร
        const dateCloseInput = document.getElementById('dateclose');
        if (dateCloseInput) {
            dateCloseInput.addEventListener('change', function() {
                validateClosingDate();
            });
            
            // ตรวจสอบเมื่อเลือกสตูดิโอ
            currentStudiosCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    if (dateCloseInput.value) {
                        validateClosingDate();
                    }
                });
            });
            
            newStudiosCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    if (dateCloseInput.value) {
                        validateClosingDate();
                    }
                });
            });
            
            // ปรับปรุงฟังก์ชัน validateClosingDate() ให้เข้มงวดขึ้น
            function validateClosingDate() {
                const selectedDate = new Date(dateCloseInput.value);
                const today = new Date();
                today.setHours(0, 0, 0, 0);
                
                // ถ้าวันที่เลือกผ่านไปแล้ว
                if (selectedDate < today) {
                    alert('กรุณาเลือกวันที่ในอนาคต');
                    // ไม่ต้อง reset ค่า
                    return false;
                }
                
                // ตรวจสอบว่าวันที่ปิดรับสมัครต้องก่อนวันที่เรียนอย่างน้อย 3 วัน
                const studioBookings = [];
                
                // เก็บข้อมูลวันที่ของสตูดิโอที่เลือกไว้แล้วและยังไม่ได้ยกเลิก
                currentStudiosCheckboxes.forEach(checkbox => {
                    if (checkbox.checked) {
                        const studioId = parseInt(checkbox.value);
                        @foreach($currentStudios as $studio)
                            if ({{ $studio->idBook_Studio }} === studioId) {
                                studioBookings.push({
                                    id: studioId,
                                    date: "{{ $studio->date }}"
                                });
                            }
                        @endforeach
                    }
                });
                
                // เก็บข้อมูลวันที่ของสตูดิโอใหม่ที่เลือก
                newStudiosCheckboxes.forEach(checkbox => {
                    if (checkbox.checked) {
                        const studioId = parseInt(checkbox.value);
                        @foreach($availableStudios as $studio)
                            if ({{ $studio->idBook_Studio }} === studioId) {
                                studioBookings.push({
                                    id: studioId,
                                    date: "{{ $studio->date }}"
                                });
                            }
                        @endforeach
                    }
                });
                
                if (studioBookings.length > 0) {
                    // หาวันที่เรียนที่ใกล้ที่สุด
                    let earliestBookingDate = null;
                    
                    studioBookings.forEach(booking => {
                        const bookingDate = new Date(booking.date);
                        bookingDate.setHours(0, 0, 0, 0);
                        
                        if (earliestBookingDate === null || bookingDate < earliestBookingDate) {
                            earliestBookingDate = bookingDate;
                        }
                    });
                    
                    // ตรวจสอบว่าวันที่ปิดรับสมัครต้องก่อนวันที่เรียนอย่างน้อย 3 วัน
                    const minDays = 3;
                    const timeDiff = earliestBookingDate.getTime() - selectedDate.getTime();
                    const daysDiff = Math.floor(timeDiff / (1000 * 3600 * 24));
                    
                    if (daysDiff < minDays) {
                        alert(`วันปิดรับสมัครต้องเป็นวันก่อนวันที่เช่าสตูดิโออย่างน้อย ${minDays} วัน`);
                        // ไม่ต้อง reset ค่า
                        return false;
                    }
                }
                
                return true;
            }

        }
        
        // เพิ่มการคลิกที่การ์ดเพื่อเลือก checkbox
        const menuCards = document.querySelectorAll('.menu-item-card');
        menuCards.forEach(card => {
            card.addEventListener('click', function(e) {
                // ไม่ toggle ถ้าคลิกที่ checkbox โดยตรง
                if (e.target.type !== 'checkbox') {
                    const checkbox = this.querySelector('input[type="checkbox"]');
                    checkbox.checked = !checkbox.checked;
                }
            });
        });
        
        const studioCards = document.querySelectorAll('.studio-card');
        studioCards.forEach(card => {
            card.addEventListener('click', function(e) {
                // ไม่ toggle ถ้าคลิกที่ checkbox โดยตรงหรือที่ปุ่ม swiper
                if (e.target.type !== 'checkbox' && 
                    !e.target.classList.contains('swiper-button-next') && 
                    !e.target.classList.contains('swiper-button-prev') && 
                    !e.target.classList.contains('swiper-pagination-bullet')) {
                    
                    const checkbox = this.querySelector('input[type="checkbox"]');
                    if (checkbox && !checkbox.disabled) {
                        // หาวันที่ของสตูดิโอนี้
                        const studioId = parseInt(checkbox.value);
                        let studioDate = "";
                        
                        @foreach($currentStudios as $studio)
                            if ({{ $studio->idBook_Studio }} === studioId) {
                                studioDate = "{{ $studio->date }}";
                            }
                        @endforeach
                        
                        @foreach($availableStudios as $studio)
                            if ({{ $studio->idBook_Studio }} === studioId) {
                                studioDate = "{{ $studio->date }}";
                            }
                        @endforeach
                        
                        // ตรวจสอบเงื่อนไขวันที่
                        if (canSelectStudio(studioDate)) {
                            checkbox.checked = !checkbox.checked;
                            
                            // ตรวจสอบวันที่ปิดรับสมัครและจำนวนผู้เรียนสูงสุด
                            validateMaxPeople();
                        } else {
                            alert('ไม่สามารถเลือกสตูดิโอนี้ได้เนื่องจากวันปิดรับสมัครต้องเป็นวันก่อนวันที่เช่าสตูดิโออย่างน้อย 3 วัน');
                        }
                    }
                }
            });
        });
        
        // ตรวจสอบค่าเริ่มต้น
        validateMaxPeople();
        
        // ตรวจสอบการเลือกเมนูและสตูดิโอก่อนส่งฟอร์ม
        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                // ตรวจสอบว่าเลือกเมนูอย่างน้อย 1 รายการ
                const selectedMenus = document.querySelectorAll('input[name="menus[]"]:checked');
                if (selectedMenus.length === 0) {
                    e.preventDefault();
                    alert('กรุณาเลือกเมนูอย่างน้อย 1 รายการ');
                    return;
                }
                
                // ตรวจสอบว่าเลือกสตูดิโออย่างน้อย 1 รายการ
                const currentSelectedStudios = document.querySelectorAll('input[name="current_studios[]"]:checked');
                const newSelectedStudios = document.querySelectorAll('input[name="new_studios[]"]:checked');
                
                if (currentSelectedStudios.length === 0 && newSelectedStudios.length === 0) {
                    e.preventDefault();
                    alert('กรุณาเลือกสตูดิโออย่างน้อย 1 รายการ');
                    return;
                }
                
                // ตรวจสอบว่าจำนวนผู้เรียนสูงสุดไม่เกินความจุของสตูดิโอ
                const totalCapacity = calculateTotalCapacity();
                const currentStudents = {{ $course->current_students ?? 0 }};
                
                if (parseInt(maxPeopleInput.value) > totalCapacity) {
                    e.preventDefault();
                    alert(`จำนวนผู้เรียนสูงสุดต้องไม่เกิน ${totalCapacity} คน (ตามความจุของสตูดิโอที่เลือก)`);
                    return;
                }
                
                if (parseInt(maxPeopleInput.value) < currentStudents) {
                    e.preventDefault();
                    alert(`จำนวนผู้เรียนสูงสุดต้องไม่น้อยกว่า ${currentStudents} คน (จำนวนผู้เรียนปัจจุบัน)`);
                    return;
                }
                
                // ตรวจสอบวันที่ปิดรับสมัครอีกครั้ง
                if (dateCloseInput.value) {
                    if (!validateClosingDate()) {
                        e.preventDefault();
                        alert('วันปิดรับสมัครไม่ถูกต้อง กรุณาตรวจสอบอีกครั้ง');
                        return;
                    }
                }
            });
        }
        
        // ซิงค์ checkbox ระหว่างการ์ดและปุ่มด้านล่าง
        document.querySelectorAll('.studio-checkbox-sync').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const targetId = this.getAttribute('data-target');
                const targetCheckbox = document.getElementById(targetId);
                if (targetCheckbox) {
                    targetCheckbox.checked = this.checked;
                    
                    // Trigger change event
                    const event = new Event('change');
                    targetCheckbox.dispatchEvent(event);
                }
            });
        });
        
        // ซิงค์จาก checkbox หลักไปยัง checkbox ล่าง
        document.querySelectorAll('input[name="current_studios[]"], input[name="new_studios[]"]').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const bottomCheckboxId = this.id + '-bottom';
                const bottomCheckbox = document.getElementById(bottomCheckboxId);
                if (bottomCheckbox) {
                    bottomCheckbox.checked = this.checked;
                }
            });
        });

        document.querySelectorAll('input[name="current_studios[]"], input[name="new_studios[]"]').forEach(checkbox => {
            checkbox.addEventListener('click', function(e) {
                const studioId = parseInt(this.value);
                let studioDate = "";
                
                // หาวันที่ของสตูดิโอนี้
                @foreach($currentStudios as $studio)
                    if ({{ $studio->idBook_Studio }} === studioId) {
                        studioDate = "{{ $studio->date }}";
                    }
                @endforeach
                
                @foreach($availableStudios as $studio)
                    if ({{ $studio->idBook_Studio }} === studioId) {
                        studioDate = "{{ $studio->date }}";
                    }
                @endforeach
                
                // ตรวจสอบเงื่อนไขวันที่
                if (!canSelectStudio(studioDate)) {
                    e.preventDefault();
                    alert('ไม่สามารถเลือกสตูดิโอนี้ได้เนื่องจากวันปิดรับสมัครต้องเป็นวันก่อนวันที่เช่าสตูดิโออย่างน้อย 3 วัน');
                    return false;
                }
            });
        });

    });
</script>

@endsection
