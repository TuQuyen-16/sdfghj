<?php
$contact = $site['contact_info'] ?? [];
?>
<section class="section page-head">
    <div class="container">
        <h1>Liên hệ và lưu ý trước chuyến đi</h1>
        <p>Thông tin hỗ trợ cơ bản để bạn chuẩn bị chuyến đi đến Gia Lai thuận lợi hơn.</p>
    </div>
</section>

<section class="section">
    <div class="container split">
        <div class="info-card">
            <h2>Thông tin liên hệ</h2>
            <p><strong>Email:</strong> <?= e((string) ($contact['email'] ?? 'Đang cập nhật')) ?></p>
            <p><strong>Điện thoại:</strong> <?= e((string) ($contact['phone'] ?? 'Đang cập nhật')) ?></p>
            <p><strong>Địa chỉ:</strong> <?= e((string) ($contact['address'] ?? 'Đang cập nhật')) ?></p>
        </div>
        <div class="info-card">
            <h2>Lưu ý nhanh</h2>
            <ul>
                <li>Theo dõi thời tiết trước khi đi các điểm đồi núi và thác.</li>
                <li>Ưu tiên giày thể thao nếu di chuyển nhiều cung đường thiên nhiên.</li>
                <li>Đặt phòng sớm vào dịp lễ hoặc cuối tuần.</li>
                <li>Tôn trọng văn hóa bản địa tại các điểm cộng đồng.</li>
            </ul>
        </div>
    </div>
</section>
