<?php $pageTitle = 'Trang chủ'; ?>
<?php require_once './views/user/header.php'; ?>

<!-- Hero Section -->
<section class="sv-hero">
    <div class="sv-hero-float sv-hero-float-1"></div>
    <div class="sv-hero-float sv-hero-float-2"></div>

    <div class="sv-hero-content">
        <div class="sv-hero-badge">
            <i class="fas fa-star"></i>
            Công ty du lịch uy tín hàng đầu Việt Nam
        </div>

        <h1>Khám Phá Thế Giới<br>Cùng <span>StarVel</span></h1>
        <p>Trải nghiệm những hành trình tuyệt vời nhất với dịch vụ chất lượng cao, giá cả hợp lý và đội ngũ hướng dẫn viên chuyên nghiệp.</p>

        <!-- Search Box -->
        <form class="sv-hero-search" action="<?= BASE_URL ?>" method="GET">
            <input type="hidden" name="act" value="tours">
            <div class="sv-hero-search-field">
                <i class="fas fa-search"></i>
                <input type="text" name="q" placeholder="Bạn muốn đi đâu?" autocomplete="off">
            </div>
            <div class="sv-hero-search-field">
                <i class="fas fa-map-marker-alt"></i>
                <select name="noi">
                    <option value="">Nơi xuất phát</option>
                    <?php foreach ($origins as $origin): ?>
                        <option value="<?= htmlspecialchars($origin) ?>"><?= htmlspecialchars($origin) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="sv-hero-search-btn">
                <i class="fas fa-search"></i>
                Tìm tour
            </button>
        </form>

        <!-- Stats -->
        <div class="sv-hero-stats">
            <div class="sv-hero-stat">
                <div class="sv-hero-stat-number"><?= number_format($totalTours) ?>+</div>
                <div class="sv-hero-stat-label">Tour du lịch</div>
            </div>
            <div class="sv-hero-stat">
                <div class="sv-hero-stat-number">10K+</div>
                <div class="sv-hero-stat-label">Khách hàng</div>
            </div>
            <div class="sv-hero-stat">
                <div class="sv-hero-stat-number">50+</div>
                <div class="sv-hero-stat-label">Điểm đến</div>
            </div>
            <div class="sv-hero-stat">
                <div class="sv-hero-stat-number">4.9</div>
                <div class="sv-hero-stat-label">Đánh giá</div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="sv-section sv-section-alt">
    <div class="container">
        <div class="sv-section-header sv-animate">
            <div class="sv-section-badge"><i class="fas fa-award"></i> Tại sao chọn chúng tôi</div>
            <h2 class="sv-section-title">Trải Nghiệm Du Lịch Đẳng Cấp</h2>
            <p class="sv-section-desc">StarVel cam kết mang đến cho bạn những hành trình đáng nhớ nhất với dịch vụ hoàn hảo.</p>
        </div>

        <div class="sv-features-grid">
            <div class="sv-feature-card sv-animate">
                <div class="sv-feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3 class="sv-feature-title">An Toàn & Uy Tín</h3>
                <p class="sv-feature-desc">Cam kết bảo đảm an toàn tuyệt đối cho khách hàng với bảo hiểm du lịch toàn diện.</p>
            </div>
            <div class="sv-feature-card sv-animate">
                <div class="sv-feature-icon">
                    <i class="fas fa-hand-holding-usd"></i>
                </div>
                <h3 class="sv-feature-title">Giá Tốt Nhất</h3>
                <p class="sv-feature-desc">Đảm bảo giá cạnh tranh nhất thị trường, cam kết hoàn tiền nếu tìm thấy giá rẻ hơn.</p>
            </div>
            <div class="sv-feature-card sv-animate">
                <div class="sv-feature-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h3 class="sv-feature-title">Hỗ Trợ 24/7</h3>
                <p class="sv-feature-desc">Đội ngũ tư vấn viên luôn sẵn sàng hỗ trợ bạn mọi lúc, mọi nơi trong suốt hành trình.</p>
            </div>
            <div class="sv-feature-card sv-animate">
                <div class="sv-feature-icon">
                    <i class="fas fa-star"></i>
                </div>
                <h3 class="sv-feature-title">Trải Nghiệm VIP</h3>
                <p class="sv-feature-desc">Dịch vụ cao cấp, lịch trình linh hoạt và những trải nghiệm độc đáo chỉ có tại StarVel.</p>
            </div>
        </div>
    </div>
</section>

