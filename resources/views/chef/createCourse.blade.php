@extends('layouts.navbaruser')

@section('title', 'สร้างคอร์สเรียน')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">สร้างคอร์สเรียนใหม่</h1>
    
    @php
        $user = auth()->user();
        $chef = DB::table('Chef')->where('idAccount', $user->idAccount)->where('status', 'complete')->first();
        
        if ($chef) {
            $chefId = $chef->idChef;
            
            // ดึงเมนูของเชฟ
            $menus = DB::table('Menu')->where('idChef', $chefId)->get();
            
            // ดึงการจองสตูดิโอที่ชำระเงินแล้ว
            $completedBookings = DB::table('Book_Studio')
                ->where('idChef', $chefId)
                ->where('status', 'complete')
                ->join('Studio_Kitchen', 'Book_Studio.idStudio_Kitchen', '=', 'Studio_Kitchen.idStudio_Kitchen')
                ->select('Book_Studio.*', 'Studio_Kitchen.roomname', 'Studio_Kitchen.location')
                ->get();
        }
    @endphp
    
    @if(!isset($chef))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <strong class="font-bold">ข้อผิดพลาด!</strong>
            <span class="block sm:inline">คุณยังไม่ได้ลงทะเบียนเป็นเชฟ กรุณาลงทะเบียนเป็นเชฟก่อน</span>
            <a href="{{ route('user.formchef') }}" class="mt-2 inline-block bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                ลงทะเบียนเป็นเชฟ
            </a>
        </div>
    @elseif($chef->status != 'complete')
        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative" role="alert">
            <strong class="font-bold">รอการอนุมัติ!</strong>
            <span class="block sm:inline">คุณได้ลงทะเบียนเป็นเชฟแล้ว แต่ยังไม่ได้รับการอนุมัติ กรุณารอการอนุมัติก่อนสร้างคอร์ส</span>
        </div>
    @else
        <form method="POST" action="{{ route('course.store') }}" class="bg-white shadow-md rounded-lg p-6">
            @csrf
            <div class="mb-6">
                <label for="course_name" class="block text-gray-700 text-sm font-bold mb-2">ชื่อคอร์ส:</label>
                <input type="text" id="course_name" name="course_name" required 
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>

            <div class="mb-6">
                <label for="price" class="block text-gray-700 text-sm font-bold mb-2">ราคา (บาท):</label>
                <input type="number" id="price" name="price" step="0.01" required 
                       class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>
            
            <div class="mb-6">
                <label for="maxpeople" class="block text-gray-700 text-sm font-bold mb-2">จำนวนผู้เรียนสูงสุด:</label>
                <input type="number" id="maxpeople" name="maxpeople" required 
                       class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>
            
            <div class="mb-6">
                <label for="dateclose" class="block text-gray-700 text-sm font-bold mb-2">วันปิดรับสมัคร:</label>
                <input type="date" id="dateclose" name="dateclose" required 
                       class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>
            
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">เลือกเมนูสำหรับคอร์สนี้:</label>
                <div class="bg-gray-100 p-4 rounded-lg max-h-60 overflow-y-auto">
                    @if(count($menus) > 0)
                        @foreach($menus as $menu)
                        <div class="mb-2">
                            <label class="inline-flex items-center">
                                <input type="checkbox" name="menus[]" value="{{ $menu->idMenu }}" class="form-checkbox">
                                <span class="ml-2">{{ $menu->name }}</span>
                            </label>
                        </div>
                        @endforeach
                    @else
                        <p class="text-red-500">คุณยังไม่มีเมนู กรุณาสร้างเมนูก่อนสร้างคอร์ส</p>
                    @endif
                </div>
            </div>
            
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">เลือกสตูดิโอที่จองแล้ว:</label>
                <div class="bg-gray-100 p-4 rounded-lg">
                    @if(count($completedBookings) > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($completedBookings as $booking)
                            <div class="border p-4 rounded-lg bg-white">
                                <label class="flex items-start">
                                    <input type="checkbox" name="bookings[]" value="{{ $booking->idBook_Studio }}" class="form-checkbox mt-1">
                                    <div class="ml-2">
                                        <p class="font-bold">{{ $booking->roomname }}</p>
                                        <p class="text-sm">วันที่: {{ \Carbon\Carbon::parse($booking->date)->format('d/m/Y') }}</p>
                                        <p class="text-sm">เวลา: {{ $booking->time }}</p>
                                        <p class="text-sm">สถานที่: {{ $booking->location }}</p>
                                    </div>
                                </label>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-red-500">คุณยังไม่มีการจองสตูดิโอที่ชำระเงินแล้ว กรุณาจองสตูดิโอก่อนสร้างคอร์ส</p>
                    @endif
                </div>
            </div>
            
            <div class="flex items-center justify-between">
                <button type="submit" class="bg-red-800 hover:bg-red-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    สร้างคอร์ส
                </button>
            </div>
        </form>
    @endif
</div>
@endsection