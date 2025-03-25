@extends('layouts/navbaruser')

@section('title','เมนูของฉัน')

@section('content')
<div class="container mx-auto p-4">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold">เมนูของฉัน</h1>
        <a href="{{ route('chef.menu.create') }}" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">➕ เพิ่มเมนูใหม่</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($menus as $menu)
            <div class="border p-4 rounded shadow">
                @if(!empty($menu->picture))
                    <img src="{{ asset('storage/' . $menu->picture) }}" alt="{{ $menu->name }}" class="w-full h-48 object-cover mb-3 rounded">
                @else
                    <div class="w-full h-48 bg-gray-200 flex items-center justify-center mb-3 rounded">
                        <span class="text-gray-500">ไม่มีรูปภาพ</span>
                    </div>
                @endif
                <h2 class="text-xl font-bold mb-2">{{ $menu->name }}</h2>
                <p class="text-gray-700 mb-2">{{ $menu->description }}</p>
                
                <!-- เพิ่มส่วนแสดงรายชื่อวัตถุดิบที่ใช้ -->
                <div class="mb-3">
                    <h3 class="text-md font-semibold text-gray-700">วัตถุดิบที่ใช้:</h3>
                    @php
                        // ดึงข้อมูลวัตถุดิบที่ใช้ในเมนูนี้
                        $menuIngredients = App\Models\MenuIngredientModel::getIngredientsByMenu($menu->idMenu);
                    @endphp
                    
                    @if(count($menuIngredients) > 0)
                        <ul class="list-disc pl-5 text-sm text-gray-600">
                            @foreach($menuIngredients as $ingredient)
                                <li>
                                    {{ $ingredient->name }} 
                                    @if(isset($ingredient->quantity) && isset($ingredient->unit))
                                        ({{ $ingredient->quantity }} {{ $ingredient->unit }})
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-sm text-gray-500 italic">ยังไม่มีวัตถุดิบในเมนูนี้</p>
                    @endif
                </div>
                
                <div class="flex space-x-2">
                    <a href="{{ route('chef.menu.edit', $menu->idMenu) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">✏ แก้ไข</a>

                    <form action="{{ route('chef.menu.delete', $menu->idMenu) }}" method="POST" onsubmit="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบเมนูนี้?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">🗑 ลบ</button>
                    </form>
                </div>
            </div>
        @empty
            <p>ไม่มีเมนูในตอนนี้</p>
        @endforelse
    </div>
</div>
@endsection
