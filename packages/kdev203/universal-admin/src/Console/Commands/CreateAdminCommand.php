<?php

namespace Kdev203\UniversalAdmin\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Kdev203\UniversalAdmin\Support\PermissionRegistry;

class CreateAdminCommand extends Command
{
    protected $signature = 'universal-admin:create-admin
                            {--name= : Admin ka naam}
                            {--email= : Admin ka email}
                            {--password= : Admin ka password (min 8 characters)}';

    protected $description = 'Create a Super Admin user (or promote an existing user)';

    public function handle(): int
    {
        $model = config('auth.providers.users.model');

        if (! method_exists($model, 'assignRole')) {
            $this->error("Add the Spatie HasRoles trait to {$model} first.");

            return self::FAILURE;
        }

        PermissionRegistry::sync();
        $roleName = config('universal-admin.super_admin_role');

        $email = $this->option('email') ?: $this->ask('Email');
        $existing = $model::where('email', $email)->first();

        if ($existing) {
            if (! $this->confirm("User {$email} already exists. Make them {$roleName}?", true)) {
                return self::SUCCESS;
            }

            $existing->assignRole($roleName);
            $this->info("{$email} is now {$roleName}.");

            return self::SUCCESS;
        }

        $data = [
            'name' => $this->option('name') ?: $this->ask('Name', 'Admin'),
            'email' => $email,
            'password' => $this->option('password') ?: $this->secret('Password (min 8 characters)'),
        ];

        $validator = Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = $model::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        $user->assignRole($roleName);

        $this->info("{$roleName} created: {$data['email']}");
        $this->line('Login URL: ' . url(config('universal-admin.route_prefix') . '/login'));

        return self::SUCCESS;
    }
}