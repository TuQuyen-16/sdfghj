<section class="section page-head">
    <div class="container">
        <a class="back-link" href="<?= e(route_url('lich-trinh')) ?>">← Quay lại lịch trình</a>
        <p class="eyebrow"><?= e((string) ($itinerary['duration_label'] ?? '')) ?></p>
        <h1><?= e((string) ($itinerary['title'] ?? 'Lịch trình')) ?></h1>
        <p><?= e((string) ($itinerary['summary'] ?? '')) ?></p>
    </div>
</section>

<section class="section">
    <div class="container article">
        <ol>
            <?php foreach (($itinerary['content'] ?? []) as $step): ?>
                <li><?= e((string) $step) ?></li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>
