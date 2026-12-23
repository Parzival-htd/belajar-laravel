
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - RuangKelas</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F3F6FA]">

    <div class="min-h-screen flex items-center justify-center p-4 md:p-8">

        <div class="w-full max-w-5xl bg-white rounded-3xl shadow-xl overflow-hidden grid grid-cols-1 md:grid-cols-2">

            <div class="relative bg-[#102B46] text-white p-8 md:p-12 flex flex-col justify-between min-h-[300px] md:min-h-[600px] overflow-hidden">

                <div class="absolute -right-20 -top-20 w-72 h-72 rounded-full border-[35px] border-white/5"></div>
                <div class="absolute -left-20 -bottom-24 w-72 h-72 rounded-full bg-white/5"></div>

                <div class="relative z-10 flex items-center gap-3">
                    <div class="w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01M14 9v.01M14 12v.01M14 15v.01M14 18v.01"/>
                        </svg>
                    </div>

                    <div>
                        <h1 class="text-2xl font-bold">RuangKelas</h1>
                        <p class="text-xs text-blue-200">Sistem Informasi Ruang Kelas</p>
                    </div>
                </div>

                <div class="relative z-10 mt-12 md:mt-0">
                    <p class="text-sm font-semibold tracking-[3px] text-blue-300 mb-5">
                        SELAMAT DATANG
                    </p>

                    <h2 class="text-3xl md:text-4xl font-bold leading-tight mb-6">
                        Kelola Ruang Kelas dengan Lebih Mudah
                    </h2>

                    <p class="text-blue-100 text-sm leading-7 max-w-md">
                        Akses informasi ketersediaan ruang kelas, lihat jadwal
                        kuliah, dan ajukan peminjaman ruangan melalui satu sistem
                        yang praktis dan terintegrasi.
                    </p>

                    <div class="mt-8 space-y-4">

                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                                </svg>
                            </div>
                            <span class="text-sm text-blue-100">Informasi ruangan yang mudah diakses</span>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                                </svg>
                            </div>
                            <span class="text-sm text-blue-100">Pencarian ruang kelas kosong</span>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                                </svg>
                            </div>
                            <span class="text-sm text-blue-100">Pengajuan peminjaman secara digital</span>
                        </div>

                    </div>
                </div>

                <div class="relative z-10 mt-12 md:mt-8">
                    <p class="text-xs text-blue-200">
                        © 2026 RuangKelas. All rights reserved.
                    </p>
                </div>

            </div>

            <div class="p-8 md:p-12 flex flex-col justify-center">

                <div class="max-w-md w-full mx-auto">

                    <div class="mb-8">
                        <p class="text-sm font-semibold text-[#294F73] mb-2">
                            LOGIN PENGGUNA
                        </p>

                        <h2 class="text-3xl font-bold text-[#102B46]">
                            Selamat Datang!
                        </h2>

                        <p class="text-sm text-slate-500 mt-3">
                            Silakan masuk menggunakan akun yang telah terdaftar.
                        </p>
                    </div>

                    @if (session('status'))
                        <div class="mb-5 p-3 rounded-lg bg-green-50 text-green-700 text-sm">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-5 p-3 rounded-lg bg-red-50 text-red-600 text-sm">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="space-y-5">
                        @csrf

                        <div>
                            <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">
                                Alamat Email
                            </label>

                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                            d="M3 7l9 6 9-6M5 19h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2Z"/>
                                    </svg>
                                </div>

                                <input
                                    id="email"
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    autofocus
                                    autocomplete="username"
                                    placeholder="Masukkan email Anda"
                                    class="w-full pl-12 pr-4 py-3.5 border border-slate-200 rounded-xl text-sm focus:border-[#294F73] focus:ring-2 focus:ring-blue-100 outline-none transition"
                                >
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <label for="password" class="block text-sm font-semibold text-slate-700">
                                    Password
                                </label>
                            </div>

                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                            d="M7 10V7a5 5 0 0 1 10 0v3m-11 0h12a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2Z"/>
                                    </svg>
                                </div>

                                <input
                                    id="password"
                                    type="password"
                                    name="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Masukkan password Anda"
                                    class="w-full pl-12 pr-4 py-3.5 border border-slate-200 rounded-xl text-sm focus:border-[#294F73] focus:ring-2 focus:ring-blue-100 outline-none transition"
                                >
                            </div>
                        </div>

                        <div class="flex items-center justify-between">

                            <label for="remember_me" class="flex items-center gap-2 text-sm text-slate-600">
                                <input
                                    id="remember_me"
                                    type="checkbox"
                                    name="remember"
                                    class="rounded border-slate-300 text-[#102B46] focus:ring-[#294F73]"
                                >
                                Ingat saya
                            </label>

                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}"
                                   class="text-xs font-semibold text-[#294F73] hover:underline">
                                    Lupa password?
                                </a>
                            @endif

                        </div>

                        <button
                            type="submit"
                            class="w-full bg-[#102B46] hover:bg-[#294F73] text-white py-3.5 rounded-xl font-semibold text-sm shadow-lg shadow-blue-900/10 transition duration-300">
                            Masuk ke Akun
                        </button>

                    </form>

                    @if (Route::has('register'))
                        <p class="text-center text-sm text-slate-500 mt-7">
                            Belum memiliki akun?
                            <a href="{{ route('register') }}"
                               class="font-bold text-[#294F73] hover:underline">
                                Daftar sekarang
                            </a>
                        </p>
                    @endif

                    <div class="mt-10 pt-6 border-t border-slate-100 text-center">
                        <p class="text-xs text-slate-400">
                            Sistem Informasi Ketersediaan Ruang Kelas
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </div>

</body>
</html>
