<?php

class CartController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireLogin();
    }

    public function index()
    {
        $userId = $_SESSION['user_id'];
        $cartModel = new Cart();
        $cartItems = $cartModel->getByUser($userId);
        
        // Calculate total
        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        $this->view('cart/index', [
            'cartItems' => $cartItems,
            'total' => $total
        ]);
    }

    public function add()
    {
        $this->verifyCsrfToken();
        
        $userId = $_SESSION['user_id'];
        $bookId = $_POST['book_id'] ?? 0;
        $quantity = $_POST['quantity'] ?? 1;
        
        if ($bookId <= 0 || $quantity <= 0) {
            $this->setFlash('error', 'Thông tin không hợp lệ');
            $this->redirect('/books');
        }
        
        // Check if book exists and has stock
        $bookModel = new Book();
        $book = $bookModel->getById($bookId);
        
        if (!$book) {
            $this->setFlash('error', 'Sách không tồn tại');
            $this->redirect('/books');
        }
        
        if ($book['stock'] <= 0) {
            $this->setFlash('error', 'Sách đã hết hàng');
            $this->redirect('/books/' . $bookId);
        }
        
        if ($quantity > $book['stock']) {
            $this->setFlash('error', 'Số lượng vượt quá tồn kho (' . $book['stock'] . ' quyển)');
            $this->redirect('/books/' . $bookId);
        }
        
        $cartModel = new Cart();
        $cartModel->add($userId, $bookId, $quantity);
        
        $this->setFlash('success', 'Đã thêm sách vào giỏ hàng');
        $this->redirect('/books/' . $bookId);
    }

    public function update()
    {
        $this->verifyCsrfToken();
        
        $userId = $_SESSION['user_id'];
        $bookId = $_POST['book_id'] ?? 0;
        $quantity = $_POST['quantity'] ?? 0;
        
        if ($bookId <= 0) {
            $this->setFlash('error', 'Thông tin không hợp lệ');
            $this->redirect('/cart');
        }
        
        // Check if book exists and has enough stock
        $bookModel = new Book();
        $book = $bookModel->getById($bookId);
        
        if (!$book) {
            $this->setFlash('error', 'Sách không tồn tại');
            $this->redirect('/cart');
        }
        
        if ($quantity > $book['stock']) {
            $this->setFlash('error', 'Số lượng vượt quá tồn kho (' . $book['stock'] . ' quyển)');
            $this->redirect('/cart');
        }
        
        $cartModel = new Cart();
        $cartModel->update($userId, $bookId, $quantity);
        
        $this->setFlash('success', 'Cập nhật giỏ hàng thành công');
        $this->redirect('/cart');
    }

    public function remove()
    {
        $this->verifyCsrfToken();
        
        $userId = $_SESSION['user_id'];
        $bookId = $_POST['book_id'] ?? 0;
        
        if ($bookId <= 0) {
            $this->setFlash('error', 'Thông tin không hợp lệ');
            $this->redirect('/cart');
        }
        
        $cartModel = new Cart();
        $cartModel->remove($userId, $bookId);
        
        $this->setFlash('success', 'Đã xóa sách khỏi giỏ hàng');
        $this->redirect('/cart');
    }
}