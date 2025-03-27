@php
    $user = Auth::user();
@endphp

@php
    $user = Auth::user();
@endphp

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ส่งคำขอเป็นร้านค้า</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-cover bg-center min-h-screen flex items-center justify-center"
      style="background: url('{{ asset('storage/uploads/main.jpg') }}') no-repeat center center fixed; background-size: cover;">

<div class="w-full max-w-2xl bg-white/60 backdrop-blur-md p-10 rounded-2xl shadow-2xl border border-gray-200">
    <h2 class="text-2xl font-bold text-center mb-6">📜 ส่งคำขอเป็นร้านค้า</h2>

    <form action="{{ route('user.shop') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- ชื่อจริง & นามสกุล -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block font-semibold mb-1">👤 ชื่อจริง</label>
                <input type="text" name="first_name" value="{{ $user->fname }}" readonly
                       class="w-full p-3 rounded-md border border-gray-300 bg-gray-100 text-gray-600 cursor-not-allowed">
            </div>
            <div>
                <label class="block font-semibold mb-1">👤 นามสกุล</label>
                <input type="text" name="last_name" value="{{ $user->lname }}" readonly
                       class="w-full p-3 rounded-md border border-gray-300 bg-gray-100 text-gray-600 cursor-not-allowed">
            </div>
        </div>

        <!-- ชื่อร้าน -->
        <div class="mt-6">
            <label class="block font-semibold mb-1">🏪 ชื่อร้าน</label>
            <input type="text" name="shop_name" id="shop_name" required
                   class="w-full p-3 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-400">
        </div>

        <!-- อัปโหลดบัตรประชาชน -->
        <div class="mt-6">
            <label class="block font-semibold mb-1">📄 อัปโหลดรูปบัตรประชาชน</label>
            <input type="file" name="id_card" id="id_card" required
                   class="block w-full text-sm text-gray-500
                          file:mr-4 file:py-2 file:px-4
                          file:rounded-md file:border-0
                          file:text-sm file:font-semibold
                          file:bg-blue-50 file:text-blue-700
                          hover:file:bg-blue-100">
        </div>

        <!-- อัปโหลดเอกสารการศึกษา -->
        <div class="mt-6">
            <label class="block font-semibold mb-1">🎓 อัปโหลดรูปเอกสารการศึกษา</label>
            <input type="file" name="education_cert" id="education_cert" required
                   class="block w-full text-sm text-gray-500
                          file:mr-4 file:py-2 file:px-4
                          file:rounded-md file:border-0
                          file:text-sm file:font-semibold
                          file:bg-blue-50 file:text-blue-700
                          hover:file:bg-blue-100">
        </div>

        <!-- อัปโหลดโลโก้ร้าน -->
        <div class="mt-6">
            <label class="block font-semibold mb-1">🖼️ อัปโหลดโลโก้ร้าน</label>
            <input type="file" name="logo" id="logo" required
                   class="block w-full text-sm text-gray-500
                          file:mr-4 file:py-2 file:px-4
                          file:rounded-md file:border-0
                          file:text-sm file:font-semibold
                          file:bg-blue-50 file:text-blue-700
                          hover:file:bg-blue-100">
        </div>

        <!-- ปุ่ม -->
        <div class="mt-8 flex flex-col md:flex-row gap-4">
           
            <button type="button" onclick="window.location.href='{{ route('course.main') }}'"
                    class="w-full bg-gray-600 text-white py-3 rounded-lg font-semibold hover:bg-gray-700 transition-all">
                🔙 ย้อนกลับ
            </button>
            <button type="submit"
            class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition-all">
        ✅ ส่งคำขอ
    </button>
        </div>
    </form>
</div>

</body>
</html>
