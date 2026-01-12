<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index()
    {
        // Mengambil semua data activity log
        $activityLogs = ActivityLog::all();

        return response()->json($activityLogs);
    }
}
