<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ตะกร้าสินค้า</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    @extends('layouts/navbaruser')
    @section('content')

    <div class="container mx-auto mt-10 p-6 bg-white rounded-lg shadow-lg">
        <h2 class="text-center text-2xl font-bold">🛒 ตะกร้าสินค้าของฉัน</h2>
        @if(Session::has('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">เกิดข้อผิดพลาด: </strong>
                <span class="block sm:inline">{{ Session::get('error') }}</span>
                <span class="absolute top-0 bottom-0 right-0 px-4 py-3 cursor-pointer" onclick="this.parentElement.remove()">
                    <svg class="fill-current h-6 w-6 text-red-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <title>Close</title>
                        <path d="M14.348 5.652a1 1 0 00-1.414-1.414L10 7.172 7.066 4.238A1 1 0 105.652 5.652L8.586 8.586 5.652 11.52a1 1 0 001.414 1.414L10 9.828l2.934 2.934a1 1 0 001.414-1.414L11.414 8.586l2.934-2.934z"/>
                    </svg>
                </span>
            </div>
        @endif
        @if(Session::has('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">สำเร็จ: </strong>
                <span class="block sm:inline">{{ Session::get('success') }}</span>
                <span class="absolute top-0 bottom-0 right-0 px-4 py-3 cursor-pointer" onclick="this.parentElement.remove()">
                    <svg class="fill-current h-6 w-6 text-green-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <title>Close</title>
                        <path d="M14.348 5.652a1 1 0 00-1.414-1.414L10 7.172 7.066 4.238A1 1 0 105.652 5.652L8.586 8.586 5.652 11.52a1 1 0 001.414 1.414L10 9.828l2.934 2.934a1 1 0 001.414-1.414L11.414 8.586l2.934-2.934z"/>
                    </svg>
                </span>
            </div>
        @endif
        @php
            // Group cart item by idShop
            $grouped = $cartData->groupBy(function($item) {
                return optional($item->shop)->idShop;
            });
        @endphp

        @foreach ($grouped as $shopId => $items)
            @php
                $shop = $items->first()->shop;
                $shopName = $shop?->name ?? 'ไม่พบชื่อร้าน';
                $shopLogo = $shop?->logo ?? 'https://placehold.co/40x40';
            @endphp

            <div class="mt-8 border rounded-lg bg-gray-50 p-4 shop-block" data-shop-id="{{ $shopId }}">
                <div class="flex items-center mb-4">
                    <input type="checkbox" class="shop-checkbox mr-2 w-5 h-5 accent-red-600 rounded-md cursor-pointer" data-shop-id="{{ $shopId }}">
                    <img src="{{ asset($shopLogo) }}" class="w-8 h-8 rounded-full mr-2" alt="โลโก้ร้าน">
                    <span class="font-bold text-lg text-red-700">{{ $shopName }}</span>
                    <form action="{{ route('cart.deleteByShop', $shopId) }}" method="POST" onsubmit="return confirm('ต้องการลบสินค้าทั้งหมดของร้านนี้หรือไม่?')" class="ml-auto">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="ml-4 bg-red-500 hover:bg-red-600 text-white text-sm px-3 py-1 rounded shadow">
                            🗑 ลบสินค้าทั้งร้าน
                        </button>
                    </form>
                </div>

                @foreach ($items as $item)
                    @php
                        $ingredient = $item->shopIngredient;
                        $total = $ingredient->priceperunit * $item->quantity;
                    @endphp

                    <div class="flex items-center bg-white p-4 rounded-lg shadow mb-3 item-row" data-shop-id="{{ $shopId }}">
                        <input type="checkbox" class="item-checkbox mr-2 w-5 h-5 accent-red-600 rounded-md" onchange="syncShopCheckbox({{ $shopId }})">
                        <img src="{{ asset('storage/'.$ingredient->picture ?? 'https://placehold.co/60x60') }}" alt="สินค้า" class="w-16 h-16 rounded">

                        <div class="ml-4 flex-1">
                            
                            <p class="font-semibold">{{ $item->ingredient->name }}</p>
                            <p class="text-sm text-gray-500">
                                {{ $ingredient->weightperunit }} {{ $ingredient->unitname }} |
                                <span class="unit-price"
                                    data-price="{{ $ingredient->priceperunit }}"
                                    data-id-ingredient="{{ $ingredient->idShop_Ingredient }}">
                                    {{ $ingredient->priceperunit }} บาท/หน่วย
                                </span>
                            </p>
                        </div>

                        <div class="flex items-center">
                            <button class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300" onclick="changeQty(this, -1)">-</button>
                            <input type="text" value="{{ $item->quantity }}" class="w-12 text-center border mx-2 quantity bg-gray-100" readonly>
                            <button class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300" onclick="changeQty(this, 1)">+</button>


                            <form method="POST" action="{{ route('cart.delete', $item->idCart) }}">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="ml-4 text-red-600 hover:text-red-800 text-lg" onclick="confirmDelete(this)">🗑</button>
                            </form>
                        </div>
                    </div>
                @endforeach

                <div class="text-right font-semibold mt-2">
                    รวม: <span class="shop-total">{{ number_format($items->sum(fn($i) => $i->quantity * $i->shopIngredient->priceperunit), 2) }}</span> บาท
                </div>
            </div>
        @endforeach

        <div class="flex justify-end mt-6 space-x-4">
            <a href="/shop/main" class="bg-red-500 text-white px-6 py-2 rounded-lg hover:bg-red-600 shadow">ซื้อสินค้าต่อ</a>
            <button class="bg-red-700 text-white px-6 py-2 rounded-lg hover:bg-red-800 shadow" onclick="showPopup()">จ่ายเงิน</button>
        </div>
    </div>

    
    <!-- Popup -->
    <div id="popupMessage" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white p-6 rounded-lg shadow-lg text-center max-w-md w-full">
            <p class="text-lg font-semibold mb-4">เลือกที่อยู่สำหรับจัดส่ง</p>

            <form id="checkoutForm" method="POST" action="{{ route('order.store') }}">
                @csrf
                <select id="locationSelect" name="idLocation" class="w-full p-2 border rounded mb-4">
                    <option value="">-- เลือกที่อยู่ --</option>
                    @foreach (auth()->user()->locations as $location)
                        <option 
                            value="{{ $location->idLocation }}" 
                            data-location="{{ $location->location }}"
                            data-name="{{ $location->name }}"
                            data-phone="{{ $location->phonenumber }}"
                        >
                            {{ $location->location }}
                        </option>
                    @endforeach
                </select>

                <div id="locationInfo" class="p-3 bg-gray-100 rounded shadow text-sm mt-2 hidden">
                    <p><strong>ที่อยู่:</strong> <span id="showLocation"></span></p>
                    <p><strong>ชื่อผู้รับ:</strong> <span id="showName"></span></p>
                    <p><strong>เบอร์โทรศัพท์:</strong> <span id="showPhone"></span></p>
                </div>

                <script>
                    const locationSelect = document.getElementById('locationSelect');
                    const locationInfo = document.getElementById('locationInfo');
                    const showName = document.getElementById('showName');
                    const showPhone = document.getElementById('showPhone');
                    const showLocation = document.getElementById('showLocation');

                    locationSelect.addEventListener('change', function () {
                        const selected = this.options[this.selectedIndex];
                        const location = selected.getAttribute('data-location');
                        const name = selected.getAttribute('data-name');
                        const phone = selected.getAttribute('data-phone');

                        if (location) {
                            showLocation.textContent = location;
                            showName.textContent = name;
                            showPhone.textContent = phone;
                            locationInfo.classList.remove('hidden');
                        } else {
                            locationInfo.classList.add('hidden');
                        }
                    });

                    document.getElementById('checkoutForm').addEventListener('submit', function(e) {
                        if (!locationSelect.value) {
                            e.preventDefault();
                            alert('กรุณาเลือกที่อยู่ก่อนทำรายการ');
                        }
                    });
                </script>

                {{-- ซ่อนข้อมูลตะกร้าที่เลือกไว้ --}}
                <input type="hidden" name="cart_items_json" id="cart_items_json">

                <button type="submit" class="bg-red-700 text-white px-4 py-2 rounded-lg mt-6 hover:bg-red-800">ยืนยันชำระเงิน</button>
            </form>

            <button class="mt-4 text-gray-600" onclick="closePopup()">ยกเลิก</button>
        </div>
    </div>

    <script>
        function toggleShop(source) {
            const checkboxes = source.closest('.border').querySelectorAll('.item-checkbox');
            checkboxes.forEach(cb => cb.checked = source.checked);
        }

        function showPopup() {
            const selectedItems = [];
            document.querySelectorAll('.item-checkbox:checked').forEach(cb => {
                const itemRow = cb.closest('.item-row');
                const shopId = itemRow.dataset.shopId;
                const qty = parseInt(itemRow.querySelector('.quantity').value);

                const unitSpan = itemRow.querySelector('.unit-price');
                const ingredientId = unitSpan.dataset.idIngredient;
                const price = parseFloat(unitSpan.dataset.price);

                const name = itemRow.querySelector('p.font-semibold').textContent.trim();

                selectedItems.push({
                    shop_id: shopId,
                    ingredient_id: ingredientId,
                    name: name,
                    price: price,
                    quantity: qty
                });
            });

            document.getElementById('cart_items_json').value = JSON.stringify(selectedItems);
            document.getElementById('popupMessage').classList.remove('hidden');
        }

        function closePopup() {
            document.getElementById('popupMessage').classList.add('hidden');
            setTimeout(() => location.reload(), 300);
        }
        function changeQty(btn, delta) {
            const container = btn.closest('.item-row');
            const qtyInput = container.querySelector('.quantity');
            const pricePerUnit = parseFloat(container.querySelector('.unit-price').dataset.price);
            const totalElem = container.closest('.shop-block').querySelector('.shop-total');

            let qty = parseInt(qtyInput.value) + delta;
            if (qty < 1) qty = 1;
            qtyInput.value = qty;

            // คำนวณราคารวมใหม่ของร้านค้า
            recalculateShopTotal(container.dataset.shopId);
        }

        function recalculateShopTotal(shopId) {
            const items = document.querySelectorAll(`.item-row[data-shop-id="${shopId}"]`);
            let total = 0;
            items.forEach(item => {
                const qty = parseInt(item.querySelector('.quantity').value);
                const price = parseFloat(item.querySelector('.unit-price').dataset.price);
                total += qty * price;
            });
            const totalElem = document.querySelector(`.shop-block[data-shop-id="${shopId}"] .shop-total`);
            totalElem.textContent = total.toFixed(2);
        }

        function confirmDelete(button) {
            if (confirm('คุณต้องการลบสินค้านี้ใช่หรือไม่?')) {
                const container = button.closest('.item-row');
                const shopId = container.dataset.shopId;
                container.remove();
                recalculateShopTotal(shopId);
                syncShopCheckbox(shopId);
            }
        }

        function syncShopCheckbox(shopId) {
            const shopBox = document.querySelector(`.shop-checkbox[data-shop-id="${shopId}"]`);
            const itemBoxes = document.querySelectorAll(`.item-row[data-shop-id="${shopId}"] .item-checkbox`);
            const allChecked = Array.from(itemBoxes).every(cb => cb.checked);
            shopBox.checked = allChecked;
        }

        document.querySelectorAll('.shop-checkbox').forEach(shopBox => {
            shopBox.addEventListener('change', function () {
                const shopId = this.dataset.shopId;
                const items = document.querySelectorAll(`.item-row[data-shop-id="${shopId}"] .item-checkbox`);
                items.forEach(cb => cb.checked = this.checked);
            });
        });

        function confirmDelete(button) {
            if (confirm("คุณแน่ใจหรือไม่ว่าต้องการลบสินค้านี้?")) {
                const form = button.closest("form");
                form.submit();
            }
        }
    </script>
    @endsection
</body>
</html>