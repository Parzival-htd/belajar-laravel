
<x-app-layout>

    <div class="min-h-screen bg-[#F4F7FB]">

        <div class="flex min-h-screen">

            <!-- SIDEBAR -->
            <aside class="hidden lg:flex w-[260px] bg-[#102B46] text-white flex-col shrink-0">

                <!-- LOGO -->
                <div class="px-7 py-8 border-b border-white/10">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 bg-white/10 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01M14 9v.01M14 12v.01M14 15v.01M14 18v.01"/>
                            </svg>
                        </div>

                        <div>
                            <h2 class="text-xl font-bold tracking-wide">
                                RuangKelas
                            </h2>
                            <p class="text-xs text-slate-400 mt-1">
                                Sistem Informasi Ruang Kelas
                            </p>
                        </div>
                    </div>
                </div>

                <!-- NAVIGASI -->
                <div class="px-5 pt-8">
                    <p class="text-[10px] font-bold tracking-[2px] text-slate-400 mb-4 px-3">
                        MENU UTAMA
                    </p>

                    <nav class="space-y-2">

                        <!-- DASHBOARD -->
                        <a href="{{ route('dashboard') }}"
                           class="flex items-center gap-3 px-4 py-3.5 rounded-xl bg-white/10 text-white border border-white/10">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V10Z"/>
                            </svg>
                            <span class="text-sm font-semibold">Dashboard</span>
                        </a>

                        <!-- DAFTAR RUANGAN -->
                        <a href="{{ route('rooms.index') }}"
                           class="flex items-center gap-3 px-4 py-3.5 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V5h14v16M9 9h2m-2 4h2m2-4h2m-2 4h2"/>
                            </svg>
                            <span class="text-sm">Daftar Ruangan</span>
                        </a>

                        <!-- JADWAL KULIAH -->
                        <a href="{{ route('schedules.index') }}"
                           class="flex items-center gap-3 px-4 py-3.5 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <rect x="3" y="5" width="18" height="16" rx="2" stroke-width="1.8"/>
                                <path stroke-width="1.8" stroke-linecap="round" d="M16 3v4M8 3v4M3 10h18"/>
                            </svg>
                            <span class="text-sm">Jadwal Kuliah</span>
                        </a>

                        <!-- CARI RUANGAN -->
                        <a href="{{ route('rooms.search') }}"
                           class="flex items-center gap-3 px-4 py-3.5 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="10.5" cy="10.5" r="6.5" stroke-width="1.8"/>
                                <path stroke-width="1.8" stroke-linecap="round" d="m16 16 5 5"/>
                            </svg>
                            <span class="text-sm">Cari Ruangan Kosong</span>
                        </a>

                        <!-- AJUKAN PEMINJAMAN -->
                        <a href="{{ route('room-requests.create') }}"
                           class="flex items-center gap-3 px-4 py-3.5 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14"/>
                            </svg>
                            <span class="text-sm">Ajukan Peminjaman</span>
                        </a>

                        <!-- RIWAYAT PENGAJUAN -->
                        <a href="{{ route('room-requests.history') }}"
                           class="flex items-center gap-3 px-4 py-3.5 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 2m6-2a9 9 0 1 1-3-6.7"/>
                            </svg>
                            <span class="text-sm">Riwayat Pengajuan</span>
                        </a>

                        <!-- LAPORAN PERUBAHAN JADWAL -->
                        <a href="{{ route('schedule-reports.create') }}"
                           class="flex items-center gap-3 px-4 py-3.5 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M9 5h6m-6 4h6m-6 4h3m-6 7h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2Z"/>
                            </svg>
                            <span class="text-sm">Laporan Perubahan Jadwal</span>
                        </a>

                    </nav>
                </div>

                <!-- LOGOUT -->
                <div class="mt-auto p-5 border-t border-white/10">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="flex items-center gap-3 w-full px-4 py-3 rounded-xl text-red-300 hover:bg-red-500/10 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M10 17l5-5-5-5m5 5H3m9-9h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/>
                            </svg>
                            <span class="text-sm font-medium">Logout</span>
                        </button>
                    </form>
                </div>

            </aside>

            <!-- KONTEN -->
            <main class="flex-1 min-w-0">

                <!-- HEADER -->
                <header class="bg-white border-b border-slate-200 px-6 md:px-10 py-5">

                    <div class="flex items-center justify-between gap-4">

                        <div>
                            <h1 class="text-xl font-bold text-[#102B46]">
                                Dashboard
                            </h1>
                            <p class="text-sm text-slate-500 mt-1">
                                Ringkasan informasi dan layanan RuangKelas
                            </p>
                        </div>

                        <div class="flex items-center gap-4">

                            <!-- NAMA PENGGUNA -->
                            <div class="hidden sm:block text-right">
                                <p class="text-sm font-semibold text-slate-800">
                                    {{ Auth::user()->name }}
                                </p>
                                <p class="text-xs text-slate-500 mt-1">
                                    Pengguna
                                </p>
                            </div>

                            <!-- FOTO / INISIAL PENGGUNA -->
                            <div class="w-11 h-11 rounded-full bg-[#102B46] text-white flex items-center justify-center font-bold text-lg">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>

                        </div>

                    </div>

                </header>

                <!-- ISI DASHBOARD -->
                <div class="p-6 md:p-10 max-w-[1500px] mx-auto">

                    <!-- SAMBUTAN -->
                    <section class="relative overflow-hidden bg-[#102B46] rounded-2xl p-7 md:p-10 text-white mb-10">

                        <div class="relative z-10 max-w-2xl">
                            <p class="text-xs font-semibold tracking-[2px] text-blue-200 mb-4">
                                SISTEM INFORMASI KETERSEDIAAN RUANG KELAS
                            </p>

                            <h2 class="text-2xl md:text-3xl font-bold leading-tight mb-4">
                                Selamat Datang,<br>
                                {{ Auth::user()->name }}!
                            </h2>

                            <p class="text-sm md:text-base text-slate-300 leading-relaxed">
                                Kelola kebutuhan ruang kelas dengan lebih mudah.
                                Temukan ruangan, lihat jadwal penggunaan, dan
                                ajukan peminjaman melalui satu sistem.
                            </p>

                            <a href="{{ route('rooms.search') }}"
                               class="inline-flex items-center gap-2 mt-7 bg-white text-[#102B46] px-5 py-3 rounded-lg text-sm font-semibold hover:bg-blue-50 transition">
                                Cari Ruangan Kosong
                                <span>→</span>
                            </a>
                        </div>

                        <div class="absolute -right-16 -bottom-28 w-80 h-80 rounded-full border-[35px] border-white/5"></div>
                        <div class="absolute right-20 -top-20 w-48 h-48 rounded-full bg-white/5"></div>

                    </section>

                    <!-- LAYANAN -->
                    <section>

                        <div class="mb-6">
                            <h2 class="text-xl font-bold text-[#102B46]">
                                Layanan RuangKelas
                            </h2>
                            <p class="text-sm text-slate-500 mt-2">
                                Pilih layanan sesuai kebutuhan Anda.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">

                            <!-- RUANGAN -->
                            <a href="{{ route('rooms.index') }}"
                               class="group bg-white border border-slate-200 rounded-2xl p-6 hover:border-[#294F73] hover:shadow-lg transition duration-300">

                                <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-blue-50 text-[#173B5E] mb-5">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V5h14v16M9 9h2m-2 4h2m2-4h2m-2 4h2"/>
                                    </svg>
                                </div>

                                <h3 class="text-base font-bold text-slate-800">
                                    Daftar Ruangan
                                </h3>

                                <p class="text-sm text-slate-500 leading-relaxed mt-2">
                                    Lihat informasi, kapasitas, dan fasilitas ruang kelas.
                                </p>

                                <div class="flex items-center justify-between mt-6">
                                    <span class="text-sm font-semibold text-[#173B5E]">
                                        Lihat Ruangan
                                    </span>
                                    <span class="text-[#173B5E] group-hover:translate-x-1 transition">→</span>
                                </div>
                            </a>

                            <!-- JADWAL -->
                            <a href="{{ route('schedules.index') }}"
                               class="group bg-white border border-slate-200 rounded-2xl p-6 hover:border-[#294F73] hover:shadow-lg transition duration-300">

                                <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-blue-50 text-[#173B5E] mb-5">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <rect x="3" y="5" width="18" height="16" rx="2" stroke-width="1.8"/>
                                        <path stroke-width="1.8" stroke-linecap="round" d="M16 3v4M8 3v4M3 10h18"/>
                                    </svg>
                                </div>

                                <h3 class="text-base font-bold text-slate-800">
                                    Jadwal Kuliah
                                </h3>

                                <p class="text-sm text-slate-500 leading-relaxed mt-2">
                                    Periksa jadwal penggunaan ruang kelas.
                                </p>

                                <div class="flex items-center justify-between mt-6">
                                    <span class="text-sm font-semibold text-[#173B5E]">
                                        Lihat Jadwal
                                    </span>
                                    <span class="text-[#173B5E] group-hover:translate-x-1 transition">→</span>
                                </div>
                            </a>

                            <!-- CARI RUANGAN -->
                            <a href="{{ route('rooms.search') }}"
                               class="group bg-white border border-slate-200 rounded-2xl p-6 hover:border-[#294F73] hover:shadow-lg transition duration-300">

                                <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-blue-50 text-[#173B5E] mb-5">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <circle cx="10.5" cy="10.5" r="6.5" stroke-width="1.8"/>
                                        <path stroke-width="1.8" stroke-linecap="round" d="m16 16 5 5"/>
                                    </svg>
                                </div>

                                <h3 class="text-base font-bold text-slate-800">
                                    Cari Ruangan Kosong
                                </h3>

                                <p class="text-sm text-slate-500 leading-relaxed mt-2">
                                    Temukan ruangan yang tersedia berdasarkan waktu.
                                </p>

                                <div class="flex items-center justify-between mt-6">
                                    <span class="text-sm font-semibold text-[#173B5E]">
                                        Cari Ruangan
                                    </span>
                                    <span class="text-[#173B5E] group-hover:translate-x-1 transition">→</span>
                                </div>
                            </a>

                            <!-- PENGAJUAN -->
                            <a href="{{ route('room-requests.create') }}"
                               class="group bg-white border border-slate-200 rounded-2xl p-6 hover:border-[#294F73] hover:shadow-lg transition duration-300">

                                <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-blue-50 text-[#173B5E] mb-5">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14"/>
                                    </svg>
                                </div>

                                <h3 class="text-base font-bold text-slate-800">
                                    Ajukan Peminjaman
                                </h3>

                                <p class="text-sm text-slate-500 leading-relaxed mt-2">
                                    Ajukan penggunaan ruangan untuk kegiatan Anda.
                                </p>

                                <div class="flex items-center justify-between mt-6">
                                    <span class="text-sm font-semibold text-[#173B5E]">
                                        Ajukan Sekarang
                                    </span>
                                    <span class="text-[#173B5E] group-hover:translate-x-1 transition">→</span>
                                </div>
                            </a>

                            <!-- RIWAYAT PENGAJUAN -->
                            <a href="{{ route('room-requests.history') }}"
                               class="group bg-white border border-slate-200 rounded-2xl p-6 hover:border-[#294F73] hover:shadow-lg transition duration-300">

                                <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-blue-50 text-[#173B5E] mb-5">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 2m6-2a9 9 0 1 1-3-6.7"/>
                                    </svg>
                                </div>

                                <h3 class="text-base font-bold text-slate-800">
                                    Riwayat Pengajuan
                                </h3>

                                <p class="text-sm text-slate-500 leading-relaxed mt-2">
                                    Lihat status pengajuan peminjaman ruangan dan catatan dari Admin.
                                </p>

                                <div class="flex items-center justify-between mt-6">
                                    <span class="text-sm font-semibold text-[#173B5E]">
                                        Lihat Riwayat
                                    </span>
                                    <span class="text-[#173B5E] group-hover:translate-x-1 transition">→</span>
                                </div>
                            </a>

                            <!-- LAPORAN PERUBAHAN JADWAL -->
                            <a href="{{ route('schedule-reports.create') }}"
                               class="group bg-white border border-slate-200 rounded-2xl p-6 hover:border-[#294F73] hover:shadow-lg transition duration-300">

                                <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-blue-50 text-[#173B5E] mb-5">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M9 5h6m-6 4h6m-6 4h3m-6 7h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2Z"/>
                                    </svg>
                                </div>

                                <h3 class="text-base font-bold text-slate-800">
                                    Laporan Perubahan Jadwal
                                </h3>

                                <p class="text-sm text-slate-500 leading-relaxed mt-2">
                                    Laporkan jika dosen tidak masuk, kelas dibatalkan,
                                    atau terdapat perubahan jadwal kuliah.
                                </p>

                                <div class="flex items-center justify-between mt-6">
                                    <span class="text-sm font-semibold text-[#173B5E]">
                                        Laporkan Sekarang
                                    </span>
                                    <span class="text-[#173B5E] group-hover:translate-x-1 transition">→</span>
                                </div>
                            </a>

                        </div>
                    </section>

                    <!-- INFORMASI SISTEM -->
                    <section class="mt-10 bg-white border border-slate-200 rounded-2xl p-6 md:p-8">

                        <div class="flex items-start gap-4">
                            <div class="w-11 h-11 shrink-0 rounded-xl bg-blue-50 text-[#173B5E] flex items-center justify-center">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="9" stroke-width="1.8"/>
                                    <path stroke-width="1.8" stroke-linecap="round" d="M12 11v5m0-8h.01"/>
                                </svg>
                            </div>

                            <div>
                                <h2 class="font-bold text-[#102B46]">
                                    Tentang RuangKelas
                                </h2>

                                <p class="text-sm text-slate-500 leading-relaxed mt-2">
                                    RuangKelas merupakan sistem informasi yang
                                    membantu pengguna melihat ketersediaan ruang
                                    kelas, mengetahui jadwal penggunaan ruangan,
                                    dan mengajukan peminjaman ruang kelas secara digital.
                                </p>
                            </div>
                        </div>

                    </section>

                    <!-- FOOTER -->
                    <footer class="text-center text-xs text-slate-400 mt-10 pb-4">
                        © 2026 Sistem Informasi Ketersediaan Ruang Kelas
                    </footer>

                </div>
            </main>

        </div>
    </div>

</x-app-layout>
