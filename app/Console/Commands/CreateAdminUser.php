<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateAdminUser extends Command
{
    protected $signature = 'app:create-admin-user {--name=} {--email=} {--password=}';

    protected $description = 'Create an admin user interactively or with options';

    public function handle(): int
    {
        $this->info('Creating admin user...');

        $name = $this->option('name') ?? $this->ask('Admin name');
        $email = $this->option('email') ?? $this->ask('Admin email');
        $password = $this->option('password') ?? $this->secret('Admin password');

        $validator = Validator::make(compact('name', 'email', 'password'), [
            'name' => 'required|string|min:2|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return 1;
        }

        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'status' => 'active',
        ]);

        if (! $user->hasRole('admin')) {
            $user->assignRole('admin');
        }

        $this->info("Admin user '{$name}' created successfully!");

        return 0;
    }
}
