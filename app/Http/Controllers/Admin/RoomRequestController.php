<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RoomRequest;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RoomRequestController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $requests = RoomRequest::with(['user', 'room'])
            ->latest()
            ->get();

        return view('admin.room_requests.index', compact('requests'));
    }

    public function updateStatus(Request $request, $id)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $validated = $request->validate([
            'status' => 'required|in:disetujui,ditolak',
            'admin_note' => 'nullable|string|max:1000',
        ]);

        $roomRequest = RoomRequest::with('room')->findOrFail($id);

        if ($roomRequest->status !== 'menunggu') {
            return back()->withErrors([
                'status' => 'Pengajuan ini sudah pernah diproses.'
            ]);
        }

        if ($validated['status'] === 'disetujui') {

            $date = $roomRequest->request_date->format('Y-m-d');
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

            $scheduleConflict = $roomRequest->room->schedules()
                ->where(function ($query) use ($date, $day) {
                    $query->whereDate('schedule_date', $date)
                        ->orWhere('day', $day);
                })
                ->where('start_time', '<', $roomRequest->end_time)
                ->where('end_time', '>', $roomRequest->start_time)
                ->exists();

            $requestConflict = RoomRequest::where('room_id', $roomRequest->room_id)
                ->where('id', '!=', $roomRequest->id)
                ->where('request_date', $date)
                ->where('status', 'disetujui')
                ->where('start_time', '<', $roomRequest->end_time)
                ->where('end_time', '>', $roomRequest->start_time)
                ->exists();

            if ($scheduleConflict || $requestConflict) {
                return back()->withErrors([
                    'status' => 'Pengajuan tidak dapat disetujui karena jadwal ruangan bertabrakan.'
                ]);
            }
        }

        $roomRequest->update([
            'status' => $validated['status'],
            'admin_note' => $validated['admin_note'],
            'reviewed_at' => now(),
        ]);

        return redirect()
            ->route('admin.room-requests.index')
            ->with(
                'success',
                'Pengajuan berhasil ' .
                ($validated['status'] === 'disetujui'
                    ? 'disetujui.'
                    : 'ditolak.')
            );
    }
}
