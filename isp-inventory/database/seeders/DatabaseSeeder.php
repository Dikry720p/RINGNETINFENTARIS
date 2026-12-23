<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@isp-local.test'],
            [
                'name' => 'Administrator ISP',
                'password' => Hash::make('AdminISP123!'),
                'email_verified_at' => now(),
            ]
        );
    }
}
