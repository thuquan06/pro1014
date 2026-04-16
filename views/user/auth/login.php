<?php $pageTitle = 'Đăng nhập'; ?>
<?php require_once './views/user/header.php'; ?>

<style>
    .auth-container {
        padding: 80px 0;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        min-height: 70vh;
        display: flex;
        align-items: center;
    }
    .auth-card {
        background: white;
        border-radius: 28px;
        box-shadow: 0 25px 70px rgba(0,0,0,0.15);
        overflow: hidden;
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        width: 100%;
        min-height: 650px;
    }
    .auth-image {
        flex: 1.1;
        background: url('https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?q=80&w=2070&auto=format&fit=crop') center/cover;
        position: relative;
    }
    .auth-form-container {
        flex: 1;
        padding: 80px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .auth-header {
        margin-bottom: 30px;
    }
    .auth-header h2 {
        font-size: 28px;
        font-weight: 700;
        color: #1e3a5f;
        margin-bottom: 10px;
    }
    .auth-header p {
        color: #6c757d;
    }
    .form-group {
        margin-bottom: 20px;
    }
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #495057;
    }
    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #dee2e6;
        border-radius: 10px;
        transition: all 0.3s;
    }
    .form-control:focus {
        border-color: #2d5a8e;
        box-shadow: 0 0 0 3px rgba(45, 90, 142, 0.1);
        outline: none;
    }
    .btn-auth {
        background: #2d5a8e;
        color: white;
        border: none;
        padding: 12px;
        border-radius: 10px;
        width: 100%;
        font-weight: 700;
        margin-top: 10px;
        cursor: pointer;
        transition: all 0.3s;
    }
    .btn-auth:hover {
        background: #1e3a5f;
    }
    .auth-footer {
        margin-top: 25px;
        text-align: center;
        color: #6c757d;
    }
    .auth-footer a {
        color: #2d5a8e;
        font-weight: 700;
    }
    .alert {
        padding: 15px;
        border-radius: 10px;
        margin-bottom: 20px;
    }
    .alert-danger {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    .alert-success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
</style>

<div class="auth-container">
    <div class="container">
        <div class="auth-card">
            <div class="auth-image">
                <div style="position: absolute; bottom: 30px; left: 30px; color: white; text-shadow: 0 2px 4px rgba(0,0,0,0.5);">
                    <h3 style="font-size: 24px; font-weight: 700;">Hành trình bắt đầu từ đây</h3>
                    <p>Đăng nhập để khám phá những tour du lịch tuyệt vời nhất.</p>
                </div>
            </div>
            <div class="auth-form-container">
                <div class="auth-header">
                    <h2>Đăng Nhập</h2>
                    <p>Chào mừng bạn quay trở lại với StarVel</p>
                </div>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>

                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success">
                        <?= $_SESSION['success'] ?>
                        <?php unset($_SESSION['success']); ?>
                    </div>
                <?php endif; ?>

                <form action="<?= BASE_URL ?>?act=client-login" method="POST">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" class="form-control" placeholder="example@email.com" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Mật khẩu</label>
                        <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                        <label style="display: flex; align-items: center; font-weight: 400; cursor: pointer;">
                            <input type="checkbox" style="margin-right: 8px;"> Ghi nhớ đăng nhập
                        </label>
                        <a href="#" style="color: #6c757d; font-size: 14px;">Quên mật khẩu?</a>
                    </div>
                    <button type="submit" class="btn-auth">Đăng Nhập</button>
                </form>

                <div class="auth-footer">
                    Chưa có tài khoản? <a href="<?= BASE_URL ?>?act=client-register">Đăng ký ngay</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once './views/user/footer.php'; ?>
