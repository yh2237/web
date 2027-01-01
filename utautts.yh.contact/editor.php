<?php

declare(strict_types=1);

const UTAUTTS_IMMUTABLE_CACHE = 'public, max-age=31536000, immutable';
const UTAUTTS_POINTER_LIMIT = 64 * 1024;
const UTAUTTS_OBJECT_LIMIT = 2 * 1024 * 1024;
const UTAUTTS_CACHE_LIMIT = 64 * 1024 * 1024;
const UTAUTTS_CACHE_ENTRIES = 512;

function handle_utautts_editor(string $method, string $path, string $query): bool
{
    if ($path !== '/editor' && !str_starts_with($path, '/editor/') && !str_starts_with($path, '/app/')) {
        return false;
    }

    if (preg_match('/[\x00-\x1f\x7f]/', $path) === 1 || preg_match('/[\x00-\x1f\x7f]/', $query) === 1) {
        http_response_code(400);
        return true;
    }

    if ($method !== 'GET' && $method !== 'HEAD') {
        http_response_code(405);
        header('Allow: GET, HEAD');
        return true;
    }

    if (preg_match('#^/editor(/previews/[a-z0-9][a-z0-9-]{0,39})?$#D', $path) === 1) {
        $location = $path . '/' . ($query !== '' ? '?' . $query : '');
        http_response_code(308);
        header('Location: ' . $location);
        return true;
    }

    $head = ($method === 'HEAD');
    $r2Base = rtrim(trim((string) getenv('R2_PUBLIC_URL')), '/');
    if ($r2Base === '') {
        $r2Base = 'https://r2.yh.contact';
    }

    if (preg_match('#^/editor/(?:previews/([a-z0-9][a-z0-9-]{0,39})/)?$#D', $path, $match) === 1) {
        $preview = $match[1] ?? '';
        $channel = $preview !== '' ? 'previews' : 'releases';
        $alias = $preview !== '' ? $preview : 'current';
        $pointer = http_get_upstream(
            "$r2Base/utautts/$channel/$alias.json",
            UTAUTTS_POINTER_LIMIT,
            ['Cache-Control: no-cache']
        );
        if ($pointer === null || $pointer['status'] !== 200) {
            return editor_upstream_error($pointer['status'] ?? 0, $head);
        }

        $decoded = json_decode($pointer['body'], true);
        $id = $decoded['deployment_id'] ?? null;
        if (!is_string($id) || !preg_match('/^\w[\w.-]*$/D', $id)) {
            return editor_upstream_error(0, $head);
        }

        $url = "$r2Base/utautts/$channel/$id/editor.html";
        return serve_cached_r2_object($url, $head, 'text/html; charset=utf-8', 'no-cache');
    }

    // Large WASM and voice assets are loaded directly from R2.
    if (preg_match('#^/app/(releases|previews)/(\w[\w.-]*)/(\w[\w.-]*\.m?js)$#D', $path, $match) === 1) {
        [, $channel, $id, $file] = $match;
        $url = "$r2Base/utautts/$channel/$id/app/$file";
        return serve_cached_r2_object($url, $head, 'text/javascript; charset=utf-8', UTAUTTS_IMMUTABLE_CACHE);
    }

    return false;
}

function editor_upstream_error(int $status, bool $head): bool
{
    if ($status === 404 || $status === 410) {
        return false; // Use the site's 404 page.
    }

    http_response_code(502);
    header('Cache-Control: no-store');
    header('Content-Type: text/plain; charset=UTF-8');
    if (!$head) {
        echo "Bad Gateway\n";
    }
    return true;
}

