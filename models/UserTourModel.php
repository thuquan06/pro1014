<?php
/**
 * UserTourModel - Model cho trang người dùng (frontend)
 * Lấy dữ liệu tour, lịch khởi hành, blog cho hiển thị công khai
 */
class UserTourModel
{
    private $conn;

    public function __construct()
    {
        $this->conn = connectDB();
    }

    /**
     * Lấy tất cả tour đang hoạt động
     */
    public function getActiveTours($limit = null, $offset = 0)
    {
        $sql = "SELECT g.*, 
                       (SELECT MIN(lkh.gia_nguoi_lon) FROM lich_khoi_hanh lkh WHERE lkh.id_tour = g.id_goi AND lkh.trang_thai = 1 AND lkh.ngay_khoi_hanh >= CURDATE()) as gia_tu,
                       (SELECT COUNT(*) FROM lich_khoi_hanh lkh WHERE lkh.id_tour = g.id_goi AND lkh.trang_thai = 1 AND lkh.ngay_khoi_hanh >= CURDATE()) as so_lich_kh,
                       (SELECT MIN(lkh.ngay_khoi_hanh) FROM lich_khoi_hanh lkh WHERE lkh.id_tour = g.id_goi AND lkh.trang_thai = 1 AND lkh.ngay_khoi_hanh >= CURDATE()) as ngay_kh_gan_nhat
                FROM goidulich g
                WHERE g.trangthai = 1
                ORDER BY g.ngaydang DESC";
        
        if ($limit !== null) {
            $sql .= " LIMIT :limit OFFSET :offset";
        }
        
        $stmt = $this->conn->prepare($sql);
        if ($limit !== null) {
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Lấy tour nổi bật (có nhiều booking nhất)
     */
    public function getFeaturedTours($limit = 6)
    {
        $sql = "SELECT g.*, 
                       (SELECT MIN(lkh.gia_nguoi_lon) FROM lich_khoi_hanh lkh WHERE lkh.id_tour = g.id_goi AND lkh.trang_thai = 1 AND lkh.ngay_khoi_hanh >= CURDATE()) as gia_tu,
                       (SELECT COUNT(*) FROM lich_khoi_hanh lkh WHERE lkh.id_tour = g.id_goi AND lkh.trang_thai = 1 AND lkh.ngay_khoi_hanh >= CURDATE()) as so_lich_kh,
                       (SELECT MIN(lkh.ngay_khoi_hanh) FROM lich_khoi_hanh lkh WHERE lkh.id_tour = g.id_goi AND lkh.trang_thai = 1 AND lkh.ngay_khoi_hanh >= CURDATE()) as ngay_kh_gan_nhat
                FROM goidulich g
                WHERE g.trangthai = 1
                ORDER BY g.ngaydang DESC
                LIMIT :limit";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Lấy tour khuyến mãi
     */
    public function getPromotionTours($limit = 4)
    {
        $sql = "SELECT g.*, 
                       (SELECT MIN(lkh.gia_nguoi_lon) FROM lich_khoi_hanh lkh WHERE lkh.id_tour = g.id_goi AND lkh.trang_thai = 1 AND lkh.ngay_khoi_hanh >= CURDATE()) as gia_tu,
                       (SELECT MIN(lkh.ngay_khoi_hanh) FROM lich_khoi_hanh lkh WHERE lkh.id_tour = g.id_goi AND lkh.trang_thai = 1 AND lkh.ngay_khoi_hanh >= CURDATE()) as ngay_kh_gan_nhat
                FROM goidulich g
                WHERE g.trangthai = 1 AND g.khuyenmai = 1
                ORDER BY g.ngaydang DESC
                LIMIT :limit";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Lấy chi tiết tour theo ID
     */
    public function getTourDetail($id)
    {
        $sql = "SELECT g.* FROM goidulich g WHERE g.id_goi = :id AND g.trangthai = 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Lấy lịch khởi hành của tour (chỉ lấy ngày trong tương lai)
     */
    public function getTourDepartures($tourId)
    {
        $sql = "SELECT lkh.* 
                FROM lich_khoi_hanh lkh
                WHERE lkh.id_tour = :tour_id 
                  AND lkh.trang_thai = 1 
                  AND lkh.ngay_khoi_hanh >= CURDATE()
                ORDER BY lkh.ngay_khoi_hanh ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':tour_id' => $tourId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Lấy gallery ảnh tour
     */
    public function getTourGallery($tourId)
    {
        try {
            $sql = "SELECT * FROM tour_hinhanh WHERE id_goi = :id ORDER BY la_dai_dien DESC, id ASC";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([':id' => $tourId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Lấy chính sách tour
     */
    public function getTourPolicies($tourId)
    {
        try {
            $sql = "SELECT * FROM tour_chinhsach WHERE id_goi = :id ORDER BY id ASC";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([':id' => $tourId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Tìm kiếm tour
     */
    public function searchTours($keyword, $noixuatphat = '', $songay = '', $giaMin = '', $giaMax = '')
    {
        $sql = "SELECT g.*, 
                       (SELECT MIN(lkh.gia_nguoi_lon) FROM lich_khoi_hanh lkh WHERE lkh.id_tour = g.id_goi AND lkh.trang_thai = 1 AND lkh.ngay_khoi_hanh >= CURDATE()) as gia_tu,
                       (SELECT COUNT(*) FROM lich_khoi_hanh lkh WHERE lkh.id_tour = g.id_goi AND lkh.trang_thai = 1 AND lkh.ngay_khoi_hanh >= CURDATE()) as so_lich_kh,
                       (SELECT MIN(lkh.ngay_khoi_hanh) FROM lich_khoi_hanh lkh WHERE lkh.id_tour = g.id_goi AND lkh.trang_thai = 1 AND lkh.ngay_khoi_hanh >= CURDATE()) as ngay_kh_gan_nhat
                FROM goidulich g
                WHERE g.trangthai = 1";
        $params = [];

        if (!empty($keyword)) {
            $sql .= " AND (g.tengoi LIKE :keyword OR g.chitietgoi LIKE :keyword2 OR g.noixuatphat LIKE :keyword3)";
            $params[':keyword'] = '%' . $keyword . '%';
            $params[':keyword2'] = '%' . $keyword . '%';
            $params[':keyword3'] = '%' . $keyword . '%';
        }

        if (!empty($noixuatphat)) {
            $sql .= " AND g.noixuatphat LIKE :noi";
            $params[':noi'] = '%' . $noixuatphat . '%';
        }

        if (!empty($songay)) {
            $sql .= " AND g.songay = :songay";
            $params[':songay'] = $songay;
        }

        if (!empty($giaMin)) {
            $sql .= " AND g.giagoi >= :giaMin";
            $params[':giaMin'] = (float)$giaMin;
        }

        if (!empty($giaMax)) {
            $sql .= " AND g.giagoi <= :giaMax";
            $params[':giaMax'] = (float)$giaMax;
        }

        $sql .= " ORDER BY g.ngaydang DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Lấy danh sách blog mới nhất
     */
    public function getLatestBlogs($limit = 3)
    {
        try {
            $sql = "SELECT * FROM blog ORDER BY ngaydang DESC LIMIT :limit";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Lấy tất cả blog
     */
    public function getAllBlogs()
    {
        try {
            $sql = "SELECT * FROM blog ORDER BY ngaydang DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Lấy chi tiết blog
     */
    public function getBlogDetail($id)
    {
        try {
            $sql = "SELECT * FROM blog WHERE id_blog = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([':id' => $id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return null;
        }
    }

    /**
     * Đếm tổng số tour
     */
    public function countTours()
    {
        $sql = "SELECT COUNT(*) FROM goidulich WHERE trangthai = 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchColumn();
    }

    /**
     * Lấy danh sách nơi xuất phát (duy nhất)
     */
    public function getUniqueOrigins()
    {
        $sql = "SELECT DISTINCT noixuatphat FROM goidulich WHERE trangthai = 1 AND noixuatphat IS NOT NULL AND noixuatphat != '' ORDER BY noixuatphat ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    /**
     * Lấy tour liên quan (cùng nơi xuất phát hoặc cùng số ngày)
     */
    public function getRelatedTours($tourId, $noixuatphat = '', $songay = '', $limit = 4)
    {
        $sql = "SELECT g.*, 
                       (SELECT MIN(lkh.gia_nguoi_lon) FROM lich_khoi_hanh lkh WHERE lkh.id_tour = g.id_goi AND lkh.trang_thai = 1 AND lkh.ngay_khoi_hanh >= CURDATE()) as gia_tu
                FROM goidulich g
                WHERE g.trangthai = 1 AND g.id_goi != :id
                  AND (g.noixuatphat LIKE :noi OR g.songay = :songay)
                ORDER BY g.ngaydang DESC
                LIMIT :limit";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':id', $tourId, PDO::PARAM_INT);
        $stmt->bindValue(':noi', '%' . $noixuatphat . '%');
        $stmt->bindValue(':songay', $songay);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
