<?php

namespace App\Console\Commands;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Console\Command;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

class CreateAdmin extends Command
{
    protected $signature = 'users:create-admin {--name=} {--email=} {--password=}';

    protected $description = 'Create an admin account for the admin panel (/admin). Further users are added in the panel.';

    public function handle(): int
    {
        $name = $this->option('name') ?: text('Name', required: true);
        $email = $this->option('email') ?: text('Email', required: true, validate: fn ($value) => filter_var($value, FILTER_VALIDATE_EMAIL) ? null : 'Enter a valid email.');
        $password = $this->option('password') ?: password('Password (at least 10 characters)', required: true, validate: fn ($value) => strlen($value) >= 10 ? null : 'Use at least 10 characters.');

        if (User::query()->where('email', $email)->exists()) {
            $this->error("A user with {$email} already exists.");

            return self::FAILURE;
        }

        User::query()->create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => Role::Admin,
            'is_active' => true,
        ]);

        $this->info("Admin {$email} created. Sign in at ".url('/admin'));

        return self::SUCCESS;
    }
}
