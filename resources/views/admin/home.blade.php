<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UwU</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs" defer></script>
</head>
<body class="bg-gray-100" x-data="{ sidebarOpen: false }">
    
    <!-- แถบด้านบน (Top Bar) -->
    <div class="bg-red-900 text-white fixed top-0 left-0 right-0 p-4 flex justify-between items-center z-50">
        <button @click="sidebarOpen = !sidebarOpen" class="text-white text-2xl">☰</button>
        <input type="text" placeholder="🔍︎ Search" class="px-4 py-1 rounded-lg text-black w-1/2">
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
                                <th class="p-3 border">idAccount</th>
                                <th class="p-3 border">username</th>
                                <th class="p-3 border">phonenumber</th>
                                <th class="p-3 border">email</th>
                                <th class="p-3 border">password</th>
                                <th class="p-3 border">fname</th>
                                <th class="p-3 border">lname</th>
                                <th class="p-3 border">picture</th>
                                <th class="p-3 border">description</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dataUser as $user)
                            <tr class="border">
                                <td class="p-3 border">{{ $user->idAccount }}</td>
                                <td class="p-3 border">{{ $user->username }}</td>
                                <td class="p-3 border">{{ $user->phonenumber }}</td>
                                <td class="p-3 border">{{ $user->email }}</td>
                                <td class="p-3 border">{{ $user->fname }}</td>
                                <td class="p-3 border">{{ $user->lname }}</td>
                                <td class="p-3 border">{{ $user->username }}</td>
                                <td class="p-3 border">
                                    <img src="{{ asset('uploads/'.$user->picture) }}" alt="Picture" class="h-12">
                                </td>
                                <td class="p-3 border">{{ $user->description }}</td>
                                <!-- <td class="p-3 border">
                                    <a href="{{ route('admin.edituser', ['id' => $user->idAccount]) }}" 
                                       class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 transition">แก้ไข</a>
                                </td> -->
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
                </div>
            </div>
        </div>
    </div>
</body>
</html>