
<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\RoomRequestController;
use App\Http\Controllers\ScheduleReportController;
use App\Http\Controllers\Admin\ScheduleReportController as AdminScheduleReportController;
use App\Http\Controllers\Admin\RoomRequestController as AdminRoomRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    if (!auth()->check()) {
        return redirect()->route('login');
    }

    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('dashboard');

})->name('home');


Route::get('/dashboard', function () {

    abort_unless(
        in_array(auth()->user()->role, ['dosen', 'mahasiswa']),
        403
    );

    return view('dashboard');

})->middleware(['auth', 'verified'])->name('dashboard');


Route::get('/admin/dashboard', function () {

    abort_unless(auth()->user()->role === 'admin', 403);

    return view('admin.dashboard');

})->middleware(['auth', 'verified'])->name('admin.dashboard');


Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');


    Route::get('/pengajuan-ruangan', [RoomRequestController::class, 'create'])
        ->name('room-requests.create');

    Route::post('/pengajuan-ruangan', [RoomRequestController::class, 'store'])
        ->name('room-requests.store');


    Route::get('/riwayat-pengajuan', [RoomRequestController::class, 'history'])
        ->name('room-requests.history');


    Route::get('/admin/pengajuan-peminjaman', [
        AdminRoomRequestController::class,
        'index'
    ])->name('admin.room-requests.index');


    Route::post('/admin/pengajuan-peminjaman/{id}/status', [
        AdminRoomRequestController::class,
        'updateStatus'
    ])->name('admin.room-requests.update-status');


    Route::get('/laporan-perubahan-jadwal', [ScheduleReportController::class, 'create'])
        ->name('schedule-reports.create');

    Route::post('/laporan-perubahan-jadwal', [ScheduleReportController::class, 'store'])
        ->name('schedule-reports.store');


    Route::get('/admin/laporan-perubahan-jadwal', function () {

        abort_unless(auth()->user()->role === 'admin', 403);

        return app(AdminScheduleReportController::class)->index();

    })->name('admin.schedule-reports.index');


    Route::post('/admin/laporan-perubahan-jadwal/{id}/status', [
        AdminScheduleReportController::class,
        'updateStatus'
    ])->name('admin.schedule-reports.update-status');

});


Route::get('/ruangan', [RoomController::class, 'index'])
    ->name('rooms.index');


Route::get('/cari-ruangan', [RoomController::class, 'search'])
    ->name('rooms.search');


Route::get('/jadwal', [ScheduleController::class, 'index'])
    ->name('schedules.index');


require __DIR__.'/auth.php';
