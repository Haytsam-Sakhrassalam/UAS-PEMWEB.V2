<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JournalController extends Controller
{
    public function index(Request $request): View
    {
        $period = strtolower((string) $request->query('period', 'daily'));
        if (!in_array($period, ['daily', 'weekly', 'monthly'], true)) {
            $period = 'daily';
        }

        // Dummy left cards (ringkasan)
        $cards = [
            [
                'date' => '13 Agustus 2023',
                'avg_duration' => '7 jam 12 menit',
                'avg_quality' => '85%',
                'avg_time_sleep' => '00:32',
            ],
            [
                'date' => '12 Agustus 2023',
                'avg_duration' => '6 jam 45 menit',
                'avg_quality' => '78%',
                'avg_time_sleep' => '00:41',
            ],
            [
                'date' => '11 Agustus 2023',
                'avg_duration' => '7 jam 05 menit',
                'avg_quality' => '82%',
                'avg_time_sleep' => '00:36',
            ],
        ];

        // Dummy chart data
        $chart = [
            'title' => 'Users',
            'labels' => [],
            'data' => [],
            'type' => 'line',
        ];

        if ($period === 'daily') {
            $chart['type'] = 'line';
            $chart['labels'] = ['0', '1', '2', '3', '4', '5', '6'];
            $chart['data'] = [0, 900, 100, 700, 200, 600, 2500];
            $chart['dateLabel'] = '13 Agustus 2023';
        } elseif ($period === 'weekly') {
            $chart['type'] = 'bar';
            $chart['labels'] = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
            $chart['data'] = [5, 7, 4, 8, 6, 6, 4];
            $chart['dateLabel'] = '1 Jan - 7 Jan 2023';
        } else {
            $chart['type'] = 'bar';
            $chart['labels'] = ['Week 1', 'Week 2', 'Week 3', 'Week 4'];
            $chart['data'] = [5, 4, 7, 7];
            $chart['dateLabel'] = 'Jan 2023';
        }

        return view('admin.journal', [
            'period' => $period,
            'cards' => $cards,
            'chart' => $chart,
        ]);
    }
}
