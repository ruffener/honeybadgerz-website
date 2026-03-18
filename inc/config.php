<?php
return [
    'site' => [
        'brand' => getenv('HBZ_BRAND') ?: 'HONEYBADGERZ',
        'legal_name' => getenv('HBZ_LEGAL_NAME') ?: 'Honeybadgerz Wrestling Club',
        'tagline' => getenv('HBZ_TAGLINE') ?: 'Tough. Relentless. Together.',
        'location' => getenv('HBZ_LOCATION') ?: 'Central Ohio',
        'email' => getenv('HBZ_EMAIL') ?: 'info@honeybadgerz.com',
        'phone' => getenv('HBZ_PHONE') ?: '(555) 555-5555',
    ],
    'nav' => [
        ['label' => 'Home', 'href' => 'index.php'],
        ['label' => 'About', 'href' => 'about.php'],
        ['label' => 'Programs', 'href' => 'programs.php'],
        ['label' => 'Coaches', 'href' => 'coaches.php'],
        ['label' => 'Schedule', 'href' => 'schedule.php'],
        ['label' => 'Registration', 'href' => 'registration.php'],
        ['label' => 'FAQ', 'href' => 'faq.php'],
        ['label' => 'Contact', 'href' => 'contact.php'],
    ],
    'cta' => [
        'primary_label' => getenv('HBZ_PRIMARY_CTA_LABEL') ?: 'Join the Founding List',
        'primary_href' => getenv('HBZ_PRIMARY_CTA_HREF') ?: 'registration.php',
        'secondary_label' => getenv('HBZ_SECONDARY_CTA_LABEL') ?: 'View Programs',
        'secondary_href' => getenv('HBZ_SECONDARY_CTA_HREF') ?: 'programs.php',
    ],
];
