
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
            background: #F4F7FB;
            color: #263445;
        }

        .container {
            max-width: 1200px;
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

        .alert {
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        .success {
            background: #d1fae5;
            color: #065f46;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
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
            min-width: 950px;
        }

        th, td {
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: top;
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
            padding: 6px 10px;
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

        textarea {
            width: 180px;
            padding: 9px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            resize: vertical;
            margin-bottom: 8px;
        }

        .btn {
            border: none;
            padding: 9px 12px;
            border-radius: 6px;
            color: white;
            cursor: pointer;
            margin: 2px;
        }

        .approve {
            background: #16a34a;
        }

        .reject {
            background: #dc3545;
        }

        .processed {
            color: #64748b;
            font-size: 13px;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #64748b;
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
        <h2>Pengajuan Peminjaman Ruangan</h2>

        <a href="{{ route('admin.dashboard') }}" class="back">
            Kembali ke Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="table-wrapper">

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pengguna</th>
                    <th>Ruangan</th>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Keperluan</th>
                    <th>Status</th>
                    <th>Catatan Admin</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($requests as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>
                            {{ $item->user->name ?? 'Pengguna tidak ditemukan' }}
                        </td>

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

                        <td>
                            {{ $item->purpose }}
                        </td>

                        <td>
                            <span class="status {{ $item->status }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>

                        <td>
                            {{ $item->admin_note ?? '-' }}
                        </td>

                        <td>
                            @if($item->status === 'menunggu')

                                <form
                                    action="{{ route('admin.room-requests.update-status', $item->id) }}"
                                    method="POST"
                                >
                                    @csrf

                                    <textarea
                                        name="admin_note"
                                        placeholder="Catatan Admin (opsional)"
                                    ></textarea>

                                    <button
                                        type="submit"
                                        name="status"
                                        value="disetujui"
                                        class="btn approve"
                                        onclick="return confirm('Apakah kamu yakin ingin menyetujui pengajuan ini?')"
                                    >
                                        Setujui
                                    </button>

                                    <button
                                        type="submit"
                                        name="status"
                                        value="ditolak"
                                        class="btn reject"
                                        onclick="return confirm('Apakah kamu yakin ingin menolak pengajuan ini?')"
                                    >
                                        Tolak
                                    </button>
                                </form>

                            @else

                                <span class="processed">
                                    Sudah diproses
                                    @if($item->reviewed_at)
                                        <br>
                                        {{ $item->reviewed_at->format('d-m-Y H:i') }}
                                    @endif
                                </span>

                            @endif
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="9" class="empty">
                            Belum ada pengajuan peminjaman ruangan.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

    </div>

</div>

</body>
</html>

