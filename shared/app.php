<?php

declare(strict_types=1);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * @return list<string>
 */
function header_images(): array
{
    $dir = __DIR__ . '/public/img/header';
    $entries = is_dir($dir) ? scandir($dir) : false;
    if ($entries === false) {
        return [];
    }

    $files = array_values(array_filter(
        $entries,
        static fn (string $name): bool => (bool) preg_match('/\.(jpe?g|png|webp|avif)$/i', $name)
    ));
    sort($files, SORT_STRING);

    return $files;
}

/**
 * @param array<string, mixed> $site
 * @param array{title: string, template: string, description?: string, scripts?: list<string|array{src: string, integrity: string}>} $page
 */
function render_page(array $site, array $page, int $status = 200): void
{
    $title = $page['title'];
    $description = $page['description'] ?? '';
    $scripts = $page['scripts'] ?? [];
    $headerImages = header_images();

    ob_start();
    require $page['template'];
    $content = (string) ob_get_clean();

    http_response_code($status);
    header('Content-Type: text/html; charset=UTF-8');

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'HEAD') {
        return;
    }

    require __DIR__ . '/templates/layouts/base.php';
}

/**
 * @param array<string, mixed> $site
 */
function render_error(array $site, int $status): void
{
    $pages = [
        403 => ['title' => 'アクセスできません', 'template' => __DIR__ . '/templates/pages/403.php'],
        404 => ['title' => 'ページが見つかりません', 'template' => __DIR__ . '/templates/pages/404.php'],
        500 => ['title' => 'サーバーエラー', 'template' => __DIR__ . '/templates/pages/500.php'],
    ];

    $page = $pages[$status] ?? $pages[500];
    $code = isset($pages[$status]) ? $status : 500;
    render_page($site, $page, $code);
}

/**
 * @param array<string, mixed> $site
 */
function register_error_handlers(array $site): void
{
    $renderFatal = static function () use ($site): void {
        static $handling = false;
        if ($handling) {
            return;
        }
        $handling = true;

        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        if (headers_sent()) {
            return;
        }

        try {
            render_error($site, 500);
        } catch (Throwable) {
            http_response_code(500);
            header('Content-Type: text/plain; charset=UTF-8');
            if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'HEAD') {
                echo "500 Internal Server Error\n";
            }
        }
    };

    set_exception_handler(static function (Throwable $e) use ($renderFatal): void {
        error_log($e->__toString());
        $renderFatal();
    });

    register_shutdown_function(static function () use ($renderFatal): void {
        $error = error_get_last();
        if ($error === null) {
            return;
        }
        $fatalTypes = [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR];
        if (in_array($error['type'], $fatalTypes, true)) {
            $renderFatal();
        }
    });
}

function normalize_route_path(string $path): string
{
    if ($path === '' || $path === '/' || $path === '/index.html') {
        return '/';
    }

    if (str_ends_with($path, '/index.html')) {
        $path = substr($path, 0, -strlen('/index.html'));
    }

    $trimmed = rtrim($path, '/');
    return $trimmed === '' ? '/' : $trimmed;
}

/**
 * @param array<string, mixed> $site
 * @param array<string, array{title: string, template: string, description?: string, scripts?: list<string|array{src: string, integrity: string}>}> $routes
 * @param ?callable(string, string, string): bool $customHandler
 */
function dispatch_site(array $site, array $routes, ?callable $customHandler = null): void
{
    register_error_handlers($site);

    $errorStatus = isset($_SERVER['HTTP_X_INTERNAL_ERROR_STATUS'])
        ? (int) $_SERVER['HTTP_X_INTERNAL_ERROR_STATUS']
        : 0;
    if (in_array($errorStatus, [403, 404, 500], true)) {
        render_error($site, $errorStatus);
        return;
    }

    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $rawUri = $_SERVER['REQUEST_URI'] ?? '/';
    $path = parse_url($rawUri, PHP_URL_PATH);
    $path = is_string($path) ? $path : '/';
    $query = parse_url($rawUri, PHP_URL_QUERY);
    $query = is_string($query) ? $query : '';

    if ($customHandler !== null && $customHandler($method, $path, $query)) {
        return;
    }

    if ($method !== 'GET' && $method !== 'HEAD') {
        http_response_code(405);
        header('Allow: GET, HEAD');
        return;
    }

    $routeKey = normalize_route_path($path);
    if (isset($routes[$routeKey])) {
        render_page($site, $routes[$routeKey], 200);
        return;
    }

    render_error($site, 404);
}
