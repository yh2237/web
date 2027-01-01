<?php

declare(strict_types=1);

return [
    'title' => 'utautts.yh.contact',
    'brand' => [
        'href' => 'https://yh.contact',
        'logo' => '/img/logo/utautts.yh.contact.png',
        'favicon' => '/img/favicon/utautts.yh.contact.png',
    ],
    'linkbar' => [
        [
            'label' => 'PAGES',
            'href' => '/',
            'items' => [
                ['label' => 'ABOUT', 'href' => '/#about'],
                ['label' => 'CAUTION', 'href' => '/#caution'],
                ['label' => 'DOWNLOADS', 'href' => '/#downloads'],
                ['label' => 'TERMS', 'href' => '/terms'],
            ],
        ],
        [
            'label' => 'DESKTOP',
            'href' => '/desktop',
            'items' => [
                ['label' => 'ABOUT', 'href' => '/desktop#about'],
                ['label' => 'INSTALL', 'href' => '/desktop#install'],
                ['label' => 'USAGE', 'href' => '/desktop#usage'],
                ['label' => 'VOICEBANKS', 'href' => '/desktop#voicebanks'],
                ['label' => 'DOCS', 'href' => '/desktop#docs'],
            ],
        ],
        [
            'label' => 'WEB',
            'href' => '/web',
            'items' => [
                ['label' => 'ABOUT', 'href' => '/web#about'],
                ['label' => 'USAGE', 'href' => '/web#usage'],
                ['label' => 'VOICEBANKS', 'href' => '/web#voicebanks'],
                ['label' => 'SAVE', 'href' => '/web#save'],
            ],
        ],
        [
            'label' => 'CONTACT',
            'href' => 'https://yh.contact/contact',
            'items' => [
                ['label' => 'EMAIL', 'href' => 'mailto:hi@yh.contact'],
                ['label' => 'TWITTER', 'href' => 'https://twitter.com/2237yh', 'external' => true],
                ['label' => 'GITHUB', 'href' => 'https://github.com/yh2237', 'external' => true],
                ['label' => 'BLUESKY', 'href' => 'https://bsky.app/profile/yh.contact', 'external' => true],
            ],
        ],
    ],
    'footerLinks' => [
        ['label' => 'PAGES', 'href' => '/'],
        ['label' => 'DESKTOP', 'href' => '/desktop'],
        ['label' => 'WEB', 'href' => '/web'],
        ['label' => 'CONTACT', 'href' => 'https://yh.contact/contact'],
        ['label' => 'TERMS', 'href' => '/terms'],
    ],
    'creditsLink' => ['label' => 'CREDITS', 'href' => 'https://yh.contact/credits'],
    'copyright' => '2024-2026 yh',
];
