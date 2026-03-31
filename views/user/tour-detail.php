<?php $pageTitle = $tour['tengoi']; ?>
<?php require_once './views/user/header.php'; ?>

<?php
$tourImage = !empty($tour['hinhanh']) ? BASE_URL . $tour['hinhanh'] : BASE_URL . 'assets/images/1.jpg';
$giaGoc = $tour['giagoi'] ?? 0;
$coKhuyenMai = ($tour['khuyenmai'] ?? 0) == 1 && ($tour['khuyenmai_phantram'] ?? 0) > 0;
$giaTheoNgay = $coKhuyenMai ? $giaGoc * (1 - ($tour['khuyenmai_phantram'] / 100)) : $giaGoc;
$songay = $tour['songay_text'] ?? ($tour['songay'] ?? '');
?>

<section class="sv-page-header" style="background: linear-gradient(rgba(15, 23, 42, 0.8), rgba(30, 58, 95, 0.9)), url('<?= htmlspecialchars($tourImage) ?>') center/cover;">
    <div class="container sv-animate">
        <h1><?= htmlspecialchars($tour['tengoi']) ?></h1>
        <div class="sv-breadcrumb">
            <a href="<?= BASE_URL ?>">Trang chủ</a>
            <i class="fas fa-chevron-right" style="font-size: 10px;"></i>
            <a href="<?= BASE_URL ?>?act=tours">Tour du lịch</a>
            <i class="fas fa-chevron-right" style="font-size: 10px;"></i>
            <span>Chi tiết</span>
        </div>
    </div>
</section>

