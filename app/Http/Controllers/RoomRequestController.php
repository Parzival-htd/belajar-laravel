<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class RoomRequestController extends Controller
{
    public function create()
    {
        $rooms = Room::where('status', 'aktif')
            ->orderBy('room_name')
            ->get();

        return view('room_requests.create', compact('rooms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'request_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'purpose' => 'required|string|max:1000',
        ]);

        $date = $validated['request_date'];
        $startTime = $validated['start_time'];
        $endTime = $validated['end_time'];

        $dayNumber = Carbon::parse($date)->dayOfWeekIso;

        $days = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        ];

        $day = $days[$dayNumber];

        $room = Room::where('id', $validated['room_id'])
            ->where('status', 'aktif')
            ->firstOrFail();

        $scheduleConflict = $room->schedules()
            ->where(function ($query) use ($date, $day) {
                $query->whereDate('schedule_date', $date)
                    ->orWhere('day', $day);
            })
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime)
            ->exists();

        $requestConflict = RoomRequest::where('room_id', $room->id)
            ->where('request_date', $date)
            ->where('status', 'disetujui')
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime)
            ->exists();

        if ($scheduleConflict || $requestConflict) {
            return back()
                ->withInput()
                ->withErrors([
                    'room_id' => 'Ruangan sudah digunakan pada tanggal dan waktu tersebut. Silakan pilih waktu atau ruangan lain.',
                ]);
        }

        RoomRequest::create([
            'user_id' => Auth::id(),
            'room_id' => $room->id,
            'request_date' => $date,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'purpose' => $validated['purpose'],
            'status' => 'menunggu',
        ]);

        return redirect()
            ->route('room-requests.create')
            ->with('success', 'Pengajuan peminjaman ruangan berhasil dikirim. Silakan menunggu persetujuan admin.');
    }

    public function history()
    {
        $requests = RoomRequest::with('room')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('room_requests.history', compact('requests'));
    }
}
