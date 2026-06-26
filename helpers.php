<?php

declare(strict_types=1);

function app_config(?string $key = null): mixed
{
    global $config;

    if ($key === null) {
        return $config;
    }

    return $config[$key] ?? null;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function route_url(string $route = '', array $params = []): string
{
    $query = $params;

    if ($route !== '') {
        $query['route'] = $route;
    }

    $queryString = http_build_query($query);

    return 'index.php' . ($queryString !== '' ? '?' . $queryString : '');
}

function asset_url(string $path): string
{
    return 'assets/' . ltrim($path, '/');
}

function current_route(): string
{
    return trim((string) ($_GET['route'] ?? ''), '/');
}

function route_is(string $route): bool
{
    return current_route() === trim($route, '/');
}

function route_starts_with(string $prefix): bool
{
    $route = current_route();
    $prefix = trim($prefix, '/');

    if ($prefix === '') {
        return $route === '';
    }

    return $route === $prefix || str_starts_with($route, $prefix . '/');
}

function render(string $view, array $data = []): void
{
    $siteMeta = site_data();
    $title = $data['title'] ?? null;
    $pageTitle = $title ? $title . ' | ' . ($siteMeta['site_name'] ?? app_config('site_name')) : ($siteMeta['site_name'] ?? app_config('site_name'));

    extract($data, EXTR_SKIP);

    require app_config('views_path') . '/layouts/header.php';
    require app_config('views_path') . '/' . $view . '.php';
    require app_config('views_path') . '/layouts/footer.php';
}

function not_found(): void
{
    http_response_code(404);
    render('404', [
        'title' => 'Không tìm thấy trang',
    ]);
}

function match_route(string $route, array $routes): ?array
{
    if (array_key_exists($route, $routes)) {
        return [$routes[$route], []];
    }

    foreach ($routes as $pattern => $handler) {
        if (!str_contains($pattern, '{')) {
            continue;
        }

        $regex = preg_replace_callback(
            '/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/',
            static fn(array $matches): string => '___PARAM_' . $matches[1] . '___',
            $pattern
        );
        $regex = preg_quote($regex, '~');
        $regex = preg_replace('/___PARAM_([a-zA-Z_][a-zA-Z0-9_]*)___/', '(?P<$1>[^\/]+)', $regex);
        $regex = '~^' . $regex . '$~';

        if (!preg_match($regex, $route, $matches)) {
            continue;
        }

        $params = [];

        foreach ($matches as $key => $value) {
            if (!is_int($key)) {
                $params[] = $value;
            }
        }

        return [$handler, $params];
    }

    return null;
}

function string_length(string $value): int
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($value);
    }

    return strlen($value);
}

function string_substring(string $value, int $start, ?int $length = null): string
{
    if (function_exists('mb_substr')) {
        return $length === null ? mb_substr($value, $start) : mb_substr($value, $start, $length);
    }

    return $length === null ? substr($value, $start) : substr($value, $start, $length);
}

function normalize_vietnamese_string(string $str): string
{
    $chars = [
        'a' => ['à', 'á', 'ạ', 'ả', 'ã', 'â', 'ầ', 'ấ', 'ậ', 'ẩ', 'ẫ', 'ă', 'ằ', 'ắ', 'ặ', 'ẳ', 'ẵ'],
        'e' => ['è', 'é', 'ẹ', 'ẻ', 'ẽ', 'ê', 'ề', 'ế', 'ệ', 'ể', 'ễ'],
        'i' => ['ì', 'í', 'ị', 'ỉ', 'ĩ'],
        'o' => ['ò', 'ó', 'ọ', 'ỏ', 'õ', 'ô', 'ồ', 'ố', 'ộ', 'ổ', 'ỗ', 'ơ', 'ờ', 'ớ', 'ợ', 'ở', 'ỡ'],
        'u' => ['ù', 'ú', 'ụ', 'ủ', 'ũ', 'ư', 'ừ', 'ứ', 'ự', 'ử', 'ữ'],
        'y' => ['ỳ', 'ý', 'ỵ', 'ỷ', 'ỹ'],
        'd' => ['đ'],
        'A' => ['À', 'Á', 'Ạ', 'Ả', 'Ã', 'Â', 'Ầ', 'Ấ', 'Ậ', 'Ẩ', 'Ẫ', 'Ă', 'Ằ', 'Ắ', 'Ặ', 'Ẳ', 'Ẵ'],
        'E' => ['È', 'É', 'Ẹ', 'Ẻ', 'Ẽ', 'Ê', 'Ề', 'Ế', 'Ệ', 'Ể', 'Ễ'],
        'I' => ['Ì', 'Í', 'Ị', 'Ỉ', 'Ĩ'],
        'O' => ['Ò', 'Ó', 'Ọ', 'Ỏ', 'Õ', 'Ô', 'Ồ', 'Ố', 'Ộ', 'Ổ', 'Ỗ', 'Ơ', 'Ờ', 'Ớ', 'Ợ', 'Ở', 'Ỡ'],
        'U' => ['Ù', 'Ú', 'Ụ', 'Ủ', 'Ũ', 'Ư', 'Ừ', 'Ứ', 'Ự', 'Ử', 'Ữ'],
        'Y' => ['Ỳ', 'Ý', 'Ỵ', 'Ỷ', 'Ỹ'],
        'D' => ['Đ']
    ];

    foreach ($chars as $replacement => $search) {
        $str = str_replace($search, $replacement, $str);
    }
    
    return strtolower($str);
}

function string_contains_ci(string $haystack, string $needle): bool
{
    if ($needle === '') {
        return true;
    }

    $haystackNorm = normalize_vietnamese_string($haystack);
    $needleNorm = normalize_vietnamese_string($needle);

    return strpos($haystackNorm, $needleNorm) !== false;
}

function truncate_text(string $text, int $limit = 140): string
{
    $text = trim($text);

    if (string_length($text) <= $limit) {
        return $text;
    }

    return rtrim(string_substring($text, 0, $limit - 1)) . '…';
}
