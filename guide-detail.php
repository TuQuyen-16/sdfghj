<section class="section page-head">
    <div class="container">
        <a class="back-link" href="<?= e(route_url('cam-nang')) ?>">← Quay lại cẩm nang</a>
        <h1><?= e((string) ($guide['title'] ?? 'Cẩm nang')) ?></h1>
        <p><?= e((string) ($guide['summary'] ?? '')) ?></p>
    </div>
</section>

<section class="section">
    <div class="container article">
        <?php foreach (($guide['content'] ?? []) as $paragraph): ?>
            <p><?= e((string) $paragraph) ?></p>
        <?php endforeach; ?>
    </div>
</section>
