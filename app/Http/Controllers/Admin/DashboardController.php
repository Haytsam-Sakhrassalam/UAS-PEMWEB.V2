<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // Dummy data agar chart tampak seperti mockup Figma
        $daily = [12, 9, 14, 7, 11, 6, 10];
        $weekly = [40, 55, 48, 62];
        $monthly = [50, 42, 70, 65, 58, 77, 69, 74, 60, 66, 72, 80];

        return view('admin.dashboard', [
            'metrics' => [
                'totalUsers' => 4500,
                'femaleUsers' => 2000,
                'maleUsers' => 2500,
                'avgTime' => 154.25,
            ],
            'charts' => [
                'daily' => $daily,
                'weekly' => $weekly,
                'monthly' => $monthly,
                'avgSleepFemale' => [2.2, 2.1, 2.0, 2.3, 2.6, 2.4, 2.7],
                'avgSleepMale' => [1.7, 1.8, 1.9, 1.6, 2.1, 2.0, 2.3],
                'avgSleepLabels' => ['Jan 01', 'Jan 02', 'Jan 03', 'Jan 04', 'Jan 05', 'Jan 06', 'Jan 07'],
            ],
        ]);
    }
}
