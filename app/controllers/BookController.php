<?php

class BookController extends Controller
{
    public function index()
    {
        $bookModel = new Book();
        $categoryModel = new Category();
        
        // Get category filter
        $categoryId = $_GET['category'] ?? null;
        $sort = $_GET['sort'] ?? 'created_at';
        $order = $_GET['order'] ?? 'desc';
        $page = $_GET['page'] ?? 1;
        $limit = 12;
        $offset = ($page - 1) * $limit;
        
        // Validate sort parameter
        $allowedSorts = ['title', 'price', 'created_at'];
        if (!in_array($sort, $allowedSorts)) {
            $sort = 'created_at';
        }
        
        // Validate order parameter
        $order = strtolower($order) === 'asc' ? 'asc' : 'desc';
        
        // Get books based on filters
        if ($categoryId) {
            $books = $bookModel->getByCategory($categoryId, $limit, $offset);
            $totalBooks = count($bookModel->getByCategory($categoryId, 10000, 0));
        } else {
            $books = $bookModel->getAll($limit, $offset);
            $totalBooks = count($bookModel->getAll(10000, 0));
        }
        
        // Get all categories for sidebar
        $categories = $categoryModel->getAll();
        
        // Calculate total pages
        $totalPages = ceil($totalBooks / $limit);
        
        $this->view('book/index', [
            'books' => $books,
            'categories' => $categories,
            'currentCategory' => $categoryId,
            'currentSort' => $sort,
            'currentOrder' => $order,
            'currentPage' => $page,
            'totalPages' => $totalPages
        ]);
    }

    public function detail($id)
    {
        $bookModel = new Book();
        $book = $bookModel->getById($id);
        
        if (!$book) {
            $this->setFlash('error', 'Không tìm thấy sách');
            $this->redirect('/books');
        }
        
        $this->view('book/detail', [
            'book' => $book
        ]);
    }

    public function search()
    {
        $keyword = $_GET['q'] ?? '';
        $books = [];
        
        if (!empty($keyword)) {
            $bookModel = new Book();
            $books = $bookModel->search($keyword);
        }
        
        $this->view('book/search', [
            'keyword' => $keyword,
            'books' => $books
        ]);
    }
}