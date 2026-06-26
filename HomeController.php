<?php

declare(strict_types=1);

final class HomeController
{
    public static function index(): void
    {
        render('home', [
            'title' => 'Trang chủ',
            'site' => site_data(),
            'featuredPlaces' => featured_places(4),
            'guides' => array_slice(guides_data(), 0, 3),
            'itineraries' => array_slice(itineraries_data(), 0, 3),
        ]);
    }
}
