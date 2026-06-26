<section class="section page-head">
    <div class="container">
        <h1>Lịch trình gợi ý</h1>
        <p>Các kế hoạch mẫu để bạn tham khảo và tùy chỉnh theo thời gian thực tế.</p>
    </div>
</section>

<section class="section">
    <div class="container list-stack">
        <?php foreach ($itineraries as $item): ?>
            <article class="list-card">
                <p class="eyebrow"><?= e((string) ($item['duration_label'] ?? '')) ?></p>
                <h2><a href="<?= e(route_url('lich-trinh/' . ($item['slug'] ?? ''))) ?>"><?= e((string) ($item['title'] ?? '')) ?></a></h2>
                <p><?= e((string) ($item['summary'] ?? '')) ?></p>
                <a href="<?= e(route_url('lich-trinh/' . ($item['slug'] ?? ''))) ?>">Xem chi tiết</a>
            </article>
        <?php endforeach; ?>
    </div>
</section>
