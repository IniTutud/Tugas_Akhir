<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AttendanceLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LogController extends Controller
{
    public function index(Request $request): View
    {
        $query = AttendanceLog::with('student')->latest();

        if ($request->filled('date')) {
            $query->whereDate('attendance_date', $request->date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('class_level')) {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('class_level', $request->class_level);
            });
        }

        if ($request->filled('major')) {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('major', $request->major);
            });
        }

        $logs = $query->paginate(10)->withQueryString();

        return view('admin.logs.index', compact('logs'));
    }
}