<?php

declare(strict_types=1);

final class GuideController
{
    public static function index(): void
    {
        render('guides', [
            'title' => 'Cẩm nang du lịch',
            'guides' => guides_data(),
        ]);
    }

    public static function show(string $slug): void
    {
        $guide = find_item_by_slug(guides_data(), $slug);

        if ($guide === null) {
            not_found();
            return;
        }

        render('guide-detail', [
            'title' => $guide['title'] ?? 'Cẩm nang du lịch',
            'guide' => $guide,
        ]);
    }
}
