<?php

namespace Kdev203\UniversalAdmin\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateAdminCommand extends Command
{
    protected $signature = 'universal-admin:create-admin
                            {--name= : Admin ka naam}
                            {--email= : Admin ka email}
                            {--password= : Admin ka password (min 8 characters)}';

    protected $description = 'Create an admin user for Universal Admin';

    public function handle(): int
    {
        $model = config('auth.providers.users.model');
        $table = (new $model)->getTable();

        $data = [
            'name' => $this->option('name') ?: $this->ask('Name', 'Admin'),
            'email' => $this->option('email') ?: $this->ask('Email'),
            'password' => $this->option('password') ?: $this->secret('Password (min 8 characters)'),
        ];

        $validator = Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', "unique:{$table},email"],
            'password' => ['required', 'string', 'min:8'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $model::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        $this->info("Admin created: {$data['email']}");
        $this->line('Login URL: ' . url(config('universal-admin.route_prefix') . '/login'));

        return self::SUCCESS;
    }
}