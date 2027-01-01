<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/shared/app.php';

$site = require dirname(__DIR__) . '/site.php';
$pagesDir = dirname(__DIR__) . '/pages';
$iconify = [
    'src' => 'https://code.iconify.design/3/3.1.1/iconify.min.js',
    'integrity' => 'sha384-Ok2uDHnWhbSMsjjXrs20mYHBe3BLztRYQuPMBhyLnjPNH7OqWdv/c8Bmv54yhfKR',
];

$routes = [
    '/' => [
        'title' => 'プロフィール',
        'template' => $pagesDir . '/home.php',
        'scripts' => [
            '/js/status.js',
            '/js/get_readme.js',
            $iconify,
            [
                'src' => 'https://cdn.jsdelivr.net/npm/marked@18.4.5/lib/marked.umd.js',
                'integrity' => 'sha384-tVaVilzWswaJjthsz/Ae2W18+a01p/VwON5ZPyNwRltEpUKnzvti2sIN0wzU49S/',
            ],
            [
                'src' => 'https://cdn.jsdelivr.net/npm/dompurify@3.5.3/dist/purify.min.js',
                'integrity' => 'sha384-yHtod8D4v/CSCd0FWEpU98w8EQ1K35trvRgcKcVv7bvcUR+2ucCDcgCTM/VNKUoU',
            ],
        ],
    ],
    '/projects' => [
        'title' => 'プロジェクト',
        'template' => $pagesDir . '/projects.php',
        'scripts' => [$iconify],
    ],
    '/server' => [
        'title' => 'サーバー情報',
        'template' => $pagesDir . '/server.php',
        'scripts' => [$iconify],
    ],
    '/status' => [
        'title' => 'サーバーステータス',
        'template' => $pagesDir . '/status.php',
        'scripts' => [
            '/js/status.js',
            $iconify,
        ],
    ],
    '/contact' => [
        'title' => 'お問い合わせ',
        'template' => $pagesDir . '/contact.php',
        'scripts' => [$iconify],
    ],
    '/credits' => [
        'title' => 'クレジットとライセンス',
        'template' => $pagesDir . '/credits.php',
    ],
];

dispatch_site($site, $routes);
