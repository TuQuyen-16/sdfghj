</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <h4><i class="ph-fill ph-mountains"></i> Du lịch Gia Lai</h4>
            <p>Website hỗ trợ du lịch Gia Lai bằng PHP thuần và dữ liệu JSON tĩnh.</p>
        </div>
        <div>
            <h4>Đi nhanh</h4>
            <p><a href="<?= e(route_url('dia-diem')) ?>">Danh sách địa điểm</a></p>
            <p><a href="<?= e(route_url('lich-trinh')) ?>">Lịch trình gợi ý</a></p>
        </div>
        <div>
            <h4>Liên hệ</h4>
            <p><i class="ph ph-envelope-simple"></i> <?= e((string) (($siteMeta['contact_info']['email'] ?? '') ?: 'hello@gialaitravel.local')) ?></p>
            <p><i class="ph ph-phone"></i> <?= e((string) (($siteMeta['contact_info']['phone'] ?? '') ?: '0269 3 888 999')) ?></p>
        </div>
    </div>
</footer>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('mobile-toggle');
    const nav = document.getElementById('main-nav');
    const overlay = document.getElementById('nav-overlay');

    if (toggle && nav && overlay) {
        toggle.addEventListener('click', () => {
            nav.classList.toggle('active');
            overlay.classList.toggle('active');
            const icon = toggle.querySelector('i');
            if (nav.classList.contains('active')) {
                icon.className = 'ph ph-x';
            } else {
                icon.className = 'ph ph-list';
            }
        });

        overlay.addEventListener('click', () => {
            nav.classList.remove('active');
            overlay.classList.remove('active');
            toggle.querySelector('i').className = 'ph ph-list';
        });
    }
});
</script>
</body>
</html>
