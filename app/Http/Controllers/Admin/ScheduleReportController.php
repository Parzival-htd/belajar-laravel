<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ScheduleReport;
use Illuminate\Http\Request;

class ScheduleReportController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $reports = ScheduleReport::with([
            'user',
            'schedule.room',
            'schedule.classRoom'
        ])
        ->latest()
        ->get();

        return view('admin.schedule_reports.index', compact('reports'));
    }

    public function updateStatus(Request $request, $id)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $request->validate([
            'status' => 'required|in:disetujui,ditolak',
            'admin_note' => 'nullable|string|max:1000',
        ]);

        $report = ScheduleReport::findOrFail($id);

        if ($report->status !== 'menunggu') {
            return back()->withErrors([
                'status' => 'Laporan ini sudah pernah diproses.'
            ]);
        }

        $report->update([
            'status' => $request->status,
            'admin_note' => $request->admin_note,
            'reviewed_at' => now(),
        ]);

        return redirect()
            ->route('admin.schedule-reports.index')
            ->with(
                'success',
                'Laporan berhasil ' .
                ($request->status === 'disetujui'
                    ? 'disetujui.'
                    : 'ditolak.')
            );
    }
}
