<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - User Course</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-red-900 text-white min-h-screen flex justify-center p-6">

    <div class="w-full max-w-5xl">
        <!-- แถบด้านบน -->
        <div class="flex items-center bg-red-800 p-6 rounded-lg shadow-lg text-lg font-semibold">
            <a href="/course/main" class="bg-gray-700 px-6 py-3 rounded-lg text-white hover:bg-gray-600 transition duration-200">
                ⬅ กลับ
            </a>
            <button class="ml-4 bg-red-600 px-6 py-3 rounded-lg text-white hover:bg-red-500 transition duration-200">
                สมัครบทบาทอื่น
            </button>
        </div>

        <!-- โปรไฟล์ผู้ใช้ -->
        <div class="bg-white text-black p-8 rounded-lg mt-8 shadow-2xl flex flex-col items-center text-center">
            <!-- รูปโปรไฟล์ -->
            <div class="w-32 h-32 bg-gray-300 rounded-full flex justify-center items-center text-5xl">
                👤
            </div>

            <!-- ข้อมูลผู้ใช้ -->
            <div class="mt-6 text-lg">
                <p class="mt-3"><span class="font-semibold">ชื่อผู้ใช้:</span> <span class="bg-gray-200 px-5 py-2 rounded-lg">{{ Auth::user()->username }}</span></p>
                <p class="mt-3"><span class="font-semibold">เบอร์โทรศัพท์:</span> <span class="bg-gray-200 px-5 py-2 rounded-lg">{{ Auth::user()->phonenumber }}</span></p>
                <p class="mt-3"><span class="font-semibold">อีเมล:</span> <span class="bg-gray-200 px-5 py-2 rounded-lg">{{ Auth::user()->email }}</span></p>
                <p class="mt-3"><span class="font-semibold">คำอธิบาย:</span> <span class="bg-gray-200 px-5 py-2 rounded-lg">{{ Auth::user()->description }}</span></p>
            </div>
        </div>

        <!-- เมนูต่าง ๆ -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mt-10">
            <button class="bg-white text-black px-6 py-4 rounded-lg shadow-lg text-lg font-semibold hover:bg-gray-200 transition duration-200">
                📚 คอร์สที่กำลังสมัคร
            </button>
            <button class="bg-white text-black px-6 py-4 rounded-lg shadow-lg text-lg font-semibold flex items-center justify-center hover:bg-gray-200 transition duration-200">
                🛒 ตะกร้า
            </button>
            <button class="bg-white text-black px-6 py-4 rounded-lg shadow-lg text-lg font-semibold hover:bg-gray-200 transition duration-200">
                🔍 ดูสถานะการขอเพิ่มบทบาท
            </button>
            <button class="bg-white text-black px-6 py-4 rounded-lg shadow-lg text-lg font-semibold hover:bg-gray-200 transition duration-200">
                💰 สถานะการเติม/ถอนเงิน
            </button>
        </div>
    </div>

</body>
</html>
