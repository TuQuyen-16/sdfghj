<section class="section page-head">
    <div class="container">
        <h1>Cẩm nang du lịch Gia Lai</h1>
        <p>Tổng hợp mẹo thực tế giúp bạn chuẩn bị chuyến đi thuận tiện hơn.</p>
    </div>
</section>

<section class="section">
    <div class="container list-stack">
        <?php foreach ($guides as $guide): ?>
            <article class="list-card">
                <h2><a href="<?= e(route_url('cam-nang/' . ($guide['slug'] ?? ''))) ?>"><?= e((string) ($guide['title'] ?? '')) ?></a></h2>
                <p><?= e((string) ($guide['summary'] ?? '')) ?></p>
                <a href="<?= e(route_url('cam-nang/' . ($guide['slug'] ?? ''))) ?>">Đọc chi tiết</a>
            </article>
        <?php endforeach; ?>
    </div>
</section>
