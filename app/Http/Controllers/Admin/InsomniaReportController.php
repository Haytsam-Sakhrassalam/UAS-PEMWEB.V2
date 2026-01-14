<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InsomniaReportController extends Controller
{
    public function index(Request $request): View
    {
        $period = strtolower((string) $request->query('period', 'weekly'));
        if (!in_array($period, ['daily', 'weekly', 'monthly'], true)) {
            $period = 'weekly';
        }

        $metricsMap = [
            'daily' => [
                'totalUsers' => 5500,
                'insomniaCases' => 700,
                'timeToSleep' => '110 min',
                'avgSleepTime' => '5.5 h',
            ],
            'weekly' => [
                'totalUsers' => 4500,
                'insomniaCases' => 900,
                'timeToSleep' => '90 min',
                'avgSleepTime' => '5.2 h',
            ],
            'monthly' => [
                'totalUsers' => 3800,
                'insomniaCases' => 800,
                'timeToSleep' => '140 min',
                'avgSleepTime' => '5.0 h',
            ],
        ];

        $chart = [
            'labels' => ['22.00', '23.00', '00.00', '01.00', '02.00', '03.00'],
            'data' => [1200, 600, 1000, 2000, 1800, 1000],
            'dateLabel' => $period === 'monthly' ? 'Agustus 2023' : ($period === 'daily' ? '11 Agustus 2023' : '12 Agustus - 18 Agustus 2023'),
        ];

        $alerts = [
            [
                'date' => '11 Agustus 2023',
                'user_id' => '#112389',
                'avg_duration' => '2 jam 10 menit',
                'avg_time_to_sleep' => '01 jam 30 menit',
            ],
            [
                'date' => '10 Agustus 2023',
                'user_id' => '#118250',
                'avg_duration' => '3 jam 05 menit',
                'avg_time_to_sleep' => '01 jam 15 menit',
            ],
            [
                'date' => '09 Agustus 2023',
                'user_id' => '#118243',
                'avg_duration' => '2 jam 40 menit',
                'avg_time_to_sleep' => '01 jam 20 menit',
            ],
        ];

        return view('admin.insomnia', [
            'period' => $period,
            'metrics' => $metricsMap[$period],
            'chart' => $chart,
            'alerts' => $alerts,
        ]);
    }
}
