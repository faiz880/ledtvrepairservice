<?php
/**
 * Service areas. URL: /led-tv-repair-{slug}
 * 'nearby' lists slugs of neighbouring areas for internal linking.
 */
return [
    'greater-noida-west' => [
        'name'   => 'Greater Noida West',
        'intro'  => 'Greater Noida West is where our shop is, in Gaur City Plaza, so it is the area our technicians know best. We repair TVs in apartments, builder floors and independent houses across the sector, from Gaur City to Tech Zone 4.',
        'nearby' => ['gaur-city', 'gaur-city-2', 'tech-zone-4', 'noida-extension'],
    ],
    'noida-extension' => [
        'name'   => 'Noida Extension',
        'intro'  => 'Noida Extension is the name many residents still use for Greater Noida West. If your address says Noida Extension, you are inside our regular service area and can book a doorstep TV repair visit in the usual way.',
        'nearby' => ['greater-noida-west', 'bisrakh', 'tech-zone-4', 'shahberi'],
    ],
    'gaur-city' => [
        'name'   => 'Gaur City',
        'intro'  => 'Our shop is in Gaur City Plaza, which puts the towers of Gaur City 1 right on our doorstep. Call or WhatsApp with your tower and flat number and describe the problem; we will arrange a visit at a time that suits you.',
        'nearby' => ['gaur-city-2', 'greater-noida-west', 'shahberi', 'cherry-county'],
    ],
    'gaur-city-2' => [
        'name'   => 'Gaur City 2',
        'intro'  => 'Gaur City 2 residents can book a technician visit without carrying a heavy TV anywhere. We repair LED, LCD and Smart TVs in the towers along both the 14th and 16th Avenue sections.',
        'nearby' => ['gaur-city', 'greater-noida-west', 'crossing-republik', 'shahberi'],
    ],
    'bisrakh' => [
        'name'   => 'Bisrakh',
        'intro'  => 'We cover Bisrakh village and the newer residential developments around it. Whether you live in an independent house or an apartment, our technician brings the tools needed to diagnose your TV at home.',
        'nearby' => ['noida-extension', 'greater-noida-west', 'ek-murti-chowk'],
    ],
    'tech-zone-4' => [
        'name'   => 'Tech Zone 4',
        'intro'  => 'Tech Zone 4 is a busy belt of high-rise societies close to our shop. We handle backlight, motherboard, screen and smart TV software faults here, as well as new TV installation and wall mounting.',
        'nearby' => ['greater-noida-west', 'noida-extension', 'panchsheel-greens'],
    ],
    'shahberi' => [
        'name'   => 'Shahberi',
        'intro'  => 'Shahberi has a mix of independent homes and mid-rise apartments. We repair TVs for residents across the area; tell us your landmark when you book so the technician can find you easily.',
        'nearby' => ['gaur-city', 'gaur-city-2', 'crossing-republik'],
    ],
    'crossing-republik' => [
        'name'   => 'Crossing Republik',
        'intro'  => 'Crossing Republik is a large township on the Greater Noida West and Ghaziabad border with many separate societies. We provide doorstep LED and Smart TV repair, installation and wall mounting across the township.',
        'nearby' => ['gaur-city-2', 'shahberi', 'panchsheel-greens'],
    ],
    'ek-murti-chowk' => [
        'name'   => 'Ek Murti Chowk',
        'intro'  => 'The societies and homes around Ek Murti Chowk are within our service area. Book a visit for LED, LCD or Smart TV repair and our technician will diagnose the fault at your home.',
        'nearby' => ['bisrakh', 'greater-noida-west', 'noida-extension'],
    ],
    'cherry-county' => [
        'name'   => 'Cherry County',
        'intro'  => 'Cherry County has many villas and row houses with larger TVs, so visits here often combine a repair with re-mounting the TV on the wall. We can handle both in the same visit when you let us know in advance.',
        'nearby' => ['gaur-city', 'panchsheel-greens', 'supertech-ecovillage'],
    ],
    'panchsheel-greens' => [
        'name'   => 'Panchsheel Greens',
        'intro'  => 'Panchsheel Greens 1 and 2 together form one of the larger society clusters near us. We repair LED and Smart TVs in towers across both phases, from backlight faults to software problems.',
        'nearby' => ['tech-zone-4', 'cherry-county', 'crossing-republik'],
    ],
    'supertech-ecovillage' => [
        'name'   => 'Supertech Ecovillage',
        'intro'  => 'Supertech Ecovillage spans several phases. We service TVs in Ecovillage 1, 2 and 3; mention your phase and tower when booking so we can plan the visit.',
        'nearby' => ['cherry-county', 'panchsheel-greens', 'greater-noida-west'],
    ],
];
