<?php
$siteName = $site['site_name'] ?? 'Du lịch Gia Lai';
$heroText = $site['hero_text'] ?? '';
$heroSubtext = $site['hero_subtext'] ?? '';
$categories = $site['featured_categories'] ?? [];
?>
<section class="hero">
    <div class="container hero-content">
        <div>
            <p class="eyebrow">Cẩm nang bản địa</p>
            <h1><?= e($siteName) ?></h1>
            <p class="lead"><?= e($heroText) ?></p>
            <p><?= e($heroSubtext) ?></p>
            <div class="hero-actions">
                <a class="btn primary" href="<?= e(route_url('dia-diem')) ?>"><i class="ph ph-map-pin"></i> Khám phá ngay</a>
                <a class="btn" href="<?= e(route_url('lich-trinh')) ?>"><i class="ph ph-calendar"></i> Xem lịch trình mẫu</a>
            </div>
        </div>
        <div class="hero-card">
            <h3>Chủ đề nổi bật</h3>
            <ul>
                <?php foreach ($categories as $item): ?>
                    <li><?= e((string) $item) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Địa điểm được yêu thích</h2>
            <a href="<?= e(route_url('dia-diem')) ?>">Xem tất cả</a>
        </div>
        <div class="card-grid">
            <?php foreach ($featuredPlaces as $place): ?>
                <article class="card">
                    <img src="<?= e((string) ($place['image'] ?? '')) ?>" alt="<?= e((string) ($place['name'] ?? 'Địa điểm')) ?>">
                    <div class="card-body">
                        <span class="chip"><?= e((string) ($place['category'] ?? 'Địa điểm')) ?></span>
                        <h3><?= e((string) ($place['name'] ?? '')) ?></h3>
                        <p><?= e(truncate_text((string) ($place['description'] ?? ''), 110)) ?></p>
                        <a href="<?= e(route_url('dia-diem/' . ($place['slug'] ?? ''))) ?>">Xem chi tiết</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container split">
        <div>
            <h2>Cẩm nang du lịch mới</h2>
            <ul class="link-list">
                <?php foreach ($guides as $guide): ?>
                    <li>
                        <a href="<?= e(route_url('cam-nang/' . ($guide['slug'] ?? ''))) ?>"><?= e((string) ($guide['title'] ?? '')) ?></a>
                        <p><?= e((string) ($guide['summary'] ?? '')) ?></p>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div>
            <h2>Lịch trình gợi ý</h2>
            <ul class="link-list">
                <?php foreach ($itineraries as $itinerary): ?>
                    <li>
                        <a href="<?= e(route_url('lich-trinh/' . ($itinerary['slug'] ?? ''))) ?>"><?= e((string) ($itinerary['title'] ?? '')) ?></a>
                        <p><?= e((string) ($itinerary['summary'] ?? '')) ?></p>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>
