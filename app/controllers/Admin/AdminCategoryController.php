<?php

class AdminCategoryController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireAdmin();
    }

    public function index()
    {
        $categoryModel = new Category();
        $categories = $categoryModel->getAll();
        
        $this->view('admin/categories/index', [
            'categories' => $categories
        ]);
    }

    public function create()
    {
        $this->verifyCsrfToken();
        
        $name = $_POST['name'] ?? '';
        if (empty($name)) {
            $this->setFlash('error', 'Vui lòng nhập tên danh mục');
            $this->redirect('/admin/categories');
        }
        
        $categoryModel = new Category();
        $categoryModel->create($name);
        
        $this->setFlash('success', 'Thêm danh mục thành công!');
        $this->redirect('/admin/categories');
    }

    public function edit($id)
    {
        $this->verifyCsrfToken();
        
        $name = $_POST['name'] ?? '';
        if (empty($name)) {
            $this->setFlash('error', 'Vui lòng nhập tên danh mục');
            $this->redirect('/admin/categories');
        }
        
        $categoryModel = new Category();
        $categoryModel->update($id, $name);
        
        $this->setFlash('success', 'Cập nhật danh mục thành công!');
        $this->redirect('/admin/categories');
    }

    public function delete($id)
    {
        $this->verifyCsrfToken();
        
        $categoryModel = new Category();
        $categoryModel->delete($id);
        
        $this->setFlash('success', 'Xóa danh mục thành công!');
        $this->redirect('/admin/categories');
    }
}