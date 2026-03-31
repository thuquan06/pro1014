<?php $pageTitle = 'Blog Du Lịch'; ?>
<?php require_once './views/user/header.php'; ?>

<!-- Page Header -->
<section class="sv-page-header">
    <div class="container sv-animate">
        <h1>Cẩm Nang & Kinh Nghiệm</h1>
        <div class="sv-breadcrumb">
            <a href="<?= BASE_URL ?>">Trang chủ</a>
            <i class="fas fa-chevron-right" style="font-size: 10px;"></i>
            <span>Blog</span>
        </div>
    </div>
</section>

<!-- Blog Content -->
<section class="sv-section" style="padding-top: 60px;">
    <div class="container">
        <?php if (!empty($blogs)): ?>
            <div class="sv-blog-grid">
                <?php foreach ($blogs as $blog): ?>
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
        <?php else: ?>
            <div class="sv-empty-state">
                <i class="fas fa-newspaper"></i>
                <h3>Chưa có bài viết nào</h3>
                <p>Các cẩm nang du lịch sẽ được cập nhật sớm. Vui lòng quay lại sau!</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once './views/user/footer.php'; ?>
