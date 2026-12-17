<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DemoSeeder::class,
            FaqSeeder::class,
        ]);

        User::updateOrCreate(
            ['email' => 'admin@taskuy.test'],
            [
                'name' => 'TasKuy Admin',
                'password' => bcrypt('AdminTaskuy123!'),
                'is_admin' => true,
                'is_active' => true,
                'is_verified' => true,
                'email_verified_at' => now(),
            ],
        );
    }
}
