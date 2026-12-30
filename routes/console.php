<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

Artisan::command('app:make-admin {--name=} {--email=} {--password=}', function () {
    $data = [
        'name' => $this->option('name') ?: text('Name', required: true),
        'email' => $this->option('email') ?: text('Email', required: true),
        'password' => $this->option('password') ?: password('Password (at least 10 characters)', required: true),
    ];

    $validator = Validator::make($data, ['name' => 'required|max:100', 'email' => 'required|email', 'password' => 'required|min:10']);

    if ($validator->fails()) {
        foreach ($validator->errors()->all() as $error) {
            $this->error($error);
        }

        return 1;
    }

    User::updateOrCreate(['email' => $data['email']], [...$data, 'role' => 'admin', 'is_active' => true]);
    $this->info('Administrator ready. Sign in at /admin');

    return 0;
})->purpose('Create or reset an administrator account');
