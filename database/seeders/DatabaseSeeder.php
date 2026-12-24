<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@minha.test'],
            [
                'name' => 'مدير منحة',
                'password' => 'password',
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        $this->call(ScholarshipSeeder::class);
        $this->call(JobSeeder::class);
    }
}
