<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Perubahan Jadwal - RuangKelas</title>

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

        nav {
            background: #102B46;
            padding: 20px 7%;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .container {
            max-width: 850px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #00000010;
        }

        h2 {
            color: #183B5B;
            margin-bottom: 10px;
        }

        .description {
            color: #64748b;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #CBD5E1;
            border-radius: 7px;
            font-size: 14px;
        }

        textarea {
            resize: vertical;
            min-height: 110px;
        }

        .schedule-info {
            background: #EFF6FF;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            color: #183B5B;
            line-height: 1.7;
            display: none;
        }

        .success {
            background: #DCFCE7;
            color: #166534;
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .error {
            color: #DC2626;
            font-size: 13px;
            margin-top: 6px;
        }

        .button {
            background: #183B5B;
            color: white;
            border: none;
            padding: 13px 25px;
            border-radius: 7px;
            cursor: pointer;
            font-size: 15px;
        }

        .button:hover {
            background: #244866;
        }

        @media(max-width: 600px) {
            .card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<nav>
    <a href="{{ route('dashboard') }}">← Kembali ke Dashboard</a>
</nav>

<div class="container">

    <div class="card">

        <h2>Laporan Perubahan Jadwal Kuliah</h2>

        <p class="description">
            Gunakan formulir ini untuk melaporkan dosen tidak masuk,
            kelas dibatalkan, atau perubahan jadwal kuliah.
            Laporan akan diperiksa oleh Admin.
        </p>

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="success" style="background:#FEE2E2;color:#991B1B;">
                Terdapat kesalahan pada pengisian formulir.
            </div>
        @endif

        <form action="{{ route('schedule-reports.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="schedule_id">Pilih Mata Kuliah dan Kelas</label>

                <select name="schedule_id" id="schedule_id" required>
                    <option value="">-- Pilih Jadwal Kuliah --</option>

                    @foreach($schedules as $schedule)
                        <option
                            value="{{ $schedule->id }}"
                            data-activity="{{ $schedule->activity }}"
                            data-class="{{ $schedule->classRoom?->class_name ?? $schedule->classRoom?->name ?? 'Kelas '.$schedule->class_id }}"
                            data-room="{{ $schedule->room?->room_name ?? '-' }}"
                            data-day="{{ $schedule->day }}"
                            data-start="{{ $schedule->start_time }}"
                            data-end="{{ $schedule->end_time }}"
                            {{ old('schedule_id') == $schedule->id ? 'selected' : '' }}
                        >
                            {{ $schedule->activity }}
                            - Kelas {{ $schedule->class_id }}
                            - {{ $schedule->day }}
                        </option>
                    @endforeach
                </select>

                @error('schedule_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="schedule-info" id="scheduleInfo">
                <strong>Informasi Jadwal</strong>
                <div id="scheduleDetail"></div>
            </div>

            <div class="form-group">
                <label for="report_date">Tanggal Kejadian</label>

                <input
                    type="date"
                    name="report_date"
                    id="report_date"
                    value="{{ old('report_date') }}"
                    min="{{ date('Y-m-d') }}"
                    required
                >

                @error('report_date')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="report_type">Jenis Laporan</label>

                <select name="report_type" id="report_type" required>
                    <option value="">-- Pilih Jenis Laporan --</option>

                    <option value="dosen_tidak_masuk"
                        {{ old('report_type') == 'dosen_tidak_masuk' ? 'selected' : '' }}>
                        Dosen Tidak Masuk
                    </option>

                    <option value="kelas_dibatalkan"
                        {{ old('report_type') == 'kelas_dibatalkan' ? 'selected' : '' }}>
                        Kelas Dibatalkan
                    </option>

                    <option value="perubahan_jadwal"
                        {{ old('report_type') == 'perubahan_jadwal' ? 'selected' : '' }}>
                        Perubahan Jadwal
                    </option>
                </select>

                @error('report_type')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="reason">Alasan atau Keterangan</label>

                <textarea
                    name="reason"
                    id="reason"
                    placeholder="Tuliskan alasan atau keterangan perubahan jadwal..."
                    required
                >{{ old('reason') }}</textarea>

                @error('reason')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="button">
                Kirim Laporan
            </button>

        </form>

    </div>

</div>

<script>
    const scheduleSelect = document.getElementById('schedule_id');
    const scheduleInfo = document.getElementById('scheduleInfo');
    const scheduleDetail = document.getElementById('scheduleDetail');

    function showSchedule() {
        const option = scheduleSelect.options[scheduleSelect.selectedIndex];

        if (!option.value) {
            scheduleInfo.style.display = 'none';
            return;
        }

        scheduleDetail.innerHTML = `
            Mata Kuliah: ${option.dataset.activity}<br>
            Kelas: ${option.dataset.class}<br>
            Ruangan: ${option.dataset.room}<br>
            Hari: ${option.dataset.day}<br>
            Waktu: ${option.dataset.start} - ${option.dataset.end}
        `;

        scheduleInfo.style.display = 'block';
    }

    scheduleSelect.addEventListener('change', showSchedule);

    showSchedule();
</script>

</body>
</html>
