@extends('layouts/navbaruser')
@section('title', 'สตูดิโอของฉัน')
@section('content')

<body class="bg-gray-100 p-6">
<div class="container mx-auto">
    <h1 class="text-3xl font-bold text-center mb-6">📅 การเช่าสตูดิโอของฉัน</h1>

    <!-- เมนูสถานะ -->
    <div class="flex justify-center mb-6">
        <a href="{{ route('chef.booking', ['status' => 'pending']) }}" 
           class="px-4 py-2 {{ $status == 'pending' ? 'bg-blue-700' : 'bg-blue-500' }} text-white rounded-lg mx-2">
           ⏳ รอการอนุมัติ
        </a>
        <a href="{{ route('chef.booking', ['status' => 'awaiting_confirmation']) }}" 
           class="px-4 py-2 {{ $status == 'awaiting_confirmation' ? 'bg-yellow-700' : 'bg-yellow-500' }} text-white rounded-lg mx-2">
           🏷️ รอการยืนยัน
        </a>
        <a href="{{ route('chef.booking', ['status' => 'confirmed']) }}" 
           class="px-4 py-2 {{ $status == 'confirmed' ? 'bg-green-700' : 'bg-green-500' }} text-white rounded-lg mx-2">
           ✅ ยืนยันแล้ว
        </a>
        <a href="{{ route('chef.booking', ['status' => 'declined']) }}" 
          class="px-4 py-2 {{ isset($status) && $status == 'declined' ? 'bg-red-700' : 'bg-red-500' }} text-white rounded-lg mx-2">
          ❌ ถูกปฏิเสธ
        </a>
    </div>

    <!-- ตารางแสดงข้อมูล -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        @if ($bookings->isEmpty())
            <p class="text-center text-gray-600">ไม่มีการจองในสถานะนี้</p>
        @else
            <table class="w-full border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="border p-2">ชื่อสตูดิโอ</th>
                        <th class="border p-2">วันที่</th>
                        <th class="border p-2">เวลา</th>
                        <th class="border p-2">ราคา</th>
                        <th class="border p-2">อุปกรณ์ที่ร้องขอ</th>
                        <th class="border p-2">สถานะ</th>
                        <th class="border p-2">การจัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bookings as $booking)
                        <tr class="border">
                            <td class="border p-2">{{ $booking->studioKitchen->roomname }}</td>
                            <td class="border p-2">{{ $booking->date }}</td>
                            <td class="border p-2">{{ $booking->time }}</td>
                            <td class="border p-2">{{ number_format($booking->amount) }} บาท</td>
                            <td class="border p-2">
                                @foreach ($booking->requirementEquipments as $equipment)
                                    <span>{{ $equipment->equipment->name }} ({{ $equipment->status }})</span><br>
                                @endforeach
                            </td>
                            <td class="border p-2">{{ ucfirst($booking->status) }}</td>
                            <td class="border p-2">
                                @if ($booking->status == 'awaiting_confirmation')
                                    <button onclick="confirmBooking({{ $booking->idBook_Studio }})" class="bg-green-500 text-white px-2 py-1 rounded">
                                        ✅ ยืนยัน
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>

<script>
    function confirmBooking(bookingId) {
        if (confirm("คุณต้องการยืนยันการจองนี้หรือไม่?")) {
            window.location.href = "/studio/confirm/" + bookingId;
        }
    }
</script>

</body>
@endsection
