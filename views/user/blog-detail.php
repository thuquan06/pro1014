<?php $pageTitle = $blog['chude'] ?? 'Chi tiết bài viết'; ?>
<?php require_once './views/user/header.php'; ?>

<?php
$blogImg = !empty($blog['hinhanh']) ? BASE_URL . $blog['hinhanh'] : BASE_URL . 'assets/images/3.jpg';
$blogDate = !empty($blog['ngaydang']) ? date('d/m/Y', strtotime($blog['ngaydang'])) : '';
?>

<!-- Page Header (Image background) -->
<section class="sv-page-header" style="background: linear-gradient(rgba(15, 23, 42, 0.7), rgba(30, 58, 95, 0.9)), url('<?= htmlspecialchars($blogImg) ?>') center/cover;">
    <div class="container sv-animate" style="max-width: 900px; text-align: left;">
        <?php if ($blogDate): ?>
            <div style="color: var(--accent); font-weight: 600; margin-bottom: 12px; font-size: 15px;">
                <i class="far fa-calendar-alt"></i> <?= $blogDate ?>
            </div>
        <?php endif; ?>
        <h1 style="font-size: 40px; text-align: left; max-width: 100%;"><?= htmlspecialchars($blog['chude'] ?? 'Không có tựa đề') ?></h1>
        <div class="sv-breadcrumb" style="justify-content: flex-start;">
            <a href="<?= BASE_URL ?>">Trang chủ</a>
            <i class="fas fa-chevron-right" style="font-size: 10px;"></i>
            <a href="<?= BASE_URL ?>?act=blogs">Blog</a>
            <i class="fas fa-chevron-right" style="font-size: 10px;"></i>
            <span>Chi tiết</span>
        </div>
    </div>
</section>

<!-- Blog Article -->
<section class="sv-section" style="padding-top: 60px;">
    <div class="container" style="display: grid; grid-template-columns: 2fr 1fr; gap: 40px;">
        
        <!-- Main Article -->
        <div class="sv-animate">
            <div style="background: white; border-radius: var(--radius-lg); padding: 40px; border: 1px solid var(--border-light); font-size: 17px; line-height: 1.8; color: var(--text-primary);">
                <?php if (!empty($blog['tomtat'])): ?>
                    <p style="font-size: 20px; font-style: italic; color: var(--text-secondary); margin-bottom: 30px; border-left: 4px solid var(--accent); padding-left: 20px;">
                        <?= nl2br(htmlspecialchars($blog['tomtat'])) ?>
                    </p>
                <?php endif; ?>

                <div class="blog-content">
                    <?= $blog['noidung'] ?? 'Nội dung đang được cập nhật.' ?>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="sv-tour-sidebar sv-animate">
            <div class="sv-tour-sidebar-card">
                <h4 style="font-size: 18px; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid var(--border-light);">Bài viết mới nhất</h4>
                
                <?php if (!empty($latestBlogs)): ?>
                    <div style="display: flex; flex-direction: column; gap: 16px;">
                        <?php foreach ($latestBlogs as $lb): ?>
                            <?php if ($lb['id_blog'] != $blog['id_blog']): ?>
                                <a href="<?= BASE_URL ?>?act=blog-detail-page&id=<?= $lb['id_blog'] ?>" style="display: flex; gap: 12px; align-items: flex-start;">
                                    <img src="<?= !empty($lb['hinhanh']) ? BASE_URL . $lb['hinhanh'] : BASE_URL . 'assets/images/3.jpg' ?>" 
                                         style="width: 80px; height: 60px; object-fit: cover; border-radius: 6px; flex-shrink: 0;">
                                    <div>
                                        <h5 style="font-size: 14px; line-height: 1.4; color: var(--text-primary); display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; transition: color 0.3s;" onmouseover="this.style.color='var(--primary)'" onmouseout="this.style.color='var(--text-primary)'">
                                            <?= htmlspecialchars($lb['chude']) ?>
                                        </h5>
                                    </div>
                                </a>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="sv-tour-sidebar-card" style="margin-top: 24px;">
                <h4 style="font-size: 18px; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid var(--border-light);">Hỗ trợ đặt tour</h4>
                <div style="background: rgba(30,58,95,0.05); padding: 20px; border-radius: var(--radius); text-align: center;">
                    <i class="fas fa-headset" style="font-size: 32px; color: var(--primary); margin-bottom: 12px;"></i>
                    <p style="font-size: 14px; color: var(--text-secondary); margin-bottom: 12px;">Liên hệ ngay với chúng tôi để nhận tư vấn tốt nhất cho chuyến đi của bạn.</p>
                    <a href="tel:0901234567" class="sv-btn sv-btn-primary" style="width: 100%;"><i class="fas fa-phone"></i> 090 123 4567</a>
                </div>
            </div>
        </div>

    </div>
</section>

<style>
    .blog-content img {
        max-width: 100%;
        height: auto;
        border-radius: 8px;
        margin: 20px 0;
    }
    .blog-content h2, .blog-content h3 {
        margin-top: 30px;
        margin-bottom: 15px;
        color: var(--primary);
    }
    .blog-content ul {
        list-style-type: disc;
        margin-left: 20px;
        margin-bottom: 20px;
    }
    .blog-content p {
        margin-bottom: 15px;
    }
</style>

<?php require_once './views/user/footer.php'; ?>
