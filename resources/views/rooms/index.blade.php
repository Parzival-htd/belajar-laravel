
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Ruangan - RuangKelas</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f7fb;
            color: #263445;
        }

        nav {
            background: #164b78;
            padding: 20px 8%;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        nav a:hover {
            text-decoration: underline;
        }

        .container {
            padding: 45px 8%;
        }

        h1 {
            color: #164b78;
            margin-bottom: 12px;
        }

        .subtitle {
            color: #718096;
            margin-bottom: 30px;
        }

        .rooms {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 22px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        .card h3 {
            color: #164b78;
            margin-bottom: 18px;
        }

        .card p {
            margin-bottom: 12px;
            color: #526174;
            line-height: 1.6;
        }

        .status {
            display: inline-block;
            background: #dcfce7;
            color: #15803d;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 12px;
        }

        .empty {
            background: white;
            padding: 30px;
            border-radius: 10px;
            color: #718096;
        }

        footer {
            background: #123b5e;
            color: white;
            padding: 22px;
            text-align: center;
            margin-top: 50px;
        }
    </style>
</head>

<body>

    <nav>

        <!-- Tombol Kembali Sesuai Role -->
        @if(auth()->check())

            @if(auth()->user()->role === 'admin')

                <a href="{{ route('admin.dashboard') }}">
                    ← Kembali ke Dashboard Admin
                </a>

            @else

                <a href="{{ route('dashboard') }}">
                    ← Kembali ke Dashboard
                </a>

            @endif

        @else

            <a href="{{ route('home') }}">
                ← Kembali ke Beranda
            </a>

        @endif

    </nav>

    <div class="container">

        <h1>Daftar Ruangan Kelas</h1>

        <p class="subtitle">
            Informasi ruang kelas yang tersedia di lingkungan kampus.
        </p>

        @if($rooms->count() > 0)

            <div class="rooms">

                @foreach($rooms as $room)

                    <div class="card">

                        <h3>{{ $room->room_name }}</h3>

                        <p>
                            <strong>Gedung:</strong>
                            {{ $room->building }}
                        </p>

                        <p>
                            <strong>Kapasitas:</strong>
                            {{ $room->capacity }} orang
                        </p>

                        <p>
                            <strong>Fasilitas:</strong>
                            {{ $room->facilities ?? 'Belum tersedia' }}
                        </p>

                        <span class="status">Aktif</span>

                    </div>

                @endforeach

            </div>

        @else

            <div class="empty">
                Belum ada data ruangan yang tersedia.
            </div>

        @endif

    </div>

    <footer>
        © 2026 Sistem Informasi Ketersediaan Ruang Kelas
    </footer>

</body>
</html>
