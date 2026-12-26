<?php

namespace App\Console\Commands;

use App\Models\Auth\Role\Role;
use App\Models\Auth\User\User;
use Illuminate\Console\Command;

class MakeAdmin extends Command
{
    protected $signature = 'app:make-admin {email}';

    protected $description = 'Give an existing user the admin role';

    public function handle(): int
    {
        $user = User::whereEmailIs($this->argument('email'))->first();

        if (! $user) {
            $this->components->error("No user with the address {$this->argument('email')}.");

            return self::FAILURE;
        }

        if ($user->hasRole('admin')) {
            $this->components->info("{$user->email} is already an admin.");

            return self::SUCCESS;
        }

        $user->roles()->attach(Role::firstOrCreate(['name' => 'admin']));

        $this->components->info("{$user->email} is now an admin.");

        return self::SUCCESS;
    }
}