function serve_cached_r2_object(string $url, bool $head, string $contentType, string $cacheControl): bool
{
    $dir = editor_cache_dir();
    $hash = hash('sha256', $url);
    $body = $dir === null ? false : @file_get_contents("$dir/$hash.body", false, null, 0, UTAUTTS_OBJECT_LIMIT + 1);
    if ($body === false || $body === '' || strlen($body) > UTAUTTS_OBJECT_LIMIT) {
        $res = http_get_upstream($url, UTAUTTS_OBJECT_LIMIT);
        if ($res === null || $res['status'] !== 200 || $res['body'] === '') {
            return editor_upstream_error($res['status'] ?? 0, $head);
        }

        $body = $res['body'];
        if ($dir !== null) {
            write_editor_cache($dir, $hash, $body);
        }
    }

    http_response_code(200);
    header('Content-Type: ' . $contentType);
    header('Cache-Control: ' . $cacheControl);
    header('Cross-Origin-Opener-Policy: same-origin');
    header('Cross-Origin-Embedder-Policy: credentialless');
    header('X-Content-Type-Options: nosniff');
    header('Content-Length: ' . strlen($body));

    if (!$head) {
        echo $body;
    }
    return true;
}

/**
 * @param list<string> $requestHeaders
 * @return ?array{status: int, body: string}
 */
function http_get_upstream(string $url, int $limit, array $requestHeaders = []): ?array
{
    $ch = curl_init($url);
    if ($ch === false) {
        return null;
    }

    $body = '';
    $configured = curl_setopt_array($ch, [
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_ENCODING => '',
        CURLOPT_USERAGENT => 'yh-web/1.0',
        CURLOPT_HTTPHEADER => $requestHeaders,
        // Count decoded bytes even when the server omits Content-Length.
        CURLOPT_WRITEFUNCTION => static function ($curl, string $chunk) use (&$body, $limit): int {
            $length = strlen($chunk);
            if ($length > $limit - strlen($body)) {
                return 0;
            }
            $body .= $chunk;
            return $length;
        },
    ]);

    if (!$configured || curl_exec($ch) === false) {
        return null;
    }

    return ['status' => (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE), 'body' => $body];
}

function editor_cache_dir(): ?string
{
    $dir = getenv('EDITOR_CACHE_DIR');
    if ($dir === false || trim($dir) === '') {
        $dir = sys_get_temp_dir() . '/utautts-editor-cache';
    }
    $dir = rtrim(trim($dir), '/\\');

    if (!is_dir($dir) && !@mkdir($dir, 0750, true) && !is_dir($dir)) {
        return null;
    }

    return $dir;
}

function write_editor_cache(string $dir, string $hash, string $body): void
{
    // Only one writer may evict and publish at a time. Readers never wait.
    $lock = @fopen("$dir/.editor.lock", 'c');
    if ($lock === false) {
        return;
    }

    try {
        if (!flock($lock, LOCK_EX | LOCK_NB)) {
            return;
        }

        $target = "$dir/$hash.body";
        $tmp = "$dir/$hash.tmp";
        if (!reserve_editor_cache_space($dir, strlen($body))) {
            return;
        }

        if (@file_put_contents($tmp, $body) !== strlen($body) || !@rename($tmp, $target)) {
            @unlink($tmp);
        }
    } finally {
        fclose($lock);
    }
}

function reserve_editor_cache_space(string $dir, int $incoming): bool
{
    $names = @scandir($dir, SCANDIR_SORT_NONE);
    if ($names === false) {
        return false;
    }

    $entries = [];
    $total = $incoming;
    clearstatcache();
    foreach ($names as $name) {
        // Include the previous cache format and interrupted writes in the budget.
        if (!preg_match('/^[a-f0-9]{64}(?:\.[a-f0-9]{12}\.tmp)?\.(body|type|tmp)$/D', $name)) {
            continue;
        }
        $path = "$dir/$name";
        $stat = @lstat($path);
        if ($stat === false) {
            return false;
        }
        $entries[$path] = ['time' => $stat['mtime'], 'size' => $stat['size']];
        $total += $stat['size'];
    }

    uasort($entries, static fn (array $a, array $b): int => $a['time'] <=> $b['time']);
    $count = count($entries) + 1;
    foreach ($entries as $path => $entry) {
        if ($total <= UTAUTTS_CACHE_LIMIT && $count <= UTAUTTS_CACHE_ENTRIES) {
            break;
        }
        if (!@unlink($path)) {
            return false;
        }
        $total -= $entry['size'];
        $count--;
    }

    return $total <= UTAUTTS_CACHE_LIMIT && $count <= UTAUTTS_CACHE_ENTRIES;
}
