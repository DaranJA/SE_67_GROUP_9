<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ประวัติการสั่งซื้อ</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-200">
    <div class="max-w-4xl mx-auto mt-6 p-4 bg-white shadow-lg rounded-lg">
    <a href="shop/main" class="absolute top-4 left-4 bg-red-800 text-white px-3 py-2 text-sm font-bold rounded-full hover:bg-red-700 transition shadow-md z-50">⬅️ย้อนกลับ</a>
        
        <h2 class="text-center text-xl font-bold mt-4">ดูประวัติการสั่งซื้อ</h2>
        @if(session('success'))
            <div class="mb-3 p-2 bg-green-100 border border-green-60 text-green-700 rounded text-center">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-3 p-2 bg-red-100 border border-red-60 text-red-700 rounded text-center">
                {{ session('error') }}
            </div>
        @endif
        
        <div class="mt-4 space-y-4">


            @foreach ($orderHistory as $history)
            <div class="flex justify-between items-center bg-gray-300 p-4 rounded-lg shadow">
                <div>
                <p class="font-bold">
                    Tracking Number: 
                    {{ $history->tracking_number != 0 ? $history->tracking_number : '-' }}
                </p>
                    <p>ราคา: {{ $history->totalPrice }} บาท</p>
                    <p>ชื่อสินค้า: {{ $history->ingredient_name }}</p>
                    <p>จำนวน: {{ $history->order_count }}</p>
                </div>
                <div class="text-right">
                    <!-- <p>วันที่สั่งซื้อ: 25/01/2568 15:30:35</p> -->
                    <p class="font-bold">บริษัทขนส่ง:{{ $history->order_courier_name }}</p>
                    <p>สถานะ: {{ $history->order_status }}</p>
                    @if($history->order_status === 'shipping')
                        <form method="POST" action="{{ route('order.confirmReceived', $history->idOrder_Detail) }}">
                            @csrf
                            <button type="submit" class="mt-2 px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded">
                                ยืนยันการได้รับสินค้า
                            </button>
                        </form>
                    @elseif($history->order_status === 'complete')
                        <form method="POST" action="{{ route('order.addTocart') }}">
                            @csrf
                            <input type="hidden" name="idShop_Ingredient" value="{{ $history->idShop_Ingredient }}">
                            <input type="hidden" name="quantity" value="{{ $history->order_count }}">
                            <button type="submit" class="mt-2 px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded">
                                ซื้ออีกครั้ง
                            </button>
                        </form>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</body>
</html>