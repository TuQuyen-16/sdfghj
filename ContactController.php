<?php

declare(strict_types=1);

final class ContactController
{
    public static function index(): void
    {
        render('contact', [
            'title' => 'Liên hệ và lưu ý',
            'site' => site_data(),
        ]);
    }
}
