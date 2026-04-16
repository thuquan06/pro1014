<?php $pageTitle = 'Trang cá nhân'; ?>
<?php require_once './views/user/header.php'; ?>

<style>
    .profile-container {
        padding: 80px 0;
        background: #f8f9fa;
    }
    .profile-wrapper {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 30px;
    }
    .profile-sidebar {
        background: white;
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        text-align: center;
    }
    .profile-avatar {
        width: 120px;
        height: 120px;
        border-radius: 60px;
        background: #2d5a8e;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
        font-weight: 700;
        margin: 0 auto 20px;
    }
    .profile-name {
        font-size: 20px;
        font-weight: 700;
        color: #1e3a5f;
        margin-bottom: 5px;
    }
    .profile-email {
        color: #6c757d;
        font-size: 14px;
        margin-bottom: 25px;
    }
    .profile-nav {
        text-align: left;
    }
    .profile-nav-item {
        display: flex;
        align-items: center;
        padding: 12px 15px;
        border-radius: 10px;
        color: #495057;
        margin-bottom: 5px;
        transition: all 0.3s;
    }
    .profile-nav-item:hover, .profile-nav-item.active {
        background: #f0f4f8;
        color: #2d5a8e;
    }
    .profile-nav-item i {
        margin-right: 12px;
        width: 20px;
    }
    .profile-content {
        background: white;
        border-radius: 15px;
        padding: 40px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
    .profile-section-title {
        font-size: 22px;
        font-weight: 700;
        color: #1e3a5f;
        margin-bottom: 30px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
    }
    .info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
    }
    .info-item label {
        display: block;
        font-size: 14px;
        color: #6c757d;
        margin-bottom: 5px;
    }
    .info-item p {
        font-weight: 600;
        color: #1e3a5f;
    }
</style>

<div class="profile-container">
    <div class="container">
        <div class="profile-wrapper">
            <aside class="profile-sidebar">
                <div class="profile-avatar">
                    <?= mb_strtoupper(mb_substr($user['hoten'], 0, 1)) ?>
                </div>
                <h2 class="profile-name"><?= htmlspecialchars($user['hoten']) ?></h2>
                <p class="profile-email"><?= htmlspecialchars($user['id_email']) ?></p>
                
                <nav class="profile-nav">
                    <a href="#" class="profile-nav-item active">
                        <i class="fas fa-user"></i> Thông tin cá nhân
                    </a>
                    <a href="#" class="profile-nav-item">
                        <i class="fas fa-history"></i> Lịch sử đặt tour
                    </a>
                    <a href="#" class="profile-nav-item">
                        <i class="fas fa-bell"></i> Thông báo
                    </a>
                    <hr style="margin: 15px 0; border: none; border-top: 1px solid #eee;">
                    <a href="<?= BASE_URL ?>?act=client-logout" class="profile-nav-item" style="color: #dc3545;">
                        <i class="fas fa-sign-out-alt"></i> Đăng xuất
                    </a>
                </nav>
            </aside>

            <main class="profile-content">
                <h3 class="profile-section-title">Thông Tin Cá Nhân</h3>
                
                <div class="info-grid">
                    <div class="info-item">
                        <label>Họ và tên</label>
                        <p Hudson><?= htmlspecialchars($user['hoten']) ?></p>
                    </div>
                    <div class="info-item">
                        <label>Email</label>
                        <p><?= htmlspecialchars($user['id_email']) ?></p>
                    </div>
                    <div class="info-item">
                        <label>Số điện thoại</label>
                        <p><?= htmlspecialchars($user['sdt_nd'] ?: 'Chưa cập nhật') ?></p>
                    </div>
                    <div class="info-item">
                        <label>Ngày sinh</label>
                        <p><?= htmlspecialchars($user['ngaysinh'] ?: 'Chưa cập nhật') ?></p>
                    </div>
                    <div class="info-item" style="grid-column: span 2;">
                        <label>Địa chỉ</label>
                        <p><?= htmlspecialchars($user['diachi'] ?: 'Chưa cập nhật') ?></p>
                    </div>
                </div>

                <div style="margin-top: 40px;">
                    <button class="sv-btn sv-btn-primary">
                        <i class="fas fa-edit"></i> Chỉnh sửa thông tin
                    </button>
                </div>
            </main>
        </div>
    </div>
</div>

<?php require_once './views/user/footer.php'; ?>
