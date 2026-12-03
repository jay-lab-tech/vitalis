<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local')) {
            return;
        }

        $users = [
            [
                'username' => 'admin',
                'nama' => 'Administrator VITALIS',
                'password' => 'Admin12345!',
                'role' => 'admin',
                'status' => 'aktif',
            ],
            [
                'username' => 'kasir',
                'nama' => 'Kasir VITALIS',
                'password' => 'Kasir12345!',
                'role' => 'kasir',
                'status' => 'aktif',
            ],
            [
                'username' => 'owner',
                'nama' => 'Owner VITALIS',
                'password' => 'Owner12345!',
                'role' => 'owner',
                'status' => 'aktif',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['username' => $user['username']],
                $user
            );
        }
    }
}