<!-- Featured Tours -->
<section class="sv-section">
    <div class="container">
        <div class="sv-section-header sv-animate">
            <div class="sv-section-badge"><i class="fas fa-fire"></i> Tour nổi bật</div>
            <h2 class="sv-section-title">Các Tour Du Lịch Hấp Dẫn</h2>
            <p class="sv-section-desc">Khám phá những điểm đến tuyệt vời nhất với các tour được yêu thích hàng đầu.</p>
        </div>

        <?php if (!empty($featuredTours)): ?>
            <div class="sv-tours-grid">
                <?php foreach ($featuredTours as $tour): ?>
                    <?php
                    $tourImage = !empty($tour['hinhanh']) ? BASE_URL . $tour['hinhanh'] : BASE_URL . 'assets/images/1.jpg';
                    $giaHienThi = $tour['gia_tu'] ?? $tour['giagoi'] ?? 0;
                    $giaGoc = $tour['giagoi'] ?? 0;
                    $coKhuyenMai = ($tour['khuyenmai'] ?? 0) == 1 && ($tour['khuyenmai_phantram'] ?? 0) > 0;
                    if ($coKhuyenMai) {
                        $giaSauGiam = $giaGoc * (1 - ($tour['khuyenmai_phantram'] / 100));
                    }
                    $songay = $tour['songay_text'] ?? ($tour['songay'] ?? '');
                    ?>
                    <div class="sv-tour-card sv-animate">
                        <a href="<?= BASE_URL ?>?act=tour-detail-page&id=<?= $tour['id_goi'] ?>">
                            <div class="sv-tour-card-img">
                                <img src="<?= htmlspecialchars($tourImage) ?>" alt="<?= htmlspecialchars($tour['tengoi']) ?>" loading="lazy">
                                <div class="sv-tour-card-overlay"></div>
                                
                                <div class="sv-tour-badge">
                                    <?php if ($coKhuyenMai): ?>
                                        <span class="sv-tour-badge-item sv-badge-sale">-<?= $tour['khuyenmai_phantram'] ?>%</span>
                                    <?php endif; ?>
                                    <?php if (($tour['nuocngoai'] ?? 0) == 1): ?>
                                        <span class="sv-tour-badge-item sv-badge-intl">Quốc tế</span>
                                    <?php endif; ?>
                                </div>

                                <?php if ($songay): ?>
                                    <div class="sv-tour-card-duration">
                                        <i class="far fa-clock"></i> <?= htmlspecialchars($songay) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </a>

                        <div class="sv-tour-card-body">
                            <div class="sv-tour-card-origin">
                                <i class="fas fa-map-marker-alt"></i>
                                <?= htmlspecialchars($tour['noixuatphat'] ?? 'Chưa xác định') ?>
                            </div>

                            <a href="<?= BASE_URL ?>?act=tour-detail-page&id=<?= $tour['id_goi'] ?>">
                                <h3 class="sv-tour-card-title"><?= htmlspecialchars($tour['tengoi']) ?></h3>
                            </a>

                            <div class="sv-tour-card-meta">
                                <?php if (($tour['so_lich_kh'] ?? 0) > 0): ?>
                                    <div class="sv-tour-card-meta-item">
                                        <i class="far fa-calendar-alt"></i>
                                        <?= $tour['so_lich_kh'] ?> lịch khởi hành
                                    </div>
                                <?php endif; ?>
                                <?php if (!empty($tour['mato'])): ?>
                                    <div class="sv-tour-card-meta-item">
                                        <i class="fas fa-tag"></i>
                                        <?= htmlspecialchars($tour['mato']) ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="sv-tour-card-divider"></div>

                            <div class="sv-tour-card-footer">
                                <div class="sv-tour-card-price">
                                    <span class="sv-tour-card-price-label">Giá từ</span>
                                    <div>
                                        <?php if ($coKhuyenMai): ?>
                                            <span class="sv-tour-card-price-value"><?= number_format($giaSauGiam, 0, ',', '.') ?>đ</span>
                                            <span class="sv-tour-card-price-old"><?= number_format($giaGoc, 0, ',', '.') ?>đ</span>
                                        <?php else: ?>
                                            <span class="sv-tour-card-price-value"><?= number_format($giaHienThi, 0, ',', '.') ?>đ</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <a href="<?= BASE_URL ?>?act=tour-detail-page&id=<?= $tour['id_goi'] ?>" class="sv-tour-card-btn">
                                    Xem chi tiết <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="sv-view-all sv-animate">
                <a href="<?= BASE_URL ?>?act=tours" class="sv-btn sv-btn-outline sv-btn-lg">
                    Xem tất cả tour <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        <?php else: ?>
            <div class="sv-empty-state">
                <i class="fas fa-map-marked-alt"></i>
                <h3>Chưa có tour nào</h3>
                <p>Các tour du lịch sẽ sớm được cập nhật. Vui lòng quay lại sau!</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Promotions -->
