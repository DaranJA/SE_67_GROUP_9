<!-- ✅ CSS เดิม (ไม่ต้องแก้) -->
<style>
    body {
        background: url("{{ asset('storage/uploads/main.jpg') }}") no-repeat center center fixed;
        background-size: cover;
    }
    .order-container {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 30px;
        max-width: 1100px;
        margin: 50px auto;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
    }
    .order-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }
    .order-table thead {
        background-color: #2563EB;
        color: white;
    }
    .order-table th, .order-table td {
        padding: 14px;
        text-align: center;
        border-bottom: 1px solid #ddd;
    }
    .order-table tbody tr:hover {
        background-color: #F3F4F6;
    }
    .status-pill {
        display: inline-block;
        padding: 6px 14px;
        border-radius: 9999px;
        font-weight: bold;
        color: white;
        text-transform: capitalize;
    }
    .status-complete { background: #10B981; }
    .status-pending { background: #FBBF24; }
    .status-decline { background: #EF4444; }

    #popupConfirmModal {
    position: fixed;
    inset: 0;
    background-color: rgba(0, 0, 0, 0.5); /* ดำโปร่งนิดๆ */
    backdrop-filter: blur(4px);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 9999;
}

#popupConfirmModal .modal-box {
    background: rgba(255, 255, 255, 0.9);
    border-radius: 16px;
    padding: 30px;
    width: 100%;
    max-width: 420px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    border: 1px solid rgba(255, 255, 255, 0.3);
    position: relative;
    animation: fadeIn 0.3s ease;
}

/* ปุ่มปิด */
#popupConfirmModal .close-btn {
    position: absolute;
    top: 12px;
    right: 16px;
    font-size: 20px;
    font-weight: bold;
    color: #888;
    cursor: pointer;
}
#popupConfirmModal .close-btn:hover {
    color: red;
}

/* Fade animation */
@keyframes fadeIn {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
}


/* เพิ่ม spacing และสไตล์ให้ label และ textarea */
#declineReasonContainer label {
    font-size: 15px;
    color: #b91c1c;
    display: flex;
    align-items: center;
    gap: 6px;
    font-weight: 600;
    margin-bottom: 6px;
}

#declineReasonContainer label::before {
    content: "📌";
    font-size: 18px;
}

#declineReason {
    background-color: #fff;
    resize: vertical;
    border: 1px solid #e5e7eb;
    transition: border-color 0.2s, box-shadow 0.2s;
}

#declineReason:focus {
    border-color: #f87171;
    box-shadow: 0 0 0 2px rgba(248, 113, 113, 0.3);
}

#confirmdeclineReasonContainer {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    margin-bottom: 1rem;
}

#confirmdeclineReason {
    max-width: 350px; /* กำหนดความกว้างสูงสุด */
    margin: 0 auto; /* จัดให้อยู่ตรงกลาง */
}

#completeModal {
    position: fixed;
    inset: 0;
    background-color: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(4px);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 9999;
}

#completeModal .modal-box {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 16px;
    padding: 30px;
    width: 100%;
    max-width: 420px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    position: relative;
    animation: fadeIn 0.3s ease;
}

/* กรอบ modal box */
.modal-box {
    background: linear-gradient(135deg, #fff, #f9fafb);
    border-radius: 20px;
    padding: 32px;
    max-width: 440px;
    border: 1px solid #e5e7eb;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
    backdrop-filter: blur(12px);
    position: relative;
}

/* ปรับหัวข้อให้ดูพรีเมียม */
.modal-box h2 {
    font-size: 20px;
    color: #111827;
    font-weight: 700;
    margin-bottom: 8px;
}

/* ย่อข้อความใต้หัวข้อ */
.modal-box p {
    font-size: 15px;
    color: #4b5563;
}

/* ช่อง textarea + label */
#declineReasonContainer label {
    font-size: 14.5px;
    color: #dc2626;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 4px;
}

#declineReasonContainer label::before {
    content: "📝";
    font-size: 18px;
}

#declineReason {
    border: 1px solid #fca5a5;
    padding: 10px 12px;
    font-size: 14px;
    border-radius: 8px;
    background-color: #fff;
    resize: vertical;
    box-shadow: inset 0 1px 3px rgba(0,0,0,0.05);
    transition: border 0.2s ease;
}

