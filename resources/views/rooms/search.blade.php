
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cari Ruangan Kosong - RuangKelas</title>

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
            max-width: 1000px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .content {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        h1 {
            color: #164b78;
            margin-bottom: 12px;
        }

        .description {
            color: #718096;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
        }

        button {
            background: #164b78;
            color: white;
            border: none;
            padding: 13px 22px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #123b5e;
        }

        .error {
            color: #dc2626;
            margin-top: 6px;
            font-size: 13px;
        }

        .results {
            margin-top: 30px;
        }

        .room-card {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 18px;
            margin-top: 15px;
        }

        .room-card h3 {
            color: #164b78;
            margin-bottom: 10px;
        }

        .room-card p {
            margin-bottom: 8px;
            color: #526174;
        }

        .empty {
            background: #f8fafc;
            padding: 20px;
            border-radius: 8px;
            color: #718096;
            margin-top: 15px;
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
    @if(auth()->check())
        <a href="{{ route('dashboard') }}">← Kembali ke Dashboard</a>
    @else
        <a href="{{ route('home') }}">← Kembali ke Beranda</a>
    @endif
</nav>

<div class="container">
    <div class="content">

        <h1>Cari Ruangan Kosong</h1>

        <p class="description">
            Cari ruangan kelas yang tersedia berdasarkan tanggal dan waktu penggunaan.
        </p>

        <form action="{{ route('rooms.search') }}" method="GET">

            <div class="form-group">
                <label for="date">Tanggal Penggunaan</label>
                <input type="date" id="date" name="date"
                    value="{{ request('date') }}" required>

                @error('date')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="start_time">Jam Mulai</label>
                <input type="time" id="start_time" name="start_time"
                    value="{{ request('start_time') }}" required>

                @error('start_time')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="end_time">Jam Selesai</label>
                <input type="time" id="end_time" name="end_time"
                    value="{{ request('end_time') }}" required>

                @error('end_time')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit">Cari Ruangan</button>

        </form>

        @isset($rooms)
            <div class="results">
                <h2>Hasil Pencarian</h2>

                @forelse ($rooms as $room)
                    <div class="room-card">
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

                        <p>
                            <strong>Status:</strong> Tersedia
                        </p>
                    </div>
                @empty
                    <div class="empty">
                        Tidak ditemukan ruangan yang tersedia
                        pada tanggal dan waktu tersebut.
                    </div>
                @endforelse
            </div>
        @endisset

    </div>
</div>

<footer>
    © 2026 Sistem Informasi Ketersediaan Ruang Kelas
</footer>

</body>
</html>