<?php if (!empty($promotionTours)): ?>
<section class="sv-promo-section">
    <div class="container">
        <div class="sv-section-header sv-animate">
            <div class="sv-section-badge" style="background: rgba(240,165,0,0.2); color: var(--accent-light);">
                <i class="fas fa-percentage"></i> Khuyến mãi hot
            </div>
            <h2 class="sv-section-title" style="color: white;">Ưu Đãi Đặc Biệt</h2>
            <p class="sv-section-desc" style="color: rgba(255,255,255,0.7);">Nhanh tay đặt tour với mức giá ưu đãi chưa từng có!</p>
        </div>

        <div class="sv-promo-grid">
            <?php foreach ($promotionTours as $pTour): ?>
                <?php
                $pImg = !empty($pTour['hinhanh']) ? BASE_URL . $pTour['hinhanh'] : BASE_URL . 'assets/images/2.jpg';
                $pGiaGoc = $pTour['giagoi'] ?? 0;
                $pGiam = $pTour['khuyenmai_phantram'] ?? 0;
                $pGiaSauGiam = $pGiaGoc * (1 - ($pGiam / 100));
                ?>
                <a href="<?= BASE_URL ?>?act=tour-detail-page&id=<?= $pTour['id_goi'] ?>" class="sv-promo-card sv-animate">
                    <div class="sv-promo-card-img">
                        <img src="<?= htmlspecialchars($pImg) ?>" alt="<?= htmlspecialchars($pTour['tengoi']) ?>" loading="lazy">
                    </div>
                    <div class="sv-promo-card-info">
                        <div class="sv-promo-card-discount">
                            <i class="fas fa-fire"></i> Giảm <?= $pGiam ?>%
                        </div>
                        <h4><?= htmlspecialchars($pTour['tengoi']) ?></h4>
                        <div class="sv-promo-card-price"><?= number_format($pGiaSauGiam, 0, ',', '.') ?>đ</div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Blog Section -->
<?php if (!empty($latestBlogs)): ?>
<section class="sv-section sv-section-alt">
    <div class="container">
        <div class="sv-section-header sv-animate">
            <div class="sv-section-badge"><i class="fas fa-pen-fancy"></i> Blog du lịch</div>
            <h2 class="sv-section-title">Cẩm Nang Du Lịch</h2>
            <p class="sv-section-desc">Những bài viết hữu ích giúp bạn chuẩn bị cho chuyến đi hoàn hảo.</p>
        </div>

        <div class="sv-blog-grid">
            <?php foreach ($latestBlogs as $blog): ?>
                <?php
                $blogImg = !empty($blog['hinhanh']) ? BASE_URL . $blog['hinhanh'] : BASE_URL . 'assets/images/3.jpg';
                $blogDate = !empty($blog['ngaydang']) ? date('d/m/Y', strtotime($blog['ngaydang'])) : '';
                ?>
                <div class="sv-blog-card sv-animate">
                    <a href="<?= BASE_URL ?>?act=blog-detail-page&id=<?= $blog['id_blog'] ?>">
                        <div class="sv-blog-card-img">
                            <img src="<?= htmlspecialchars($blogImg) ?>" alt="<?= htmlspecialchars($blog['chude'] ?? '') ?>" loading="lazy">
                        </div>
                    </a>
                    <div class="sv-blog-card-body">
                        <?php if ($blogDate): ?>
                            <div class="sv-blog-card-date">
                                <i class="far fa-calendar-alt"></i> <?= $blogDate ?>
                            </div>
                        <?php endif; ?>
                        <a href="<?= BASE_URL ?>?act=blog-detail-page&id=<?= $blog['id_blog'] ?>">
                            <h3 class="sv-blog-card-title"><?= htmlspecialchars($blog['chude'] ?? 'Bài viết') ?></h3>
                        </a>
                        <p class="sv-blog-card-excerpt"><?= htmlspecialchars($blog['tomtat'] ?? '') ?></p>
                        <a href="<?= BASE_URL ?>?act=blog-detail-page&id=<?= $blog['id_blog'] ?>" class="sv-blog-card-link">
                            Đọc tiếp <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="sv-view-all sv-animate">
            <a href="<?= BASE_URL ?>?act=blogs" class="sv-btn sv-btn-outline sv-btn-lg">
                Xem tất cả bài viết <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- CTA Section -->
<section class="sv-section" style="background: linear-gradient(135deg, #1e3a5f, #2d5a8e); text-align: center; color: white;">
    <div class="container sv-animate">
        <h2 style="font-family: var(--font-display); font-size: 36px; font-weight: 700; margin-bottom: 16px;">
            Sẵn Sàng Cho Chuyến Đi Tiếp Theo?
        </h2>
        <p style="font-size: 18px; color: rgba(255,255,255,0.7); max-width: 600px; margin: 0 auto 32px;">
            Liên hệ ngay với chúng tôi để được tư vấn miễn phí và nhận ưu đãi đặc biệt dành riêng cho bạn.
        </p>
        <div style="display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;">
            <a href="<?= BASE_URL ?>?act=tours" class="sv-btn sv-btn-accent sv-btn-lg">
                <i class="fas fa-search"></i> Tìm tour ngay
            </a>
            <a href="<?= BASE_URL ?>?act=lien-he" class="sv-btn sv-btn-white sv-btn-lg">
                <i class="fas fa-phone"></i> Liên hệ tư vấn
            </a>
        </div>
    </div>
</section>

<?php require_once './views/user/footer.php'; ?>
