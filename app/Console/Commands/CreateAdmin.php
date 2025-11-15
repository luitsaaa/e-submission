<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create';
    protected $description = 'Create a new admin/dosen account';

    public function handle()
    {
        $this->info('📝 Create New Admin/Dosen Account');
        $this->line('');

        $name = $this->ask('Nama Lengkap');
        $email = $this->ask('Email');
        
        // Check if email exists
        if (User::where('email', $email)->exists()) {
            $this->error('❌ Email sudah terdaftar!');
            return 1;
        }

        $password = $this->secret('Password (min 8 karakter)');
        $password_confirmation = $this->secret('Konfirmasi Password');

        if ($password !== $password_confirmation) {
            $this->error('❌ Password tidak cocok!');
            return 1;
        }

        if (strlen($password) < 8) {
            $this->error('❌ Password minimal 8 karakter!');
            return 1;
        }

        $phone = $this->ask('No. Telepon (optional)', '');

        // Create admin
        $admin = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'admin',
            'phone' => $phone ?: null,
        ]);

        $this->info('');
        $this->info('✅ Admin berhasil dibuat!');
        $this->table(
            ['Field', 'Value'],
            [
                ['ID', $admin->id],
                ['Name', $admin->name],
                ['Email', $admin->email],
                ['Role', $admin->role],
                ['Phone', $admin->phone ?? '-'],
            ]
        );

        return 0;
    }
}