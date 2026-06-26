<section class="section detail-head">
    <div class="container">
        <a class="back-link" href="<?= e(route_url('dia-diem')) ?>">← Quay lại danh sách địa điểm</a>
        <h1><?= e((string) ($place['name'] ?? 'Địa điểm')) ?></h1>
        <p class="lead"><?= e((string) ($place['description'] ?? '')) ?></p>
        <div class="tag-row">
            <span class="chip"><?= e((string) ($place['category'] ?? '')) ?></span>
            <span class="chip"><?= e((string) ($place['district'] ?? '')) ?></span>
        </div>
    </div>
</section>

<section class="section">
    <div class="container detail-grid">
        <div>
            <img class="detail-image" src="<?= e((string) ($place['image'] ?? '')) ?>" alt="<?= e((string) ($place['name'] ?? '')) ?>">
        </div>
        <aside class="info-card">
            <h3>Thông tin nhanh</h3>
            <ul>
                <li><i class="ph ph-map-pin"></i> <strong>Địa chỉ:</strong> <?= e((string) ($place['address'] ?? 'Đang cập nhật')) ?></li>
                <li><i class="ph ph-clock"></i> <strong>Giờ mở cửa:</strong> <?= e((string) ($place['opening_hours'] ?? 'Đang cập nhật')) ?></li>
                <li><i class="ph ph-money"></i> <strong>Chi phí:</strong> <?= e((string) ($place['price_note'] ?? 'Đang cập nhật')) ?></li>
            </ul>
            <?php if (!empty($place['map_url'])): ?>
                <a class="btn primary" target="_blank" rel="noopener noreferrer" href="<?= e((string) $place['map_url']) ?>"><i class="ph ph-map-trifold"></i> Mở Google Maps</a>
            <?php endif; ?>
        </aside>
    </div>
</section>

<?php if ($relatedPlaces !== []): ?>
<section class="section section-alt">
    <div class="container">
        <h2>Địa điểm cùng chủ đề</h2>
        <div class="card-grid">
            <?php foreach ($relatedPlaces as $item): ?>
                <article class="card">
                    <img src="<?= e((string) ($item['image'] ?? '')) ?>" alt="<?= e((string) ($item['name'] ?? '')) ?>">
                    <div class="card-body">
                        <h3><?= e((string) ($item['name'] ?? '')) ?></h3>
                        <p><?= e(truncate_text((string) ($item['description'] ?? ''), 100)) ?></p>
                        <a href="<?= e(route_url('dia-diem/' . ($item['slug'] ?? ''))) ?>">Xem chi tiết</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
