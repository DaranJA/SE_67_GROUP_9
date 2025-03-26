<?php
 $user = Auth::user();
 $shopuser = DB::table('Shop')
 ->where('idAccount', $user->idAccount)
->where('status', 'complete')
 ->first();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขโปรไฟล์</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<style>


    body {
        background: url("{{ asset('storage/uploads/main.jpg') }}") no-repeat center center fixed;
        background-size: cover;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        /* backdrop-filter: blur(5px); */
    }
    </style>

<body class="bg-cover bg-center min-h-screen"
      style="background: url('{{ asset('storage/uploads/main.jpg') }}') no-repeat center center fixed; background-size: cover;">

<div class="max-w-5xl w-full mx-auto my-10 bg-white/60 backdrop-blur-md p-10 rounded-2xl shadow-2xl border border-gray-200">
    <h2 class="text-3xl font-bold text-center mb-8 text-black">✏️ แก้ไขโปรไฟล์</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-4 rounded-lg text-center mb-6">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('user.editprofile') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Left Column -->
            <div class="space-y-4">
                <div class="flex flex-col items-center">
                    <img src="{{ asset(auth()->user()->picture) }}" 
                        class="w-28 h-28 rounded-full border-4 border-white shadow-md mb-3" 
                        alt="Profile Picture">
                    <input type="file" name="picture"
                           class="block w-full text-sm text-gray-500
                                  file:mr-4 file:py-2 file:px-4
                                  file:rounded-md file:border-0
                                  file:text-sm file:font-semibold
                                  file:bg-blue-50 file:text-blue-700
                                  hover:file:bg-blue-100">
                </div>

                <div>
                    <label class="block font-semibold">👤 ชื่อผู้ใช้:</label>
                    <input type="text" name="username" value="{{ old('username', Auth::user()->username) }}"
                           class="w-full p-3 rounded-md border border-gray-300 focus:ring-2 focus:ring-blue-400" required>
                </div>

                <div>
                    <label class="block font-semibold">📧 อีเมล:</label>
                    <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}"
                           class="w-full p-3 rounded-md border border-gray-300 focus:ring-2 focus:ring-blue-400" required>
                </div>
            </div>

            <!-- Right Column -->
            <div class="space-y-4">
                <div>
                    <label class="block font-semibold">👤 Firstname:</label>
                    <input type="text" name="fname" value="{{ old('fname', Auth::user()->fname) }}"
                           class="w-full p-3 rounded-md border border-gray-300 focus:ring-2 focus:ring-blue-400" required>
                </div>

                <div>
                    <label class="block font-semibold">👤 Lastname:</label>
                    <input type="text" name="lname" value="{{ old('lname', Auth::user()->lname) }}"
                           class="w-full p-3 rounded-md border border-gray-300 focus:ring-2 focus:ring-blue-400" required>
                </div>

                <div>
                    <label class="block font-semibold">📞 เบอร์โทรศัพท์:</label>
                    <input type="text" name="phonenumber" value="{{ old('phonenumber', Auth::user()->phonenumber) }}"
                           class="w-full p-3 rounded-md border border-gray-300 focus:ring-2 focus:ring-blue-400">
                </div>

                <div>
                    <label class="block font-semibold">📝 คำบรรยาย:</label>
                    <input type="text" name="description" value="{{ old('description', Auth::user()->description) }}"
                           class="w-full p-3 rounded-md border border-gray-300 focus:ring-2 focus:ring-blue-400">
                </div>
            </div>
        </div>

        <!-- Buttons -->
        <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
            <button type="submit"
                    class="bg-blue-600 text-white py-3 px-6 rounded-lg font-semibold hover:bg-blue-700 transition-all">
                💾 บันทึกการเปลี่ยนแปลง
            </button>
            <a href="{{ route('user.index') }}"
               class="bg-gray-600 text-white py-3 px-6 rounded-lg font-semibold text-center hover:bg-gray-700 transition-all">
                🔙 ย้อนกลับ
            </a>
        </div>
    </form>
</div>

</body>

</html>
