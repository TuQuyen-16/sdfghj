<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? app_config('site_name')) ?></title>
    <meta name="description" content="Website hỗ trợ khám phá du lịch Gia Lai bằng tiếng Việt, dùng PHP thuần và dữ liệu JSON tĩnh.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link rel="stylesheet" href="<?= e(asset_url('css/style.css')) ?>">
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="<?= e(route_url()) ?>">
            <i class="ph-fill ph-mountains"></i> Du lịch Gia Lai
        </a>
        <button class="mobile-toggle" id="mobile-toggle" aria-label="Mở menu">
            <i class="ph ph-list"></i>
        </button>
        <div class="nav-overlay" id="nav-overlay"></div>
        <nav class="main-nav" id="main-nav">
            <a href="<?= e(route_url()) ?>" class="<?= route_is('') ? 'active' : '' ?>"><i class="ph ph-house"></i> Trang chủ</a>
            <a href="<?= e(route_url('dia-diem')) ?>" class="<?= route_starts_with('dia-diem') ? 'active' : '' ?>"><i class="ph ph-map-pin"></i> Địa điểm</a>
            <a href="<?= e(route_url('lich-trinh')) ?>" class="<?= route_starts_with('lich-trinh') ? 'active' : '' ?>"><i class="ph ph-calendar-check"></i> Lịch trình</a>
            <a href="<?= e(route_url('cam-nang')) ?>" class="<?= route_starts_with('cam-nang') ? 'active' : '' ?>"><i class="ph ph-book-open"></i> Cẩm nang</a>
            <a href="<?= e(route_url('lien-he')) ?>" class="<?= route_is('lien-he') ? 'active' : '' ?>"><i class="ph ph-phone-call"></i> Liên hệ</a>
        </nav>
    </div>
</header>
<main>
