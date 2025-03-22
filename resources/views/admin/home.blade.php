<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs" defer></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</head>
<body class="bg-gray-100" x-data="{ sidebarOpen: false }">
    
    <!-- แถบด้านบน (Top Bar) -->
    <div class="bg-red-900 text-white fixed top-0 left-0 right-0 p-4 flex justify-between items-center z-50">
        <button @click="sidebarOpen = !sidebarOpen" class="text-white text-2xl">☰</button>

        <input type="text" id="search" placeholder="🔍︎ Search" class="px-4 py-1 rounded-lg text-black w-1/2">

        <div class="rounded-full bg-gray-300 w-8 h-8"></div>
    </div>
    
    <div class="flex pt-16">
        <!-- แถบด้านข้าง (Sidebar) -->
        <div x-show="sidebarOpen" 
            class="fixed inset-y-0 left-0 w-64 bg-red-800 text-white p-4 space-y-4 z-40 transition-transform transform" 
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
            <h2 class="text-xl font-bold mb-4">รายชื่อ</h2>
            <button onclick="location.href='chefmanage'" 
                class="w-full text-left py-3 px-4 bg-red-700 hover:bg-red-600 rounded-lg shadow-md transition">
                ระบบจัดการเซฟ
            </button>
            <button onclick="location.href='shopmanage'" 
                class="w-full text-left py-3 px-4 bg-red-700 hover:bg-red-600 rounded-lg shadow-md transition">
                ระบบจัดการร้านค้า
            </button>
            <button onclick="location.href='studiomanage'" 
                class="w-full text-left py-3 px-4 bg-red-700 hover:bg-red-600 rounded-lg shadow-md transition">
                ระบบจัดการสตูดิโอ
            </button>
            <button onclick="location.href='/'" 
                class="w-full text-left py-3 px-4 bg-red-700 hover:bg-red-600 rounded-lg shadow-md transition">
                ออกจากระบบ
            </button>
        </div>


        <!-- เนื้อหาหลัก -->
        <div class="flex-1 p-6">
            <div class="bg-white p-6 rounded-lg shadow">
            @if(session('success'))
            <div class="bg-green-500 text-white p-3 rounded-md mb-4">
                {{ session('success') }}
            </div>
            @endif
                <h2 class="text-2xl font-semibold mb-4">รายชื่อผู้ใช้</h2>
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse bg-white border border-gray-300 rounded-lg">
                        <thead>
                            <tr class="bg-red-800 text-white">
                                <th class="p-3 border">Id</th>
                                <th class="p-3 border">username</th>
                                <th class="p-3 border">phonenumber</th>
                                <th class="p-3 border">email</th>
                                <th class="p-3 border">password</th>
                                <th class="p-3 border">firstname</th>
                                <th class="p-3 border">lastname</th>
                                <th class="p-3 border">picture</th>
                                <th class="p-3 border">description</th>
                                <th class="p-3 border">รายละเอียด</th>
                            </tr>
                        </thead>
                        <tbody id="userTable">
                            @foreach ($dataUser as $user)
                            <tr class="border">
                                <td class="p-3 border">{{ $user->idAccount }}</td>
                                <td class="p-3 border">{{ $user->username }}</td>
                                <td class="p-3 border">{{ $user->phonenumber }}</td>
                                <td class="p-3 border">{{ $user->email }}</td>
                                <td class="p-3 border">{{ $user->password }}</td>
                                <td class="p-3 border">{{ $user->fname }}</td>
                                <td class="p-3 border">{{ $user->lname }}</td>
                                <td class="p-3 border">
                                    <a href="{{ route('admin.userprofile', ['id' => $user->idAccount]) }}" 
                                       class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 transition">ดูรายละเอียด</a>
                                </td>
                                <!-- <td class="p-3 border">
                                    <form action="{{ route('admin.deleteuser', $user->idAccount) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                            class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 transition"
                                            onclick="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบรายชื่อนี้?');">
                                            ลบ
                                        </button>
                                    </form>
                                </td> -->
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <script>
                        $(document).ready(function() {
                            $('#search').on('keyup', function() {
                                let query = $(this).val();
                                
                                $.ajax({
                                    url: "{{ route('admin.searchUser') }}",
                                    type: "GET",
                                    data: { query: query },
                                    success: function(data) {
                                        let output = "";
                                        if (data.length > 0) {
                                            data.forEach(account => {
                                                output += `<tr>
                                                    <td class="p-3 border">${account.idAccount}</td>
                                                    <td class="p-3 border">${account.username}</td>
                                                    <td class="p-3 border">${account.phonenumber}</td>
                                                    <td class="p-3 border">${account.email}</td>
                                                    <td class="p-3 border">${account.password}</td>
                                                    <td class="p-3 border">${account.fname}</td>
                                                    <td class="p-3 border">${account.lname}</td>
                                                    <td class="p-3 border">
                                                        <img src="/${account.picture}" alt="Picture" class="h-12">
                                                    </td>                                                    
                                                <td class="p-3 border">${account.description}</td>
                                                </tr>`;
                                            });
                                        } else {
                                            output = `<tr><td colspan="2">ไม่พบข้อมูล</td></tr>`;
                                        }
                                        $('#userTable').html(output);
                                    }
                                });
                            });
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
</body>
</html>