#declineReason:focus {
    border-color: #f87171;
    outline: none;
    box-shadow: 0 0 0 2px rgba(252, 165, 165, 0.3);
}

/* ปุ่มปฏิเสธ + ยืนยัน */
.modal-box button {
    transition: all 0.2s ease-in-out;
    font-size: 14px;
}

.modal-box button:hover {
    transform: scale(1.06);
}

#shippingModal {
    position: fixed;
    inset: 0;
    background-color: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(4px);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 9999;
}

#shippingModal .modal-box {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 16px;
    padding: 30px;
    width: 100%;
    max-width: 420px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    border: 1px solid rgba(255, 255, 255, 0.3);
    position: relative;
    animation: fadeIn 0.3s ease;
    /* ปุ่มทั่วไป (ย้อนกลับ, ยืนยัน, ปฏิเสธ) */
button {
    transition: all 0.2s ease-in-out;
}

button:hover {
    transform: scale(1.03);
}

/* input tracking และ courier name */
input[type="text"] {
    background-color: #f9fafb;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    padding: 10px 12px;
    font-size: 14px;
    box-shadow: inset 0 1px 2px rgba(0,0,0,0.05);
    transition: border-color 0.2s, box-shadow 0.2s;
}

input[type="text"]:focus {
    border-color: #3b82f6;
    outline: none;
    box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.3);
}

}


</style>

<!-- ✅ SCRIPT -->
<script>
    function showConfirmModal(id) {
        const modal = document.getElementById('popupConfirmModal');
        document.getElementById('confirmorderIdToUpdate').value = id;
        document.getElementById('confirmactionType').value = 'confirm';
        document.getElementById('confirmdeclineReasonContainer').classList.add('hidden');
        document.getElementById('confirmdeclineReason').value = '';
        modal.classList.remove('hidden');
        modal.style.display = 'flex';
    }
    
    function hideConfirmModal() {
        const modal = document.getElementById('popupConfirmModal');
        modal.classList.add('hidden');
        modal.style.display = 'none';
    }
    
    function setActionType(type, modalType = '') {
        document.getElementById(modalType + 'actionType').value = type;
    }

    function showDeclineReason(modalType = '') {
        setActionType('decline', modalType);
        document.getElementById(modalType + 'declineReasonContainer').classList.remove('hidden');
    }

    function showShippingModal(id) {
        document.getElementById('shippingOrderId').value = id;
        document.getElementById('shippingModal').classList.remove('hidden');
        document.getElementById('shippingModal').style.display = 'flex';
    }

    function hideShippingModal() {
        document.getElementById('shippingModal').classList.add('hidden');
        document.getElementById('shippingModal').style.display = 'none';
    }

    function showCompleteModal(id) {
        document.getElementById('completeOrderId').value = id;
        document.getElementById('completeModal').classList.remove('hidden');
        document.getElementById('completeModal').style.display = 'flex';
    }

    function hideCompleteModal() {
        document.getElementById('completeModal').classList.add('hidden');
        document.getElementById('completeModal').style.display = 'none';
    }
    </script>
    

