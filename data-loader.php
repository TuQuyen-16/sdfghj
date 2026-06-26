<?php

declare(strict_types=1);

function load_json_data(string $name): array
{
    static $cache = [];

    if (array_key_exists($name, $cache)) {
        return $cache[$name];
    }

    $path = app_config('data_path') . '/' . $name . '.json';

    if (!is_file($path)) {
        return $cache[$name] = [];
    }

    $content = file_get_contents($path);

    if ($content === false) {
        return $cache[$name] = [];
    }

    $data = json_decode($content, true);

    if (!is_array($data)) {
        return $cache[$name] = [];
    }

    return $cache[$name] = $data;
}

function site_data(): array
{
    return load_json_data('site');
}

function places_data(): array
{
    $places = load_json_data('places');

    usort($places, static function (array $left, array $right): int {
        return strcmp($left['name'] ?? '', $right['name'] ?? '');
    });

    return $places;
}

function guides_data(): array
{
    return load_json_data('guides');
}

function itineraries_data(): array
{
    return load_json_data('itineraries');
}

function find_item_by_slug(array $items, string $slug): ?array
{
    foreach ($items as $item) {
        if (($item['slug'] ?? '') === $slug) {
            return $item;
        }
    }

    return null;
}

function featured_places(int $limit = 3): array
{
    $featured = array_values(array_filter(places_data(), static function (array $place): bool {
        return (bool) ($place['featured'] ?? false);
    }));

    if ($featured === []) {
        $featured = places_data();
    }

    return array_slice($featured, 0, $limit);
}

function unique_place_values(string $key): array
{
    $values = [];

    foreach (places_data() as $place) {
        $value = trim((string) ($place[$key] ?? ''));

        if ($value !== '') {
            $values[$value] = true;
        }
    }

    $unique = array_keys($values);
    sort($unique);

    return $unique;
}

function filter_places(?string $search = null, ?string $category = null, ?string $district = null): array
{
    $search = trim((string) $search);
    $category = trim((string) $category);
    $district = trim((string) $district);

    return array_values(array_filter(places_data(), static function (array $place) use ($search, $category, $district): bool {
        if ($category !== '' && ($place['category'] ?? '') !== $category) {
            return false;
        }

        if ($district !== '' && ($place['district'] ?? '') !== $district) {
            return false;
        }

        if ($search === '') {
            return true;
        }

        // Tìm kiếm chỉ trong tên địa điểm để kết quả chính xác hơn
        if (string_contains_ci((string) ($place['name'] ?? ''), $search)) {
            return true;
        }

        return false;
    }));
}
