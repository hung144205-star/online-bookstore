<?php

class OrderController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireLogin();
    }

    public function checkout()
    {
        $userId = $_SESSION['user_id'];
        $cartModel = new Cart();
        $cartItems = $cartModel->getByUser($userId);

        if (empty($cartItems)) {
            $this->setFlash('error', 'Giỏ hàng của bạn đang trống');
            $this->redirect('/cart');
        }

        // Calculate total
        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $this->view('order/checkout', [
            'cartItems' => $cartItems,
            'total' => $total
        ]);
    }

    public function place()
    {
        $this->verifyCsrfToken();

        $userId = $_SESSION['user_id'];
        $address = $_POST['address'] ?? '';
        $phone = $_POST['phone'] ?? '';

        if (empty($address) || empty($phone)) {
            $this->setFlash('error', 'Vui lòng điền đầy đủ thông tin giao hàng');
            $this->redirect('/checkout');
        }

        // Get cart items
        $cartModel = new Cart();
        $cartItems = $cartModel->getByUser($userId);

        if (empty($cartItems)) {
            $this->setFlash('error', 'Giỏ hàng của bạn đang trống');
            $this->redirect('/cart');
        }

        // Start transaction
        $this->db->beginTransaction();

        try {
            // Calculate total price
            $totalPrice = 0;
            foreach ($cartItems as $item) {
                $totalPrice += $item['price'] * $item['quantity'];
            }

            // Create order
            $orderModel = new Order();
            $orderId = $orderModel->create($userId, $totalPrice, $address, $phone);

            // Create order items
            $orderItemModel = new OrderItem();
            $orderItemModel->createBulk($orderId, $cartItems);

            // Decrease stock
            $bookModel = new Book();
            foreach ($cartItems as $item) {
                if (!$bookModel->decreaseStock($item['book_id'], $item['quantity'])) {
                    throw new Exception('Số lượng sách trong kho không đủ để hoàn tất đơn hàng.');
                }
            }

            // Clear cart
            $cartModel->clear($userId);

            // Commit transaction
            $this->db->commit();

            $this->setFlash('success', 'Đặt hàng thành công! Mã đơn hàng: ' . $orderId);
            $this->redirect('/order/success/' . $orderId);
        } catch (Exception $e) {
            // Rollback transaction
            $this->db->rollback();
            $this->setFlash('error', $e->getMessage() ?: 'Có lỗi xảy ra khi đặt hàng. Vui lòng thử lại.');
            $this->redirect('/checkout');
        }
    }

    public function success($id)
    {
        $orderModel = new Order();
        $order = $orderModel->getById($id);

        if (!$order || $order['user_id'] != $_SESSION['user_id']) {
            $this->setFlash('error', 'Không tìm thấy đơn hàng');
            $this->redirect('/orders');
        }

        $this->view('order/success', ['order' => $order]);
    }

    public function history()
    {
        $userId = $_SESSION['user_id'];
        $orderModel = new Order();
        $orders = $orderModel->getByUser($userId);

        $this->view('order/history', ['orders' => $orders]);
    }

    public function detail($id)
    {
        $orderModel = new Order();
        $order = $orderModel->getById($id);

        if (!$order || $order['user_id'] != $_SESSION['user_id']) {
            $this->setFlash('error', 'Không tìm thấy đơn hàng');
            $this->redirect('/orders');
        }

        $orderItemModel = new OrderItem();
        $orderItems = $orderItemModel->getByOrder($id);

        $this->view('order/detail', [
            'order' => $order,
            'orderItems' => $orderItems
        ]);
    }
}
