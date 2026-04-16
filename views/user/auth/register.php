<?php $pageTitle = 'Đăng ký tài khoản'; ?>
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
        min-height: 750px;
    }
    .auth-image {
        flex: 1;
        background: url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=2073&auto=format&fit=crop') center/cover;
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
        margin-bottom: 15px;
    }
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #495057;
    }
    .form-control {
        width: 100%;
        padding: 10px 15px;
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
</style>

<div class="auth-container">
    <div class="container">
        <div class="auth-card" style="flex-direction: row-reverse;">
            <div class="auth-image">
                <div style="position: absolute; bottom: 30px; left: 30px; color: white; text-shadow: 0 2px 4px rgba(0,0,0,0.5);">
                    <h3 style="font-size: 24px; font-weight: 700;">Tham gia cùng StarVel</h3>
                    <p>Đăng ký để nhận được những ưu đãi tour hấp dẫn nhất.</p>
                </div>
            </div>
            <div class="auth-form-container">
                <div class="auth-header">
                    <h2>Đăng Ký</h2>
                    <p>Tạo tài khoản mới để bắt đầu hành trình</p>
                </div>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>

                <form action="<?= BASE_URL ?>?act=client-register" method="POST">
                    <div class="form-group">
                        <label for="hoten">Họ và tên</label>
                        <input type="text" name="hoten" id="hoten" class="form-control" placeholder="Nguyễn Văn A" value="<?= htmlspecialchars($_POST['hoten'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" class="form-control" placeholder="example@email.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Số điện thoại</label>
                        <input type="text" name="phone" id="phone" class="form-control" placeholder="09xxxxxxx" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="password">Mật khẩu</label>
                        <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <div class="form-group">
                        <label for="confirm_password">Xác nhận mật khẩu</label>
                        <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="••••••••" required>
                    </div>
                    
                    <button type="submit" class="btn-auth">Đăng Ký Tài Khoản</button>
                </form>

                <div class="auth-footer">
                    Đã có tài khoản? <a href="<?= BASE_URL ?>?act=client-login">Đăng nhập</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once './views/user/footer.php'; ?>
