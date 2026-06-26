<section class="section page-head">
    <div class="container">
        <h1>Danh sách địa điểm du lịch Gia Lai - Bình Định</h1>
        <p>Từ cao nguyên Pleiku đến biển Quy Nhơn — lọc theo nhu cầu để tìm điểm phù hợp.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <form class="filter-form" method="get" action="index.php">
            <input type="hidden" name="route" value="dia-diem">
            <input type="text" name="q" value="<?= e($search) ?>" placeholder="Tìm theo tên địa điểm...">
            <select name="category">
                <option value="">Tất cả loại địa điểm</option>
                <?php foreach ($categories as $item): ?>
                    <option value="<?= e($item) ?>" <?= $category === $item ? 'selected' : '' ?>><?= e($item) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="district">
                <option value="">Tất cả khu vực</option>
                <?php foreach ($districts as $item): ?>
                    <option value="<?= e($item) ?>" <?= $district === $item ? 'selected' : '' ?>><?= e($item) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn primary">Lọc</button>
            <a class="btn" href="<?= e(route_url('dia-diem')) ?>">Đặt lại</a>
        </form>

        <?php if ($places === []): ?>
            <div class="empty-state">
                <h3>Không tìm thấy địa điểm phù hợp</h3>
                <p>Hãy thử từ khóa khác hoặc bỏ bớt điều kiện lọc.</p>
            </div>
        <?php else: ?>
            <div class="card-grid">
                <?php foreach ($places as $place): ?>
                    <article class="card">
                        <img src="<?= e((string) ($place['image'] ?? '')) ?>" alt="<?= e((string) ($place['name'] ?? 'Địa điểm')) ?>">
                        <div class="card-body">
                            <span class="chip"><?= e((string) ($place['category'] ?? '')) ?></span>
                            <h3><?= e((string) ($place['name'] ?? '')) ?></h3>
                            <p><?= e(truncate_text((string) ($place['description'] ?? ''), 120)) ?></p>
                            <p class="muted"><?= e((string) ($place['district'] ?? '')) ?></p>
                            <a href="<?= e(route_url('dia-diem/' . ($place['slug'] ?? ''))) ?>">Xem chi tiết</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
