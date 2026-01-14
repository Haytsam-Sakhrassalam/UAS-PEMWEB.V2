<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

class UserDataController extends Controller
{
    public function index(): View
    {
        // Data dummy sesuai mockup (bisa diganti dengan data DB bila dibutuhkan)
        $sample = [
            [
                'name' => 'Alfonso de',
                'id' => '#418230',
                'email' => 'Alfonso.de@gmail.com',
                'phone' => '+621234567890',
                'avg_sleep' => '7.2h',
                'quality' => '85%',
                'status' => 'Active',
                'last_active' => '2024-02-01 14:30',
            ],
            [
                'name' => 'Alfonso de',
                'id' => '#418230',
                'email' => 'Alfonso.de@gmail.com',
                'phone' => '+621234567890',
                'avg_sleep' => '1.2h',
                'quality' => '20%',
                'status' => 'Not Active',
                'last_active' => '2024-02-01 14:30',
            ],
        ];

        $dbUsers = User::orderBy('id', 'desc')->take(5)->get();

        return view('admin.users', [
            'metrics' => [
                'totalUsers' => 4500,
                'activeUsers' => 3500,
                'newUsers' => 500,
                'inactiveUsers' => 500,
            ],
            'sampleRows' => $sample,
            'dbUsers' => $dbUsers,
        ]);
    }
}
