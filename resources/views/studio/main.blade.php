
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>คอร์สเรียนทำอาหาร</title>
    <script src="https://cdn.tailwindcss.com"></script>
   
</head>
<body class="bg-gray-100 p-6">

    <div  style="margin-top: 4%" class="max-w-3xl mx-auto bg-white p-4 rounded-lg shadow-md">
        <div>
            @extends('layouts/navbaruser')
            @section('title','หน้าหลักของสตูดิโอ') 
        </div> 
        <!-- ปุ่มตัวเลือก -->
        <div  class="flex space-x-4 mb-4">
            <button class="bg-red-600 text-white px-4 py-2 rounded-lg">คอร์สทั้งหมด</button>
            <button class="bg-gray-600 text-white px-4 py-2 rounded-lg">คอร์สของฉัน</button>
        </div>

        <!-- คอร์สเรียน (จะถูกแสดงตามหน้าปัจจุบัน) -->
        <div id="courses-container">
            <!-- คอร์สต่างๆ จะถูกสร้างที่นี่ผ่าน JavaScript -->
        </div>
        <p>hello</p>

        <!-- ปุ่มเปลี่ยนหน้า -->
        <div class="flex justify-between mt-4">
            <button id="prevBtn" class="bg-gray-500 text-white px-4 py-2 rounded-lg" onclick="prevPage()" disabled>ย้อนกลับ</button>
            <button id="nextBtn" class="bg-red-600 text-white px-4 py-2 rounded-lg" onclick="nextPage()">หน้าถัดไป</button>
        </div>
    </div>

   
</body>
</html>
