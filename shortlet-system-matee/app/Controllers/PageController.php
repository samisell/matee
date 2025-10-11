<?php

namespace App\Controllers;

use Illuminate\Database\Capsule\Manager as Capsule;

class PageController
{
    public function home()
    {
        return view('home');
    }

    public function gallery()
    {
        $products = [
            '5bed' => [
                'title' => '5-Bedroom Duplex',
                'images' => [
                    'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=800',
                    'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=800',
                    'https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?w=800',
                    'https://images.unsplash.com/photo-1600210492493-0946911123ea?w=800',
                ]
            ],
            '4bed' => [
                'title' => '4-Bedroom Duplex',
                'images' => [
                    'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?w=800',
                    'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=800',
                    'https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?w=800',
                    'https://images.unsplash.com/photo-1616046229478-9901c5536a45?w=800',
                ]
            ]
        ];
        return view('gallery', ['products' => $products]);
    }

    public function pricing()
    {
        return view('pricing');
    }

    public function contact()
    {
        return view('contact');
    }

    public function faq()
    {
        return view('faq');
    }

    public function instructions()
    {
        return view('instructions');
    }

    public function booking()
    {
        $property_id = $_GET['property_id'] ?? null;
        if (!$property_id) {
            header('Location: /');
            exit();
        }

        $property = Capsule::table('properties')->find($property_id);

        if (!$property) {
            // Or show a 404 page
            header('Location: /');
            exit();
        }

        return view('booking', ['property' => $property]);
    }

    public function productDetails()
    {
        $product_id = $_GET['id'] ?? '5bed';

        $products = [
            '5bed' => [
                'title' => '5-Bedroom Fully Detached Duplex',
                'subtitle' => 'The ultimate in space and luxury',
                'price_single' => 300000,
                'price_multi' => 250000,
                'main_image' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1600',
                'video_id' => '6G-k_FFs2bA', // Example YouTube Video ID
                'gallery' => [
                    'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=400',
                    'https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?w=400',
                    'https://images.unsplash.com/photo-1600210492493-0946911123ea?w=400',
                ],
                'description' => 'Our 5-bedroom duplex offers an expansive and opulent living experience. With multiple living areas, generously sized en-suite bedrooms, and premium finishes, it is the perfect choice for large families, corporate retreats, or those who desire nothing but the best. Every detail has been curated for comfort and elegance.',
                'amenities' => [
                    '24/7 Power Supply (NEPA, Inverter, Generator)',
                    'High-Speed Unlimited WiFi',
                    'Gated, Secure Estate with 24/7 Security',
                    'Smart TVs with Netflix & DSTV',
                    'Fully Equipped Kitchen with Modern Appliances',
                    'Spacious Living and Dining Areas',
                    'All Rooms En-suite with Premium Fittings',
                    'Ample and Secure Parking Space',
                    'Daily Housekeeping Service',
                    'Private Balconies'
                ]
            ],
            '4bed' => [
                'title' => '4-Bedroom Fully Detached Duplex',
                'subtitle' => 'Elegant comfort for family and business',
                'price_single' => 250000,
                'price_multi' => 220000,
                'main_image' => 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?w=1600',
                'video_id' => 'i0p55-vL2sA', // Example YouTube Video ID
                'gallery' => [
                    'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=400',
                    'https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?w=400',
                    'https://images.unsplash.com/photo-1616046229478-9901c5536a45?w=400',
                ],
                'description' => 'The 4-bedroom duplex is a masterpiece of design and comfort. It provides a perfect blend of luxury and functionality, making it ideal for families, small groups, or business travelers. Enjoy a serene environment with all the modern conveniences you need for a memorable stay.',
                'amenities' => [
                    '24/7 Power Supply (NEPA, Inverter, Generator)',
                    'High-Speed Unlimited WiFi',
                    'Gated, Secure Estate with 24/7 Security',
                    'Smart TVs with Netflix',
                    'Fully Equipped Modern Kitchen',
                    'Comfortable Living and Dining Area',
                    'All Rooms En-suite',
                    'Secure Parking Space',
                    'Daily Housekeeping Service'
                ]
            ]
        ];

        $product = $products[$product_id] ?? $products['5bed'];

        return view('product-details', ['product' => $product, 'product_id' => $product_id]);
    }
}