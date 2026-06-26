<?php

declare(strict_types=1);

final class PlaceController
{
    public static function index(): void
    {
        $search = trim((string) ($_GET['q'] ?? ''));
        $category = trim((string) ($_GET['category'] ?? ''));
        $district = trim((string) ($_GET['district'] ?? ''));

        render('places', [
            'title' => 'Địa điểm nổi bật',
            'places' => filter_places($search, $category, $district),
            'search' => $search,
            'category' => $category,
            'district' => $district,
            'categories' => unique_place_values('category'),
            'districts' => unique_place_values('district'),
        ]);
    }

    public static function show(string $slug): void
    {
        $place = find_item_by_slug(places_data(), $slug);

        if ($place === null) {
            not_found();
            return;
        }

        render('place-detail', [
            'title' => $place['name'] ?? 'Chi tiết địa điểm',
            'place' => $place,
            'relatedPlaces' => array_slice(array_values(array_filter(places_data(), static function (array $item) use ($slug, $place): bool {
                return ($item['slug'] ?? '') !== $slug && ($item['category'] ?? '') === ($place['category'] ?? '');
            })), 0, 3),
        ]);
    }
}
