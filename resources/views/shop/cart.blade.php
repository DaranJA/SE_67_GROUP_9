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
    <div class="w-full h-16 bg-red-800 flex items-center px-6">
        <button class="text-white text-xl font-bold">&#x2630;</button>
    </div>
    <div class="container mx-auto mt-10 p-6 bg-white rounded-lg shadow-lg">
        <h2 class="text-center text-2xl font-bold">ตะกร้าสินค้า</h2>
        <div class="mt-6 p-4 bg-gray-200 rounded-lg">
            <div class="flex items-center mb-2">
                <input type="checkbox" id="select-all" class="mr-2 w-5 h-5 accent-red-600 rounded-md cursor-pointer" onclick="toggleAll(this)">
                <span class="font-bold">ร้านไก่กุ๊กๆ</span>
            </div>
            <div class="space-y-4">
                <!-- รายการที่ 1 -->
                <div class="flex items-center bg-white p-4 rounded-lg shadow">
                    <input type="checkbox" class="mr-2 w-5 h-5 accent-red-600 rounded-md cursor-pointer item-checkbox" checked onchange="updateSelectAll()">
                    <img src="https://placehold.co/50x50" alt="ไก่" class="w-16 h-16 rounded" onerror="this.src='https://placehold.co/50x50/CCCCCC/666666?text=No+Image'">
                    <div class="ml-4 flex-1">
                        <p class="font-bold">น่องไก่ 300 ก. หน่วยละ: 20 บาท</p>
                    </div>
                    <div class="flex items-center">
                        <button class="px-3 py-2 bg-gray-300 rounded-lg shadow-md hover:bg-gray-400">-</button>
                        <input type="text" value="2" class="w-12 text-center border mx-2 quantity bg-gray-100" readonly>
                        <button class="px-3 py-2 bg-gray-300 rounded-lg shadow-md hover:bg-gray-400">+</button>
                        <button class="ml-4 text-red-600 hover:text-red-800 text-lg" onclick="confirmDelete(this)">🗑</button>
                    </div>
                </div>
                <!-- รายการที่ 2 -->
                <div class="flex items-center bg-white p-4 rounded-lg shadow">
                    <input type="checkbox" class="mr-2 w-5 h-5 accent-red-600 rounded-md cursor-pointer item-checkbox" onchange="updateSelectAll()">
                    <img src="https://placehold.co/50x50" alt="ไก่" class="w-16 h-16 rounded" onerror="this.src='https://placehold.co/50x50/CCCCCC/666666?text=No+Image'">
                    <div class="ml-4 flex-1">
                        <p class="font-bold">น่องไก่ 300 ก. หน่วยละ: 20 บาท</p>
                    </div>
                    <div class="flex items-center">
                        <button class="px-3 py-2 bg-gray-300 rounded-lg shadow-md hover:bg-gray-400">-</button>
                        <input type="text" value="2" class="w-12 text-center border mx-2 quantity bg-gray-100" readonly>
                        <button class="px-3 py-2 bg-gray-300 rounded-lg shadow-md hover:bg-gray-400">+</button>
                        <button class="ml-4 text-red-600 hover:text-red-800 text-lg" onclick="confirmDelete(this)">🗑</button>
                    </div>
                </div>
            </div>
            <p class="text-right font-bold mt-4">Total: 40 บาท</p>
        </div>
        <div class="flex justify-end mt-6 space-x-4">
            <button onclick="location.href='/user/maincourse'" class="bg-red-500 text-white px-6 py-2 rounded-lg shadow-md hover:bg-red-600">ซื้อสินค้าต่อ</button>
            <button class="bg-red-700 text-white px-6 py-2 rounded-lg shadow-md hover:bg-red-800" onclick="showPopup()">จ่ายเงิน</button>
        </div>
    </div>

    <div id="popupMessage" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
        <div class="bg-white p-6 rounded-lg shadow-lg text-center">
            <p class="text-lg font-semibold">การชำระเงินสำเร็จ!</p>
            <button class="mt-4 bg-red-700 text-white px-4 py-2 rounded-lg hover:bg-red-800" onclick="closePopup()">ปิด</button>
        </div>
    </div>

    <script>
        function toggleAll(source) {
            let checkboxes = document.querySelectorAll('.item-checkbox');
            checkboxes.forEach(cb => cb.checked = source.checked);
        }
        
        function updateSelectAll() {
            let checkboxes = document.querySelectorAll('.item-checkbox');
            let selectAll = document.getElementById('select-all');
            selectAll.checked = Array.from(checkboxes).every(cb => cb.checked);
        }
        
        function confirmDelete(button) {
            let itemRow = button.closest('.flex.items-center');
            let quantityInput = itemRow.querySelector('.quantity');
            let quantity = parseInt(quantityInput.value, 10);
            
            if (quantity > 1) {
                let confirmDelete = confirm("ต้องการจะลบสินค้านี้ออกจากตะกร้าหรือไม่?");
                if (!confirmDelete) return;
            }
            
            itemRow.remove();
            updateSelectAll();
        }
        function showPopup() {
            document.getElementById('popupMessage').classList.remove('hidden');
        }
        
        function closePopup() {
        document.getElementById('popupMessage').classList.add('hidden');
        setTimeout(() => {
            location.reload();
        }, 100); // รีเฟรชหลังจากปิด popup 0.5 วินาที
    }
    </script>
</body>
</html>