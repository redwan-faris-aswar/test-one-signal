<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Tag;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tags = [
            [
                'name' => 'Premium Users',
                'key' => 'premium_user',
                'description' => 'Users with premium subscription',
                'is_active' => true,
            ],
            [
                'name' => 'Beta Testers',
                'key' => 'beta_tester',
                'description' => 'Users enrolled in beta testing program',
                'is_active' => true,
            ],
            [
                'name' => 'VIP Members',
                'key' => 'vip_member',
                'description' => 'VIP tier members',
                'is_active' => true,
            ],
            [
                'name' => 'New Users',
                'key' => 'new_user',
                'description' => 'Users registered within the last 30 days',
                'is_active' => true,
            ],
            [
                'name' => 'Newsletter Subscribers',
                'key' => 'newsletter_subscriber',
                'description' => 'Users subscribed to newsletter',
                'is_active' => true,
            ],
            [
                'name' => 'Mobile App Users',
                'key' => 'mobile_user',
                'description' => 'Users who use the mobile app',
                'is_active' => true,
            ],
            [
                'name' => 'Active Shoppers',
                'key' => 'active_shopper',
                'description' => 'Users with recent purchase activity',
                'is_active' => true,
            ],
            [
                'name' => 'Promotional Recipients',
                'key' => 'promo_recipient',
                'description' => 'Users who opted in for promotional notifications',
                'is_active' => true,
            ],
        ];

        foreach ($tags as $tag) {
            Tag::updateOrCreate(
                ['key' => $tag['key']], // Check by key
                $tag // Update or create with all data
            );
        }

        $this->command->info('Sample tags created successfully!');
    }
}
