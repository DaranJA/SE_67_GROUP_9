<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - User Course</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-red-900 text-white min-h-screen flex justify-center p-6">

    <div class="w-full max-w-4xl">
        <!-- แถบด้านบน -->
        <div class="flex items-center bg-red-800 p-4 rounded-lg">
            <a href="/course/main" class="bg-gray-700 px-4 py-2 rounded text-white hover:bg-gray-600">⬅ กลับ</a>
            <button style="margin-left: 2%" class="bg-red-600 px-4 py-2 rounded text-white">สมัครบทบาทอื่น</button>
        </div>

        <!-- โปรไฟล์ผู้ใช้ -->
        <div class="bg-white text-black p-6 rounded-lg mt-6 shadow-lg">
            <div class="flex items-center">
                <!-- รูปโปรไฟล์ -->
                <div class="w-24 h-24 bg-gray-300 rounded-full flex justify-center items-center">
                    <span class="text-4xl">👤</span>
                </div>

                <!-- ข้อมูลผู้ใช้ -->
                <div class="ml-6 flex-1">
                    <p class="mt-2">ชื่อผู้ใช้: <span class="bg-gray-200 px-4 py-1 rounded-lg">{{ Auth::user()->username }}</span></p>
                    <p class="mt-2">เบอร์โทรศัพท์: <span class="bg-gray-200 px-4 py-1 rounded-lg">{{ Auth::user()->phonenumber }}</span></p>
                    <p class="mt-2">อีเมล: <span class="bg-gray-200 px-4 py-1 rounded-lg">{{ Auth::user()->email }}</span></p>
                    <p class="mt-2">คำอธิบาย: <span class="bg-gray-200 px-4 py-1 rounded-lg">{{ Auth::user()->description }}</span></p>
                </div>
            </div>
        </div>

        <!-- เมนูต่าง ๆ -->
        <div class="grid grid-cols-4 gap-4 mt-6">
            <button class="bg-white text-black px-4 py-2 rounded-lg">คอร์สที่กำลังสมัคร</button>
            <button class="bg-white text-black px-4 py-2 rounded-lg flex items-center justify-center">🛒 ตะกร้า</button>
            <button class="bg-white text-black px-4 py-2 rounded-lg">ดูสถานะการขอเพิ่มบทบาท</button>
            <button class="bg-white text-black px-4 py-2 rounded-lg">สถานะการเติม/ถอนเงิน</button>
        </div>
    </div>

</body>
</html>
