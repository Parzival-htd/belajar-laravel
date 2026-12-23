<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\ScheduleReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScheduleReportController extends Controller
{
    public function create()
    {
        $schedules = Schedule::with(['room', 'classRoom'])
            ->orderBy('day')
            ->orderBy('start_time')
            ->get();

        return view('schedule_reports.create', compact('schedules'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'schedule_id' => 'required|exists:schedules,id',
            'report_date' => 'required|date|after_or_equal:today',
            'report_type' => 'required|in:dosen_tidak_masuk,kelas_dibatalkan,perubahan_jadwal',
            'reason' => 'required|string|min:5|max:1000',
        ]);

        $schedule = Schedule::findOrFail($request->schedule_id);

        $reportDay = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu',
        ];

        $day = $reportDay[
            date('l', strtotime($request->report_date))
        ];

        if ($schedule->day !== $day) {
            return back()
                ->withErrors([
                    'report_date' => 'Tanggal laporan tidak sesuai dengan hari jadwal kuliah.'
                ])
                ->withInput();
        }

        ScheduleReport::create([
            'schedule_id' => $schedule->id,
            'user_id' => Auth::id(),
            'report_date' => $request->report_date,
            'report_type' => $request->report_type,
            'reason' => $request->reason,
            'status' => 'menunggu',
        ]);

        return redirect()
            ->route('schedule-reports.create')
            ->with('success', 'Laporan perubahan jadwal berhasil dikirim.');
    }
}

