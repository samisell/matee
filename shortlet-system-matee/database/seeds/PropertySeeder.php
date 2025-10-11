<?php

use App\Models\Property;
use Illuminate\Database\Capsule\Manager as Capsule;

class PropertySeeder
{
    public function run()
    {
        $properties = [
            [
                'owner_id' => 1,
                'title' => '5-Bedroom Fully Detached Duplex',
                'description' => 'A luxurious 5-bedroom duplex with all amenities.',
                'address' => '123 Luxury Lane, Lagos, Nigeria',
                'nightly_rate' => 300000,
                'min_nights' => 1,
                'max_nights' => 30,
                'checkin_time' => '14:00:00',
                'checkout_time' => '12:00:00',
                'amenities' => json_encode(['wifi', 'pool', 'gym']),
                'images' => json_encode(['https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=800']),
            ],
            [
                'owner_id' => 1,
                'title' => '4-Bedroom Fully Detached Duplex',
                'description' => 'A beautiful 4-bedroom duplex.',
                'address' => '456 Comfort Close, Abuja, Nigeria',
                'nightly_rate' => 250000,
                'min_nights' => 1,
                'max_nights' => 30,
                'checkin_time' => '14:00:00',
                'checkout_time' => '12:00:00',
                'amenities' => json_encode(['wifi', 'dstv']),
                'images' => json_encode(['https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?w=800']),
            ],
        ];

        foreach ($properties as $property) {
            Property::create($property);
        }
    }
}