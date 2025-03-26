<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

 $user = Auth::user();
 $shopuser = DB::table('Shop')
 ->where('idAccount', $user->idAccount)
->where('status', 'complete')
 ->first();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>แก้ไขโปรไฟล์ร้านค้า</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-cover bg-center min-h-screen flex items-center justify-center"
      style="background: url('{{ asset('storage/uploads/main.jpg') }}') no-repeat center center fixed; background-size: cover;">

<div class="w-full max-w-2xl bg-white/60 backdrop-blur-md p-10 rounded-2xl shadow-2xl border border-gray-200">
    <h2 class="text-2xl font-bold text-center mb-6 text-gray-800">✏️ แก้ไขโปรไฟล์ร้านค้า</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-4 rounded-lg text-center mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('user.editprofile') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- รูปโปรไฟล์ -->
        <div class="flex flex-col items-center mb-6">
            <img src="{{ asset($shopuser->logo) }}"
                 class="w-28 h-28 rounded-full border-4 border-white shadow-md mb-3"
                 alt="Shop Logo">
            <input type="file" name="picture"
                   class="block w-full text-sm text-gray-500
                          file:mr-4 file:py-2 file:px-4
                          file:rounded-md file:border-0
                          file:text-sm file:font-semibold
                          file:bg-blue-50 file:text-blue-700
                          hover:file:bg-blue-100">
        </div>

        <!-- Input Fields -->
        <div class="space-y-4">
            <div>
                <label class="block font-semibold text-gray-700">👤 ชื่อร้านค้า:</label>
                <input type="text" name="username" value="{{ old('username', $shopuser->name) }}"
                       class="w-full p-3 rounded-md border border-gray-300 focus:ring-2 focus:ring-blue-400" required>
            </div>

            <div>
                <label class="block font-semibold text-gray-700">📞 เบอร์โทรศัพท์:</label>
                <input type="text" name="phonenumber" value="{{ old('phonenumber', Auth::user()->phonenumber) }}"
                       class="w-full p-3 rounded-md border border-gray-300 focus:ring-2 focus:ring-blue-400">
            </div>

            <div>
                <label class="block font-semibold text-gray-700">📝 คำบรรยาย:</label>
                <input type="text" name="description" value="{{ old('description', Auth::user()->description) }}"
                       class="w-full p-3 rounded-md border border-gray-300 focus:ring-2 focus:ring-blue-400">
            </div>
        </div>

        <!-- Buttons -->
        <div class="mt-6 flex flex-col sm:flex-row gap-4 justify-center">
            <button type="submit"
                    class="bg-blue-600 text-white py-3 px-6 rounded-lg font-semibold hover:bg-blue-700 transition-all">
                💾 บันทึกการเปลี่ยนแปลง
            </button>
            <a href="{{ route('user.index') }}"
               class="bg-gray-600 text-white py-3 px-6 rounded-lg font-semibold text-center hover:bg-gray-700 transition-all">
                🔙 ย้อนกลับ
            </a>
        </div>
    </form>
</div>
</body>
</html>

