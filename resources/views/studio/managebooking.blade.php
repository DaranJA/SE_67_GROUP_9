@extends('layouts/navbaruser')
@section('title', 'จัดการการจอง')
@section('content')

<body class="bg-gray-100 p-6">
<div class="container mx-auto">
    <h1 class="text-3xl font-bold text-center mb-6">📅 จัดการการจอง</h1>

    <div class="flex justify-center mb-6">
        <a href="{{ route('studio.manage', ['status' => 'pending']) }}" class="px-4 py-2 bg-blue-500 text-white rounded-lg mx-2">คำขอใหม่</a>
        <a href="{{ route('studio.manage', ['status' => 'awaiting_confirmation']) }}" class="px-4 py-2 bg-yellow-500 text-white rounded-lg mx-2">รอผู้เช่ายืนยัน</a>
        <a href="{{ route('studio.manage', ['status' => 'confirmed']) }}" class="px-4 py-2 bg-green-500 text-white rounded-lg mx-2">ยืนยันแล้ว</a>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-md">
        @if ($bookings->isEmpty())
            <p class="text-center text-gray-600">ไม่มีคำขอจองในสถานะนี้</p>
        @else
            <table class="w-full border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="border p-2">ชื่อผู้จอง</th>
                        <th class="border p-2">วันที่</th>
                        <th class="border p-2">เวลา</th>
                        <th class="border p-2">ราคา</th>
                        <th class="border p-2">อุปกรณ์ที่ร้องขอ</th>
                        <th class="border p-2">สถานะ</th>
                        <th class="border p-2">จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bookings as $booking)
                        <tr class="border">
                            <td class="border p-2">{{ $booking->chef->account->fname }} {{ $booking->chef->account->lname }}</td>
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
                                @if ($booking->status == 'pending')
                                    <button onclick="approveBooking({{ $booking->idBook_Studio }})" class="bg-green-500 text-white px-2 py-1 rounded">✅ อนุมัติ</button>
                                    <button onclick="rejectBooking({{ $booking->idBook_Studio }})" class="bg-red-500 text-white px-2 py-1 rounded">❌ ปฏิเสธ</button>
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
    function approveBooking(bookingId) {
        if (confirm("ยืนยันการอนุมัติคำขอนี้?")) {
            window.location.href = "/studio/manage/approve/" + bookingId;
        }
    }

    function rejectBooking(bookingId) {
        let reason = prompt("กรุณาใส่เหตุผลในการปฏิเสธ:");
        if (reason) {
            window.location.href = "/studio/manage/reject/" + bookingId + "?reason=" + encodeURIComponent(reason);
        }
    }
</script>

</body>
@endsection
