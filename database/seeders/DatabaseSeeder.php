<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Crypt;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@sleepypanda.com'],
            [
                'hashed_password' => Crypt::encryptString('123456789'),
                'reset_token' => null,
            ]
        );
    }
}
