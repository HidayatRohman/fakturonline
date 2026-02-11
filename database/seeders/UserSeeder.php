<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Superadmin', 'email' => 'superadmin@fakturonline.test', 'password' => 'superadmin'],
            ['name' => 'Logistik', 'email' => 'logistik@fakturonline.test', 'password' => 'logistik'],
            ['name' => 'Marketing', 'email' => 'marketing@fakturonline.test', 'password' => 'marketing'],
            ['name' => 'Akunting', 'email' => 'akunting@fakturonline.test', 'password' => 'akunting'],
            ['name' => 'Admin', 'email' => 'admin@fakturonline.test', 'password' => 'admin'],
        ];

        foreach ($users as $data) {
            User::query()->updateOrCreate(
                ['email' => $data['email']],
                $data
            );
        }
    }
}
