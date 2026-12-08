<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolesSeeder::class,
            UsersSeeder::class,
            DonationCampaignSeeder::class,
            // các phân hệ khác thêm seeder của mình vào đây
        ]);
    }
}