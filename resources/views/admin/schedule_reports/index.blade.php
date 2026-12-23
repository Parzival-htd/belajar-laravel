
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

        .navbar {
            background: #102B46;
            color: white;
            padding: 20px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar a {
            color: white;
            text-decoration: none;
        }

        .container {
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 20px;
        }

        h1 {
            color: #183B5B;
            margin-bottom: 10px;
        }

        .description {
            color: #64748b;
            margin-bottom: 25px;
        }

        .report-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px #00000010;
        }

        .report-card h3 {
            color: #183B5B;
            margin-bottom: 15px;
        }

        .report-card p {
            margin-bottom: 10px;
            line-height: 1.5;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 13px;
        }

        .status-menunggu {
            background: #fff3cd;
            color: #856404;
        }

        .status-disetujui {
            background: #d1fae5;
            color: #065f46;
        }

        .status-ditolak {
            background: #fee2e2;
            color: #991b1b;
        }

        .review-section {
            border-top: 1px solid #e2e8f0;
            margin-top: 20px;
            padding-top: 20px;
        }

        .review-section label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .review-section textarea {
            width: 100%;
            min-height: 85px;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            resize: vertical;
            margin-bottom: 15px;
        }

        .button-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            border: none;
            padding: 11px 18px;
            border-radius: 7px;
            color: white;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-approve {
            background: #15803d;
        }

        .btn-reject {
            background: #dc2626;
        }

        .btn:hover {
            opacity: 0.85;
        }

        .admin-note {
            background: #f1f5f9;
            padding: 12px;
            border-radius: 8px;
            margin-top: 15px;
        }

        .success {
            background: #d1fae5;
            color: #065f46;
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .empty {
            background: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            color: #64748b;
        }

        @media(max-width: 600px) {
            .navbar {
                padding: 18px;
                gap: 10px;
                flex-wrap: wrap;
            }

            .report-card {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <h2>RuangKelas | Admin</h2>

        <a href="{{ route('admin.dashboard') }}">
            ← Kembali ke Dashboard
        </a>
    </nav>

    <main class="container">

        <h1>Laporan Perubahan Jadwal</h1>

        <p class="description">
            Periksa laporan perubahan jadwal yang dikirim oleh pengguna.
        </p>

        @if (session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @forelse ($reports as $report)

            <div class="report-card">

                <h3>
                    {{ $report->schedule->activity ?? 'Jadwal tidak tersedia' }}
                </h3>

                <p>
                    <strong>Nama Pelapor:</strong>
                    {{ $report->user->name ?? '-' }}
                </p>

                <p>
                    <strong>Ruangan:</strong>
                    {{ $report->schedule->room->room_name ?? '-' }}
                </p>

                <p>
                    <strong>Kelas:</strong>
                    {{ $report->schedule->classRoom->name ?? 'Kelas ' . ($report->schedule->class_id ?? '-') }}
                </p>

                <p>
                    <strong>Hari:</strong>
                    {{ $report->schedule->day ?? '-' }}
                </p>

                <p>
                    <strong>Tanggal Laporan:</strong>
                    {{ $report->report_date->format('d-m-Y') }}
                </p>

                <p>
                    <strong>Jenis Laporan:</strong>
                    {{ str_replace('_', ' ', ucfirst($report->report_type)) }}
                </p>

                <p>
                    <strong>Alasan:</strong>
                    {{ $report->reason }}
                </p>

                <p>
                    <strong>Status:</strong>

                    <span class="status status-{{ $report->status }}">
                        {{ ucfirst($report->status) }}
                    </span>
                </p>

                @if ($report->status === 'menunggu')

                    <div class="review-section">

                        <form method="POST"
                              action="{{ route('admin.schedule-reports.update-status', $report->id) }}">

                            @csrf

                            <label for="admin_note_{{ $report->id }}">
                                Catatan Admin
                            </label>

                            <textarea
                                id="admin_note_{{ $report->id }}"
                                name="admin_note"
                                placeholder="Tuliskan catatan jika diperlukan...">{{ old('admin_note') }}</textarea>

                            <div class="button-group">

                                <button
                                    type="submit"
                                    name="status"
                                    value="disetujui"
                                    class="btn btn-approve"
                                    onclick="return confirm('Apakah Anda yakin ingin menyetujui laporan ini?')">
                                    Setujui
                                </button>

                                <button
                                    type="submit"
                                    name="status"
                                    value="ditolak"
                                    class="btn btn-reject"
                                    onclick="return confirm('Apakah Anda yakin ingin menolak laporan ini?')">
                                    Tolak
                                </button>

                            </div>

                        </form>

                    </div>

                @else

                    <div class="admin-note">
                        <strong>Catatan Admin:</strong>
                        <p>
                            {{ $report->admin_note ?: 'Tidak ada catatan.' }}
                        </p>

                        @if ($report->reviewed_at)
                            <small>
                                Diproses pada:
                                {{ $report->reviewed_at->format('d-m-Y H:i') }}
                            </small>
                        @endif
                    </div>

                @endif

            </div>

        @empty

            <div class="empty">
                <h3>Belum Ada Laporan</h3>
                <p>Belum ada laporan perubahan jadwal yang dikirim oleh pengguna.</p>
            </div>

        @endforelse

    </main>

</body>
</html>
