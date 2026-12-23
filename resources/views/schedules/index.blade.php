
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Kuliah - Sistem Informasi Ruang Kelas</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
            color: #333;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        h1 {
            margin-bottom: 10px;
        }

        .description {
            color: #666;
            margin-bottom: 25px;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #2563eb;
            text-decoration: none;
        }

        .back:hover {
            text-decoration: underline;
        }

        .class-section {
            margin-top: 30px;
        }

        h2 {
            color: #2563eb;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 10px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
            min-width: 650px;
        }

        th, td {
            padding: 13px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #2563eb;
            color: white;
        }

        tr:nth-child(even) {
            background: #f8fafc;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #777;
        }
    </style>
</head>

<body>

<div class="container">

    <!-- Tombol Kembali Sesuai Role -->
    @if (auth()->check())

        @if (auth()->user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="back">
                ← Kembali ke Dashboard Admin
            </a>
        @else
            <a href="{{ route('dashboard') }}" class="back">
                ← Kembali ke Dashboard
            </a>
        @endif

    @else

        <a href="{{ route('home') }}" class="back">
            ← Kembali ke Beranda
        </a>

    @endif

    <h1>Jadwal Kuliah</h1>

    <p class="description">
        Informasi jadwal perkuliahan mahasiswa Teknik Informatika kelas A sampai E.
    </p>

    @forelse ($classes as $class)

        <div class="class-section">

            <h2>Kelas {{ $class->class_name }}</h2>

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Hari</th>
                            <th>Mata Kuliah</th>
                            <th>Ruangan</th>
                            <th>Mulai</th>
                            <th>Selesai</th>
                            <th>SKS</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($class->schedules as $schedule)

                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $schedule->day }}</td>
                                <td>{{ $schedule->activity }}</td>
                                <td>{{ $schedule->room->room_name ?? '-' }}</td>
                                <td>{{ substr($schedule->start_time, 0, 5) }}</td>
                                <td>{{ substr($schedule->end_time, 0, 5) }}</td>
                                <td>{{ $schedule->sks }}</td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="empty">
                                    Belum ada jadwal untuk kelas ini.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>

            </div>
        </div>

    @empty

        <p class="empty">
            Belum ada data kelas yang tersedia.
        </p>

    @endforelse

</div>

</body>
</html>
