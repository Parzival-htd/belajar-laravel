<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\ClassRoom;

class ScheduleController extends Controller
{
    public function index()
    {
        $classes = ClassRoom::with([
            'schedules.room'
        ])->orderBy('class_name')->get();

        $days = [
            'Senin',
            'Selasa',
            'Rabu',
            'Kamis',
            'Jumat',
            'Sabtu'
        ];

        foreach ($classes as $class) {
            $class->schedules = $class->schedules
                ->sortBy(function ($schedule) use ($days) {
                    return [
                        array_search($schedule->day, $days),
                        $schedule->start_time
                    ];
                })->values();
        }

        return view('schedules.index', compact('classes'));
    }
}
