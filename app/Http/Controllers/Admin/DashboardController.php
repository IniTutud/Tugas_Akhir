<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\AttendanceLog;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalStudents = Student::count();

        $totalLogs = AttendanceLog::count();

        $totalPresentToday = AttendanceLog::whereDate('attendance_date', now()->toDateString())
            ->where('status', 'Hadir')
            ->count();

        $totalRejectedToday = AttendanceLog::whereDate('attendance_date', now()->toDateString())
            ->where('status', 'like', '%Ditolak%')
            ->count();

        $alreadyProcessedToday = $totalPresentToday + $totalRejectedToday;
        $notYetAttendanceToday = max($totalStudents - $alreadyProcessedToday, 0);

        $recentLogs = AttendanceLog::with('student')
            ->latest()
            ->limit(3)
            ->get();

        return view('admin.dashboard', compact(
            'totalStudents',
            'totalLogs',
            'totalPresentToday',
            'totalRejectedToday',
            'notYetAttendanceToday',
            'recentLogs'
        ));
    }
}