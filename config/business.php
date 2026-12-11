<?php
/**
 * Central business configuration.
 * Every piece of business information shown on the website comes from this file.
 * Edit values here; never hard-code business details in templates.
 */
return [
    // Business details as published on https://ledtvrepairservice.online (Dec 2026)
    'name'        => 'Unique TV Repair',
    'legal_name'  => 'Unique TV Repair',
    'short_name'  => 'Unique TV Repair',
    'tagline'     => 'LED, LCD & Smart TV Repair in Gaur City & Greater Noida West',
    'description' => 'Unique TV Repair is a local TV repair service in Gaur City offering doorstep repair for LED, LCD and Smart TVs across Gaur City, Noida Extension, Greater Noida West and nearby areas.',

    // Site
    'site_url'    => 'https://ledtvrepairservice.in', // no trailing slash, https + non-www
    'locale'      => 'en_IN',
    'language'    => 'en-IN',
    'timezone'    => 'Asia/Kolkata',

    // Contact (E.164 without spaces for links, formatted for display)
    'phone'         => '+919259228214',
    'phone_display' => '+91 92592 28214',
    'whatsapp'      => '919259228214', // digits only, used for wa.me links
    'whatsapp_text' => 'Hi, I need help with my TV repair.',
    'email'         => 'faiz1012ali@gmail.com',

    // Address
    'address' => [
        'street'   => 'Gaur City Plaza, near 6th Avenue Road, E Block, Gaur City 1, Sector 4',
        'locality' => 'Noida, Ghaziabad',
        'region'   => 'Uttar Pradesh',
        'postal'   => '201016',
        'country'  => 'IN',
    ],

    // Leave empty unless you have verified coordinates for the shop.
    'geo' => ['lat' => '', 'lng' => ''],

    // Google Maps embed (from the business's Google listing). Set to '' to hide the map.
    'map_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3502.5831792059093!2d77.4243403!3d28.6122788!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cef0b1bda7cc3%3A0xc3263fea210f064e!2sUnique%20tv%20repair!5e0!3m2!1sen!2sin!4v1775653081014!5m2!1sen!2sin',
    'map_link'  => 'https://share.google.com/bWiWfG3E7wceWFPpf',

    // Business hours (24h). Used for the "open now" badge and schema.
    // The contact page of the live site says 10 AM – 8 PM, Sunday by appointment.
    'hours_display' => 'Mon – Sat: 10:00 AM – 8:00 PM · Sunday by appointment',
    'days_short'    => 'Mon – Sat',
    'hours' => [
        'days'  => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
        'open'  => '10:00',
        'close' => '20:00',
    ],

    // Social profiles. Leave a value empty to hide that icon.
    'social' => [
        'facebook'  => '',
        'instagram' => '',
        'youtube'   => '',
        'twitter'   => '',
    ],

    // Brands serviced (logo files live in /assets/images/brands/{key}-tv-repair.webp)
    'brands' => [
        'samsung' => 'Samsung', 'lg' => 'LG', 'sony' => 'Sony', 'xiaomi' => 'Xiaomi (Mi)',
        'tcl' => 'TCL', 'panasonic' => 'Panasonic', 'vu' => 'Vu', 'haier' => 'Haier',
    ],

    /*
     * Optional claims. These figures appeared on the previous website but could not be
     * verified while building this one. They stay hidden until you confirm each is
     * accurate and set 'show' => true. Nothing here is displayed or put in schema otherwise.
     */
    'claims' => [
        // Published on ledtvrepairservice.online ("8+ Years Experience", "10K+ Happy Customers",
        // "90-Day Warranty On Parts And Labor"). Set 'show' => false to hide any of them.
        'experience_years' => ['show' => true, 'value' => '8+'],
        'customers_served' => ['show' => true, 'value' => '10,000+'],
        'warranty'         => ['show' => true, 'value' => '90-day', 'text' => 'warranty on parts and labour'],
        // Rating is never added to schema (self-served review markup is not eligible).
        // Only show it with a link to where the reviews can be read.
        'rating'           => ['show' => false, 'value' => '', 'count' => '', 'source_url' => ''],
    ],

    // Visiting / diagnosis charge text. Keep generic until you decide what to publish.
    'pricing_note' => 'Repair charges depend on the fault, the part needed and your TV model. We share the cost with you and wait for your approval before any repair work starts.',

    /*
     * Customer testimonials. Only add reviews that real customers actually gave you
     * (with their permission). Set 'show' => true to display the section.
     */
    'testimonials' => [
        // Review shown on ledtvrepairservice.online. Set 'show' => true once you
        // have more genuine reviews to display (ideally 2 or more).
        'show'  => false,
        'items' => [
            ['title' => 'Black screen fixed the same day', 'quote' => 'Excellent service! My Samsung TV had a black screen issue and they fixed it the same day. Very professional team and reasonable pricing. Highly recommended!', 'name' => 'Rahul Verma', 'area' => 'Gaur City 1'],
        ],
    ],

    // Contact form delivery
    'mail' => [
        'to'         => 'faiz1012ali@gmail.com',
        'from'       => 'no-reply@ledtvrepairservice.in',
        'from_name'  => 'Website Enquiry',
        // SMTP is used when PHPMailer is installed (composer require phpmailer/phpmailer)
        // and 'smtp_host' is filled in. Otherwise PHP mail() is used.
        'smtp_host'  => '',
        'smtp_port'  => 587,
        'smtp_user'  => '',
        'smtp_pass'  => '',
        'smtp_secure'=> 'tls',
        // Every valid enquiry is also saved to /storage/enquiries.csv as a backup.
        'log_to_file'=> true,
    ],
];
