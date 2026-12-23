
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Peminjaman - RuangKelas</title>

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

        .container {
            max-width: 800px;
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
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 14px;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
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
            font-size: 13px;
            margin-top: 7px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 14px;
            border-radius: 7px;
            margin-bottom: 20px;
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
    <a href="{{ route('dashboard') }}">← Kembali ke Dashboard</a>
</nav>

<div class="container">
    <div class="content">

        <h1>Pengajuan Peminjaman Ruangan</h1>

        <p class="description">
            Silakan isi formulir berikut untuk mengajukan peminjaman
            ruangan kelas. Pengajuan akan diperiksa oleh admin.
        </p>

        @if (session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('room-requests.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Nama Peminjam</label>
                <input
                    type="text"
                    id="name"
                    value="{{ auth()->user()->name }}"
                    readonly>
            </div>

            <div class="form-group">
                <label for="room_id">Pilih Ruangan</label>

                <select name="room_id" id="room_id" required>
                    <option value="">-- Pilih Ruangan --</option>

                    @foreach ($rooms as $room)
                        <option value="{{ $room->id }}"
                            {{ old('room_id') == $room->id ? 'selected' : '' }}>
                            {{ $room->room_name }} - {{ $room->building }}
                        </option>
                    @endforeach
                </select>

                @error('room_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="request_date">Tanggal Peminjaman</label>

                <input type="date"
                    name="request_date"
                    id="request_date"
                    min="{{ date('Y-m-d') }}"
                    value="{{ old('request_date') }}"
                    required>

                @error('request_date')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="start_time">Jam Mulai</label>

                <input type="time"
                    name="start_time"
                    id="start_time"
                    value="{{ old('start_time') }}"
                    required>

                @error('start_time')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="end_time">Jam Selesai</label>

                <input type="time"
                    name="end_time"
                    id="end_time"
                    value="{{ old('end_time') }}"
                    required>

                @error('end_time')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="purpose">Keperluan Peminjaman</label>

                <textarea
                    name="purpose"
                    id="purpose"
                    placeholder="Contoh: Kegiatan diskusi kelompok..."
                    required>{{ old('purpose') }}</textarea>

                @error('purpose')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit">Kirim Pengajuan</button>

        </form>

    </div>
</div>

<footer>
    © 2026 Sistem Informasi Ketersediaan Ruang Kelas
</footer>

</body>
</html>
