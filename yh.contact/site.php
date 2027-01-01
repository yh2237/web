<?php

declare(strict_types=1);

return [
    'title' => 'yh.contact',
    'brand' => [
        'href' => '/',
        'logo' => '/img/logo/yh.contact.png',
        'favicon' => '/img/favicon/yh.contact.png',
    ],
    'linkbar' => [
        [
            'label' => 'PAGES',
            'href' => '/',
            'items' => [
                ['label' => 'README', 'href' => '/#readme'],
                ['label' => 'About Me', 'href' => '/#about-me'],
                ['label' => 'Links', 'href' => '/#links'],
            ],
        ],
        [
            'label' => 'PROJECTS',
            'href' => '/projects',
            'items' => [
                ['label' => 'UtauTTS', 'href' => 'https://github.com/yh2237/UtauTTS', 'external' => true],
                ['label' => '足立データベース', 'href' => 'https://adachidb.net/', 'external' => true],
                ['label' => '足立レイ読み上げBot', 'href' => 'https://bot.adachidb.net/', 'external' => true],
            ],
        ],
        [
            'label' => 'SERVER',
            'href' => '/server',
            'items' => [
                ['label' => 'ABOUT', 'href' => '/server'],
                ['label' => 'STATUS', 'href' => '/status'],
            ],
        ],
        [
            'label' => 'CONTACT',
            'href' => '/contact',
            'items' => [
                ['label' => 'EMAIL', 'href' => 'mailto:hi@yh.contact'],
                ['label' => 'TWITTER', 'href' => 'https://twitter.com/2237yh', 'external' => true],
                ['label' => 'GITHUB', 'href' => 'https://github.com/yh2237', 'external' => true],
                ['label' => 'BLUESKY', 'href' => 'https://bsky.app/profile/yh.contact', 'external' => true],
            ],
        ],
    ],
    'footerLinks' => [
        ['label' => 'TOP', 'href' => '/'],
        ['label' => 'PROJECTS', 'href' => '/projects'],
        ['label' => 'SERVER', 'href' => '/server'],
        ['label' => 'STATUS', 'href' => '/status'],
        ['label' => 'CONTACT', 'href' => '/contact'],
    ],
    'creditsLink' => ['label' => 'CREDITS', 'href' => '/credits'],
    'copyright' => '2024-2026 yh',
];
