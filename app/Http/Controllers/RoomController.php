<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::where('status', 'aktif')
            ->latest()
            ->get();

        return view('rooms.index', compact('rooms'));
    }

    public function search(Request $request)
    {
        if (
            !$request->filled('date') ||
            !$request->filled('start_time') ||
            !$request->filled('end_time')
        ) {
            return view('rooms.search');
        }

        $request->validate([
            'date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        $date = $request->date;
        $startTime = $request->start_time;
        $endTime = $request->end_time;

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

        $rooms = Room::where('status', 'aktif')
            ->whereDoesntHave('schedules', function ($query) use (
                $date,
                $day,
                $startTime,
                $endTime
            ) {
                $query->where(function ($q) use ($date, $day) {
                    $q->whereDate('schedule_date', $date)
                      ->orWhere('day', $day);
                })

                ->where('start_time', '<', $endTime)
                ->where('end_time', '>', $startTime)

                ->whereDoesntHave('scheduleReports', function ($reportQuery) use ($date) {
                    $reportQuery
                        ->whereDate('report_date', $date)
                        ->where('status', 'disetujui');
                });
            })

            ->whereDoesntHave('roomRequests', function ($query) use (
                $date,
                $startTime,
                $endTime
            ) {
                $query->where('request_date', $date)
                    ->where('status', 'disetujui')
                    ->where('start_time', '<', $endTime)
                    ->where('end_time', '>', $startTime);
            })

            ->get();

        return view('rooms.search', compact(
            'rooms',
            'date',
            'startTime',
            'endTime'
        ));
    }
}
