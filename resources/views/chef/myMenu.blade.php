@extends('layouts/navbaruser')

@section('title','เมนูของฉัน')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-semibold mb-4">เมนูของฉัน</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-4">
        <a href="{{ route('chef.menu.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">➕ เพิ่มเมนูใหม่</a>
        <a href="{{ url('/user/maincourse') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">🔙 กลับหน้าหลัก</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @forelse($menus as $menu)
            <div class="border p-4 rounded shadow">
                <h2 class="text-xl font-bold mb-2">{{ $menu->name }}</h2>
                <p class="text-gray-700 mb-2">{{ $menu->description }}</p>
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
