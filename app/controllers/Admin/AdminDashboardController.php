<?php

class AdminDashboardController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireAdmin();
    }

    public function index()
    {
        // Tổng doanh thu hôm nay
        $today = date('Y-m-d');
        $sql = "SELECT SUM(total_price) as total_revenue FROM orders WHERE DATE(created_at) = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$today]);
        $todayRevenue = $stmt->fetchColumn() ?: 0;

        // Tổng đơn hàng hôm nay
        $sql = "SELECT COUNT(*) as total_orders FROM orders WHERE DATE(created_at) = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$today]);
        $todayOrders = $stmt->fetchColumn() ?: 0;

        // Tổng số sách
        $sql = "SELECT COUNT(*) as total_books FROM books";
        $stmt = $this->db->query($sql);
        $totalBooks = $stmt->fetchColumn() ?: 0;

        // Tổng số người dùng
        $sql = "SELECT COUNT(*) as total_users FROM users";
        $stmt = $this->db->query($sql);
        $totalUsers = $stmt->fetchColumn() ?: 0;

        // Đơn hàng gần đây
        $sql = "SELECT o.*, u.name AS user_name
            FROM orders o
            JOIN users u ON o.user_id = u.id
            ORDER BY o.created_at DESC
            LIMIT 5";
        $stmt = $this->db->query($sql);
        $recentOrders = $stmt->fetchAll();

        $this->view('admin/dashboard', [
            'todayRevenue' => $todayRevenue,
            'todayOrders' => $todayOrders,
            'totalBooks' => $totalBooks,
            'totalUsers' => $totalUsers,
            'recentOrders' => $recentOrders
        ]);
    }
}
