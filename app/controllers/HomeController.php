<?php

class HomeController extends Controller
{
    public function index()
    {
        // Lấy sách nổi bật (8 sách mới nhất)
        $featuredBooks = [];
        try {
            $sql = "SELECT * FROM books ORDER BY created_at DESC LIMIT 8";
            $stmt = $this->db->query($sql);
            $featuredBooks = $stmt->fetchAll();
        } catch (Exception $e) {
            // Xử lý lỗi nếu cần
        }

        // Lấy sách bán chạy (8 sách có nhiều đơn hàng nhất)
        $bestsellerBooks = [];
        try {
            $sql = "SELECT b.*, COUNT(oi.book_id) as order_count 
                    FROM books b 
                    LEFT JOIN order_items oi ON b.id = oi.book_id 
                    GROUP BY b.id 
                    ORDER BY order_count DESC, b.created_at DESC 
                    LIMIT 8";
            $stmt = $this->db->query($sql);
            $bestsellerBooks = $stmt->fetchAll();
        } catch (Exception $e) {
            // Nếu bảng order_items chưa có, lấy sách ngẫu nhiên
            $sql = "SELECT * FROM books ORDER BY RAND() LIMIT 8";
            $stmt = $this->db->query($sql);
            $bestsellerBooks = $stmt->fetchAll();
        }

        // Lấy danh mục
        $categories = [];
        try {
            $sql = "SELECT * FROM categories";
            $stmt = $this->db->query($sql);
            $categories = $stmt->fetchAll();
        } catch (Exception $e) {
            // Xử lý lỗi nếu cần
        }

        // Lấy thống kê website
        $stats = [
            'books' => 0,
            'users' => 0,
            'reviews' => 0,
            'shipping' => 'Giao hàng toàn quốc'
        ];
        try {
            // Đếm số sách
            $sql = "SELECT COUNT(*) as count FROM books";
            $stmt = $this->db->query($sql);
            $stats['books'] = $stmt->fetch()['count'];

            // Đếm số người dùng
            $sql = "SELECT COUNT(*) as count FROM users";
            $stmt = $this->db->query($sql);
            $stats['users'] = $stmt->fetch()['count'];

            // Đếm số đánh giá/đơn hàng
            $sql = "SELECT COUNT(*) as count FROM orders";
            $stmt = $this->db->query($sql);
            $stats['reviews'] = $stmt->fetch()['count'];
        } catch (Exception $e) {
            // Sử dụng giá trị mặc định
            $stats = [
                'books' => 5000,
                'users' => 1200,
                'reviews' => 3000,
                'shipping' => 'Giao hàng toàn quốc'
            ];
        }

        $this->view('home/index', [
            'featuredBooks' => $featuredBooks,
            'bestsellerBooks' => $bestsellerBooks,
            'categories' => $categories,
            'stats' => $stats
        ]);
    }
}