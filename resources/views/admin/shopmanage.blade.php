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

        <div class="flex-1 flex justify-center">
            <input type="text" id="search" placeholder="🔍︎ Search" class="px-4 py-1 rounded-lg text-black w-1/2">
        </div>
    </div>
    
    <div class="flex pt-16">
        <!-- แถบด้านข้าง (Sidebar) -->
        <div x-show="sidebarOpen" 
            class="fixed inset-y-0 left-0 w-64 bg-red-800 text-white p-4 space-y-4 z-40 transition-transform transform" 
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
            <h2 class="text-xl font-bold mb-4">รายชื่อร้านค้า</h2>
            <button onclick="location.href='confirmshop'" 
                class="w-full text-left py-3 px-4 bg-red-700 hover:bg-red-600 rounded-lg shadow-md transition">
                อนุมัติการลงทะเบียนร้านค้า
            </button>
            <button onclick="location.href='/admin/home'" 
                class="w-full text-left py-3 px-4 bg-red-700 hover:bg-red-600 rounded-lg shadow-md transition">
                กลับหน้าหลัก
            </button>
        </div>


        <!-- เนื้อหาหลัก -->
        <div class="flex-1 p-6">
            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-2xl font-semibold mb-4">รายชื่อร้านค้า</h2>
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse bg-white border border-gray-300 rounded-lg">
                        <thead>
                            <tr class="bg-red-800 text-white">
                                <th class="p-3 border">ID</th>
                                <th class="p-3 border">Name</th>
                                <th class="p-3 border">LOGO</th>
                                <th class="p-3 border">ID Card</th>
                                <th class="p-3 border">DBD Registered</th>
                                <th class="p-3 border">Description</th>
                                <th class="p-3 border">Status</th>
                            </tr>
                        </thead>
                        <tbody id="shopTable">
                            @foreach ($dataShop as $shop)
                            <tr class="border">
                                <td class="p-3 border">{{ $shop->idShop }}</td>
                                <td class="p-3 border">{{ $shop->name }}</td>
                                <td class="p-3 border">
                                    <img src="{{ asset($shop->logo) }}" alt="LOGO" class="h-12">
                                </td>
                                <td class="p-3 border">
                                    <img src="{{ asset($shop->pic_idcard) }}" alt="ID Card" class="h-12">
                                </td>
                                <td class="p-3 border">
                                    <img src="{{ asset($shop->pic_dbd) }}" alt="DBD Registered" class="h-12">
                                </td>
                                <td class="p-3 border">{{ $shop->description_status }}</td>
                                <td class="p-3 border">
                                <span class="px-3 py-1 rounded-lg 
                                    {{ $shop->status == 'complete' ? 'bg-green-500' : ($shop->status == 'decline' ? 'bg-red-500' : ($shop->status ? 'bg-blue-500' : '')) }}">
                                    {{ $shop->status ?? 'NULL' }}
                                </span>
                                </td>
                                <!-- <td class="p-3 border">
                                    <a href="{{ url('/admin/edit-shop/'.$shop->idShop) }}" 
                                       class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 transition">แก้ไข</a>
                                </td> -->
                                <!-- <td class="p-3 border">
                                    <form action="{{ url('/admin/delete-shop/'.$shop->idShop) }}" method="POST">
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
                                    url: "{{ route('admin.searchShop') }}",
                                    type: "GET",
                                    data: { query: query },
                                    success: function(data) {
                                        let output = "";
                                        if (data.length > 0) {
                                            data.forEach(shop => {
                                                output += `<tr>
                                                    <td class="p-3 border">${shop.idShop}</td>
                                                    <td class="p-3 border">${shop.name}</td>
                                                    <td class="p-3 border">
                                                        <img src="/${shop.logo}" alt="Picture" class="h-12">
                                                    </td>   
                                                    <td class="p-3 border">
                                                        <img src="/${shop.pic_idcard}" alt="Picture" class="h-12">
                                                    </td> 
                                                    <td class="p-3 border">
                                                        <img src="/${shop.pic_dbd}" alt="Picture" class="h-12">
                                                    </td> 
                                                    <td class="p-3 border">${shop.description_status}</td>
                                                    <td class="p-3 border">
                                                        <span class="px-3 py-1 rounded-lg 
                                                            ${shop.status} == 'complete' ? 'bg-green-500' : (${shop.status} == 'decline' ? 'bg-red-500' : 'bg-blue-500') }}">
                                                            ${shop.status}
                                                        </span>
                                                    </td>   
                                                </tr>`;
                                            });
                                        } else {
                                            output = `<tr><td colspan="2">ไม่พบข้อมูล</td></tr>`;
                                        }
                                        $('#shopTable').html(output);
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