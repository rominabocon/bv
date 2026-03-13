<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateUserCommand extends Command
{
    protected $signature = 'tip:create-user
        {email : The email address for the new user}
        {--name= : The display name (defaults to email prefix)}
        {--role=viewer : The role: admin or viewer}
        {--password= : The password (will be prompted if omitted)}';

    protected $description = 'Create a new TIP user account (admin or viewer)';

    public function handle(): int
    {
        $email = $this->argument('email');
        $role = $this->option('role');
        $name = $this->option('name') ?? explode('@', $email)[0];

        if (!in_array($role, ['admin', 'viewer'], true)) {
            $this->error("Role must be 'admin' or 'viewer'.");

            return self::FAILURE;
        }

        if (User::query()->where('email', $email)->exists()) {
            $this->error("A user with email {$email} already exists.");

            return self::FAILURE;
        }

        $password = $this->option('password') ?? $this->secret('Enter a password for the new user');

        if (!$password) {
            $this->error('Password is required.');

            return self::FAILURE;
        }

        $user = User::query()->create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => $role,
        ]);

        $this->info("User created successfully:");
        $this->table(
            ['Name', 'Email', 'Role'],
            [[$user->name, $user->email, $user->role]]
        );

        return self::SUCCESS;
    }
}
