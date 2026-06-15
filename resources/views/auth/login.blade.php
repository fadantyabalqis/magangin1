<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | Magangin - Monitoring PKL Jadi Lebih Mudah</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Poppins', 'Inter', sans-serif;
            background: linear-gradient(135deg, #F8FAFC 0%, #E2E8F0 100%);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white rounded-3xl shadow-xl border border-slate-100 overflow-hidden transform transition-all">
        <!-- Brand Header -->
        <div class="p-8 text-center bg-slate-900 text-white relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-tr from-blue-600/20 to-transparent"></div>
            <div class="w-16 h-16 rounded-2xl bg-blue-500 mx-auto flex items-center justify-center shadow-lg shadow-blue-500/30 mb-4 relative z-10 animate-pulse">
                <i class="fa-solid fa-graduation-cap text-3xl text-white"></i>
            </div>
            <h2 class="text-2xl font-bold tracking-tight relative z-10">Magangin</h2>
            <p class="text-sm text-slate-400 mt-1 relative z-10">Monitoring PKL Jadi Lebih Mudah</p>
        </div>

        <!-- Login Form -->
        <div class="p-8">
            @if(session('error'))
                <div class="mb-4 p-4 bg-red-50 text-red-800 text-sm rounded-xl flex items-center gap-2 border-l-4 border-red-500">
                    <i class="fa-solid fa-circle-exclamation text-red-500"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Email Input -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">Alamat Email</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                            <i class="fa-regular fa-envelope"></i>
                        </span>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                            class="block w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm @error('email') border-red-300 @enderror"
                            placeholder="nama@sekolah.sch.id / perusahaan.com">
                    </div>
                    @error('email')
                        <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password Input -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">Kata Sandi</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input type="password" name="password" id="password" required
                            class="block w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm"
                            placeholder="••••••••">
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="remember" class="w-4.5 h-4.5 text-blue-600 border-slate-300 rounded focus:ring-blue-500">
                        <span class="text-xs text-slate-600 font-medium">Ingat Saya</span>
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full py-3.5 px-4 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-bold rounded-xl shadow-lg shadow-blue-500/20 hover:shadow-blue-500/30 transition-all flex items-center justify-center gap-2">
                    <span>Masuk Aplikasi</span>
                    <i class="fa-solid fa-right-to-bracket"></i>
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-slate-100 text-center">
                <span class="text-xs text-slate-400 block font-medium">Default Test Account Credentials:</span>
                <span class="text-xs text-slate-500 block mt-1">Email: **siswa1@magangin.com** | Password: **password**</span>
                <span class="text-xs text-slate-500 block">Email: **guru1@magangin.com** | Password: **password**</span>
                <span class="text-xs text-slate-500 block">Email: **industri1@magangin.com** | Password: **password**</span>
                <span class="text-xs text-slate-500 block">Email: **admin@magangin.com** | Password: **password**</span>
            </div>
        </div>
    </div>

</body>
</html>
