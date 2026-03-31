<?php $pageTitle = 'Danh sách Tour'; ?>
<?php require_once './views/user/header.php'; ?>

<!-- Page Header -->
<section class="sv-page-header">
    <div class="container sv-animate">
        <h1>Khám Phá Các Hành Trình</h1>
        <div class="sv-breadcrumb">
            <a href="<?= BASE_URL ?>">Trang chủ</a>
            <i class="fas fa-chevron-right" style="font-size: 10px;"></i>
            <span>Tour du lịch</span>
        </div>
    </div>
</section>

<!-- Tours Content -->
<section class="sv-section" style="padding-top: 40px;">
    <div class="container">
        
        <!-- Filter Bar -->
        <div class="sv-filter-bar sv-animate">
            <form class="sv-filter-form" action="<?= BASE_URL ?>" method="GET">
                <input type="hidden" name="act" value="tours">
                
                <div class="sv-filter-group">
                    <label>Tìm kiếm</label>
                    <input type="text" name="q" placeholder="Tên tour..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
                </div>

                <div class="sv-filter-group">
                    <label>Nơi xuất phát</label>
                    <select name="noi">
                        <option value="">Tất cả</option>
                        <?php foreach ($origins as $origin): ?>
                            <option value="<?= htmlspecialchars($origin) ?>" <?= (isset($_GET['noi']) && $_GET['noi'] === $origin) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($origin) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="sv-filter-group">
                    <label>Số ngày</label>
                    <input type="text" name="songay" placeholder="VD: 3 ngày 2 đêm" value="<?= htmlspecialchars($_GET['songay'] ?? '') ?>">
                </div>

                <div class="sv-filter-group">
                    <label>Mức giá</label>
                    <select name="gia_max">
                        <option value="">Tất cả mức giá</option>
                        <option value="5000000" <?= (isset($_GET['gia_max']) && $_GET['gia_max'] == '5000000') ? 'selected' : '' ?>>Dưới 5 triệu</option>
                        <option value="10000000" <?= (isset($_GET['gia_max']) && $_GET['gia_max'] == '10000000') ? 'selected' : '' ?>>Dưới 10 triệu</option>
                        <option value="20000000" <?= (isset($_GET['gia_max']) && $_GET['gia_max'] == '20000000') ? 'selected' : '' ?>>Dưới 20 triệu</option>
                    </select>
                </div>

                <button type="submit" class="sv-filter-btn">Lọc kết quả</button>
            </form>
        </div>

        <!-- Tours Grid -->
        <div class="sv-section-header" style="text-align: left; margin-bottom: 30px;">
            <p class="sv-section-desc" style="margin: 0; font-weight: 600;">
                Tìm thấy <span class="sv-text-accent"><?= count($tours) ?></span> tour phù hợp
            </p>
        </div>

        <?php if (!empty($tours)): ?>
            <div class="sv-tours-grid">
                <?php foreach ($tours as $tour): ?>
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

                            <div class="sv-tour-card-divider"></div>

                            <div class="sv-tour-card-footer">
                                <div class="sv-tour-card-price">
                                    <span class="sv-tour-card-price-label">Giá từ</span>
                                    <div>
                                        <?php if ($coKhuyenMai): ?>
                                            <span class="sv-tour-card-price-value"><?= number_format($giaSauGiam, 0, ',', '.') ?>đ</span>
                                        <?php else: ?>
                                            <span class="sv-tour-card-price-value"><?= number_format($giaHienThi, 0, ',', '.') ?>đ</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <a href="<?= BASE_URL ?>?act=tour-detail-page&id=<?= $tour['id_goi'] ?>" class="sv-tour-card-btn">
                                    Chi tiết <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="sv-empty-state">
                <i class="fas fa-search"></i>
                <h3>Không tìm thấy kết quả</h3>
                <p>Thử thay đổi bộ lọc hoặc từ khóa tìm kiếm của bạn.</p>
                <a href="<?= BASE_URL ?>?act=tours" class="sv-btn sv-btn-outline sv-mt-20">Xóa bộ lọc</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once './views/user/footer.php'; ?>
