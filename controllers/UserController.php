<?php
/**
 * UserController - Controller cho trang người dùng (frontend)
 * Xử lý hiển thị trang chủ, danh sách tour, chi tiết tour, blog
 */
class UserController
{
    private $model;

    public function __construct()
    {
        $this->model = new UserTourModel();
    }

    /**
     * Trang chủ
     */
    public function home()
    {
        $featuredTours = $this->model->getFeaturedTours(6);
        $promotionTours = $this->model->getPromotionTours(4);
        $latestBlogs = $this->model->getLatestBlogs(3);
        $origins = $this->model->getUniqueOrigins();
        $totalTours = $this->model->countTours();

        require_once './views/user/home.php';
    }

    /**
     * Danh sách tour
     */
    public function tours()
    {
        $keyword = $_GET['q'] ?? '';
        $noixuatphat = $_GET['noi'] ?? '';
        $songay = $_GET['songay'] ?? '';
        $giaMin = $_GET['gia_min'] ?? '';
        $giaMax = $_GET['gia_max'] ?? '';

        if (!empty($keyword) || !empty($noixuatphat) || !empty($songay) || !empty($giaMin) || !empty($giaMax)) {
            $tours = $this->model->searchTours($keyword, $noixuatphat, $songay, $giaMin, $giaMax);
        } else {
            $tours = $this->model->getActiveTours();
        }

        $origins = $this->model->getUniqueOrigins();
        $totalTours = count($tours);

        require_once './views/user/tours.php';
    }

    /**
     * Chi tiết tour
     */
    public function tourDetail()
    {
        $id = $_GET['id'] ?? 0;
        if (!$id) {
            header('Location: ' . BASE_URL . '?act=tours');
            exit;
        }

        $tour = $this->model->getTourDetail($id);
        if (!$tour) {
            header('Location: ' . BASE_URL . '?act=tours');
            exit;
        }

        $departures = $this->model->getTourDepartures($id);
        $gallery = $this->model->getTourGallery($id);
        $policies = $this->model->getTourPolicies($id);
        $relatedTours = $this->model->getRelatedTours($id, $tour['noixuatphat'] ?? '', $tour['songay'] ?? '');

        require_once './views/user/tour-detail.php';
    }

    /**
     * Danh sách blog
     */
    public function blogs()
    {
        $blogs = $this->model->getAllBlogs();
        require_once './views/user/blogs.php';
    }

    /**
     * Chi tiết blog
     */
    public function blogDetail()
    {
        $id = $_GET['id'] ?? 0;
        if (!$id) {
            header('Location: ' . BASE_URL . '?act=blogs');
            exit;
        }

        $blog = $this->model->getBlogDetail($id);
        if (!$blog) {
            header('Location: ' . BASE_URL . '?act=blogs');
            exit;
        }

        $latestBlogs = $this->model->getLatestBlogs(5);
        require_once './views/user/blog-detail.php';
    }

    /**
     * Trang liên hệ
     */
    public function contact()
    {
        require_once './views/user/contact.php';
    }
}
