<?php

class AdminOrderController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireAdmin();
    }

    public function index()
    {
        $status = $_GET['status'] ?? '';
        
        // Get orders with filtering
        if ($status) {
            $sql = "SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id WHERE o.status = ? ORDER BY o.created_at DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$status]);
        } else {
            $sql = "SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC";
            $stmt = $this->db->query($sql);
        }
        
        $orders = $stmt->fetchAll();
        
        $this->view('admin/orders/index', [
            'orders' => $orders,
            'currentStatus' => $status
        ]);
    }

    public function detail($id)
    {
        $orderModel = new Order();
        $order = $orderModel->getById($id);
        
        if (!$order) {
            $this->setFlash('error', 'Không tìm thấy đơn hàng');
            $this->redirect('/admin/orders');
        }
        
        $orderItemModel = new OrderItem();
        $orderItems = $orderItemModel->getByOrder($id);
        
        $this->view('admin/orders/detail', [
            'order' => $order,
            'orderItems' => $orderItems
        ]);
    }

    public function updateStatus()
    {
        $this->verifyCsrfToken();
        
        $orderId = $_POST['order_id'] ?? 0;
        $status = $_POST['status'] ?? '';
        
        if ($orderId <= 0 || empty($status)) {
            $this->setFlash('error', 'Thông tin không hợp lệ');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? '/admin/orders');
        }
        
        $orderModel = new Order();
        if ($orderModel->updateStatus($orderId, $status)) {
            $this->setFlash('success', 'Cập nhật trạng thái đơn hàng thành công');
        } else {
            $this->setFlash('error', 'Trạng thái không hợp lệ');
        }
        
        $this->redirect($_SERVER['HTTP_REFERER'] ?? '/admin/orders');
    }
}