<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Spatie\Activitylog\Models\Activity;

class DashboardController extends Controller
{
    public function index()
    {
        $recentActivity = Activity::latest()
            ->limit(10)
            ->get();

        return view('admin.dashboard', [
            'recentActivity' => $recentActivity,
        ]);
    }
}