<section class="sv-tour-detail">
    <div class="container">
        <div class="sv-tour-detail-grid">
            
            <!-- Main Content -->
            <div class="sv-tour-content">
                <!-- Gallery -->
                <?php if (!empty($gallery)): ?>
                    <div class="sv-tour-detail-gallery sv-animate">
                        <!-- Simple gallery placeholder. You can add swiper/carousel here -->
                        <img src="<?= BASE_URL . $gallery[0]['url'] ?>" alt="<?= htmlspecialchars($tour['tengoi']) ?>" id="main-gallery-img">
                        <div style="display: flex; gap: 10px; margin-top: 10px; overflow-x: auto;">
                            <?php foreach ($gallery as $img): ?>
                                <img src="<?= BASE_URL . $img['url'] ?>" style="width: 100px; height: 70px; object-fit: cover; border-radius: 6px; cursor: pointer;" onclick="document.getElementById('main-gallery-img').src='<?= BASE_URL . $img['url'] ?>'">
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="sv-tour-detail-gallery sv-animate">
                        <img src="<?= htmlspecialchars($tourImage) ?>" alt="<?= htmlspecialchars($tour['tengoi']) ?>">
                    </div>
                <?php endif; ?>

                <!-- Overview -->
                <div class="sv-tour-detail-section sv-animate">
                    <h3><i class="fas fa-info-circle"></i> Giới thiệu chung</h3>
                    <div style="font-size: 16px; line-height: 1.8; color: var(--text-secondary);">
                        <?= nl2br(htmlspecialchars($tour['chitietgoi'] ?? 'Thông tin chi tiết đang được cập nhật.')) ?>
                    </div>
                </div>

                <!-- Itinerary -->
                <?php if (!empty($tour['chuongtrinh'])): ?>
                    <div class="sv-tour-detail-section sv-animate">
                        <h3><i class="fas fa-map-marked-alt"></i> Chương trình tour</h3>
                        <div style="font-size: 16px; line-height: 1.8; color: var(--text-secondary);">
                            <?= $tour['chuongtrinh'] ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Notes -->
                <?php if (!empty($tour['luuy'])): ?>
                    <div class="sv-tour-detail-section sv-animate">
                        <h3><i class="fas fa-exclamation-triangle"></i> Lưu ý</h3>
                        <div style="font-size: 16px; line-height: 1.8; color: var(--text-secondary);">
                            <?= nl2br(htmlspecialchars($tour['luuy'])) ?>
                        </div>
                    </div>
                <?php endif; ?>

            </div>

            <!-- Sidebar -->
            <div class="sv-tour-sidebar">
                <div class="sv-tour-sidebar-card sv-animate">
                    
                    <div class="sv-tour-sidebar-price">
                        <div class="sv-tour-sidebar-price-label">Giá từ</div>
                        <?php if ($coKhuyenMai): ?>
                            <div class="sv-tour-sidebar-price-value">
                                <?= number_format($giaTheoNgay, 0, ',', '.') ?>đ
                            </div>
                            <div style="text-decoration: line-through; color: var(--text-light);">
                                <?= number_format($giaGoc, 0, ',', '.') ?>đ
                            </div>
                            <div style="display: inline-block; padding: 4px 10px; background: var(--danger); color: white; border-radius: 20px; font-size: 12px; font-weight: bold; margin-top: 5px;">
                                Giảm <?= $tour['khuyenmai_phantram'] ?>%
                            </div>
                        <?php else: ?>
                            <div class="sv-tour-sidebar-price-value">
                                <?= number_format($giaTheoNgay, 0, ',', '.') ?>đ
                            </div>
                        <?php endif; ?>
                        <div class="sv-tour-sidebar-price-unit">/ người lớn</div>
                    </div>

                    <ul class="sv-tour-info-list" style="margin-bottom: 24px;">
                        <li>
                            <i class="fas fa-barcode"></i>
                            <strong>Mã tour:</strong>
                            <span><?= htmlspecialchars($tour['mato'] ?? 'Đang cập nhật') ?></span>
                        </li>
                        <li>
                            <i class="fas fa-clock"></i>
                            <strong>Thời gian:</strong>
                            <span><?= htmlspecialchars($songay ?: 'Đang cập nhật') ?></span>
                        </li>
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <strong>Khởi hành:</strong>
                            <span><?= htmlspecialchars($tour['noixuatphat'] ?? 'Đang cập nhật') ?></span>
                        </li>
                        <li>
                            <i class="fas fa-globe"></i>
                            <strong>Loại hình:</strong>
                            <span><?= (($tour['nuocngoai'] ?? 0) == 1) ? 'Tour quốc tế' : 'Tour trong nước' ?></span>
                        </li>
                    </ul>

                    <!-- Departures Section directly in sidebar or link to booking -->
                    <h4 style="font-size: 16px; margin-bottom: 12px;">Lịch khởi hành & Đặt chỗ</h4>
                    
                    <?php if (!empty($departures)): ?>
                        <div style="display: flex; flex-direction: column; gap: 10px;">
                            <?php foreach ($departures as $dep): ?>
                                <?php 
                                    $con_cho = ($dep['so_cho'] ?? 0) - ($dep['so_cho_da_dat'] ?? 0);
                                    $is_full = $con_cho <= 0;
                                ?>
                                <div style="border: 1px solid var(--border); border-radius: var(--radius); padding: 12px;">
                                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                                        <strong><?= date('d/m/Y', strtotime($dep['ngay_khoi_hanh'])) ?></strong>
                                        <?php if ($is_full): ?>
                                            <span style="color: var(--danger); font-size: 13px; font-weight: bold;">Hết chỗ</span>
                                        <?php else: ?>
                                            <span style="color: var(--success); font-size: 13px;">Còn <?= $con_cho ?> chỗ</span>
                                        <?php endif; ?>
                                    </div>
                                    <div style="font-size: 14px; color: var(--danger); font-weight: bold; margin-bottom: 8px;">
                                        <?= number_format($dep['gia_nguoi_lon'], 0, ',', '.') ?>đ
                                    </div>
                                    <?php if (!$is_full): ?>
                                        <button onclick="alert('Tính năng đặt tour trực tuyến cho khách lẻ sẽ sơm ra mắt. Vui lòng liên hệ Admin để đặt chỗ!')" class="sv-btn sv-btn-accent" style="width: 100%; padding: 8px;">
                                            Đặt tour này
                                        </button>
                                    <?php else: ?>
                                        <button disabled class="sv-btn" style="width: 100%; padding: 8px; background: #e2e8f0; color: #94a3b8; cursor: not-allowed;">
                                            Vui lòng chọn ngày khác
                                        </button>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="sv-empty-state" style="padding: 20px 0;">
                            <p style="font-size: 14px;">Chưa có lịch khởi hành mới.</p>
                            <p style="font-size: 14px; margin-top: 5px;">Vui lòng liên hệ hotline: <strong>090 123 4567</strong></p>
                        </div>
                    <?php endif; ?>
                    
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Related Tours -->
<?php if (!empty($relatedTours)): ?>
<section class="sv-section sv-section-alt">
    <div class="container">
        <div class="sv-section-header sv-animate">
            <h2 class="sv-section-title">Tour Gợi Ý Cho Bạn</h2>
            <p class="sv-section-desc">Các hành trình có thể bạn sẽ quan tâm</p>
        </div>
        <div class="sv-tours-grid">
            <?php foreach ($relatedTours as $rTour): ?>
                <?php
                $rImage = !empty($rTour['hinhanh']) ? BASE_URL . $rTour['hinhanh'] : BASE_URL . 'assets/images/1.jpg';
                $rGiaHienThi = $rTour['gia_tu'] ?? $rTour['giagoi'] ?? 0;
                ?>
                <div class="sv-tour-card sv-animate">
                    <a href="<?= BASE_URL ?>?act=tour-detail-page&id=<?= $rTour['id_goi'] ?>">
                        <div class="sv-tour-card-img">
                            <img src="<?= htmlspecialchars($rImage) ?>" alt="<?= htmlspecialchars($rTour['tengoi']) ?>" loading="lazy">
                        </div>
                    </a>
                    <div class="sv-tour-card-body">
                        <a href="<?= BASE_URL ?>?act=tour-detail-page&id=<?= $rTour['id_goi'] ?>">
                            <h3 class="sv-tour-card-title"><?= htmlspecialchars($rTour['tengoi']) ?></h3>
                        </a>
                        <div class="sv-tour-card-footer">
                            <div class="sv-tour-card-price">
                                <span class="sv-tour-card-price-value" style="font-size: 18px;"><?= number_format($rGiaHienThi, 0, ',', '.') ?>đ</span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php require_once './views/user/footer.php'; ?>
