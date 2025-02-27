<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light">
    
    <!-- แถบด้านบน (Top Bar) -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-danger fixed-top">
        <div class="container-fluid">
            <button class="btn btn-outline-light" id="sidebarToggle">☰</button>
            <form class="d-flex mx-auto w-50">
                <input class="form-control me-2" type="search" placeholder="🔍︎ Search" aria-label="Search">
            </form>
            <div>
                <a href="#" class="d-flex align-items-center text-decoration-none">
                    <img src="https://via.placeholder.com/40" alt="Profile" class="rounded-circle" width="40" height="40">
                </a>
            </div>
        </div>
    </nav>
    
    <div class="d-flex pt-5">
        <!-- แถบด้านข้าง (Sidebar) -->
        <div id="sidebar" class="bg-danger text-white p-3" style="width: 250px; display: none;">
            <ul class="list-unstyled">
                <li><a href="#" class="text-white text-decoration-none d-block py-2">คอร์สเรียน</a></li>
                <li><a href="#" class="text-white text-decoration-none d-block py-2">ร้านค้า</a></li>
                <li><a href="#" class="text-white text-decoration-none d-block py-2">สตูดิโอ</a></li>
                <li><a href="#" class="text-white text-decoration-none d-block py-2">สมัครบทบาท</a></li>
                <li><a href="#" class="text-white text-decoration-none d-block py-2">การเช่าสตูดิโอ</a></li>
                <li><a href="#" class="text-white text-decoration-none d-block py-2">ออกจากระบบ</a></li>
            </ul>
        </div>
        
        <!-- เนื้อหาหลัก -->
        <div class="flex-grow-1 p-4">
            @yield('content')
        </div>
    </div>

    <script>
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            let sidebar = document.getElementById('sidebar');
            sidebar.style.display = sidebar.style.display === 'none' ? 'block' : 'none';
        });
    </script>
</body>
</html>
