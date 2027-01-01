<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/shared/app.php';
require_once dirname(__DIR__) . '/editor.php';

$site = require dirname(__DIR__) . '/site.php';
$pagesDir = dirname(__DIR__) . '/pages';

$routes = [
    '/' => [
        'title' => 'UtauTTS',
        'description' => 'UTAU音源で文章を読み上げる音声合成ソフトウェア。Windows・macOS・Linuxとブラウザで使えます。',
        'template' => $pagesDir . '/home.php',
    ],
    '/desktop' => [
        'title' => 'デスクトップ版',
        'description' => 'UtauTTSのデスクトップ版のインストール、音声の編集、音源の追加、書き出し。',
        'template' => $pagesDir . '/desktop.php',
    ],
    '/web' => [
        'title' => 'Web版',
        'description' => 'ブラウザで使えるUtauTTS。インストールせずに音声の合成、抑揚の編集、WAVの保存ができます。',
        'template' => $pagesDir . '/web.php',
    ],
    '/terms' => [
        'title' => '利用条件とライセンス',
        'description' => 'UtauTTSで作成した音声の利用条件、本体と同梱物のライセンス。',
        'template' => $pagesDir . '/terms.php',
    ],
];

dispatch_site($site, $routes, 'handle_utautts_editor');
