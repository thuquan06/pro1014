<?php
/**
 * ClientModel - Quản lý tài khoản khách hàng (nguoidung)
 */
class ClientModel extends BaseModel {
    
    /**
     * Kiểm tra đăng nhập khách hàng
     * @param string $email
     * @param string $password
     * @return array|false
     */
    public function checkLogin($email, $password) {
        $sql = "SELECT * FROM nguoidung WHERE id_email = :email LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // Kiểm tra mật khẩu (hỗ trợ cả MD5 nếu dự án cũ hoặc Bcrypt)
            if (password_verify($password, $user['matkhau'])) {
                return $user;
            }
            // Fallback MD5 if needed (tùy thuộc vào dự án đã migrate chưa)
            if (md5($password) === $user['matkhau']) {
                // Tự động update sang bcrypt
                $this->updatePassword($user['id_nguoidung'], $password);
                return $user;
            }
        }
        return false;
    }

    /**
     * Đăng ký tài khoản mới
     */
    public function register($data) {
        $sql = "INSERT INTO nguoidung (hoten, id_email, matkhau, sdt_nd, hinhanh, ngaysinh, diachi, ngaytao, ngaycapnhat) 
                VALUES (:hoten, :email, :password, :phone, '', '', '', CURRENT_TIMESTAMP, NOW())";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':hoten' => $data['hoten'],
            ':email' => $data['email'],
            ':password' => password_hash($data['password'], PASSWORD_BCRYPT),
            ':phone' => $data['phone'] ?? ''
        ]);
    }

    /**
     * Kiểm tra email đã tồn tại chưa
     */
    public function emailExists($email) {
        $sql = "SELECT COUNT(*) FROM nguoidung WHERE id_email = :email";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':email' => $email]);
        return $stmt->fetchColumn() > 0;
    }

    /**
     * Cập nhật mật khẩu
     */
    public function updatePassword($id, $newPassword) {
        $sql = "UPDATE nguoidung SET matkhau = :password WHERE id_nguoidung = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':password' => password_hash($newPassword, PASSWORD_BCRYPT),
            ':id' => $id
        ]);
    }

    /**
     * Lấy thông tin user theo ID
     */
    public function getUserById($id) {
        $sql = "SELECT * FROM nguoidung WHERE id_nguoidung = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
