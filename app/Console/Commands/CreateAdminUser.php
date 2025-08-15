<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    protected $signature = 'app:create-admin';
    protected $description = 'Create a new admin user';

    public function handle()
    {
        $name = $this->ask('Enter the name');
        $username = $this->ask('Enter the username'); // Meminta username
        $email = $this->ask('Enter the email');
        $password = $this->secret('Enter a password');

        User::create([
            'name' => $name,
            'username' => $username, // Menyimpan username
            'email' => $email,
            'password' => Hash::make($password), // Password di-hash secara otomatis
        ]);

        $this->info('Admin user created successfully!');
        return 0;
    }
}