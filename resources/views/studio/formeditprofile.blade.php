
<?php
 $user = Auth::user();
 $studiouser = DB::table('Studio')
 ->where('idAccount', $user->idAccount)
->where('status', 'complete')
 ->first();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>แก้ไขโปรไฟล์สตูดิโอ</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-cover bg-center min-h-screen flex items-center justify-center"
      style="background: url('{{ asset('storage/uploads/main.jpg') }}') no-repeat center center fixed; background-size: cover;">

<div class="max-w-4xl w-full bg-white/60 backdrop-blur-md p-10 rounded-2xl shadow-2xl border border-gray-200 my-10">
    <h2 class="text-2xl font-bold text-center mb-6">✏️ แก้ไขโปรไฟล์</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-4 rounded-lg text-center mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('user.editprofile') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- ส่วนบน: รูปภาพ -->
        <div class="flex flex-col items-center mb-6">
            <img src="{{ asset(auth()->user()->picture) }}" 
                 class="w-28 h-28 rounded-full border-4 border-white shadow-md mb-3" 
                 alt="Profile Picture">
            <input type="file" name="picture" id="picture"
                   class="block w-full text-sm text-gray-500
                          file:mr-4 file:py-2 file:px-4
                          file:rounded-md file:border-0
                          file:text-sm file:font-semibold
                          file:bg-blue-50 file:text-blue-700
                          hover:file:bg-blue-100">
        </div>

        <!-- ฟอร์มข้อมูล 2 คอลัมน์ -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- ซ้าย -->
            <div>
                <label for="username" class="block font-semibold">👤 ชื่อ Studio:</label>
                <input type="text" name="username" id="username"
                       value="{{ old('username', $studiouser->name) }}"
                       class="w-full p-3 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-400"
                       required>

                <label for="phonenumber" class="block font-semibold mt-4">📞 เบอร์โทรศัพท์:</label>
                <input type="text" name="phonenumber" id="phonenumber"
                       value="{{ old('phonenumber', Auth::user()->phonenumber) }}"
                       class="w-full p-3 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

            <!-- ขวา -->
            <div>
                <label for="description" class="block font-semibold">📝 คำบรรยาย:</label>
                <textarea name="description" id="description"
                          rows="5"
                          class="w-full p-3 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-400">{{ old('description', Auth::user()->description) }}</textarea>
            </div>
        </div>

        <!-- ปุ่ม -->
        <div class="mt-8 flex flex-col md:flex-row gap-4">
            <a href="{{ route('user.index') }}"
               class="w-full bg-gray-600 text-white py-3 rounded-lg font-semibold text-center hover:bg-gray-700 transition-all">
                🔙 ย้อนกลับ
            </a>
            <button type="submit"
            class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition-all">
        💾 บันทึกการเปลี่ยนแปลง
    </button>
        </div>
    </form>
</div>

</body>
</html>
