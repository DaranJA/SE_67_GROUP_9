<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>รายละเอียดผู้ใช้</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-gray-100 to-gray-200 min-h-screen">

  <div class="max-w-4xl mx-auto p-6 mt-10 bg-white rounded-2xl shadow-2xl">
    <!-- ปุ่มย้อนกลับ -->
    <div class="mb-4">
      <a href="{{ route('admin.home') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-semibold text-lg transition">
        <!-- Heroicon: Arrow Left -->
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
             xmlns="http://www.w3.org/2000/svg">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path>
        </svg>
        ย้อนกลับ
      </a>
    </div>

    <!-- ส่วนบน: รูปภาพ + ข้อมูลหลัก -->
    <div class="flex flex-col md:flex-row items-center gap-6 border-b pb-6 mb-6">
      <img
        src="{{ asset($datauser->picture) }}"
        alt="User Picture"
        class="rounded-full w-40 h-40 object-cover shadow-md ring-2 ring-gray-300"
      />
      <div class="text-center md:text-left">
        <h2 class="text-3xl font-bold text-red-700 break-words">ชื่อผู้ใช้: {{ $datauser->username }}</h2>
        <p class="text-gray-600 text-lg">IDAccount: {{ $datauser->idAccount }}</p>
      </div>
    </div>

    <!-- ข้อมูลส่วนตัว -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-gray-800">
      <div>
        <label class="block font-medium text-gray-600">Firstname</label>
        <div class="mt-1 bg-gray-100 p-3 rounded-lg shadow-inner">{{ $datauser->fname }}</div>
      </div>
      
      <div>
        <label class="block font-medium text-gray-600">Lastname</label>
        <div class="mt-1 bg-gray-100 p-3 rounded-lg shadow-inner">{{ $datauser->lname }}</div>
      </div>  
      
      <div>
        <label class="block font-medium text-gray-600">Username</label>
        <div class="mt-1 bg-gray-100 p-3 rounded-lg shadow-inner break-words">{{ $datauser->username }}</div>
      </div>

      <div>
        <label class="block font-medium text-gray-600">Password</label>
        <div class="mt-1 bg-gray-100 p-3 rounded-lg shadow-inner overflow-x-auto break-words">{{ $datauser->password }}</div>
      </div>

      <div>
        <label class="block font-medium text-gray-600">Phone Number</label>
        <div class="mt-1 bg-gray-100 p-3 rounded-lg shadow-inner">{{ $datauser->phonenumber }}</div>
      </div>

      <div>
        <label class="block font-medium text-gray-600">Email</label>
        <div class="mt-1 bg-gray-100 p-3 rounded-lg shadow-inner break-words">{{ $datauser->email }}</div>
      </div>

      <div class="md:col-span-2">
        <label class="block font-medium text-gray-600">Description</label>
        <div class="mt-1 bg-gray-100 p-3 rounded-lg shadow-inner break-words min-h-[60px]">
          {{ $datauser->description }}
        </div>
      </div>
    </div>
  </div>

</body>
</html>
