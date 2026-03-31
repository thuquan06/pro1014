<!-- Footer -->
<footer class="sv-footer">
    <div class="container">
        <div class="sv-footer-grid">
            <div class="sv-footer-brand">
                <h3>✈️ StarVel Travel</h3>
                <p>Khám phá thế giới cùng StarVel - Đơn vị tổ chức tour du lịch uy tín hàng đầu Việt Nam. Chúng tôi cam kết mang đến cho bạn những trải nghiệm tuyệt vời nhất.</p>
                <div class="sv-footer-social">
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    <a href="#" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                </div>
            </div>

            <div class="sv-footer-col">
                <h4>Liên kết</h4>
                <ul>
                    <li><a href="<?= BASE_URL ?>"><i class="fas fa-chevron-right"></i> Trang chủ</a></li>
                    <li><a href="<?= BASE_URL ?>?act=tours"><i class="fas fa-chevron-right"></i> Tour du lịch</a></li>
                    <li><a href="<?= BASE_URL ?>?act=blogs"><i class="fas fa-chevron-right"></i> Blog</a></li>
                    <li><a href="<?= BASE_URL ?>?act=lien-he"><i class="fas fa-chevron-right"></i> Liên hệ</a></li>
                </ul>
            </div>

            <div class="sv-footer-col">
                <h4>Dịch vụ</h4>
                <ul>
                    <li><a href="<?= BASE_URL ?>?act=tours"><i class="fas fa-chevron-right"></i> Tour trong nước</a></li>
                    <li><a href="<?= BASE_URL ?>?act=tours"><i class="fas fa-chevron-right"></i> Tour quốc tế</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Đặt vé máy bay</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Đặt khách sạn</a></li>
                </ul>
            </div>

            <div class="sv-footer-col">
                <h4>Liên hệ</h4>
                <ul>
                    <li><a href="#"><i class="fas fa-map-marker-alt"></i> 123 Đường ABC, TP.HCM</a></li>
                    <li><a href="tel:0901234567"><i class="fas fa-phone"></i> 090 123 4567</a></li>
                    <li><a href="mailto:info@starvel.vn"><i class="fas fa-envelope"></i> info@starvel.vn</a></li>
                    <li><a href="#"><i class="fas fa-clock"></i> T2-T7: 8:00 - 18:00</a></li>
                </ul>
            </div>
        </div>

        <div class="sv-footer-bottom">
            <p>&copy; <?= date('Y') ?> StarVel Travel. All rights reserved.</p>
            <p>Designed with ❤️ for travelers</p>
        </div>
    </div>
</footer>

<!-- Scroll to Top -->
<button class="sv-scroll-top" id="sv-scroll-top" aria-label="Scroll to top">
    <i class="fas fa-chevron-up"></i>
</button>

<!-- JavaScript -->
<script>
    // Header scroll effect
    const header = document.getElementById('sv-header');
    const scrollTopBtn = document.getElementById('sv-scroll-top');

    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }

        if (window.scrollY > 400) {
            scrollTopBtn.classList.add('visible');
        } else {
            scrollTopBtn.classList.remove('visible');
        }
    });

    // Scroll to top
    scrollTopBtn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // Mobile menu
    const menuToggle = document.getElementById('sv-menu-toggle');
    const nav = document.getElementById('sv-nav');

    menuToggle.addEventListener('click', () => {
        nav.classList.toggle('open');
    });

    // Close menu on link click
    document.querySelectorAll('.sv-nav a').forEach(link => {
        link.addEventListener('click', () => {
            nav.classList.remove('open');
        });
    });

    // Scroll animation
    const animateElements = document.querySelectorAll('.sv-animate');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

    animateElements.forEach(el => observer.observe(el));

    // Format price helper
    function formatPrice(price) {
        return new Intl.NumberFormat('vi-VN').format(price) + 'đ';
    }

    // Trigger initial scroll check
    window.dispatchEvent(new Event('scroll'));
</script>
</body>
</html>
