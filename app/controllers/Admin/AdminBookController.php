<?php

class AdminBookController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireAdmin();
    }

    public function index()
    {
        // Lấy danh sách sách với phân trang (tạm thời không phân trang)
        $bookModel = new Book();
        $books = $bookModel->getAll(50, 0);
        
        // Lấy danh mục cho dropdown
        $categoryModel = new Category();
        $categories = $categoryModel->getAll();
        
        $this->view('admin/books/index', [
            'books' => $books,
            'categories' => $categories
        ]);
    }

    public function searchApi()
    {
        $keyword = $_GET['q'] ?? '';
        $results = [];
        
        if (!empty($keyword)) {
            $googleBooks = new GoogleBooksAPI();
            $apiResponse = $googleBooks->search($keyword, 10);
            
            if (isset($apiResponse['error'])) {
                $this->setFlash('error', $apiResponse['error']);
            } elseif (isset($apiResponse['items'])) {
                $results = $apiResponse['items'];
            }
        }
        
        // Lấy danh mục cho form import
        $categoryModel = new Category();
        $categories = $categoryModel->getAll();
        
        $this->view('admin/books/search_api', [
            'keyword' => $keyword,
            'results' => $results,
            'categories' => $categories
        ]);
    }

    public function importForm()
    {
        $googleId = $_GET['google_id'] ?? '';
        
        if (empty($googleId)) {
            $this->redirect('/admin/books/search');
        }
        
        // Lấy thông tin chi tiết từ Google Books API
        $googleBooks = new GoogleBooksAPI();
        $bookData = $googleBooks->getById($googleId);
        
        if (empty($bookData) || !isset($bookData['volumeInfo'])) {
            $this->setFlash('error', 'Không tìm thấy sách trên Google Books');
            $this->redirect('/admin/books/search');
        }
        
        $volumeInfo = $bookData['volumeInfo'];
        
        // Trích xuất thông tin sách
        $bookInfo = [
            'google_id' => $googleId,
            'title' => $volumeInfo['title'] ?? '',
            'author' => isset($volumeInfo['authors']) ? implode(', ', $volumeInfo['authors']) : '',
            'description' => $volumeInfo['description'] ?? '',
            'isbn' => '',
            'publisher' => $volumeInfo['publisher'] ?? '',
            'published_year' => '',
            'cover' => ''
        ];
        
        // Lấy ISBN
        if (isset($volumeInfo['industryIdentifiers'])) {
            foreach ($volumeInfo['industryIdentifiers'] as $identifier) {
                if ($identifier['type'] === 'ISBN_13') {
                    $bookInfo['isbn'] = $identifier['identifier'];
                    break;
                } elseif ($identifier['type'] === 'ISBN_10' && empty($bookInfo['isbn'])) {
                    $bookInfo['isbn'] = $identifier['identifier'];
                }
            }
        }
        
        // Lấy năm xuất bản
        if (isset($volumeInfo['publishedDate'])) {
            $bookInfo['published_year'] = substr($volumeInfo['publishedDate'], 0, 4);
        }
        
        // Lấy ảnh bìa
        if (isset($volumeInfo['imageLinks']['thumbnail'])) {
            $bookInfo['cover'] = $volumeInfo['imageLinks']['thumbnail'];
        }
        
        // Lấy danh mục
        $categoryModel = new Category();
        $categories = $categoryModel->getAll();
        
        $this->view('admin/books/import', [
            'bookInfo' => $bookInfo,
            'categories' => $categories
        ]);
    }

    public function import()
    {
        $this->verifyCsrfToken();
        
        // Validate input
        $requiredFields = ['title', 'price', 'stock', 'category_id'];
        foreach ($requiredFields as $field) {
            if (empty($_POST[$field])) {
                $this->setFlash('error', 'Vui lòng điền đầy đủ thông tin');
                $this->redirect($_SERVER['HTTP_REFERER'] ?? '/admin/books/search');
            }
        }
        
        $data = [
            'google_id' => $_POST['google_id'] ?? null,
            'category_id' => $_POST['category_id'],
            'title' => $_POST['title'],
            'author' => $_POST['author'] ?? null,
            'description' => $_POST['description'] ?? null,
            'cover' => $_POST['cover'] ?? null,
            'isbn' => $_POST['isbn'] ?? null,
            'publisher' => $_POST['publisher'] ?? null,
            'published_year' => $_POST['published_year'] ?? null,
            'price' => (float)$_POST['price'],
            'stock' => (int)$_POST['stock']
        ];
        
        $bookModel = new Book();
        $bookId = $bookModel->create($data);
        
        $this->setFlash('success', 'Thêm sách thành công!');
        $this->redirect('/admin/books');
    }

    public function editForm($id)
    {
        $bookModel = new Book();
        $book = $bookModel->getById($id);
        
        if (!$book) {
            $this->setFlash('error', 'Không tìm thấy sách');
            $this->redirect('/admin/books');
        }
        
        $categoryModel = new Category();
        $categories = $categoryModel->getAll();
        
        $this->view('admin/books/edit', [
            'book' => $book,
            'categories' => $categories
        ]);
    }

    public function edit($id)
    {
        $this->verifyCsrfToken();
        
        $bookModel = new Book();
        $book = $bookModel->getById($id);
        
        if (!$book) {
            $this->setFlash('error', 'Không tìm thấy sách');
            $this->redirect('/admin/books');
        }
        
        $data = [];
        $fields = ['category_id', 'title', 'author', 'description', 'cover', 'isbn', 'publisher', 'published_year', 'price', 'stock'];
        
        foreach ($fields as $field) {
            if (isset($_POST[$field]) && $_POST[$field] !== '') {
                if ($field === 'price') {
                    $data[$field] = (float)$_POST[$field];
                } elseif ($field === 'stock' || $field === 'category_id') {
                    $data[$field] = (int)$_POST[$field];
                } else {
                    $data[$field] = $_POST[$field];
                }
            }
        }
        
        if (!empty($data)) {
            $bookModel->update($id, $data);
            $this->setFlash('success', 'Cập nhật sách thành công!');
        } else {
            $this->setFlash('info', 'Không có thay đổi nào được thực hiện');
        }
        
        $this->redirect('/admin/books/edit/' . $id);
    }

    public function delete($id)
    {
        $this->verifyCsrfToken();
        
        $bookModel = new Book();
        $bookModel->delete($id);
        
        $this->setFlash('success', 'Xóa sách thành công!');
        $this->redirect('/admin/books');
    }
}