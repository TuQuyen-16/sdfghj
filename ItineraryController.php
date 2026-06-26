<?php

declare(strict_types=1);

final class ItineraryController
{
    public static function index(): void
    {
        render('itineraries', [
            'title' => 'Lịch trình gợi ý',
            'itineraries' => itineraries_data(),
        ]);
    }

    public static function show(string $slug): void
    {
        $itinerary = find_item_by_slug(itineraries_data(), $slug);

        if ($itinerary === null) {
            not_found();
            return;
        }

        render('itinerary-detail', [
            'title' => $itinerary['title'] ?? 'Lịch trình gợi ý',
            'itinerary' => $itinerary,
        ]);
    }
}
