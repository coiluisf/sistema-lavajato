<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            PermissionSeeder::class,
        ]);

        $adminExists = User::where('email', 'admin@localhost')->exists();
        if (! $adminExists) {
            $admin = User::create([
                'name' => 'Admin',
                'email' => 'admin@localhost',
                'password' => bcrypt('password'),
                'status' => 'active',
            ]);
            $admin->assignRole('admin');
        }

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
