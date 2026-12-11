<?php
/**
 * Page-level SEO. Keys match the $page id each template sets.
 * Service and area pages build their SEO from config/services.php and config/areas.php.
 */
return [
    'home' => [
        'title' => 'LED TV Repair Service in Greater Noida West | Unique TV Repair',
        'description' => 'Doorstep LED, LCD & Smart TV repair in Greater Noida West. Backlight, motherboard, power supply and screen faults fixed for all major brands.',
        'path' => '/',
    ],
    'about' => [
        'title' => 'About Us | TV Repair Shop in Gaur City Plaza',
        'description' => 'Meet the TV repair team behind Unique TV Repair in Gaur City Plaza, Gaur City 1. Honest diagnosis, component-level repair and doorstep service.',
        'path' => '/about',
    ],
    'services' => [
        'title' => 'TV Repair Services | LED, LCD, Smart TV & Board Repair',
        'description' => 'All our TV repair services in one place: LED, LCD and Smart TV repair, backlight, motherboard and power supply repair, screen repair, installation and wall mounting.',
        'path' => '/services',
    ],
    'areas' => [
        'title' => 'TV Repair Service Areas | Greater Noida West & Nearby',
        'description' => 'Doorstep LED TV repair across Greater Noida West, Noida Extension, Gaur City, Tech Zone 4, Bisrakh, Crossing Republik and nearby societies.',
        'path' => '/service-areas',
    ],
    'gallery' => [
        'title' => 'Our Work | TV Repair Workshop Photos | Unique TV Repair',
        'description' => 'Photos from our TV repair workshop in Greater Noida West: backlight panel work, board-level repairs and TVs being tested before handover.',
        'path' => '/gallery',
    ],
    'blog' => [
        'title' => 'TV Repair Tips & Guides | Unique TV Repair Blog',
        'description' => 'LED, LCD and Smart TV repair tips from Unique TV Repair in Gaur City: common faults, what repairs involve and how to look after your TV.',
        'path' => '/blog',
    ],
    'contact' => [
        'title' => 'Contact & Book a TV Repair | Unique TV Repair',
        'description' => 'Book an LED TV repair in Greater Noida West. Call, WhatsApp or send an enquiry with your TV brand and problem. Shop in Gaur City Plaza, open Mon to Sat.',
        'path' => '/contact',
    ],
    'privacy' => [
        'title' => 'Privacy Policy | Unique TV Repair',
        'description' => 'How Unique TV Repair collects, uses and protects the information you share when you contact us or book a TV repair.',
        'path' => '/privacy-policy',
    ],
    'terms' => [
        'title' => 'Terms and Conditions | Unique TV Repair',
        'description' => 'Terms and conditions for TV repair, installation and wall mounting services provided by Unique TV Repair.',
        'path' => '/terms',
    ],
    '404' => [
        'title' => 'Page Not Found | Unique TV Repair',
        'description' => 'The page you were looking for could not be found.',
        'path' => '/404',
        'robots' => 'noindex, follow',
    ],
];
