
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pengajuan - RuangKelas</title>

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

        .container {
            max-width: 1150px;
            margin: auto;
            padding: 30px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        .header h2 {
            color: #102B46;
        }

        .back {
            background: #102B46;
            color: white;
            padding: 11px 18px;
            border-radius: 7px;
            text-decoration: none;
        }

        .table-wrapper {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px #00000010;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }

        th {
            background: #102B46;
            color: white;
        }

        tr:hover {
            background: #f8fafc;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .menunggu {
            background: #fef3c7;
            color: #92400e;
        }

        .disetujui {
            background: #d1fae5;
            color: #065f46;
        }

        .ditolak {
            background: #fee2e2;
            color: #991b1b;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #64748b;
        }

        .note {
            max-width: 200px;
            white-space: normal;
        }

        @media (max-width: 700px) {
            .container {
                padding: 15px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h2>Riwayat Pengajuan Peminjaman</h2>

        <a href="{{ route('dashboard') }}" class="back">
            Kembali ke Dashboard
        </a>
    </div>

    <div class="table-wrapper">

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Ruangan</th>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Keperluan</th>
                    <th>Status</th>
                    <th>Catatan Admin</th>
                </tr>
            </thead>

            <tbody>

                @forelse($requests as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>
                            {{ $item->room->room_name ?? 'Ruangan tidak ditemukan' }}
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($item->request_date)->format('d-m-Y') }}
                        </td>

                        <td>
                            {{ substr($item->start_time, 0, 5) }}
                            -
                            {{ substr($item->end_time, 0, 5) }}
                        </td>

                        <td>{{ $item->purpose }}</td>

                        <td>
                            <span class="status {{ $item->status }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>

                        <td class="note">
                            {{ $item->admin_note ?? '-' }}
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="empty">
                            Kamu belum memiliki riwayat pengajuan peminjaman.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

    </div>

</div>

</body>
</html>
