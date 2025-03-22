<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>รายละเอียดผู้ใช้</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
  <div class="max-w-4xl mx-auto p-6 mt-10 bg-white rounded-lg shadow-lg">
    <div class="flex items-center gap-6 border-b pb-6 mb-6">
      <img
        src="/images/profile.jpg"
        alt="Profile Picture"
        class="w-32 h-32 rounded-full border-4 border-red-700 object-cover"
      />
      <div>
        <h2 class="text-3xl font-semibold text-red-800">ชื่อผู้ใช้: testuserprofile1</h2>
        <p class="text-gray-700 text-lg">อีเมล: test@example.com</p>
      </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <div>
        <label class="block font-semibold text-gray-700">Firstname</label>
        <div class="mt-1 bg-gray-100 p-3 rounded">test1</div>
      </div>
      
      <div>
        <label class="block font-semibold text-gray-700">Lastname</label>
        <div class="mt-1 bg-gray-100 p-3 rounded">test1</div>
      </div>  
      
      <div>
        <label class="block font-semibold text-gray-700">Username</label>
        <div class="mt-1 bg-gray-100 p-3 rounded">testuserprofile1</div>
      </div>

      <div>
        <label class="block font-semibold text-gray-700">Password</label>
        <div class="mt-1 bg-gray-100 p-3 rounded">XXXXXX</div>
      </div>

      <div>
        <label class="block font-semibold text-gray-700">Phone Number</label>
        <div class="mt-1 bg-gray-100 p-3 rounded">0123456789</div>
      </div>

      <div class="md:col-span-2">
        <label class="block font-semibold text-gray-700">Description</label>
        <div class="mt-1 bg-gray-100 p-3 rounded">
          testuserprofile1
        </div>
      </div>
      <a href="{{ route('admin.home') }}" class="back-btn">🔙 ย้อนกลับ</a>
    </div>
  </div>
</body>
</html>
