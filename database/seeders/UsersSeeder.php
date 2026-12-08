<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            ['Quản trị viên', 'admin@petrescue.test', '0901000001', 'admin'],
            ['Nhân viên Demo', 'staff@petrescue.test', '0901000002', 'staff'],
            ['Người dùng Demo', 'user@petrescue.test', '0901000003', 'user'],
        ];

        foreach ($accounts as [$name, $email, $phone, $role]) {
            $user = User::firstOrCreate(
                ['email' => $email],
                ['name' => $name, 'phone' => $phone, 'password' => 'Demo@12345',
                 'email_verified_at' => now()]
            );
            $user->syncRoles([$role]);
        }
    }
}