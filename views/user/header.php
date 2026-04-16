<?php
/**
 * Header chung cho trang người dùng
 */
$currentAct = $_GET['act'] ?? 'home';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="StarVel - Công ty du lịch uy tín hàng đầu Việt Nam. Khám phá các tour du lịch trong nước và quốc tế với giá tốt nhất.">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | StarVel Travel' : 'StarVel Travel - Du Lịch Chất Lượng Cao' ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?= BASE_URL ?>assets/images/favicon.ico">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/user.css">
</head>
<body>

<!-- Header -->
<header class="sv-header" id="sv-header">
    <div class="container">
        <a href="<?= BASE_URL ?>" class="sv-logo">
            <div class="sv-logo-icon">S</div>
            StarVel
        </a>

        <nav class="sv-nav" id="sv-nav">
            <a href="<?= BASE_URL ?>" class="<?= $currentAct === 'home' ? 'active' : '' ?>">
                <i class="fas fa-home"></i> Trang chủ
            </a>
            <a href="<?= BASE_URL ?>?act=tours" class="<?= $currentAct === 'tours' ? 'active' : '' ?>">
                <i class="fas fa-map-marked-alt"></i> Tour du lịch
            </a>
            <a href="<?= BASE_URL ?>?act=blogs" class="<?= in_array($currentAct, ['blogs', 'blog-detail-page']) ? 'active' : '' ?>">
                <i class="fas fa-newspaper"></i> Blog
            </a>
            <a href="<?= BASE_URL ?>?act=lien-he" class="<?= $currentAct === 'lien-he' ? 'active' : '' ?>">
                <i class="fas fa-envelope"></i> Liên hệ
            </a>
        </nav>

        <div class="sv-header-actions">
            <?php if (isset($_SESSION['user_client'])): ?>
                <div class="sv-user-menu">
                    <a href="<?= BASE_URL ?>?act=client-profile" class="sv-user-info">
                        <i class="fas fa-user-circle"></i>
                        <span><?= htmlspecialchars($_SESSION['user_client']['hoten']) ?></span>
                    </a>
                    <a href="<?= BASE_URL ?>?act=client-logout" class="sv-logout-link" title="Đăng xuất">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                </div>
            <?php else: ?>
                <div class="sv-auth-links">
                    <a href="<?= BASE_URL ?>?act=client-login" class="sv-btn-login">Đăng nhập</a>
                    <a href="<?= BASE_URL ?>?act=client-register" class="sv-btn-register">Đăng ký</a>
                </div>
            <?php endif; ?>

            <button class="sv-menu-toggle" id="sv-menu-toggle" aria-label="Menu">
                <span></span>
            </button>
        </div>
    </div>
</header>
