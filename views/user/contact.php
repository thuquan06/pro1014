<?php $pageTitle = 'Liên Hệ'; ?>
<?php require_once './views/user/header.php'; ?>

<!-- Page Header -->
<section class="sv-page-header">
    <div class="container sv-animate">
        <h1>Liên Hệ Với Chúng Tôi</h1>
        <div class="sv-breadcrumb">
            <a href="<?= BASE_URL ?>">Trang chủ</a>
            <i class="fas fa-chevron-right" style="font-size: 10px;"></i>
            <span>Liên hệ</span>
        </div>
    </div>
</section>

<!-- Contact Content -->
<section class="sv-section" style="padding-top: 60px;">
    <div class="container">
        <div class="sv-contact-grid">
            
            <!-- Contact Info -->
            <div class="sv-animate">
                <h2 style="font-size: 32px; font-weight: 700; margin-bottom: 24px; color: var(--primary);">Thông Tin Liên Hệ</h2>
                <p style="font-size: 16px; color: var(--text-secondary); margin-bottom: 40px; line-height: 1.8;">
                    StarVel luôn sẵn sàng lắng nghe và giải đáp mọi thắc mắc của bạn. Hãy liên hệ với chúng tôi để nhận được hỗ trợ tốt nhất cho chuyến du lịch sắp tới.
                </p>

                <div class="sv-contact-card">
                    <div class="sv-contact-info-item">
                        <div class="sv-contact-info-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="sv-contact-info-text">
                            <h4>Địa chỉ văn phòng</h4>
                            <p>123 Đường ABC, Phường 4, Quận 5, TP.HCM</p>
                        </div>
                    </div>
                    
                    <div class="sv-contact-info-item">
                        <div class="sv-contact-info-icon"><i class="fas fa-phone"></i></div>
                        <div class="sv-contact-info-text">
                            <h4>Hotline tư vấn (24/7)</h4>
                            <p>090 123 4567 - 098 765 4321</p>
                        </div>
                    </div>

                    <div class="sv-contact-info-item">
                        <div class="sv-contact-info-icon"><i class="fas fa-envelope"></i></div>
                        <div class="sv-contact-info-text">
                            <h4>Email hỗ trợ</h4>
                            <p>info@starvel.vn - booking@starvel.vn</p>
                        </div>
                    </div>

                    <div class="sv-contact-info-item" style="margin-bottom: 0;">
                        <div class="sv-contact-info-icon"><i class="fas fa-clock"></i></div>
                        <div class="sv-contact-info-text">
                            <h4>Giờ làm việc</h4>
                            <p>Thứ 2 - Thứ 7: 08:00 - 18:00<br>Chủ nhật: Nghỉ</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="sv-animate">
                <div style="background: white; border-radius: var(--radius-lg); padding: 40px; border: 1px solid var(--border-light); box-shadow: var(--shadow-sm);">
                    <h3 style="font-size: 24px; font-weight: 700; margin-bottom: 24px; color: var(--text-primary);">Gửi Tin Nhắn Cho Chúng Tôi</h3>
                    
                    <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Cảm ơn bạn đã liên hệ. Chúng tôi sẽ phản hồi trong thời gian sớm nhất!'); this.reset();">
                        <div class="sv-form-group">
                            <label>Họ và tên *</label>
                            <input type="text" class="sv-form-control" name="name" required placeholder="Nhập họ và tên của bạn">
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div class="sv-form-group">
                                <label>Số điện thoại *</label>
                                <input type="tel" class="sv-form-control" name="phone" required placeholder="Số điện thoại liên hệ">
                            </div>
                            <div class="sv-form-group">
                                <label>Email liên hệ</label>
                                <input type="email" class="sv-form-control" name="email" placeholder="Địa chỉ email (không bắt buộc)">
                            </div>
                        </div>

                        <div class="sv-form-group">
                            <label>Chủ đề báo giá / tư vấn *</label>
                            <select class="sv-form-control" name="subject" required>
                                <option value="">--- Chọn chủ đề ---</option>
                                <option value="tour-trong-nuoc">Tư vấn tour trong nước</option>
                                <option value="tour-quoc-te">Tư vấn tour quốc tế</option>
                                <option value="dat-dich-vu">Đặt vé máy bay / khách sạn</option>
                                <option value="hop-tac">Hợp tác doanh nghiệp</option>
                                <option value="khac">Vấn đề khác</option>
                            </select>
                        </div>

                        <div class="sv-form-group">
                            <label>Nội dung tin nhắn *</label>
                            <textarea class="sv-form-control" name="message" required placeholder="Nhập nội dung bạn muốn được hỗ trợ..."></textarea>
                        </div>

                        <button type="submit" class="sv-btn sv-btn-accent sv-btn-lg" style="width: 100%;">
                            <i class="fas fa-paper-plane"></i> Gửi Yêu Cầu
                        </button>
                    </form>
                </div>
            </div>

        </div>

        <!-- Google Maps iframe -->
        <div class="sv-animate" style="margin-top: 60px; border-radius: var(--radius-lg); overflow: hidden; border: 1px solid var(--border-light); height: 400px;">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1m2!1m3!1m2!1m3!1m2!1m3!1m2!1m3!1m2!1m3!1m2!1m3!1m2!1m3!1m2!1m3!1m2!1m3!1m2!1m3!1m2!1m3!1m2!1m3!1m2!1m3!1m2!1m3!1m2!1m3!1m2!1m3!1m2!1m3!1m2!1m3!1m2!1m3!1m2!1m3!1m2!1m3!1m2!1m3!1m2!1m3!1m2!1m3!1m2!1m3!1m2!1m3!1m2!1m3!1m2!1m3!1m2!1m3!1m2!1m3!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x317529292e8d3dd1%3A0xf15f5aad773c112b!2zSOG7kyBDaMOtIE1pbmgsIFRow6BuaCBwaOG7kSBI4buTIENow60gTWluaCwgVmnhu4d0IE5hbQ!5e0!3m2!1svi!2s!4v1699999999999!5m2!1svi!2s" 
                width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</section>

<?php require_once './views/user/footer.php'; ?>
