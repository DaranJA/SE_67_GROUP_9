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
            <h2 class="text-xl font-bold mb-4">รายชื่อสตูดิโอ</h2>
            <button onclick="location.href='confirmstudio'" 
                class="w-full text-left py-3 px-4 bg-red-700 hover:bg-red-600 rounded-lg shadow-md transition">
                อนุมัติการลงทะเบียนสตูดิโอ
            </button>
            <button onclick="location.href='/admin/home'" 
                class="w-full text-left py-3 px-4 bg-red-700 hover:bg-red-600 rounded-lg shadow-md transition">
                กลับหน้าหลัก
            </button>
        </div>


        <!-- เนื้อหาหลัก -->
        <div class="flex-1 p-6">
            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-2xl font-semibold mb-4">รายชื่อสตูดิโอ</h2>
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse bg-white border border-gray-300 rounded-lg">
                        <thead>
                            <tr class="bg-red-800 text-white">
                                <th class="p-3 border">idtable1</th>
                                <th class="p-3 border">name</th>
                                <th class="p-3 border">pic_idcard</th>
                                <th class="p-3 border">pic_dbd</th>
                                <th class="p-3 border">description_status</th>
                                <th class="p-3 border">status</th>
                            </tr>
                        </thead>
                        <tbody id="studioTable">
                            @foreach ($dataStudio as $studio)
                            <tr class="border">
                                <td class="p-3 border">{{ $studio->idtable1 }}</td>
                                <td class="p-3 border">{{ $studio->name }}</td>
                                <td class="p-3 border">
                                    <img src="{{ asset($studio->pic_idcard) }}" alt="ID Card" class="h-12">
                                </td>
                                <td class="p-3 border">
                                    <img src="{{ asset($studio->pic_dbd) }}" alt="DBD Registered" class="h-12">
                                </td>
                                <td class="p-3 border">{{ $studio->description_status }}</td>
                                <td class="p-3 border">
                                <span class="px-3 py-1 rounded-lg 
                                    {{ $studio->status == 'complete' ? 'bg-green-500' : ($studio->status == 'decline' ? 'bg-red-500' : 'bg-blue-500') }}">
                                    {{ $studio->status }}
                                </span>
                                </td>
                                <!-- <td class="p-3 border">
                                    <a href="{{ url('/admin/edit-chef/'.$studio->idtable1) }}" 
                                       class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 transition">แก้ไข</a>
                                </td> -->
                                <!-- <td class="p-3 border">
                                    <form action="{{ url('/admin/delete-chef/'.$studio->idtable1) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                            class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 transition"
                                            onclick="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบร้านค้านี้?');">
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
                                    url: "{{ route('admin.searchStudio') }}",
                                    type: "GET",
                                    data: { query: query },
                                    success: function(data) {
                                        let output = "";
                                        if (data.length > 0) {
                                            data.forEach(studio => {
                                                output += `<tr>
                                                    <td class="p-3 border">${studio.idtable1}</td>
                                                    <td class="p-3 border">${studio.name}</td>
                                                    <td class="p-3 border">
                                                        <img src="/${studio.pic_idcard}" alt="Picture" class="h-12">
                                                    </td>   
                                                    <td class="p-3 border">
                                                        <img src="/${studio.pic_dbd}" alt="Picture" class="h-12">
                                                    </td> 
                                                    <td class="p-3 border">${studio.description_status}</td>
                                                    <td class="p-3 border">
                                                        <span class="px-3 py-1 rounded-lg 
                                                            ${studio.status} == 'complete' ? 'bg-green-500' : (${studio.status} == 'decline' ? 'bg-red-500' : 'bg-blue-500') }}">
                                                            ${studio.status}
                                                        </span>
                                                    </td>   
                                                </tr>`;
                                            });
                                        } else {
                                            output = `<tr><td colspan="2">ไม่พบข้อมูล</td></tr>`;
                                        }
                                        $('#studioTable').html(output);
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