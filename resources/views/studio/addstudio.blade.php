@extends('layouts/navbarstudio')
@section('title', 'เพิ่มสตูดิโอ')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-3xl font-bold text-center mb-6">เพิ่มสตูดิโอใหม่</h1>

    <form action="{{ route('studio.store') }}" method="POST" class="bg-white p-6 rounded-lg shadow-md">
        @csrf
        <label class="block mb-2">ชื่อสตูดิโอ:</label>
        <input type="text" name="name" required class="w-full border p-2 rounded mb-4">

        <label class="block mb-2">ที่ตั้ง:</label>
        <input type="text" name="location" required class="w-full border p-2 rounded mb-4">

        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded-lg shadow-md">
            ✅ เพิ่มสตูดิโอ
        </button>
    </form>
</div>
@endsection
