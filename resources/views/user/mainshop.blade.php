<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ร้านค้า</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100 p-6">

    <div style="margin-top: 4%" class="max-w-3xl mx-auto bg-white p-4 rounded-lg shadow-md">
       
            @extends('layouts/navbaruser')
            @section('title','หน้าหลักของสตูดิโอ') 

    <!-- Navbar -->
    <div class="flex justify-center space-x-4 p-4">
        <button class="bg-red-700 text-white px-4 py-2 rounded-lg">ร้านค้าทั้งหมด</button>
        @if (in_array('shop', session('user_roles', [])))
            <button class="bg-red-600 text-white px-4 py-2 rounded-lg" onclick="window.location.href='/manageshop';">ร้านค้าของฉัน</button>
        @endif
        @if(in_array('user', session('user_roles', [])) || in_array('chef', session('user_roles', [])))
        <a href='/orderhistory'>
            <button class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition duration-200">
                📦 สถานะคำสั่งซื้อ
            </button>
        </a>
        @endif
    </div>

    <!-- รายการสินค้า -->
    <div id="shop-results" class="grid grid-cols-3 gap-6 p-6">
        <!-- สินค้า 1 -->
        @foreach ($shops as $shop)
            @foreach ($shop->ingredients as $ingredients)
                <form action="{{ route('order.addTocart') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="bg-white p-4 rounded-lg shadow-lg h-full flex flex-col justify-between">
                        {{-- Hidden --}}
                        <input type="hidden" name="ingredient_id" value="{{ $ingredients->idIngredeint }}">
                        <input type="hidden" name="ingredient_name" value="{{ $ingredients->name }}">
                        <input type="hidden" name="idShop_Ingredient" value="{{ $ingredients->pivot->idShop_Ingredient }}">
                        <input type="hidden" name="priceperunit" value="{{ $ingredients->pivot->priceperunit }}">
                        <input type="hidden" name="unitname" value="{{ $ingredients->pivot->unitname }}">
                        <input type="hidden" name="shop_id" value="{{ $shop->idShop }}">
                        <input type="hidden" name="shop_name" value="{{ $shop->name }}">
                        <input type="hidden" name="weightperunit" value="{{ $ingredients->pivot->weightperunit }}">
                        <input type="hidden" name="descriptionIngredient" value="{{ $ingredients->pivot->descriptionIngredient }}">
                        <input type="hidden" name="count" value="{{ $ingredients->pivot->count }}">
                        <input type="hidden" name="quantity" class="selected-quantity" value="1">

                        {{-- Content --}}
                        <img src="{{ asset('storage/'.$ingredients->pivot->picture) }}" alt="สินค้า" class="w-full h-32 object-cover rounded" onerror="this.src='https://placehold.co/150x150?text=No+Image'">
                        <h2 class="text-lg font-semibold mt-2">ชื่อวัตถุดิบ: {{ $ingredients->name }}</h2>
                        <p>ราคา: {{ $ingredients->pivot->priceperunit }} บาท</p>
                        <p>ปริมาณ 1 หน่วย: {{ $ingredients->pivot->weightperunit }} {{ $ingredients->pivot->unitname }}</p>
                        <a href="{{ route('shop.shopfrontMain', ['id' => $shop->idShop]) }}" class="block mt-2">
                            <div class="bg-blue-100 text-blue-700 p-2 rounded hover:bg-blue-200 cursor-pointer">
                                ร้านค้า: {{ $shop->name }}
                            </div>
                        </a>
                        <p>คำอธิบาย: {{ $ingredients->pivot->descriptionIngredient }}</p>
                        <p>จำนวนสินค้าคงเหลือ: {{ $ingredients->pivot->count }} หน่วย</p>

                        {{-- ปุ่มควบคุม --}}
                        <div class="flex justify-between items-center mt-4">
                            <button type="button" class="px-3 py-1 bg-gray-300 rounded-lg hover:bg-gray-400 btn-decrease">-</button>
                            <input type="text" value="1" class="w-12 text-center border mx-2 quantity bg-gray-100" readonly>
                            <button type="button" class="px-3 py-1 bg-gray-300 rounded-lg hover:bg-gray-400 btn-increase">+</button>
                            ${shop.count > 0
                                ? `<button type="submit" class="bg-gray-800 text-white px-3 py-1 rounded">🛒</button>`
                                : `<span class="text-red-500 font-semibold">สินค้าหมด</span>`
                            }
                        </div>
                    </div>
                </form>
            @endforeach
        @endforeach
    </div>
    <script>
    $(document).ready(function () {
        let allDataCache = [];

        // โหลดข้อมูลทั้งหมดครั้งเดียว
        $.ajax({
            url: "{{ route('shop.all.ajax') }}",
            type: "GET",
            success: function (data) {
                allDataCache = data;
                renderResults(allDataCache); // แสดงตอนแรก
            }
        });

        $('#search-ingredient').on('keyup', function () {
            let query = $(this).val().trim().toLowerCase();

            if (query === "") {
                renderResults(allDataCache); // ถ้า query ว่าง ใช้ข้อมูลทั้งหมด
            } else {
                let filtered = allDataCache.filter(item =>
                    item.ingredient_name.toLowerCase().includes(query)
                );
                renderResults(filtered);
            }
        });

        $(document).on('click', '.btn-increase', function () {
            const input = $(this).siblings('.quantity');
            const hidden = $(this).closest('form').find('.selected-quantity');
            const maxStock = parseInt($(this).closest('form').find('input[name="count"]').val(), 10); // ดึงค่าจำนวนสินค้าสูงสุดจาก hidden input

            let value = parseInt(input.val(), 10);
            if (value < maxStock) {
                input.val(value + 1);
                hidden.val(value + 1);
            }
        });

        $(document).on('click', '.btn-decrease', function () {
            const input = $(this).siblings('.quantity');
            const hidden = $(this).closest('form').find('.selected-quantity');
            let value = parseInt(input.val(), 10);
            if (value > 1) {
                input.val(value - 1);
                hidden.val(value - 1);
            }
        });

        function renderResults(data) {
            let output = "";

            if (data.length > 0) {
                data.forEach(shop => {
                    output += `
                        <form action="{{ route('order.addTocart') }}" method="POST" class="bg-white p-4 rounded-lg shadow-lg h-full flex flex-col justify-between">
                            <input type="hidden" name="_token" value="${$('meta[name="csrf-token"]').attr('content')}">
                            <input type="hidden" name="ingredient_id" value="${shop.idIngredient}">
                            <input type="hidden" name="ingredient_name" value="${shop.ingredient_name}">
                            <input type="hidden" name="idShop_Ingredient" value="${shop.idShop_Ingredient}">
                            <input type="hidden" name="priceperunit" value="${shop.priceperunit}">
                            <input type="hidden" name="unitname" value="${shop.unitname}">
                            <input type="hidden" name="shop_id" value="${shop.idShop}">
                            <input type="hidden" name="shop_name" value="${shop.shop_name}">
                            <input type="hidden" name="weightperunit" value="${shop.weightperunit}">
                            <input type="hidden" name="descriptionIngredient" value="${shop.description}">
                            <input type="hidden" name="count" value="${shop.count}">
                            <input type="hidden" name="quantity" class="selected-quantity" value="1">

                            <img src="${shop.picture ? '/storage/' + shop.picture : 'https://placehold.co/150x150?text=No+Image'}"
                                class="w-full h-32 object-cover rounded mb-2" onerror="this.src='https://placehold.co/150x150?text=No+Image'">
                            <h2 class="text-lg font-semibold">ชื่อวัตถุดิบ: ${shop.ingredient_name}</h2>
                            <p>ราคา: ${shop.priceperunit} บาท</p>
                            <p>ปริมาณ: ${shop.weightperunit} ${shop.unitname}</p>
                            <a href="/shopfrontMain/${shop.idShop}" class="block mt-2">
                                <div class="bg-blue-100 text-blue-700 p-2 rounded hover:bg-blue-200 cursor-pointer">
                                    ร้านค้า: ${ shop.shop_name }
                                </div>
                            </a>
                            <p>คำอธิบาย: ${shop.description}</p>
                            <p>จำนวนสินค้าคงเหลือ: ${shop.count} หน่วย</p>

                            <div class="flex justify-between items-center mt-4">
                                <button type="button" class="px-3 py-1 bg-gray-300 rounded-lg hover:bg-gray-400 btn-decrease">-</button>
                                <input type="text" value="1" class="w-12 text-center border mx-2 quantity bg-gray-100" readonly>
                                <button type="button" class="px-3 py-1 bg-gray-300 rounded-lg hover:bg-gray-400 btn-increase">+</button>
                                ${shop.count > 0
                                ? `<button type="submit" class="bg-gray-800 text-white px-3 py-1 rounded">🛒</button>`
                                : `<span class="text-red-500 font-semibold">สินค้าหมด</span>`
                            }
                            </div>
                        </form>
                    `;
                });
            } else {
                output = `<div class="col-span-3 text-center text-gray-500">ไม่พบร้านค้าที่มีวัตถุดิบนี้</div>`;
            }

            $('#shop-results').html(output);
        }
    });

    function increaseQuantity(button) {
        let input = button.previousElementSibling;
        let value = parseInt(input.value, 10);
        input.value = value + 1;

        const hidden = btn.parentElement.parentElement.querySelector('.selected-quantity');
        hidden.value = input.value;
    }
        
    function decreaseQuantity(button) {
        let input = button.nextElementSibling;
        let value = parseInt(input.value, 10);
        if (value > 1) {
            input.value = value - 1;
            const hidden = btn.parentElement.parentElement.querySelector('.selected-quantity');
            hidden.value = input.value;
        }
    }
</script>
@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'สำเร็จ!',
        text: '{{ session('success') }}',
        showConfirmButton: false,
        timer: 1500
    });
</script>
@endif
</body>
</html>