<?php

namespace Database\Seeders;

use App\Models\DonationCampaign;
use Illuminate\Database\Seeder;

class DonationCampaignSeeder extends Seeder
{
    public function run(): void
    {
        DonationCampaign::firstOrCreate(
            ['title' => 'Quỹ điều trị cho các bé cứu hộ tháng 12'],
            ['description' => 'Chi phí khám, tiêm phòng và thuốc cho thú cưng mới được cứu hộ.',
             'target_amount' => 20000000, 'start_date' => '2026-12-01', 'end_date' => '2026-12-31']
        );

        DonationCampaign::firstOrCreate(
            ['title' => 'Xây mái che cho khu nội trú'],
            ['description' => 'Không giới hạn thời gian và mục tiêu.',
             'start_date' => '2026-12-01']
        );
    }
}