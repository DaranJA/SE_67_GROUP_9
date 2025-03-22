<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>คอร์สเรียนทำอาหาร</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<style>
 /* ตั้งค่ากล่องแจ้งเตือน */
.alert {
    padding: 15px;
    margin: 15px 0;
    border-radius: 8px;
    font-size: 16px;
    font-weight: bold;
    text-align: center;
    position: relative;
    width: 100%;
}

/* สไตล์สำหรับ Success Message */
.alert-success {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

/* สไตล์สำหรับ Error Message */
.alert-error {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

/* ปุ่มปิดข้อความ */
.close-btn {
    position: absolute;
    top: 5px;
    right: 15px;
    cursor: pointer;
    font-size: 18px;
    font-weight: bold;
}

</style>


<script>
    setTimeout(function() {
        let alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => alert.style.display = 'none');
    }, 5000); // 5000ms = 5 วินาที
</script>


<body class="bg-gray-100 p-6">



    <div style="margin-top: 4%" class="max-w-3xl mx-auto bg-white p-4 rounded-lg shadow-md">
       
            @extends('layouts/navbaruser')
            @section('title','หน้าหลักของสตูดิโอ') 

            @if(session('success'))
    <div class="alert alert-success">
        <span class="close-btn" onclick="this.parentElement.style.display='none';">❌</span>
        {{ session('success') }}
    </div>
@elseif(session('error'))
    <div class="alert alert-error">
        <span class="close-btn" onclick="this.parentElement.style.display='none';">❌</span>
        {{ session('error') }}
    </div>
@endif

        
        <!-- ปุ่มตัวเลือก -->
        <div  style="margin-top: 4%" class="flex space-x-4 mb-4">
            <button class="bg-red-600 text-white px-4 py-2 rounded-lg">คอร์สทั้งหมด</button>
            <button class="bg-gray-600 text-white px-4 py-2 rounded-lg">คอร์สของฉัน</button>
        </div>

        <!-- คอร์สเรียน (จะถูกแสดงตามหน้าปัจจุบัน) -->
        <div  style="margin-top: 3%" id="courses-container">
            <!-- คอร์สต่างๆ จะถูกสร้างที่นี่ผ่าน JavaScript -->
        </div>

        <!-- ปุ่มเปลี่ยนหน้า -->
        <div class="flex justify-between mt-4">
            <button id="prevBtn" class="bg-gray-500 text-white px-4 py-2 rounded-lg" onclick="prevPage()" disabled>ย้อนกลับ</button>
            <button id="nextBtn" class="bg-red-600 text-white px-4 py-2 rounded-lg" onclick="nextPage()">หน้าถัดไป</button>
        </div>
    </div>

    <script>
        // รายการคอร์ส (สมมติเป็น Array)
        const courses = [
            { title: "ต้มยำกุ้ง", chef: "เชฟ แมนท์", date: "04/02/2568", price: "1,500 บาท", spots: "8/20" },
            { title: "กล้วยบวชชี", chef: "เชฟ เพลิ้ง", date: "10/02/2568", price: "490 บาท", spots: "2/5" },
            { title: "ข้าวมันไก่", chef: "เชฟ มิ้น", date: "15/02/2568", price: "800 บาท", spots: "10/15" },
            { title: "ส้มตำไทย", chef: "เชฟ โอ๊ต", date: "20/02/2568", price: "350 บาท", spots: "5/10" },
            { title: "ผัดไทย", chef: "เชฟ ก้อง", date: "25/02/2568", price: "600 บาท", spots: "12/20" },
            { title: "แกงเขียวหวาน", chef: "เชฟ นิด", date: "01/03/2568", price: "700 บาท", spots: "4/10" },
            { title: "a", chef: "เชฟ แนน", date: "05/03/2568", price: "500 บาท", spots: "6/10" },
            { title: "v", chef: "เชฟ แมนท์", date: "04/02/2568", price: "1,500 บาท", spots: "8/20" },
            { title: "d", chef: "เชฟ เพลิ้ง", date: "10/02/2568", price: "490 บาท", spots: "2/5" },
            { title: "e", chef: "เชฟ มิ้น", date: "15/02/2568", price: "800 บาท", spots: "10/15" },
            { title: "q", chef: "เชฟ โอ๊ต", date: "20/02/2568", price: "350 บาท", spots: "5/10" },
            { title: "f", chef: "เชฟ ก้อง", date: "25/02/2568", price: "600 บาท", spots: "12/20" },
            { title: "a", chef: "เชฟ นิด", date: "01/03/2568", price: "700 บาท", spots: "4/10" },
            { title: "v", chef: "เชฟ แนน", date: "05/03/2568", price: "500 บาท", spots: "6/10" }
        ];

        let currentPage = 1;
        const coursesPerPage = 7;

        function renderCourses() {
            const container = document.getElementById("courses-container");
            container.innerHTML = ""; // เคลียร์เนื้อหาเก่า

            // หาขอบเขตข้อมูลที่ต้องแสดง
            const start = (currentPage - 1) * coursesPerPage;
            const end = start + coursesPerPage;
            const paginatedCourses = courses.slice(start, end);

            // สร้าง HTML สำหรับแต่ละคอร์ส
            paginatedCourses.forEach(course => {
                container.innerHTML += `
                    <div class="bg-white p-4 rounded-lg shadow-md flex space-x-4 mb-4">
                        <img src="https://placehold.co/100x100" alt="${course.title}" class="w-24 h-24 rounded-lg object-cover" onerror="this.src='https://placehold.co/100x100/CCCCCC/666666?text=No+Image'">
                        <div>
                            <h3 class="font-bold text-lg">${course.title}</h3>
                            <p class="text-sm text-gray-600">โดย ${course.chef}</p>
                            <p class="text-sm font-bold">วันที่เรียน ${course.date}</p>
                            <p class="text-sm font-bold text-red-600">ราคา ${course.price}</p>
                        </div>
                        <div class="flex flex-col justify-between">
                            <p class="text-sm font-bold text-gray-700">จำนวนที่เปิดรับ ${course.spots}</p>
                            <button class="bg-red-600 text-white px-4 py-2 rounded-lg">ดูรายละเอียด</button>
                        </div>
                    </div>
                `;
            });

            // ปรับสถานะปุ่ม
            document.getElementById("prevBtn").disabled = currentPage === 1;
            document.getElementById("nextBtn").disabled = end >= courses.length;
        }

        function nextPage() {
            if (currentPage * coursesPerPage < courses.length) {
                currentPage++;
                renderCourses();
            }
        }

        function prevPage() {
            if (currentPage > 1) {
                currentPage--;
                renderCourses();
            }
        }

        // โหลดคอร์สเริ่มต้น
        renderCourses();
    </script>
</body>
</html>
