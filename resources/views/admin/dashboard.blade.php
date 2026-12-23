
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - RuangKelas</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #F4F7FB;
            color: #263445;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #102B46;
            color: white;
            position: fixed;
            padding: 25px 20px;
        }

        .sidebar h2 {
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 13px;
            margin-bottom: 8px;
            border-radius: 7px;
        }

        .sidebar a:hover {
            background: #244866;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .welcome {
            background: #183B5B;
            color: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .welcome h2 {
            margin-bottom: 10px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px #00000010;
            transition: 0.2s;
            height: 100%;
        }

        .card h3 {
            margin-bottom: 12px;
            color: #183B5B;
        }

        .card p {
            color: #64748b;
            font-size: 14px;
        }

        .card-link {
            display: block;
            text-decoration: none;
            color: inherit;
        }

        .card-link:hover .card {
            transform: translateY(-4px);
            box-shadow: 0 5px 15px #00000020;
        }

        .logout button {
            background: #dc3545;
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 7px;
            cursor: pointer;
            margin-top: 20px;
        }

        @media (max-width: 700px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main {
                margin-left: 0;
            }

            .header {
                align-items: flex-start;
                gap: 10px;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <h2>RuangKelas</h2>

        <a href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
        <a href="{{ route('rooms.index') }}">Daftar Ruangan</a>
        <a href="{{ route('schedules.index') }}">Jadwal Kuliah</a>
        <a href="{{ route('admin.room-requests.index') }}">Pengajuan Peminjaman</a>
        <a href="{{ route('admin.schedule-reports.index') }}">Laporan Perubahan Jadwal</a>

        <form action="{{ route('logout') }}" method="POST" class="logout">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </aside>

    <main class="main">

        <div class="header">
            <h2>Dashboard Admin</h2>
            <p>{{ auth()->user()->name }}</p>
        </div>

        <section class="welcome">
            <h2>Selamat Datang, Admin!</h2>
            <p>
                Kelola informasi ruangan, jadwal kuliah,
                pengajuan peminjaman, dan laporan perubahan jadwal
                melalui sistem RuangKelas.
            </p>
        </section>

        <section class="cards">

            <a href="{{ route('rooms.index') }}" class="card-link">
                <div class="card">
                    <h3>Daftar Ruangan</h3>
                    <p>Melihat informasi dan ketersediaan ruangan kelas.</p>
                </div>
            </a>

            <a href="{{ route('schedules.index') }}" class="card-link">
                <div class="card">
                    <h3>Jadwal Kuliah</h3>
                    <p>Melihat jadwal penggunaan ruangan kuliah.</p>
                </div>
            </a>

            <a href="{{ route('admin.room-requests.index') }}" class="card-link">
                <div class="card">
                    <h3>Pengajuan Peminjaman</h3>
                    <p>Memeriksa, menyetujui, dan menolak permohonan peminjaman ruangan.</p>
                </div>
            </a>

            <a href="{{ route('admin.schedule-reports.index') }}" class="card-link">
                <div class="card">
                    <h3>Laporan Perubahan Jadwal</h3>
                    <p>Memeriksa dan memberikan keputusan atas laporan perubahan jadwal.</p>
                </div>
            </a>

        </section>

    </main>

</body>
</html>
