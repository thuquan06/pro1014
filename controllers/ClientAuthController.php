<?php
/**
 * ClientAuthController - Quản lý đăng ký, đăng nhập cho khách hàng
 */
class ClientAuthController extends BaseController {
    private $clientModel;

    public function __construct() {
        $this->clientModel = new ClientModel();
    }

    /**
     * Hiển thị form đăng nhập client
     */
    public function login() {
        if (isset($_SESSION['user_client'])) {
            $this->redirect(BASE_URL);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleLogin();
            return;
        }

        require_once './views/user/auth/login.php';
    }

    /**
     * Xử lý đăng nhập client
     */
    private function handleLogin() {
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($email) || empty($password)) {
            $error = "Vui lòng nhập đầy đủ email và mật khẩu!";
            require_once './views/user/auth/login.php';
            return;
        }

        $user = $this->clientModel->checkLogin($email, $password);

        if ($user) {
            $_SESSION['user_client'] = $user;
            $_SESSION['success'] = "Chào mừng " . $user['hoten'] . " trở lại!";
            $this->redirect(BASE_URL);
        } else {
            $error = "Email hoặc mật khẩu không chính xác!";
            require_once './views/user/auth/login.php';
        }
    }

    /**
     * Hiển thị form đăng ký
     */
    public function register() {
        if (isset($_SESSION['user_client'])) {
            $this->redirect(BASE_URL);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleRegister();
            return;
        }

        require_once './views/user/auth/register.php';
    }

    /**
     * Xử lý đăng ký
     */
    private function handleRegister() {
        $hoten = trim($_POST['hoten'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $confirm_password = trim($_POST['confirm_password'] ?? '');
        $phone = trim($_POST['phone'] ?? '');

        $errors = [];

        if (empty($hoten)) $errors[] = "Họ tên không được để trống";
        if (empty($email)) $errors[] = "Email không được để trống";
        if (empty($password)) $errors[] = "Mật khẩu không được để trống";
        if ($password !== $confirm_password) $errors[] = "Mật khẩu xác nhận không khớp";
        if (strlen($password) < 6) $errors[] = "Mật khẩu phải từ 6 ký tự";

        if (empty($errors) && $this->clientModel->emailExists($email)) {
            $errors[] = "Email này đã được sử dụng";
        }

        if (empty($errors)) {
            $data = [
                'hoten' => $hoten,
                'email' => $email,
                'password' => $password,
                'phone' => $phone
            ];

            if ($this->clientModel->register($data)) {
                $_SESSION['success'] = "Đăng ký tài khoản thành công! Vui lòng đăng nhập.";
                $this->redirect(BASE_URL . '?act=client-login');
            } else {
                $errors[] = "Có lỗi xảy ra trong quá trình đăng ký";
            }
        }

        $error = implode("<br>", $errors);
        require_once './views/user/auth/register.php';
    }

    /**
     * Đăng xuất client
     */
    public function logout() {
        unset($_SESSION['user_client']);
        $_SESSION['success'] = "Đã đăng xuất tài khoản!";
        $this->redirect(BASE_URL);
    }

    /**
     * Trang cá nhân khách hàng
     */
    public function profile() {
        if (!isset($_SESSION['user_client'])) {
            $this->redirect(BASE_URL . '?act=client-login');
        }

        $userId = $_SESSION['user_client']['id_nguoidung'];
        $user = $this->clientModel->getUserById($userId);

        require_once './views/user/auth/profile.php';
    }
}
