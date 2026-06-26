<?php

return [
    '' => [HomeController::class, 'index'],
    'dia-diem' => [PlaceController::class, 'index'],
    'dia-diem/{slug}' => [PlaceController::class, 'show'],
    'cam-nang' => [GuideController::class, 'index'],
    'cam-nang/{slug}' => [GuideController::class, 'show'],
    'lich-trinh' => [ItineraryController::class, 'index'],
    'lich-trinh/{slug}' => [ItineraryController::class, 'show'],
    'lien-he' => [ContactController::class, 'index'],
];