<!-- ✅ CONTENT -->
<div class="order-container">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">📦 คำสั่งซื้อของร้านฉัน</h1>
    <div class="flex justify-end mb-4">
        <button onclick="window.location.href='{{ route('shop.manageshop') }}'"
                class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium py-2 px-4 rounded-full shadow inline-flex items-center transition duration-200">
            ⬅️ ย้อนกลับ
        </button>
    </div>
    

    @if(session('error'))
        <div class="bg-red-100 text-red-700 p-4 rounded mb-4 text-center">
            {{ session('error') }}
        </div>
    @endif

    @if($orderDetails->isEmpty())
        <p class="text-gray-700 text-center">ยังไม่มีคำสั่งซื้อจากลูกค้า</p>
    @else
    <div class="overflow-x-auto">
        <table class="order-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>ชื่อวัตถุดิบ</th>
                    <th>จำนวน</th>
                    <th>หน่วย</th>
                    <th>ราคาต่อหน่วย</th>
                    <th>ราคารวม</th>
                    <th>ชื่อผู้ซื้อ</th>
                    <th>สถานะ</th>
                    <th>อัพเดทสถานะ</th>
                    <th>คำอธิบายการยกเลิก</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orderDetails as $index => $order)
                <tr>
                    <td>{{ $order->idOrder_Detail }}</td>
                    <td>{{ $order->ingredient_name ?? 'ไม่พบชื่อวัตถุดิบ' }}</td>
                    <td>{{ $order->count }}</td>
                    <td>{{ $order->unit }}</td>
                    <td>{{ number_format($order->pricePerUnit, 2) }}</td>
                    <td class="text-red-600 font-semibold">{{ number_format($order->totalPrice, 2) }} บาท</td>
                    <td>{{ $order->acc_name }}</td>
                    <td>
                        @php
                            $status = strtolower($order->status);
                            $statusIcons = [
                                'pending' => '⏳',
                                'confirm' => '🟢',
                                'shipping' => '🚚',
                                'complete' => '✅',
                                'decline' => '❌',
                            ];
                        @endphp
                    
                        <span @class([
                            'px-4 py-1.5 rounded-full font-semibold text-sm inline-flex items-center gap-2 shadow-sm',
                            'bg-yellow-100 text-yellow-800 border border-yellow-400' => $status === 'pending',
                            'bg-green-100 text-green-800 border border-green-400' => $status === 'confirm',
                            'bg-blue-100 text-blue-800 border border-blue-400' => $status === 'shipping',
                            'bg-emerald-100 text-emerald-800 border border-emerald-400' => $status === 'complete',
                            'bg-red-100 text-red-800 border border-red-400' => $status === 'decline',
                            'bg-gray-200 text-gray-800 border border-gray-400' => !in_array($status, ['pending','confirm','shipping','complete','decline']),
                        ])>
                            {{ $statusIcons[$status] ?? '❔' }} {{ ucfirst($status) }}
                        </span>
                    </td>
                   
                    
                    
                    <td>
                        @switch(strtolower($order->status))
                            @case('pending')
                                <button onclick="showConfirmModal({{ $order->idOrder_Detail }})"
                                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">
                                    ยืนยันคำสั่งซื้อ
                                </button>
                                @break
                    
                            @case('confirm')
                            <button onclick="showShippingModal({{ $order->idOrder_Detail }})"
                                class="text-blue-800 hover:text-blue-600 underline flex items-center gap-1">
                                📄 รอยืนยันการจัดส่ง
                            </button>
                                @break
                    
                            @case('shipping')
                                <button onclick="showCompleteModal({{ $order->idOrder_Detail }})"
                                        class="bg-emerald-500 hover:bg-emerald-600 text-white px-3 py-1 rounded shadow">
                                        ✅ ยืนยันเสร็จสมบูรณ์
                                </button>
                                @break
                    
                            @case('complete')
                                <span class="text-green-600 font-semibold">✅ เสร็จสมบูรณ์</span>
                                @break
                    
                            @case('decline')
                                <span class="text-red-600 font-semibold" title="{{ $order->description_status ?? 'ไม่มีเหตุผล' }}">❌ ปฏิเสธ</span>
                                @break
                    
                            @default
                                <span class="text-gray-400 italic">-</span>
                        @endswitch
                    </td>
                     <td>{{ $order->description_status }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    
</div>

   
 <!-- ✅ MODAL POPUP confirm -->
<div id="popupConfirmModal" class="fixed inset-0 z-50 bg-black bg-opacity-50 flex items-center justify-center hidden">
    <div class="modal-box bg-white rounded-xl p-6 text-center relative shadow-xl max-w-md w-full">
        <!-- ปุ่มปิด
        <button onclick="hideConfirmModal()" class="close-btn absolute top-3 right-4 text-xl font-bold text-gray-400 hover:text-red-500">&times;</button> -->

        <h2 class="text-xl font-bold text-gray-800 mb-4">📦 ยืนยันคำสั่งซื้อ</h2>
        <p class="text-gray-600 mb-6">คุณต้องการยืนยันคำสั่งซื้อนี้หรือไม่?</p>

        <form method="POST" action="{{ route('order.updateStatus') }}">
            @csrf
            <input type="hidden" id="confirmorderIdToUpdate" name="idOrder_Detail">
            <input type="hidden" name="action_type" id="confirmactionType" value="confirm">

            <!-- ✅ ช่องเหตุผล (ซ่อนตอนแรก) -->
            <div id="confirmdeclineReasonContainer" class="hidden mb-4 text-left">
                <label for="confirmdeclineReason" class="text-sm font-medium text-red-600"> โปรดระบุเหตุผลในการปฏิเสธคำสั่งซื้อ</label>
                <textarea id="confirmdeclineReason" name="description" rows="3"
                    class="mt-2 w-full border border-red-300 rounded-lg p-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400"
                    placeholder="เช่น: วัตถุดิบไม่เพียงพอ, ข้อมูลไม่ถูกต้อง ฯลฯ"></textarea>
            </div>

            <!-- ปุ่ม -->
            <div class="flex justify-center gap-4">
                
                <button type="submit"
                        onclick="showDeclineReason('confirm')"
                        class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-full font-semibold shadow">
                    ❌ ปฏิเสธ
                </button>
                <button type="submit"
                        onclick="setActionType('confirm')"
                        class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-full font-semibold shadow">
                    ✅ ยืนยัน
                </button>
            </div>
        </form>
    </div>
</div>
 
 <!-- ✅ MODAL POPUP shipping -->
<div id="shippingModal" class="fixed inset-0 z-50 bg-black bg-opacity-50 hidden justify-center items-center">
    <div class="modal-box p-6 bg-white rounded-xl shadow-xl max-w-md w-full text-center relative">
        <!-- <button onclick="hideShippingModal()" class="absolute top-3 right-4 text-gray-400 hover:text-red-500 text-xl font-bold">&times;</button> -->

        <h2 class="text-lg font-bold text-gray-800 mb-4">📦 ยืนยันการจัดส่งสินค้า</h2>

        <form method="POST" action="{{ route('order.updateShipping') }}">
            @csrf
            <input type="hidden" name="idOrder_Detail" id="shippingOrderId">

            <div class="mb-4 text-left">
                <label for="trackingNumber" class="block text-sm font-medium text-gray-700">เลขพัสดุ</label>
                <input type="text" name="tracking_number" id="trackingNumber" required
                       class="mt-1 w-full border rounded-lg px-3 py-2 focus:ring-blue-400 focus:outline-none">
            </div>

            <div class="mb-4 text-left">
                <label for="courierName" class="block text-sm font-medium text-gray-700">ชื่อไปรษณีย์ / บริษัทขนส่ง</label>
                <input type="text" name="courier_name" id="courierName" required
                       class="mt-1 w-full border rounded-lg px-3 py-2 focus:ring-blue-400 focus:outline-none">
            </div>

            <div class="flex justify-center gap-4">
                <button type="button" onclick="hideShippingModal()"
                        class="bg-gray-400 hover:bg-gray-500 text-white px-5 py-2 rounded-full font-semibold">
                    ❌ ยกเลิก
                </button>
                <button type="submit"
                        onclick="setActionType('shipping')"
                        class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-full font-semibold shadow">
                    ✅ ยืนยัน
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ✅ MODAL POPUP Complete -->
<div id="completeModal" class="fixed inset-0 z-50 bg-black bg-opacity-50 hidden justify-center items-center">
    <div class="modal-box p-6 bg-white rounded-xl shadow-xl max-w-md w-full text-center relative">
        <!-- <button onclick="hideCompleteModal()" class="absolute top-3 right-4 text-gray-400 hover:text-red-500 text-xl font-bold">&times;</button> -->

        <h2 class="text-lg font-bold text-gray-800 mb-4">🎯 ยืนยันเสร็จสมบูรณ์</h2>
        <p class="mb-4 text-gray-600">คุณต้องการอัปเดตสถานะเป็น "เสร็จสมบูรณ์" ใช่หรือไม่?</p>

        <form method="POST" action="{{ route('order.updateComplete') }}">
            @csrf
            <input type="hidden" name="idOrder_Detail" id="completeOrderId">

            <input type="hidden" name="action_type" value="complete">

            <div class="flex justify-center gap-4">
                <button type="button" onclick="hideCompleteModal()"
                        class="bg-gray-400 hover:bg-gray-500 text-white px-5 py-2 rounded-full font-semibold">
                    ❌ ยกเลิก
                </button>
                <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-full font-semibold shadow">
                    ✅ ยืนยัน
                </button>
            </div>
        </form>
    </div>
</div>
