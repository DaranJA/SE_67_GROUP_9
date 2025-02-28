@extends('layouts/navbarstudio')
@section('title', 'แก้ไขสตูดิโอ')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-3xl font-bold text-center mb-6">แก้ไขสตูดิโอ</h1>

    <form action="{{ route('studio.update', $studio->idtable1) }}" method="POST" class="bg-white p-6 rounded-lg shadow-md">
        @csrf
        <label class="block mb-2">ชื่อสตูดิโอ:</label>
        <input type="text" name="name" value="{{ $studio->name }}" required class="w-full border p-2 rounded mb-4">

        <label class="block mb-2">ที่ตั้ง:</label>
        <input type="text" name="location" value="{{ $studio->location }}" required class="w-full border p-2 rounded mb-4">

        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-lg shadow-md">
            💾 บันทึกการแก้ไข
        </button>
    </form>
</div>
@endsection
