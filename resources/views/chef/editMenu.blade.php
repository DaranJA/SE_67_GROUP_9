@extends('layouts/navbaruser')

@section('title','แก้ไขเมนู')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-semibold mb-4">แก้ไขเมนู: {{ $menu->name }}</h1>

    <form action="{{ route('chef.menu.update', $menu->idMenu) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-4">
            <label for="name" class="block font-medium">ชื่อเมนู</label>
            <input type="text" name="name" id="name" value="{{ $menu->name }}" class="w-full border px-3 py-2 rounded" required>
        </div>

        <div class="mb-4">
            <label for="description" class="block font-medium">รายละเอียด</label>
            <textarea name="description" id="description" class="w-full border px-3 py-2 rounded" required>{{ $menu->description }}</textarea>
        </div>

        <div class="mb-4">
            <label for="picture" class="block font-medium">รูปภาพเมนู</label>
            @if($menu->picture)
                <div class="mb-2">
                    <img src="{{ url('storage/' . $menu->picture) }}" alt="{{ $menu->name }}" class="w-32 h-32 object-cover">
                    <p class="text-sm text-gray-500">รูปภาพปัจจุบัน</p>
                </div>
            @endif
            <input type="file" name="picture" id="picture" class="w-full border px-3 py-2 rounded">
            <p class="text-sm text-gray-500 mt-1">รองรับไฟล์: JPG, JPEG, PNG, GIF (ขนาดไม่เกิน 2MB)</p>
        </div>

        <!-- ส่วนแก้ไขวัตถุดิบ -->
        <div class="mb-4">
            <label class="block font-medium mb-2">วัตถุดิบที่ใช้</label>
            
            <div id="ingredients-container">
                @php
                    $menuIngredients = App\Models\MenuIngredientModel::getIngredientsByMenu($menu->idMenu);
                    $count = 0;
                @endphp
                
                @if(count($menuIngredients) > 0)
                    @foreach($menuIngredients as $menuIngredient)
                        <div class="ingredient-item flex space-x-2 mb-2">
                            <input type="hidden" name="ingredients[{{ $count }}][relation_id]" value="{{ $menuIngredient->idMenu_Ingredient }}">
                            <select name="ingredients[{{ $count }}][id]" class="border px-3 py-2 rounded w-1/3" required>
                                <option value="">เลือกวัตถุดิบ</option>
                                @foreach(App\Models\IngredientModel::getAll() as $ingredient)
                                    <option value="{{ $ingredient->idIngredeint }}" {{ $ingredient->idIngredeint == $menuIngredient->idIngredeint ? 'selected' : '' }}>
                                        {{ $ingredient->name }}
                                    </option>
                                @endforeach
                            </select>
                            
                            <input type="number" name="ingredients[{{ $count }}][quantity]" placeholder="ปริมาณ" 
                                   value="{{ $menuIngredient->quantity }}" class="border px-3 py-2 rounded w-1/6" 
                                   min="0" step="0.01" required>
                            
                            <select name="ingredients[{{ $count }}][unit]" class="border px-3 py-2 rounded w-1/6" required>
                                <option value="กรัม" {{ $menuIngredient->unit == 'กรัม' ? 'selected' : '' }}>กรัม</option>
                                <option value="กิโลกรัม" {{ $menuIngredient->unit == 'กิโลกรัม' ? 'selected' : '' }}>กิโลกรัม</option>
                                <option value="มิลลิลิตร" {{ $menuIngredient->unit == 'มิลลิลิตร' ? 'selected' : '' }}>มิลลิลิตร</option>
                                <option value="ลิตร" {{ $menuIngredient->unit == 'ลิตร' ? 'selected' : '' }}>ลิตร</option>
                                <option value="ชิ้น" {{ $menuIngredient->unit == 'ชิ้น' ? 'selected' : '' }}>ชิ้น</option>
                            </select>
                            
                            <button type="button" class="remove-ingredient bg-red-500 text-white px-3 py-2 rounded" {{ count($menuIngredients) <= 1 ? 'disabled' : '' }}>ลบ</button>
                        </div>
                        @php $count++; @endphp
                    @endforeach
                @else
                    <div class="ingredient-item flex space-x-2 mb-2">
                        <select name="ingredients[0][id]" class="border px-3 py-2 rounded w-1/3" required>
                            <option value="">เลือกวัตถุดิบ</option>
                            @foreach(App\Models\IngredientModel::getAll() as $ingredient)
                                <option value="{{ $ingredient->idIngredeint }}">{{ $ingredient->name }}</option>
                            @endforeach
                        </select>
                        
                        <input type="number" name="ingredients[0][quantity]" placeholder="ปริมาณ" 
                               class="border px-3 py-2 rounded w-1/6" min="0" step="0.01" required>
                        
                        <select name="ingredients[0][unit]" class="border px-3 py-2 rounded w-1/6" required>
                            <option value="กรัม">กรัม</option>
                            <option value="กิโลกรัม">กิโลกรัม</option>
                            <option value="มิลลิลิตร">มิลลิลิตร</option>
                            <option value="ลิตร">ลิตร</option>
                            <option value="ชิ้น">ชิ้น</option>
                        </select>
                        
                        <button type="button" class="remove-ingredient bg-red-500 text-white px-3 py-2 rounded" disabled>ลบ</button>
                    </div>
                @endif
            </div>
            
            <button type="button" id="add-ingredient" class="mt-2 bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded">
                + เพิ่มวัตถุดิบ
            </button>
        </div>

        <div class="flex space-x-2">
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">💾 อัปเดต</button>
            <a href="{{ route('chef.mymenu') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">🔙 กลับ</a>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('ingredients-container');
        const addButton = document.getElementById('add-ingredient');
        let ingredientCount = {{ $count > 0 ? $count : 1 }};
        
        // เพิ่มวัตถุดิบใหม่
        addButton.addEventListener('click', function() {
            const ingredientItem = document.createElement('div');
            ingredientItem.className = 'ingredient-item flex space-x-2 mb-2';
            
            // สร้าง HTML สำหรับแถวใหม่
            ingredientItem.innerHTML = `
                <select name="ingredients[${ingredientCount}][id]" class="border px-3 py-2 rounded w-1/3" required>
                    <option value="">เลือกวัตถุดิบ</option>
                    @foreach(App\Models\IngredientModel::getAll() as $ingredient)
                        <option value="{{ $ingredient->idIngredeint }}">{{ $ingredient->name }}</option>
                    @endforeach
                </select>
                
                <input type="number" name="ingredients[${ingredientCount}][quantity]" placeholder="ปริมาณ" 
                       class="border px-3 py-2 rounded w-1/6" min="0" step="0.01" required>
                
                <select name="ingredients[${ingredientCount}][unit]" class="border px-3 py-2 rounded w-1/6" required>
                    <option value="กรัม">กรัม</option>
                    <option value="กิโลกรัม">กิโลกรัม</option>
                    <option value="มิลลิลิตร">มิลลิลิตร</option>
                    <option value="ลิตร">ลิตร</option>
                    <option value="ชิ้น">ชิ้น</option>
                </select>
                
                <button type="button" class="remove-ingredient bg-red-500 text-white px-3 py-2 rounded">ลบ</button>
            `;
            
            container.appendChild(ingredientItem);
            ingredientCount++;
            
            // เปิดใช้งานปุ่มลบสำหรับแถวแรก
            if (ingredientCount === 2) {
                document.querySelector('.remove-ingredient').disabled = false;
            }
            
            // เพิ่ม event listener สำหรับปุ่มลบ
            ingredientItem.querySelector('.remove-ingredient').addEventListener('click', function() {
                container.removeChild(ingredientItem);
                ingredientCount--;
                
                // ปิดใช้งานปุ่มลบสำหรับแถวแรกถ้าเหลือเพียงแถวเดียว
                if (ingredientCount === 1) {
                    document.querySelector('.remove-ingredient').disabled = true;
                }
            });
        });
        
        // เพิ่ม event listener สำหรับปุ่มลบที่มีอยู่แล้ว
        document.querySelectorAll('.remove-ingredient').forEach(function(button) {
            button.addEventListener('click', function() {
                if (!this.disabled) {
                    const item = this.closest('.ingredient-item');
                    container.removeChild(item);
                    ingredientCount--;
                    
                    // ปิดใช้งานปุ่มลบสำหรับแถวแรกถ้าเหลือเพียงแถวเดียว
                    if (ingredientCount === 1) {
                        document.querySelector('.remove-ingredient').disabled = true;
                    }
                }
            });
        });
    });
</script>
@endsection